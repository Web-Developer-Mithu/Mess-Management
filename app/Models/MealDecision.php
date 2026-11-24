<?php

namespace App\Models;

use App\Models\Traits\BelongsToMess;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MealDecision extends Model
{
    use HasFactory, BelongsToMess;

    protected $fillable = [
        'mess_id',
        'member_id',
        'meal_schedule_id',
        'decision',
        'responded_at',
        'is_auto_default',
    ];

    protected $casts = [
        'responded_at' => 'datetime',
        'is_auto_default' => 'boolean',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function mealSchedule()
    {
        return $this->belongsTo(MealSchedule::class);
    }
}
