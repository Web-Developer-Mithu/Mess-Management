<?php

namespace App\Services;

use App\Models\DailyMealEntry;
use App\Models\Meal;
use App\Models\MealSchedule;
use App\Models\Member;
use App\Models\Mess;
use Carbon\Carbon;
use RuntimeException;

class MealSyncService
{
    /**
     * Ensure default schedules exist for a mess.
     */
    public function seedDefaultSchedulesIfEmpty(Mess $mess): void
    {
        if ($mess->mealSchedules()->count() > 0) {
            return;
        }

        $defaults = [
            [
                'name' => 'সকালের নাস্তা (Breakfast)',
                'meal_type' => 'breakfast',
                'meal_time' => '08:00:00',
                'start_time' => '07:30:00',
                'end_time' => '09:30:00',
                'cutoff_time' => '22:00:00',
                'cutoff_day' => 'previous_day',
                'default_meal_count' => 0.50,
                'default_status' => 'on',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'দুপুরের খাবার (Lunch)',
                'meal_type' => 'lunch',
                'meal_time' => '13:30:00',
                'start_time' => '13:00:00',
                'end_time' => '15:00:00',
                'cutoff_time' => '10:00:00',
                'cutoff_day' => 'same_day',
                'default_meal_count' => 1.00,
                'default_status' => 'on',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'রাতের খাবার (Dinner)',
                'meal_type' => 'dinner',
                'meal_time' => '21:00:00',
                'start_time' => '20:30:00',
                'end_time' => '22:30:00',
                'cutoff_time' => '17:00:00',
                'cutoff_day' => 'same_day',
                'default_meal_count' => 1.00,
                'default_status' => 'on',
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($defaults as $item) {
            $mess->mealSchedules()->create($item);
        }
    }

    /**
     * Get matrix data for a specific date and ensure daily records exist.
     */
    public function getDailyBoardData(Mess $mess, Carbon|string $date): array
    {
        $this->seedDefaultSchedulesIfEmpty($mess);

        $targetDate = Carbon::parse($date)->format('Y-m-d');
        $schedules = $mess->mealSchedules()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
        $members = $mess->members()->where('status', 'active')->orderBy('name')->get();

        $defaultPolicy = $mess->default_meal_status ?? 'on';

        // Preload existing daily entries for this date
        $existingEntries = DailyMealEntry::where('mess_id', $mess->id)
            ->whereDate('date', $targetDate)
            ->get()
            ->groupBy(function ($entry) {
                return $entry->member_id . '_' . $entry->meal_schedule_id;
            });

        $matrix = [];

        foreach ($members as $member) {
            $memberData = [
                'member' => $member,
                'slots' => [],
                'total_meal_count' => 0.00,
                'total_guest_count' => 0.00,
            ];

            foreach ($schedules as $schedule) {
                $key = $member->id . '_' . $schedule->id;
                $entry = $existingEntries->get($key)?->first();

                if (! $entry) {
                    // Generate based on default policy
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

                $memberData['slots'][$schedule->id] = [
                    'entry_id' => $entry->id,
                    'schedule' => $schedule,
                    'status' => $entry->status,
                    'meal_count' => (float)$entry->meal_count,
                    'guest_meal_count' => (float)$entry->guest_meal_count,
                    'note' => $entry->note,
                    'is_cutoff_passed' => $isCutoffPassed,
                    'cutoff_time_text' => $schedule->getTimeRemainingText($targetDate),
                ];

                if ($entry->status === 'on') {
                    $memberData['total_meal_count'] += (float)$entry->meal_count;
                }
                $memberData['total_guest_count'] += (float)$entry->guest_meal_count;
            }

            // Sync master meals table
            $this->syncMasterMeal($mess->id, $member->id, $targetDate, $memberData['total_meal_count'], $memberData['total_guest_count']);

            $matrix[] = $memberData;
        }

        return [
            'date' => $targetDate,
            'schedules' => $schedules,
            'matrix' => $matrix,
            'default_policy' => $defaultPolicy,
        ];
    }

    /**
     * Toggle or update a member's slot entry.
     */
    public function updateSlotEntry(
        Mess $mess,
        Member $member,
        MealSchedule $schedule,
        Carbon|string $date,
        ?string $status = null,
        ?float $mealCount = null,
        ?float $guestMealCount = null,
        ?string $note = null,
        bool $isAdmin = false
    ): DailyMealEntry {
        $targetDate = Carbon::parse($date)->format('Y-m-d');

        if (! $isAdmin && $schedule->isCutoffPassed($targetDate)) {
            throw new RuntimeException('কাট-অফ টাইম পার হয়ে গেছে! এখন আর মিল পরিবর্তন করা যাবে না।');
        }

        $entry = DailyMealEntry::firstOrNew([
            'mess_id' => $mess->id,
            'member_id' => $member->id,
            'meal_schedule_id' => $schedule->id,
            'date' => $targetDate,
        ]);

        if ($status !== null) {
            $entry->status = $status;
        } else {
            // Flip status if not specified
            $entry->status = ($entry->status === 'on') ? 'off' : 'on';
        }

        if ($mealCount !== null) {
            $entry->meal_count = $mealCount;
        } else {
            $entry->meal_count = ($entry->status === 'on') ? (float)$schedule->default_meal_count : 0.00;
        }

        if ($guestMealCount !== null) {
            $entry->guest_meal_count = max(0, $guestMealCount);
        } elseif (! $entry->exists) {
            $entry->guest_meal_count = 0.00;
        }

        if ($note !== null) {
            $entry->note = $note;
        }

        $entry->save();

        // Calculate total and sync to master meals table
        $this->syncDailyMealsForMember($mess->id, $member->id, $targetDate);

        return $entry;
    }

    /**
     * Sync daily slot sums for a member to the master meals table.
     */
    public function syncDailyMealsForMember(int $messId, int $memberId, Carbon|string $date): void
    {
        $targetDate = Carbon::parse($date)->format('Y-m-d');

        $totals = DailyMealEntry::where('mess_id', $messId)
            ->where('member_id', $memberId)
            ->whereDate('date', $targetDate)
            ->selectRaw("
                SUM(CASE WHEN status = 'on' THEN meal_count ELSE 0 END) as total_meals,
                SUM(guest_meal_count) as total_guest_meals
            ")
            ->first();

        $totalMeals = (float)($totals?->total_meals ?? 0);
        $totalGuestMeals = (float)($totals?->total_guest_meals ?? 0);

        $this->syncMasterMeal($messId, $memberId, $targetDate, $totalMeals, $totalGuestMeals);
    }

    private function syncMasterMeal(int $messId, int $memberId, string $targetDate, float $totalMeals, float $totalGuestMeals): void
    {
        Meal::updateOrCreate(
            [
                'mess_id' => $messId,
                'member_id' => $memberId,
                'date' => $targetDate,
            ],
            [
                'meal_count' => $totalMeals,
                'guest_meal_count' => $totalGuestMeals,
            ]
        );
    }
}
