<?php

namespace Tests\Feature;

use App\Models\DailyMealEntry;
use App\Models\Meal;
use App\Models\MealSchedule;
use App\Models\Member;
use App\Models\Mess;
use App\Models\User;
use App\Services\MealSyncService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class MealScheduleAndCutoffTest extends TestCase
{
    use DatabaseTransactions;

    private Mess $mess;
    private User $admin;
    private Member $member;

    protected function setUp(): void
    {
        parent::setUp();

        $this->mess = Mess::create([
            'name' => 'Green Mess',
            'status' => 'active',
            'default_meal_status' => 'on',
        ]);

        $this->admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@mess.com',
            'password' => bcrypt('password'),
            'role' => 'mess_admin',
            'mess_id' => $this->mess->id,
        ]);

        $this->member = Member::create([
            'mess_id' => $this->mess->id,
            'name' => 'Rahim Uddin',
            'status' => 'active',
        ]);
    }

    public function test_can_view_meal_schedules_and_seed_defaults(): void
    {
        $response = $this->actingAs($this->admin)->get(route('meals.schedules.index'));

        $response->assertStatus(200);
        $response->assertSee('সকালের নাস্তা');
        $response->assertSee('দুপুরের খাবার');
        $response->assertSee('রাতের খাবার');
        $this->assertEquals(3, $this->mess->mealSchedules()->count());
    }

    public function test_can_update_mess_default_meal_policy(): void
    {
        $response = $this->actingAs($this->admin)->post(route('meals.schedules.policy'), [
            'default_meal_status' => 'off',
        ]);

        $response->assertRedirect(route('meals.schedules.index'));
        $this->assertEquals('off', $this->mess->fresh()->default_meal_status);
    }

    public function test_default_on_policy_initializes_daily_entries_and_syncs_meals(): void
    {
        $service = app(MealSyncService::class);
        $today = Carbon::today()->format('Y-m-d');

        $data = $service->getDailyBoardData($this->mess, $today);

        $this->assertNotEmpty($data['matrix']);
        $this->assertDatabaseHas('daily_meal_entries', [
            'mess_id' => $this->mess->id,
            'member_id' => $this->member->id,
            'status' => 'on',
        ]);

        $masterMeal = Meal::where('mess_id', $this->mess->id)
            ->where('member_id', $this->member->id)
            ->whereDate('date', $today)
            ->first();

        $this->assertNotNull($masterMeal);
        // Default 0.5 + 1.0 + 1.0 = 2.5 meals
        $this->assertEquals(2.5, (float)$masterMeal->meal_count);
    }

    public function test_default_off_policy_initializes_zero_meals(): void
    {
        $this->mess->update(['default_meal_status' => 'off']);
        $service = app(MealSyncService::class);
        $today = Carbon::today()->format('Y-m-d');

        $data = $service->getDailyBoardData($this->mess, $today);

        $this->assertNotEmpty($data['matrix']);
        $this->assertDatabaseHas('daily_meal_entries', [
            'mess_id' => $this->mess->id,
            'member_id' => $this->member->id,
            'status' => 'off',
        ]);

        $masterMeal = Meal::where('mess_id', $this->mess->id)
            ->where('member_id', $this->member->id)
            ->whereDate('date', $today)
            ->first();

        $this->assertNotNull($masterMeal);
        $this->assertEquals(0, (float)$masterMeal->meal_count);
    }

    public function test_can_toggle_slot_and_sync_master_meal(): void
    {
        $service = app(MealSyncService::class);
        $service->seedDefaultSchedulesIfEmpty($this->mess);
        $schedule = $this->mess->mealSchedules()->where('meal_type', 'lunch')->first();

        $today = Carbon::today()->format('Y-m-d');

        // Toggle slot via endpoint
        $response = $this->actingAs($this->admin)->post(route('meals.daily.toggle'), [
            'member_id' => $this->member->id,
            'schedule_id' => $schedule->id,
            'date' => $today,
            'status' => 'off',
            'admin_override' => '1',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('daily_meal_entries', [
            'member_id' => $this->member->id,
            'meal_schedule_id' => $schedule->id,
            'status' => 'off',
        ]);
    }

    public function test_cutoff_time_locking_prevents_regular_change_after_deadline(): void
    {
        $schedule = MealSchedule::create([
            'mess_id' => $this->mess->id,
            'name' => 'Expired Slot',
            'meal_type' => 'breakfast',
            'cutoff_time' => '06:00:00',
            'cutoff_day' => 'same_day',
            'default_meal_count' => 1.0,
            'is_active' => true,
        ]);

        $targetDate = Carbon::today()->format('Y-m-d');

        // Fast-forward time to afternoon 2 PM
        Carbon::setTestNow(Carbon::parse($targetDate . ' 14:00:00'));

        $this->assertTrue($schedule->isCutoffPassed($targetDate));

        // Create non-override request (admin_override not checked)
        $response = $this->actingAs($this->admin)->postJson(route('meals.daily.toggle'), [
            'member_id' => $this->member->id,
            'schedule_id' => $schedule->id,
            'date' => $targetDate,
            'status' => 'off',
            'admin_override' => '0',
        ]);

        $response->assertStatus(422);
        $response->assertJsonFragment(['success' => false]);

        Carbon::setTestNow(); // Reset time mock
    }
}
