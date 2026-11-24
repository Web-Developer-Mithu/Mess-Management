<?php

namespace App\Models;

use App\Models\Traits\BelongsToMess;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notice extends Model
{
    use HasFactory, BelongsToMess;

    protected $fillable = [
        'mess_id',
        'title',
        'content',
        'priority',
        'is_active',
        'date',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'date' => 'date',
    ];
}
