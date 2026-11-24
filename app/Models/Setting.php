<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\Traits\BelongsToMess;

class Setting extends Model
{
    use HasFactory, BelongsToMess;

    protected $fillable = ['month', 'meal_rate', 'is_closed', 'closed_at', 'mess_id'];

    protected $casts = [
        'meal_rate' => 'decimal:2',
        'is_closed' => 'boolean',
        'closed_at' => 'datetime',
    ];
}
