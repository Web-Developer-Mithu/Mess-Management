<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Meal;
use App\Models\Member;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');
        $role = $request->get('role');
        $gender = $request->get('gender');

        $query = Member::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('room_no', 'like', "%{$search}%")
                  ->orWhere('designation', 'like', "%{$search}%")
                  ->orWhere('blood_group', 'like', "%{$search}%");
            });
        }

        if ($status && in_array($status, ['active', 'inactive'])) {
            $query->where('status', $status);
        }

        if ($role) {
            $query->where('mess_role', $role);
        }

        if ($gender && in_array($gender, ['male', 'female', 'other'])) {
            $query->where('gender', $gender);
        }

        $members = $query->orderBy('status', 'asc')
            ->orderBy('room_no', 'asc')
            ->orderBy('name', 'asc')
            ->get();

        $totalCount = Member::count();
        $activeCount = Member::where('status', 'active')->count();
        $inactiveCount = Member::where('status', 'inactive')->count();

        $mess = auth()->user()->mess;
        $availableRoles = $mess ? $mess->available_roles : [
            'সাধারণ মেম্বার', 'ম্যানেজার', 'সহকারী ম্যানেজার', 'মিল ম্যানেজার', 'বাজার মনিটর', 'সভাপতি'
        ];

        return view('members.index', compact('members', 'totalCount', 'activeCount', 'inactiveCount', 'search', 'status', 'role', 'gender', 'availableRoles'));
    }

    public function storeCustomRole(Request $request)
    {
        $request->validate([
            'role_name' => ['required', 'string', 'max:100'],
        ]);

        $roleName = trim($request->input('role_name'));
        $mess = auth()->user()->mess;

        if ($mess) {
            $currRoles = is_array($mess->custom_roles) ? $mess->custom_roles : [];
            if (!in_array($roleName, $currRoles)) {
                $currRoles[] = $roleName;
                $mess->custom_roles = array_values(array_unique($currRoles));
                $mess->save();
            }
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'নতুন পদবী সফলভাবে তৈরি হয়েছে।',
                'role' => $roleName,
                'roles' => $mess ? $mess->available_roles : [],
            ]);
        }

        return redirect()->back()->with('success', 'নতুন পদবী "' . $roleName . '" সফলভাবে তৈরি হয়েছে।');
    }

    public function bulkUpdate(Request $request)
    {
        $membersData = $request->input('members', []);
        $mess = auth()->user()->mess;
        $currRoles = $mess && is_array($mess->custom_roles) ? $mess->custom_roles : [];
        $rolesUpdated = false;
        
        foreach ($membersData as $id => $data) {
            $member = Member::find($id);
            if ($member) {
                $updateData = [];
                if (isset($data['name']) && trim($data['name']) !== '') {
                    $updateData['name'] = trim($data['name']);
                }
                if (isset($data['mess_role'])) {
                    $roleVal = trim($data['mess_role']);
                    $updateData['mess_role'] = $roleVal;
                    if ($mess && !empty($roleVal) && !in_array($roleVal, $currRoles) && !in_array($roleVal, ['সাধারণ মেম্বার', 'ম্যানেজার', 'সহকারী ম্যানেজার', 'মিল ম্যানেজার', 'বাজার মনিটর', 'সভাপতি'])) {
                        $currRoles[] = $roleVal;
                        $rolesUpdated = true;
                    }
                }
                if (isset($data['designation'])) {
                    $updateData['designation'] = $data['designation'];
                }
                if (isset($data['room_no'])) {
                    $updateData['room_no'] = $data['room_no'];
                }
                if (isset($data['seat_no'])) {
                    $updateData['seat_no'] = $data['seat_no'];
                }
                if (isset($data['phone'])) {
                    $updateData['phone'] = $data['phone'];
                }
                if (isset($data['gender']) && in_array($data['gender'], ['male', 'female', 'other'])) {
                    $updateData['gender'] = $data['gender'];
                }
                if (isset($data['blood_group'])) {
                    $updateData['blood_group'] = $data['blood_group'];
                }
                if (isset($data['status']) && in_array($data['status'], ['active', 'inactive'])) {
                    $updateData['status'] = $data['status'];
                }

                if (!empty($updateData)) {
                    $member->update($updateData);
                }
            }
        }

        if ($mess && $rolesUpdated) {
            $mess->custom_roles = array_values(array_unique($currRoles));
            $mess->save();
        }

        return redirect()->route('members.index')->with('success', 'সকল মেম্বারের তথ্য সফলভাবে বাল্ক আপডেট করা হয়েছে।');
    }

    public function create()
    {
        $mess = auth()->user()->mess;
        $availableRoles = $mess ? $mess->available_roles : [
            'সাধারণ মেম্বার', 'ম্যানেজার', 'সহকারী ম্যানেজার', 'মিল ম্যানেজার', 'বাজার মনিটর', 'সভাপতি'
        ];

        return view('members.create', compact('availableRoles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'gender' => ['nullable', 'in:male,female,other'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
            'designation' => ['nullable', 'string', 'max:255'],
            'mess_role' => ['nullable', 'string', 'max:255'],
            'custom_mess_role' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'blood_group' => ['nullable', 'string', 'max:10'],
            'nid_or_id' => ['nullable', 'string', 'max:100'],
            'room_no' => ['nullable', 'string', 'max:50'],
            'seat_no' => ['nullable', 'string', 'max:50'],
            'emergency_contact' => ['nullable', 'string', 'max:255'],
            'guardian_name' => ['nullable', 'string', 'max:255'],
            'home_district' => ['nullable', 'string', 'max:100'],
            'opening_balance' => ['nullable', 'numeric'],
            'status' => ['required', 'in:active,inactive'],
            'join_date' => ['nullable', 'date'],
        ]);

        if ($request->filled('custom_mess_role') && ($request->input('mess_role') === '__custom__' || empty($request->input('mess_role')))) {
            $validated['mess_role'] = trim($request->input('custom_mess_role'));
        }

        $validated['opening_balance'] = $validated['opening_balance'] ?? 0;
        $validated['gender'] = $validated['gender'] ?? 'male';

        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('members/avatars', 'public');
            $validated['avatar_path'] = $path;
        }

        // Auto persist custom role to mess settings
        if (!empty($validated['mess_role'])) {
            $mess = auth()->user()->mess;
            if ($mess) {
                $currRoles = is_array($mess->custom_roles) ? $mess->custom_roles : [];
                if (!in_array($validated['mess_role'], $currRoles) && !in_array($validated['mess_role'], ['সাধারণ মেম্বার', 'ম্যানেজার', 'সহকারী ম্যানেজার', 'মিল ম্যানেজার', 'বাজার মনিটর', 'সভাপতি'])) {
                    $currRoles[] = $validated['mess_role'];
                    $mess->custom_roles = array_values(array_unique($currRoles));
                    $mess->save();
                }
            }
        }

        $member = Member::create($validated);

        // Auto create User account for member
        $email = !empty($member->email) ? $member->email : ('member_' . $member->id . '@mess.local');
        $password = !empty($member->phone) ? $member->phone : '123456';

        $user = \App\Models\User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $member->name,
                'password' => \Illuminate\Support\Facades\Hash::make($password),
                'role' => \App\Models\User::ROLE_MEMBER,
                'mess_id' => $member->mess_id,
                'member_id' => $member->id,
            ]
        );

        $member->update(['user_id' => $user->id]);

        return redirect()->route('dashboard')->with('success', 'নতুন মেম্বার ও লগইন অ্যাকাউন্ট সফলভাবে যুক্ত হয়েছে।');
    }

    public function edit(Member $member)
    {
        $mess = auth()->user()->mess;
        $availableRoles = $mess ? $mess->available_roles : [
            'সাধারণ মেম্বার', 'ম্যানেজার', 'সহকারী ম্যানেজার', 'মিল ম্যানেজার', 'বাজার মনিটর', 'সভাপতি'
        ];

        return view('members.edit', compact('member', 'availableRoles'));
    }

    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'gender' => ['nullable', 'in:male,female,other'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
            'designation' => ['nullable', 'string', 'max:255'],
            'mess_role' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'blood_group' => ['nullable', 'string', 'max:10'],
            'nid_or_id' => ['nullable', 'string', 'max:100'],
            'room_no' => ['nullable', 'string', 'max:50'],
            'seat_no' => ['nullable', 'string', 'max:50'],
            'emergency_contact' => ['nullable', 'string', 'max:255'],
            'guardian_name' => ['nullable', 'string', 'max:255'],
            'home_district' => ['nullable', 'string', 'max:100'],
            'opening_balance' => ['nullable', 'numeric'],
            'status' => ['required', 'in:active,inactive'],
            'join_date' => ['nullable', 'date'],
        ]);

        if ($request->filled('custom_mess_role') && ($request->input('mess_role') === '__custom__' || empty($request->input('mess_role')))) {
            $validated['mess_role'] = trim($request->input('custom_mess_role'));
        }

        $validated['opening_balance'] = $validated['opening_balance'] ?? 0;
        $validated['gender'] = $validated['gender'] ?? $member->gender ?? 'male';

        if ($request->hasFile('avatar')) {
            if ($member->avatar_path && Storage::disk('public')->exists($member->avatar_path)) {
                Storage::disk('public')->delete($member->avatar_path);
            }
            $path = $request->file('avatar')->store('members/avatars', 'public');
            $validated['avatar_path'] = $path;
        }

        // Auto persist custom role to mess settings
        if (!empty($validated['mess_role'])) {
            $mess = auth()->user()->mess;
            if ($mess) {
                $currRoles = is_array($mess->custom_roles) ? $mess->custom_roles : [];
                if (!in_array($validated['mess_role'], $currRoles) && !in_array($validated['mess_role'], ['সাধারণ মেম্বার', 'ম্যানেজার', 'সহকারী ম্যানেজার', 'মিল ম্যানেজার', 'বাজার মনিটর', 'সভাপতি'])) {
                    $currRoles[] = $validated['mess_role'];
                    $mess->custom_roles = array_values(array_unique($currRoles));
                    $mess->save();
                }
            }
        }

        $member->update($validated);

        return redirect()->route('dashboard')->with('success', 'মেম্বার তথ্য সফলভাবে আপডেট হয়েছে।');
    }

    public function destroy(Member $member)
    {
        $member->delete();

        return redirect()->route('dashboard')->with('success', 'মেম্বার ট্র্যাশে সরানো হয়েছে।');
    }

    public function restore($memberId)
    {
        $memberRecord = Member::withTrashed()->findOrFail($memberId);
        $memberRecord->restore();

        return redirect()->route('dashboard')->with('success', 'মেম্বার পুনরুদ্ধার করা হয়েছে।');
    }

    public function trash()
    {
        $trashedMembers = Member::onlyTrashed()->get();

        return view('members.trash', compact('trashedMembers'));
    }

    public function statement(Request $request, Member $member)
    {
        $selectedMonth = $request->get('month', now()->format('Y-m'));
        $monthDate = Carbon::createFromFormat('Y-m', $selectedMonth);

        // Daily Meals of this member in the selected month
        $meals = Meal::where('member_id', $member->id)
            ->whereYear('date', $monthDate->year)
            ->whereMonth('date', $monthDate->month)
            ->orderBy('date')
            ->get();

        $memberRegularMeals = (float) $meals->sum('meal_count');
        $memberGuestMeals = (float) $meals->sum('guest_meal_count');
        $memberTotalMeals = $memberRegularMeals + $memberGuestMeals;

        // Total meals in the mess for this month (including guest meals)
        $totalMessMeals = (float) Meal::whereHas('member', function ($q) {
                $q->where('status', 'active');
            })
            ->whereYear('date', $monthDate->year)
            ->whereMonth('date', $monthDate->month)
            ->selectRaw('COALESCE(SUM(meal_count + guest_meal_count), 0) as aggregate')
            ->value('aggregate') ?? 0;

        // Total meal expenses
        $allExpenses = Expense::whereYear('date', $monthDate->year)
            ->whereMonth('date', $monthDate->month)
            ->get();

        $mealExpenses = (float) $allExpenses->where('type', 'meal')->sum('amount');
        $mealRate = $totalMessMeals > 0 ? round($mealExpenses / $totalMessMeals, 2) : 0;
        $memberMealCost = round($memberTotalMeals * $mealRate, 2);

        // Fixed/Shared expenses share for this member
        $fixedExpensesList = [];
        $memberSharedCost = 0;
        $activeMemberCount = Member::where('status', 'active')->count() ?: 1;

        foreach ($allExpenses->where('is_fixed', true) as $expense) {
            $memberIds = $expense->member_ids ?? Member::where('status', 'active')->pluck('id')->all();
            if (in_array($member->id, $memberIds)) {
                $share = $expense->member_shares[$member->id] ?? null;
                $shareAmount = $share !== null
                    ? (float) $share
                    : Expense::memberShareForExpense((float) $expense->amount, $memberIds, $expense->member_adjustments ?? [], $member->id);

                $memberSharedCost += $shareAmount;
                $fixedExpensesList[] = [
                    'title' => $expense->title ?: $expense->category,
                    'date' => $expense->date,
                    'total_amount' => $expense->amount,
                    'member_share' => $shareAmount,
                ];
            }
        }

        // Payments/Deposits by this member in this month
        $payments = Payment::where('member_id', $member->id)
            ->whereYear('date', $monthDate->year)
            ->whereMonth('date', $monthDate->month)
            ->orderBy('date')
            ->get();

        $memberTotalPayment = (float) $payments->sum('amount');
        $openingBalance = (float) ($member->opening_balance ?? 0);
        $totalCost = $memberMealCost + $memberSharedCost;
        $netBalance = $openingBalance + $memberTotalPayment - $totalCost;

        $mess = auth()->user()->mess;

        return view('members.statement', compact(
            'member',
            'selectedMonth',
            'meals',
            'memberTotalMeals',
            'memberRegularMeals',
            'memberGuestMeals',
            'mealRate',
            'memberMealCost',
            'fixedExpensesList',
            'memberSharedCost',
            'totalCost',
            'payments',
            'memberTotalPayment',
            'openingBalance',
            'netBalance',
            'mess'
        ));
    }

    public function updateCredentials(Request $request, Member $member)
    {
        $validated = $request->validate([
            'password' => ['required', 'string', 'min:4', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
        ]);

        $mess = auth()->user()->mess;
        if ($member->mess_id !== $mess?->id && !auth()->user()->isSuperAdmin()) {
            return back()->with('error', 'অননুমোদিত এক্সেস।');
        }

        if (!empty($validated['email'])) {
            $member->update(['email' => $validated['email']]);
        }

        $email = !empty($member->email) ? $member->email : ('member_' . $member->id . '@mess.local');

        $user = $member->user ?: \App\Models\User::where('member_id', $member->id)->orWhere('email', $email)->first();

        if ($user) {
            $user->update([
                'email' => $email,
                'name' => $member->name,
                'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
                'role' => \App\Models\User::ROLE_MEMBER,
                'mess_id' => $member->mess_id,
                'member_id' => $member->id,
            ]);
        } else {
            $user = \App\Models\User::create([
                'name' => $member->name,
                'email' => $email,
                'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
                'role' => \App\Models\User::ROLE_MEMBER,
                'mess_id' => $member->mess_id,
                'member_id' => $member->id,
            ]);
        }

        $member->update(['user_id' => $user->id]);

        $loginUsername = $member->phone ?: $email;

        return back()->with('success', "মেম্বার {$member->name}-এর পাসওয়ার্ড সফলভাবে সেট করা হয়েছে। লগইন আইডি: {$loginUsername} এবং পাসওয়ার্ড: {$validated['password']}");
    }
}
