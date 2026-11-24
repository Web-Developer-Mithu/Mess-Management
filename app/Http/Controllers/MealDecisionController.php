<?php

namespace App\Http\Controllers;

use App\Models\MealSchedule;
use App\Models\Member;
use App\Services\MealDecisionService;
use Illuminate\Http\Request;

class MealDecisionController extends Controller
{
    public function store(Request $request, MealSchedule $mealSchedule, MealDecisionService $mealDecisionService)
    {
        $validated = $request->validate([
            'member_id' => ['required', 'exists:members,id'],
            'decision' => ['required', 'in:yes,no'],
        ]);

        $member = Member::findOrFail($validated['member_id']);

        if ($member->mess_id !== $mealSchedule->mess_id) {
            return response()->json([
                'success' => false,
                'message' => 'এই সদস্য এই মেসের অন্তর্ভুক্ত নয়।',
            ], 422);
        }

        try {
            $decision = $mealDecisionService->submitDecision($member, $mealSchedule, $validated['decision']);

            return response()->json([
                'success' => true,
                'message' => 'মিলের ডিসিশন সফলভাবে সংরক্ষিত হয়েছে।',
                'data' => $decision,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
