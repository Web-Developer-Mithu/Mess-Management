<?php

namespace App\Models;

use App\Models\Traits\BelongsToMess;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyMealEntry extends Model
{
    use HasFactory, BelongsToMess;

    protected $fillable = [
        'mess_id',
        'member_id',
        'meal_schedule_id',
        'date',
        'status',
        'meal_count',
        'guest_meal_count',
        'note',
        'is_locked',
    ];

    protected $casts = [
        'date' => 'date',
        'meal_count' => 'decimal:2',
        'guest_meal_count' => 'decimal:2',
        'is_locked' => 'boolean',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function mealSchedule()
    {
        return $this->belongsTo(MealSchedule::class);
    }

    public function mess()
    {
        return $this->belongsTo(Mess::class);
    }
}
