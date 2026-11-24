<?php

namespace App\Models;

use App\Models\Traits\BelongsToMess;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MealSchedule extends Model
{
    use HasFactory, BelongsToMess;

    protected $attributes = [
        'date' => null,
        'cutoff_day' => 'same_day',
        'default_meal_count' => 1.00,
        'is_active' => true,
    ];

    protected $fillable = [
        'mess_id',
        'name',
        'date',
        'meal_type',
        'meal_time',
        'start_time',
        'end_time',
        'cutoff_time',
        'cutoff_day',
        'decision_deadline',
        'default_meal_count',
        'default_status',
        'is_active',
        'sort_order',
        'notes',
    ];

    protected $casts = [
        'date' => 'date',
        'default_meal_count' => 'decimal:2',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function dailyMealEntries()
    {
        return $this->hasMany(DailyMealEntry::class);
    }

    public function mealDecisions()
    {
        return $this->hasMany(MealDecision::class);
    }

    public function getDisplayNameAttribute(): string
    {
        if (! empty($this->name)) {
            return $this->name;
        }

        return match ($this->meal_type) {
            'breakfast' => 'সকালের নাস্তা (Breakfast)',
            'lunch' => 'দুপুরের খাবার (Lunch)',
            'dinner' => 'রাতের খাবার (Dinner)',
            default => ucfirst($this->meal_type ?? 'খাবার শিডিউল'),
        };
    }

    public function getCutoffDateTime(Carbon|string $targetDate): Carbon
    {
        $target = Carbon::parse($targetDate)->startOfDay();

        // If cutoff_time is set (e.g. 10:00:00)
        $cutoffTime = $this->cutoff_time ?: ($this->start_time ?: '10:00:00');
        [$hour, $minute, $second] = array_pad(explode(':', $cutoffTime), 3, '00');

        $cutoffDate = $this->cutoff_day === 'previous_day'
            ? $target->copy()->subDay()
            : $target->copy();

        return $cutoffDate->setTime((int)$hour, (int)$minute, (int)$second);
    }

    public function isCutoffPassed(Carbon|string $targetDate, ?Carbon $currentTime = null): bool
    {
        if (! $this->is_active) {
            return true;
        }

        $currentTime ??= now();
        $cutoffDateTime = $this->getCutoffDateTime($targetDate);

        return $currentTime->greaterThanOrEqualTo($cutoffDateTime);
    }

    public function getTimeRemainingText(Carbon|string $targetDate, ?Carbon $currentTime = null): string
    {
        $currentTime ??= now();
        $cutoffDateTime = $this->getCutoffDateTime($targetDate);

        if ($currentTime->greaterThanOrEqualTo($cutoffDateTime)) {
            return 'লকড (সময় শেষ)';
        }

        $diffInMinutes = (int) $currentTime->diffInMinutes($cutoffDateTime, false);

        if ($diffInMinutes >= 1440) {
            $days = (int) floor($diffInMinutes / 1440);
            $hours = (int) floor(($diffInMinutes % 1440) / 60);
            return "বাকি {$days} দিন {$hours} ঘণ্টা";
        } elseif ($diffInMinutes >= 60) {
            $hours = (int) floor($diffInMinutes / 60);
            $mins = $diffInMinutes % 60;
            return "বাকি {$hours} ঘণ্টা {$mins} মিনিট";
        }

        return "বাকি {$diffInMinutes} মিনিট";
    }
}
