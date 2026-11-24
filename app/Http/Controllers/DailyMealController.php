<?php

namespace App\Http\Controllers;

use App\Models\MealSchedule;
use App\Models\Member;
use App\Models\Mess;
use App\Services\MealSyncService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DailyMealController extends Controller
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

    public function index(Request $request, MealSyncService $mealSyncService)
    {
        $mess = $this->resolveMess();
        if (! $mess) {
            return redirect()->route('dashboard')->with('error', 'কোনো মেস পাওয়া যায়নি।');
        }

        $date = $request->input('date', Carbon::today()->format('Y-m-d'));
        $data = $mealSyncService->getDailyBoardData($mess, $date);

        $isAdmin = auth()->check() && (auth()->user()->isSuperAdmin() || auth()->user()->role === 'mess_admin');

        return view('meals.daily-board', array_merge($data, [
            'mess' => $mess,
            'isAdmin' => $isAdmin,
        ]));
    }

    public function toggleSlot(Request $request, MealSyncService $mealSyncService)
    {
        $mess = $this->resolveMess();
        if (! $mess) {
            return response()->json(['success' => false, 'message' => 'মেস পাওয়া যায়নি।'], 404);
        }

        $validated = $request->validate([
            'member_id' => ['required', 'exists:members,id'],
            'schedule_id' => ['required', 'exists:meal_schedules,id'],
            'date' => ['required', 'date'],
            'status' => ['nullable', 'in:on,off'],
            'guest_meal_count' => ['nullable', 'numeric', 'min:0'],
            'meal_count' => ['nullable', 'numeric', 'min:0'],
            'note' => ['nullable', 'string', 'max:255'],
            'admin_override' => ['nullable', 'boolean'],
        ]);

        $member = Member::where('mess_id', $mess->id)->findOrFail($validated['member_id']);
        $schedule = MealSchedule::where('mess_id', $mess->id)->findOrFail($validated['schedule_id']);

        $isAdmin = auth()->check() && (auth()->user()->isSuperAdmin() || auth()->user()->role === 'mess_admin');
        $useAdminOverride = $isAdmin && $request->boolean('admin_override');

        try {
            $entry = $mealSyncService->updateSlotEntry(
                $mess,
                $member,
                $schedule,
                $validated['date'],
                $validated['status'] ?? null,
                isset($validated['meal_count']) ? (float)$validated['meal_count'] : null,
                isset($validated['guest_meal_count']) ? (float)$validated['guest_meal_count'] : null,
                $validated['note'] ?? null,
                $useAdminOverride
            );

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'মিলের তথ্য সফলভাবে আপডেট হয়েছে।',
                    'entry' => $entry,
                ]);
            }

            return back()->with('success', 'মিলের তথ্য সফলভাবে আপডেট হয়েছে।');
        } catch (\Throwable $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                ], 422);
            }

            return back()->with('error', $e->getMessage());
        }
    }
}
