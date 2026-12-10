<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BkashDailyReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'agent_id',
        'report_date',
        'capital_deposit',
        'hand_cash',
        'notes',
    ];

    protected $casts = [
        'report_date' => 'date',
        'capital_deposit' => 'decimal:2',
        'hand_cash' => 'decimal:2',
    ];

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function accounts()
    {
        return $this->hasMany(BkashDailyReportAccount::class, 'daily_report_id');
    }

    public function totalAccountBalance(): float
    {
        return (float) $this->accounts->sum('amount');
    }
}
