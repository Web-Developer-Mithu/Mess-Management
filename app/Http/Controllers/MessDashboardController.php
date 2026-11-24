<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Meal;
use App\Models\Member;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\WeeklyMenu;
use App\Models\BazarList;
use App\Models\Notice;
use App\Models\InventoryItem;
use App\Models\Mess;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class MessDashboardController extends Controller
{
    private function resolveMess(): ?Mess
    {
        $user = auth()->user();
        if (! $user) {
            return Mess::query()->first();
        }

        if ($user->mess) {
            return $user->mess;
        }

        if ($user->mess_id) {
            return Mess::find($user->mess_id);
        }

        return Mess::query()->first();
    }

    public function settings()
    {
        $mess = $this->resolveMess();

        return view('mess.settings', compact('mess'));
    }

    public function updateSettings(Request $request)
    {
        $mess = $this->resolveMess();
        if (! $mess) {
            return back()->with('error', 'কোনো মেস পাওয়া যায়নি।');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_logo' => ['nullable', 'boolean'],
        ]);

        if ($request->boolean('remove_logo')) {
            if ($mess?->logo) {
                Storage::disk('public')->delete($mess->logo);
            }
            $validated['logo'] = null;
        } elseif ($request->hasFile('logo')) {
            if ($mess?->logo) {
                Storage::disk('public')->delete($mess->logo);
            }

            $validated['logo'] = $request->file('logo')->store('mess-logos', 'public');
        }

        $mess->update($validated);

        return redirect()->route('dashboard')->with('success', 'মেসের নাম ও লোগো সফলভাবে আপডেট হয়েছে।');
    }

    public function updateAnimationSchedule(Request $request)
    {
        $mess = $this->resolveMess();
        if (! $mess) {
            return back()->with('error', 'মেস পাওয়া যায়নি।');
        }

        $validated = $request->validate([
            'breakfast_cook_start' => ['required', 'string'],
            'breakfast_cook_end' => ['required', 'string'],
            'breakfast_dine_start' => ['required', 'string'],
            'breakfast_dine_end' => ['required', 'string'],

            'lunch_cook_start' => ['required', 'string'],
            'lunch_cook_end' => ['required', 'string'],
            'lunch_dine_start' => ['required', 'string'],
            'lunch_dine_end' => ['required', 'string'],

            'dinner_cook_start' => ['required', 'string'],
            'dinner_cook_end' => ['required', 'string'],
            'dinner_dine_start' => ['required', 'string'],
            'dinner_dine_end' => ['required', 'string'],

            'preview_mode' => ['nullable', 'string', 'in:auto,cook,dine,idle'],
        ]);

        $mess->update([
            'animation_settings' => $validated,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'এনিমেশন টাইম টেবিল সফলভাবে সংরক্ষিত হয়েছে।',
                'settings' => $validated,
            ]);
        }

        return redirect()->route('dashboard')->with('success', 'এনিমেশন টাইম টেবিল সফলভাবে সংরক্ষিত হয়েছে।');
    }

    public function index()
    {
        if (! auth()->check()) {
            return view('welcome');
        }

        $this->ensureExpenseColumns();

        $selectedMonth = request('month', now()->format('Y-m'));
        $today = Carbon::today();
        $tomorrow = $today->copy()->addDay();
        $weeklyMenus = WeeklyMenu::whereIn('weekday', [$today->dayOfWeek, $tomorrow->dayOfWeek])
            ->get()
            ->keyBy('weekday');
        $menuToday = $weeklyMenus->get($today->dayOfWeek);
        $menuTomorrow = $weeklyMenus->get($tomorrow->dayOfWeek);
        $menuOverviewVisible = collect([$menuToday, $menuTomorrow])->contains(function ($menu) {
            return $menu && ($menu->menu || $menu->market_person || $menu->market_condition);
        });

        $members = Member::where('status', 'active')->with(['meals' => function ($query) use ($selectedMonth) {
            $query->whereMonth('date', date('m', strtotime($selectedMonth)))
                ->whereYear('date', date('Y', strtotime($selectedMonth)));
        }, 'payments' => function ($query) use ($selectedMonth) {
            $query->whereMonth('date', date('m', strtotime($selectedMonth)))
                ->whereYear('date', date('Y', strtotime($selectedMonth)));
        }])->get();
        $inactiveMembers = Member::where('status', 'inactive')->orderBy('name')->get();

        $totalMeals = (float) Meal::whereHas('member', function ($query) {
                $query->where('status', 'active');
            })
            ->whereMonth('date', date('m', strtotime($selectedMonth)))
            ->whereYear('date', date('Y', strtotime($selectedMonth)))
            ->selectRaw('COALESCE(SUM(meal_count + guest_meal_count), 0) as aggregate')
            ->value('aggregate') ?? 0;

        $allExpenses = Expense::whereMonth('date', date('m', strtotime($selectedMonth)))
            ->whereYear('date', date('Y', strtotime($selectedMonth)))
            ->get();

        $totalExpenses = $allExpenses->sum('amount');

        $totalPayments = Payment::whereHas('member', function ($query) {
                $query->where('status', 'active');
            })
            ->whereMonth('date', date('m', strtotime($selectedMonth)))
            ->whereYear('date', date('Y', strtotime($selectedMonth)))
            ->sum('amount');

        $mealExpenses = $allExpenses->where('type', 'meal')->sum('amount');
        $sharedExpenses = $allExpenses->where('type', 'fixed')->sum('amount');
        $mealRate = $totalMeals > 0 ? round($mealExpenses / $totalMeals, 2) : 0;

        $fixedMemberShares = [];
        $activeMemberIds = $members->pluck('id')->all();
        foreach ($allExpenses->where('is_fixed', true) as $expense) {
            $memberIds = $expense->member_ids ?? $activeMemberIds;
            $memberIds = array_values(array_intersect($memberIds, $activeMemberIds));

            foreach ($memberIds as $memberId) {
                $memberShare = $expense->member_shares[$memberId] ?? null;
                $share = $memberShare !== null
                    ? (float) $memberShare
                    : Expense::memberShareForExpense((float) $expense->amount, $memberIds, $expense->member_adjustments ?? [], $memberId);
                $fixedMemberShares[$memberId] = ($fixedMemberShares[$memberId] ?? 0) + $share;
            }
        }

        $openingBalances = $this->openingBalances($selectedMonth, $activeMemberIds);

        $rows = [];
        foreach ($members as $member) {
            $regularMeals = (float) $member->meals->sum('meal_count');
            $guestMeals = (float) $member->meals->sum('guest_meal_count');
            $memberMeals = $regularMeals + $guestMeals;
            $memberMealCost = $memberMeals * $mealRate;
            $memberSharedCost = $fixedMemberShares[$member->id] ?? 0;
            $memberTotalCost = $memberMealCost + $memberSharedCost;
            $memberPayments = (float) $member->payments->sum('amount');
            $openingBalance = $openingBalances[$member->id] ?? 0;
            $balance = $openingBalance + $memberPayments - $memberTotalCost;

            $rows[] = [
                'id' => $member->id,
                'name' => $member->name,
                'gender' => $member->gender,
                'gender_icon' => $member->gender_icon,
                'avatar_url' => $member->avatar_url,
                'designation' => $member->designation,
                'mess_role' => $member->mess_role,
                'blood_group' => $member->blood_group,
                'room_no' => $member->room_no,
                'seat_no' => $member->seat_no,
                'phone' => $member->phone,
                'meals' => $memberMeals,
                'regular_meals' => $regularMeals,
                'guest_meals' => $guestMeals,
                'meal_cost' => $memberMealCost,
                'shared_cost' => $memberSharedCost,
                'payment' => $memberPayments,
                'deposit_balance' => $openingBalance + $memberPayments,
                'opening_balance' => $openingBalance,
                'balance' => $balance,
            ];
        }

        $mess = $this->resolveMess();
        $totalNetBalance = collect($rows)->sum('balance');
        $balanceAlertMembers = collect($rows)->filter(function (array $row) use ($mess) {
            return $mess?->balance_alert_threshold !== null
                && $row['balance'] < (float) $mess->balance_alert_threshold;
        });

        // Previous Month Comparison Analysis
        $prevMonthDate = Carbon::createFromFormat('Y-m', $selectedMonth)->subMonth();
        $prevMonthStr = $prevMonthDate->format('Y-m');
        $prevMonthName = $prevMonthDate->translatedFormat('F Y') ?: $prevMonthDate->format('F Y');
        $currentMonthName = Carbon::createFromFormat('Y-m', $selectedMonth)->translatedFormat('F Y') ?: Carbon::createFromFormat('Y-m', $selectedMonth)->format('F Y');

        $prevTotalMeals = (float) Meal::whereHas('member', function ($query) {
                $query->where('status', 'active');
            })
            ->whereMonth('date', $prevMonthDate->month)
            ->whereYear('date', $prevMonthDate->year)
            ->sum('meal_count');

        $prevAllExpenses = Expense::whereMonth('date', $prevMonthDate->month)
            ->whereYear('date', $prevMonthDate->year)
            ->get();

        $prevMealExpenses = (float) $prevAllExpenses->where('type', 'meal')->sum('amount');
        $prevMealRate = $prevTotalMeals > 0 ? round($prevMealExpenses / $prevTotalMeals, 2) : 0;

        $mealExpenseDiff = (float) ($mealExpenses - $prevMealExpenses);
        $mealExpensePct = $prevMealExpenses > 0 ? round(($mealExpenseDiff / $prevMealExpenses) * 100, 1) : null;

        $mealRateDiff = round((float) ($mealRate - $prevMealRate), 2);
        $mealRatePct = $prevMealRate > 0 ? round(($mealRateDiff / $prevMealRate) * 100, 1) : null;

        $totalMealsDiff = (float) ($totalMeals - $prevTotalMeals);

        $mealComparison = [
            'currentMonthName' => $currentMonthName,
            'prevMonthName' => $prevMonthName,
            'prevMonthStr' => $prevMonthStr,
            'currentMealExpense' => (float) $mealExpenses,
            'prevMealExpense' => (float) $prevMealExpenses,
            'mealExpenseDiff' => $mealExpenseDiff,
            'mealExpensePct' => $mealExpensePct,
            'currentMealRate' => (float) $mealRate,
            'prevMealRate' => (float) $prevMealRate,
            'mealRateDiff' => $mealRateDiff,
            'mealRatePct' => $mealRatePct,
            'currentTotalMeals' => (float) $totalMeals,
            'prevTotalMeals' => (float) $prevTotalMeals,
            'totalMealsDiff' => $totalMealsDiff,
            'hasPrevData' => ($prevTotalMeals > 0 || $prevMealExpenses > 0),
        ];

        $messId = $mess?->id;
        $settings = null;

        if ($messId) {
            $settingsRows = Setting::withoutGlobalScopes()
                ->where('mess_id', $messId)
                ->where('month', $selectedMonth)
                ->orderBy('id')
                ->get();

            if ($settingsRows->count() > 1) {
                $duplicateIds = $settingsRows->skip(1)->pluck('id')->all();

                if (! empty($duplicateIds)) {
                    Setting::withoutGlobalScopes()->whereIn('id', $duplicateIds)->delete();
                }
            }

            $settings = $settingsRows->first();

            if ($settings) {
                $settings->update([
                    'meal_rate' => $mealRate > 0 ? $mealRate : 0,
                ]);
            } else {
                $settings = Setting::withoutGlobalScopes()->create([
                    'mess_id' => $messId,
                    'month' => $selectedMonth,
                    'meal_rate' => $mealRate > 0 ? $mealRate : 0,
                ]);
            }
        }

        $activeNotices = Notice::where('is_active', true)
            ->orderByRaw("FIELD(priority, 'urgent', 'normal')")
            ->latest('created_at')
            ->take(3)
            ->get();

        $pendingBazarCount = BazarList::where('status', 'pending')->count();
        $lowStockCount = InventoryItem::all()->filter(fn ($i) => $i->isLowStock())->count();

        $defaultAnimationSchedule = [
            'breakfast_cook_start' => '06:30',
            'breakfast_cook_end' => '08:00',
            'breakfast_dine_start' => '08:00',
            'breakfast_dine_end' => '10:00',

            'lunch_cook_start' => '11:30',
            'lunch_cook_end' => '13:30',
            'lunch_dine_start' => '13:30',
            'lunch_dine_end' => '15:30',

            'dinner_cook_start' => '19:30',
            'dinner_cook_end' => '21:30',
            'dinner_dine_start' => '21:30',
            'dinner_dine_end' => '23:30',

            'preview_mode' => 'auto',
        ];
        $animationSchedule = array_merge($defaultAnimationSchedule, (array) ($mess?->animation_settings ?? []));

        $nowStr = now()->timezone('Asia/Dhaka')->format('H:i');
        $preview = $animationSchedule['preview_mode'] ?? 'auto';

        $isInRange = function ($current, $start, $end) {
            if ($start <= $end) {
                return $current >= $start && $current <= $end;
            }
            return $current >= $start || $current <= $end;
        };

        $animationState = [
            'status' => 'idle',
            'meal' => '',
            'message' => 'মেস অবসর সময় (রান্নাঘর প্রস্তুত)',
            'currentTime' => $nowStr,
            'preview_mode' => $preview,
        ];

        if ($preview === 'cook') {
            $animationState['status'] = 'cooking';
            $animationState['meal'] = 'লাইভ শেফ রান্না';
            $animationState['message'] = 'শেফ যত্নসহকারে সুস্বাদু খাবার রান্না করছেন!';
        } elseif ($preview === 'dine') {
            $animationState['status'] = 'dining';
            $animationState['meal'] = 'খাবারের সময়';
            $animationState['message'] = 'মেম্বাররা টেবিলে বসে খাবার গ্রহণ করছেন!';
        } elseif ($preview === 'idle') {
            $animationState['status'] = 'idle';
            $animationState['meal'] = 'অবসর';
            $animationState['message'] = 'মেস অবসর সময় (পরবর্তী মিলের অপেক্ষা)';
        } else {
            if ($isInRange($nowStr, $animationSchedule['breakfast_cook_start'], $animationSchedule['breakfast_cook_end'])) {
                $animationState['status'] = 'cooking';
                $animationState['meal'] = 'সকালের নাস্তা';
                $animationState['message'] = 'শেফ সকালের নাস্তা গরম গরম প্রস্তুত করছেন';
            } elseif ($isInRange($nowStr, $animationSchedule['breakfast_dine_start'], $animationSchedule['breakfast_dine_end'])) {
                $animationState['status'] = 'dining';
                $animationState['meal'] = 'সকালের নাস্তা';
                $animationState['message'] = 'মেম্বারদের সকালের নাস্তা খাওয়ার সময়';
            } elseif ($isInRange($nowStr, $animationSchedule['lunch_cook_start'], $animationSchedule['lunch_cook_end'])) {
                $animationState['status'] = 'cooking';
                $animationState['meal'] = 'দুপুরের খাবার';
                $animationState['message'] = 'শেফ দুপুরের ভোজ রান্না করছেন';
            } elseif ($isInRange($nowStr, $animationSchedule['lunch_dine_start'], $animationSchedule['lunch_dine_end'])) {
                $animationState['status'] = 'dining';
                $animationState['meal'] = 'দুপুরের খাবার';
                $animationState['message'] = 'দুপুরের খাবারের টেবিলে মেম্বাররা একত্রিত হয়েছেন';
            } elseif ($isInRange($nowStr, $animationSchedule['dinner_cook_start'], $animationSchedule['dinner_cook_end'])) {
                $animationState['status'] = 'cooking';
                $animationState['meal'] = 'রাতের খাবার';
                $animationState['message'] = 'শেফ রাতের বিশেষ খাবার চুলায় চড়িয়েছেন';
            } elseif ($isInRange($nowStr, $animationSchedule['dinner_dine_start'], $animationSchedule['dinner_dine_end'])) {
                $animationState['status'] = 'dining';
                $animationState['meal'] = 'রাতের খাবার';
                $animationState['message'] = 'রাতের খাবারের টেবিলে মেম্বাররা উপস্থিত';
            }
        }

        return view('dashboard', [
            'selectedMonth' => $selectedMonth,
            'members' => $members,
            'inactiveMembers' => $inactiveMembers,
            'rows' => $rows,
            'totalMeals' => $totalMeals,
            'totalExpenses' => $totalExpenses,
            'mealExpenses' => $mealExpenses,
            'sharedExpenses' => $sharedExpenses,
            'totalPayments' => $totalPayments,
            'mealRate' => $mealRate,
            'settings' => $settings,
            'balanceAlertMembers' => $balanceAlertMembers,
            'balanceAlertComment' => $mess?->balance_alert_comment,
            'mess' => $mess,
            'totalNetBalance' => $totalNetBalance,
            'totalBalanceWarningThreshold' => $mess?->total_balance_warning_threshold,
            'totalBalanceWarningMessage' => $mess?->total_balance_warning_message,
            'mealComparison' => $mealComparison,
            'menuToday' => $menuToday,
            'menuTomorrow' => $menuTomorrow,
            'menuTodayDate' => $today,
            'menuTomorrowDate' => $tomorrow,
            'menuOverviewVisible' => $menuOverviewVisible,
            'activeNotices' => $activeNotices,
            'pendingBazarCount' => $pendingBazarCount,
            'lowStockCount' => $lowStockCount,
            'isMonthClosed' => (bool) ($settings->is_closed ?? false),
            'animationSchedule' => $animationSchedule,
            'animationState' => $animationState,
        ]);
    }

    public function closeMonth(Request $request)
    {
        $selectedMonth = $request->input('month', now()->format('Y-m'));
        $mess = $this->resolveMess();

        if (! $mess) {
            return back()->with('error', 'কোনো মেস পাওয়া যায়নি।');
        }

        $settings = Setting::withoutGlobalScopes()
            ->where('mess_id', $mess->id)
            ->where('month', $selectedMonth)
            ->first();

        if ($settings) {
            $settings->update([
                'is_closed' => true,
                'closed_at' => now(),
            ]);
        } else {
            $settings = Setting::withoutGlobalScopes()->create([
                'mess_id' => $mess->id,
                'month' => $selectedMonth,
                'is_closed' => true,
                'closed_at' => now(),
            ]);
        }

        // Calculate and carry forward
        $members = Member::where('status', 'active')->with(['meals' => function ($query) use ($selectedMonth) {
            $query->whereMonth('date', date('m', strtotime($selectedMonth)))
                ->whereYear('date', date('Y', strtotime($selectedMonth)));
        }, 'payments' => function ($query) use ($selectedMonth) {
            $query->whereMonth('date', date('m', strtotime($selectedMonth)))
                ->whereYear('date', date('Y', strtotime($selectedMonth)));
        }])->get();

        $activeMemberIds = $members->pluck('id')->all();
        $totalMeals = (float) Meal::whereHas('member', fn ($q) => $q->where('status', 'active'))
            ->whereMonth('date', date('m', strtotime($selectedMonth)))
            ->whereYear('date', date('Y', strtotime($selectedMonth)))
            ->selectRaw('COALESCE(SUM(meal_count + guest_meal_count), 0) as aggregate')
            ->value('aggregate') ?? 0;

        $allExpenses = Expense::whereMonth('date', date('m', strtotime($selectedMonth)))
            ->whereYear('date', date('Y', strtotime($selectedMonth)))
            ->get();
        $mealExpenses = (float) $allExpenses->where('type', 'meal')->sum('amount');
        $mealRate = $totalMeals > 0 ? round($mealExpenses / $totalMeals, 2) : 0;

        $fixedMemberShares = [];
        foreach ($allExpenses->where('is_fixed', true) as $expense) {
            $memberIds = $expense->member_ids ?? $activeMemberIds;
            $memberIds = array_values(array_intersect($memberIds, $activeMemberIds));
            foreach ($memberIds as $memberId) {
                $memberShare = $expense->member_shares[$memberId] ?? null;
                $share = $memberShare !== null
                    ? (float) $memberShare
                    : Expense::memberShareForExpense((float) $expense->amount, $memberIds, $expense->member_adjustments ?? [], $memberId);
                $fixedMemberShares[$memberId] = ($fixedMemberShares[$memberId] ?? 0) + $share;
            }
        }

        $openingBalances = $this->openingBalances($selectedMonth, $activeMemberIds);

        foreach ($members as $member) {
            $memberMeals = (float) $member->meals->sum(fn ($m) => (float) $m->meal_count + (float) ($m->guest_meal_count ?? 0));
            $memberMealCost = $memberMeals * $mealRate;
            $memberSharedCost = $fixedMemberShares[$member->id] ?? 0;
            $memberTotalCost = $memberMealCost + $memberSharedCost;
            $memberPayments = (float) $member->payments->sum('amount');
            $openingBalance = $openingBalances[$member->id] ?? 0;
            $finalBalance = $openingBalance + $memberPayments - $memberTotalCost;

            $member->update(['opening_balance' => round($finalBalance, 2)]);
        }

        return redirect()->route('dashboard', ['month' => $selectedMonth])
            ->with('success', $selectedMonth . ' মাসের হিসাব চূড়ান্তভাবে ক্লোজ ও লক করা হয়েছে এবং অবশিষ্ট ব্যালেন্স পরবর্তী মাসের জের হিসেবে সংরক্ষণ হয়েছে।');
    }

    public function reopenMonth(Request $request)
    {
        $selectedMonth = $request->input('month', now()->format('Y-m'));
        $mess = $this->resolveMess();

        if (! $mess) {
            return back()->with('error', 'কোনো মেস পাওয়া যায়নি।');
        }

        $settings = Setting::withoutGlobalScopes()->where('mess_id', $mess->id)
            ->where('month', $selectedMonth)
            ->first();

        if ($settings) {
            $settings->update([
                'is_closed' => false,
                'closed_at' => null,
            ]);
        }

        return redirect()->route('dashboard', ['month' => $selectedMonth])
            ->with('success', $selectedMonth . ' মাসের হিসাব সফলভাবে আনলক করা হয়েছে।');
    }

    private function ensureExpenseColumns(): void
    {
        if (! Schema::hasTable('expenses')) {
            return;
        }

        Schema::table('expenses', function (Blueprint $table) {
            if (! Schema::hasColumn('expenses', 'type')) {
                $table->string('type')->default('meal')->after('note');
            }
            if (! Schema::hasColumn('expenses', 'is_fixed')) {
                $table->boolean('is_fixed')->default(false)->after('type');
            }
            if (! Schema::hasColumn('expenses', 'member_ids')) {
                $table->json('member_ids')->nullable()->after('is_fixed');
            }
            if (! Schema::hasColumn('expenses', 'member_adjustments')) {
                $table->json('member_adjustments')->nullable()->after('member_ids');
            }
            if (! Schema::hasColumn('expenses', 'member_shares')) {
                $table->json('member_shares')->nullable()->after('member_adjustments');
            }
            if (! Schema::hasColumn('expenses', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    private function openingBalances(string $selectedMonth, array $activeMemberIds): array
    {
        if (empty($activeMemberIds)) {
            return [];
        }

        $monthStart = Carbon::createFromFormat('Y-m', $selectedMonth)->startOfMonth();
        $priorMeals = Meal::whereHas('member', function ($query) {
                $query->where('status', 'active');
            })
            ->where('date', '<', $monthStart->toDateString())
            ->get(['member_id', 'date', 'meal_count']);
        $priorExpenses = Expense::where('date', '<', $monthStart->toDateString())->get();
        $priorPayments = Payment::whereHas('member', function ($query) {
                $query->where('status', 'active');
            })
            ->where('date', '<', $monthStart->toDateString())
            ->get(['member_id', 'amount'])
            ->groupBy('member_id')
            ->map(fn ($payments) => (float) $payments->sum('amount'));

        $mealCountsByMonth = $priorMeals->groupBy(
            fn ($meal) => Carbon::parse($meal->date)->format('Y-m')
        )->map(fn ($meals) => (float) $meals->sum('meal_count'));
        $mealExpensesByMonth = $priorExpenses->where('type', 'meal')->groupBy(
            fn ($expense) => Carbon::parse($expense->date)->format('Y-m')
        )->map(fn ($expenses) => (float) $expenses->sum('amount'));

        $openingBalances = [];
        foreach ($activeMemberIds as $memberId) {
            $openingBalances[$memberId] = $priorPayments[$memberId] ?? 0;
        }

        foreach ($priorMeals as $meal) {
            $month = Carbon::parse($meal->date)->format('Y-m');
            $monthTotalMeals = $mealCountsByMonth[$month] ?? 0;
            $monthRate = $monthTotalMeals > 0
                ? round(($mealExpensesByMonth[$month] ?? 0) / $monthTotalMeals, 2)
                : 0;
            $openingBalances[$meal->member_id] = ($openingBalances[$meal->member_id] ?? 0)
                - ((int) $meal->meal_count * $monthRate);
        }

        foreach ($priorExpenses->where('is_fixed', true) as $expense) {
            $memberIds = $expense->member_ids ?? $activeMemberIds;
            $memberIds = array_values(array_intersect($memberIds, $activeMemberIds));

            foreach ($memberIds as $memberId) {
                $memberShare = $expense->member_shares[$memberId] ?? null;
                $share = $memberShare !== null
                    ? (float) $memberShare
                    : Expense::memberShareForExpense((float) $expense->amount, $memberIds, $expense->member_adjustments ?? [], $memberId);
                $openingBalances[$memberId] = ($openingBalances[$memberId] ?? 0) - $share;
            }
        }

        return $openingBalances;
    }
}
