<?php

namespace App\Http\Controllers;

use App\Models\Meal;
use App\Models\Member;
use Illuminate\Http\Request;

class MealController extends Controller
{
    public function create()
    {
        $members = Member::where('status', 'active')->orderBy('name')->get();

        return view('meals.create', compact('members'));
    }

    public function createBulk()
    {
        $members = Member::where('status', 'active')->orderBy('name')->get();

        return view('meals.bulk-create', compact('members'));
    }

    public function storeBulk(Request $request)
    {
        $validated = $request->validate([
            'date' => ['required', 'date'],
            'meal_counts' => ['required', 'array'],
            'meal_counts.*' => ['required', 'numeric', 'min:0'],
            'guest_meal_counts' => ['nullable', 'array'],
            'guest_meal_counts.*' => ['nullable', 'numeric', 'min:0'],
            'note' => ['nullable', 'string'],
        ]);

        $members = Member::where('status', 'active')
            ->whereIn('id', array_keys($validated['meal_counts']))
            ->get();

        foreach ($members as $member) {
            $guestMeals = $validated['guest_meal_counts'][$member->id] ?? 0;
            Meal::updateOrCreate(
                [
                    'member_id' => $member->id,
                    'date' => $validated['date'],
                ],
                [
                    'meal_count' => $validated['meal_counts'][$member->id],
                    'guest_meal_count' => $guestMeals > 0 ? $guestMeals : 0,
                    'note' => $validated['note'] ?? null,
                ]
            );
        }

        return redirect()->route('dashboard', ['month' => date('Y-m', strtotime($validated['date']))])
            ->with('success', $members->count() . ' জন সদস্যের মিল ও মেহমান মিল সফলভাবে সংরক্ষণ হয়েছে।');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => ['required', 'exists:members,id'],
            'date' => ['required', 'date'],
            'meal_count' => ['required', 'numeric', 'min:0'],
            'guest_meal_count' => ['nullable', 'numeric', 'min:0'],
            'note' => ['nullable', 'string'],
        ]);

        $validated['guest_meal_count'] = $validated['guest_meal_count'] ?? 0;

        Meal::create($validated);

        return redirect()->route('dashboard', ['month' => date('Y-m', strtotime($validated['date']))])
            ->with('success', 'মিলের তথ্য সফলভাবে সংরক্ষণ করা হয়েছে।');
    }
}
