<?php

namespace App\Services;

use App\Models\MealDecision;
use App\Models\MealSchedule;
use App\Models\Member;
use InvalidArgumentException;
use RuntimeException;

class MealDecisionService
{
    public function resolveDecision(Member $member, MealSchedule $schedule): array
    {
        return $schedule->resolveForMember($member);
    }

    public function canMemberRespond(Member $member, MealSchedule $schedule): bool
    {
        if (! $schedule->is_active || $schedule->isDecisionClosed()) {
            return false;
        }

        return ! $schedule->mealDecisions()->where('member_id', $member->id)->exists();
    }

    public function submitDecision(Member $member, MealSchedule $schedule, string $decision): MealDecision
    {
        if (! $schedule->is_active) {
            throw new RuntimeException('এই মিল শিডিউলটি সক্রিয় নেই।');
        }

        if ($schedule->isDecisionClosed()) {
            throw new RuntimeException('সেট করা টাইম পার হয়ে গেছে, এখন ডেসিশন দেওয়া যাবে না।');
        }

        $normalized = strtolower(trim($decision));
        if (! in_array($normalized, ['yes', 'no'], true)) {
            throw new InvalidArgumentException('ডেসিশন অবশ্যই yes অথবা no হতে হবে।');
        }

        $existing = $schedule->mealDecisions()->where('member_id', $member->id)->first();

        if ($existing) {
            $existing->update([
                'decision' => $normalized,
                'responded_at' => now(),
                'is_auto_default' => false,
            ]);

            return $existing->fresh();
        }

        return MealDecision::create([
            'mess_id' => $schedule->mess_id,
            'member_id' => $member->id,
            'meal_schedule_id' => $schedule->id,
            'decision' => $normalized,
            'responded_at' => now(),
            'is_auto_default' => false,
        ]);
    }

    public function finalizeExpiredDecisions(): int
    {
        $count = 0;

        $schedules = MealSchedule::query()
            ->where('is_active', true)
            ->whereNotNull('decision_deadline')
            ->get();

        foreach ($schedules as $schedule) {
            if (! $schedule->isDecisionClosed()) {
                continue;
            }

            $members = Member::query()
                ->where('mess_id', $schedule->mess_id)
                ->where('status', 'active')
                ->get();

            foreach ($members as $member) {
                $exists = $schedule->mealDecisions()->where('member_id', $member->id)->exists();

                if ($exists) {
                    continue;
                }

                $schedule->mealDecisions()->create([
                    'mess_id' => $schedule->mess_id,
                    'member_id' => $member->id,
                    'decision' => $schedule->defaultDecision(),
                    'responded_at' => now(),
                    'is_auto_default' => true,
                ]);

                $count++;
            }
        }

        return $count;
    }
}
