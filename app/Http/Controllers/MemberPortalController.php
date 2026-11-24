<?php

namespace App\Http\Controllers;

use App\Models\DailyMealEntry;
use App\Models\Meal;
use App\Models\MealSchedule;
use App\Models\Member;
use App\Models\Mess;
use App\Services\MealSyncService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class MemberPortalController extends Controller
{
    private function resolveMember(): ?Member
    {
        $user = auth()->user();
        if (! $user) {
            return null;
        }

        if ($user->member) {
            return $user->member;
        }

        if ($user->member_id) {
            return Member::find($user->member_id);
        }

        // Fallback for demo or matching by email
        if ($user->email) {
            return Member::where('email', $user->email)->where('mess_id', $user->mess_id)->first();
        }

        return null;
    }

    public function myMeals(Request $request, MealSyncService $mealSyncService)
    {
        $user = auth()->user();
        $member = $this->resolveMember();

        if (! $member) {
            if ($user && ($user->isMessAdmin() || $user->isSuperAdmin())) {
                return redirect()->route('meals.daily.board')->with('info', 'আপনি এডমিন হিসেবে লগইন আছেন।');
            }
            return redirect()->route('login')->with('error', 'কোনো সদস্য প্রোফাইল পাওয়া যায়নি।');
        }

        $mess = $member->mess ?? Mess::find($member->mess_id);
        if (! $mess) {
            return redirect()->route('login')->with('error', 'মেস তথ্য পাওয়া যায়নি।');
        }

        $mealSyncService->seedDefaultSchedulesIfEmpty($mess);

        $selectedDate = $request->input('date', Carbon::today()->format('Y-m-d'));
        $targetDate = Carbon::parse($selectedDate)->format('Y-m-d');

        $schedules = $mess->mealSchedules()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
        $defaultPolicy = $mess->default_meal_status ?? 'on';

        // Load member slot data
        $slots = [];
        $totalDailyMeals = 0.00;
        $totalDailyGuests = 0.00;

        foreach ($schedules as $schedule) {
            $entry = DailyMealEntry::where('mess_id', $mess->id)
                ->where('member_id', $member->id)
                ->where('meal_schedule_id', $schedule->id)
                ->whereDate('date', $targetDate)
                ->first();

            if (! $entry) {
                $isOn = ($defaultPolicy === 'on');
                $mealCount = $isOn ? (float)$schedule->default_meal_count : 0.00;

                $entry = DailyMealEntry::create([
                    'mess_id' => $mess->id,
                    'member_id' => $member->id,
                    'meal_schedule_id' => $schedule->id,
                    'date' => $targetDate,
                    'status' => $isOn ? 'on' : 'off',
                    'meal_count' => $mealCount,
                    'guest_meal_count' => 0.00,
                    'is_locked' => false,
                ]);
            }

            $isCutoffPassed = $schedule->isCutoffPassed($targetDate);
            $cutoffText = $schedule->getTimeRemainingText($targetDate);

            $slots[] = [
                'entry' => $entry,
                'schedule' => $schedule,
                'status' => $entry->status,
                'meal_count' => (float)$entry->meal_count,
                'guest_meal_count' => (float)$entry->guest_meal_count,
                'is_cutoff_passed' => $isCutoffPassed,
                'cutoff_text' => $cutoffText,
            ];

            if ($entry->status === 'on') {
                $totalDailyMeals += (float)$entry->meal_count;
            }
            $totalDailyGuests += (float)$entry->guest_meal_count;
        }

        // Monthly Summary for member
        $currentMonth = Carbon::parse($targetDate)->format('Y-m');
        $monthlyMeals = (float) Meal::where('member_id', $member->id)
            ->whereMonth('date', date('m', strtotime($currentMonth)))
            ->whereYear('date', date('Y', strtotime($currentMonth)))
            ->selectRaw('COALESCE(SUM(meal_count + guest_meal_count), 0) as aggregate')
            ->value('aggregate') ?? 0.00;

        return view('member.my-meals', compact(
            'user',
            'member',
            'mess',
            'targetDate',
            'schedules',
            'slots',
            'totalDailyMeals',
            'totalDailyGuests',
            'monthlyMeals',
            'defaultPolicy'
        ));
    }

    public function toggleMySlot(Request $request, MealSyncService $mealSyncService)
    {
        $member = $this->resolveMember();
        if (! $member) {
            return back()->with('error', 'অননুমোদিত এক্সেস।');
        }

        $validated = $request->validate([
            'schedule_id' => ['required', 'exists:meal_schedules,id'],
            'date' => ['required', 'date'],
            'status' => ['nullable', 'in:on,off'],
            'guest_meal_count' => ['nullable', 'numeric', 'min:0'],
        ]);

        $mess = $member->mess ?? Mess::find($member->mess_id);
        $schedule = MealSchedule::where('mess_id', $mess->id)->findOrFail($validated['schedule_id']);

        try {
            $mealSyncService->updateSlotEntry(
                $mess,
                $member,
                $schedule,
                $validated['date'],
                $validated['status'] ?? null,
                null,
                isset($validated['guest_meal_count']) ? (float)$validated['guest_meal_count'] : null,
                null,
                false // Members cannot bypass cut-off deadline
            );

            return back()->with('success', 'আপনার মিলের তথ্য সফলভাবে আপডেট হয়েছে।');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
