<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mess extends Model
{
    protected $fillable = [
        'name',
        'address',
        'status',
        'inactive_message',
        'impersonation_popup_message',
        'login_popup_message',
        'login_popup_duration',
        'login_popup_animation',
        'logo',
        'balance_alert_threshold',
        'balance_alert_comment',
        'total_balance_warning_threshold',
        'total_balance_warning_message',
        'dining_scene_message',
        'animation_settings',
        'custom_roles',
        'default_meal_status',
        'meal_decision_deadline_minutes',
    ];

    protected $casts = [
        'balance_alert_threshold' => 'decimal:2',
        'total_balance_warning_threshold' => 'decimal:2',
        'login_popup_duration' => 'integer',
        'animation_settings' => 'array',
        'custom_roles' => 'array',
        'meal_decision_deadline_minutes' => 'integer',
    ];

    public function getAvailableRolesAttribute(): array
    {
        $defaultRoles = [
            'সাধারণ মেম্বার',
            'ম্যানেজার',
            'সহকারী ম্যানেজার',
            'মিল ম্যানেজার',
            'বাজার মনিটর',
            'সভাপতি',
        ];

        $custom = is_array($this->custom_roles) ? $this->custom_roles : [];
        $existing = $this->members()->whereNotNull('mess_role')->pluck('mess_role')->unique()->toArray();

        return array_values(array_unique(array_filter(array_merge($defaultRoles, $custom, $existing))));
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function members()
    {
        return $this->hasMany(Member::class);
    }

    public function meals()
    {
        return $this->hasMany(Meal::class);
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function settings()
    {
        return $this->hasMany(Setting::class);
    }

    public function mealSchedules()
    {
        return $this->hasMany(MealSchedule::class)->orderBy('sort_order')->orderBy('id');
    }

    public function dailyMealEntries()
    {
        return $this->hasMany(DailyMealEntry::class);
    }

    public function mealDecisions()
    {
        return $this->hasMany(MealDecision::class);
    }
}
