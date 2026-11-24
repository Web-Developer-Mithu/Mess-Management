<?php

namespace App\Models;

use App\Models\Traits\BelongsToMess;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BazarList extends Model
{
    use HasFactory, BelongsToMess;

    protected $fillable = [
        'mess_id',
        'item_name',
        'quantity',
        'estimated_cost',
        'actual_cost',
        'notes',
        'status',
        'assigned_member_id',
        'date',
        'expense_id',
    ];

    protected $casts = [
        'date' => 'date',
        'estimated_cost' => 'decimal:2',
        'actual_cost' => 'decimal:2',
    ];

    public function assignedMember()
    {
        return $this->belongsTo(Member::class, 'assigned_member_id');
    }

    public function expense()
    {
        return $this->belongsTo(Expense::class);
    }
}
