<?php

namespace App\Http\Controllers;

use App\Models\MealSchedule;
use App\Models\Mess;
use App\Services\MealSyncService;
use Illuminate\Http\Request;

class MealScheduleController extends Controller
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

    public function index(MealSyncService $mealSyncService)
    {
        $mess = $this->resolveMess();
        if (! $mess) {
            return redirect()->route('dashboard')->with('error', 'কোনো মেস পাওয়া যায়নি।');
        }

        $mealSyncService->seedDefaultSchedulesIfEmpty($mess);

        $schedules = $mess->mealSchedules()->orderBy('sort_order')->orderBy('id')->get();

        return view('meals.schedules', compact('mess', 'schedules'));
    }

    public function store(Request $request)
    {
        $mess = $this->resolveMess();
        if (! $mess) {
            return back()->with('error', 'মেস পাওয়া যায়নি।');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'meal_type' => ['required', 'string', 'max:50'],
            'meal_time' => ['nullable', 'string'],
            'cutoff_time' => ['required', 'string'],
            'cutoff_day' => ['required', 'in:same_day,previous_day'],
            'default_meal_count' => ['required', 'numeric', 'min:0', 'max:10'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['mess_id'] = $mess->id;
        $validated['is_active'] = $request->has('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? ($mess->mealSchedules()->count() + 1);

        MealSchedule::create($validated);

        return redirect()->route('meals.schedules.index')->with('success', 'নতুন মিল শিডিউল সফলভাবে যোগ করা হয়েছে।');
    }

    public function update(Request $request, MealSchedule $mealSchedule)
    {
        $mess = $this->resolveMess();
        if ($mealSchedule->mess_id !== $mess?->id) {
            return back()->with('error', 'অননুমোদিত এক্সেস।');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'meal_type' => ['required', 'string', 'max:50'],
            'meal_time' => ['nullable', 'string'],
            'cutoff_time' => ['required', 'string'],
            'cutoff_day' => ['required', 'in:same_day,previous_day'],
            'default_meal_count' => ['required', 'numeric', 'min:0', 'max:10'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['is_active'] = $request->has('is_active');

        $mealSchedule->update($validated);

        return redirect()->route('meals.schedules.index')->with('success', 'মিল শিডিউল সফলভাবে আপডেট করা হয়েছে।');
    }

    public function destroy(MealSchedule $mealSchedule)
    {
        $mess = $this->resolveMess();
        if ($mealSchedule->mess_id !== $mess?->id) {
            return back()->with('error', 'অননুমোদিত এক্সেস।');
        }

        $mealSchedule->delete();

        return redirect()->route('meals.schedules.index')->with('success', 'মিল শিডিউল মুছে ফেলা হয়েছে।');
    }

    public function updatePolicy(Request $request)
    {
        $mess = $this->resolveMess();
        if (! $mess) {
            return back()->with('error', 'মেস পাওয়া যায়নি।');
        }

        $validated = $request->validate([
            'default_meal_status' => ['required', 'in:on,off'],
        ]);

        $mess->update($validated);

        $statusText = $validated['default_meal_status'] === 'on' ? 'Default ON (অটো মিল চালু)' : 'Default OFF (অটো মিল বন্ধ)';

        return redirect()->route('meals.schedules.index')->with('success', "মেসের মিল পলিসি পরিবর্তন করে '{$statusText}' করা হয়েছে।");
    }
}
