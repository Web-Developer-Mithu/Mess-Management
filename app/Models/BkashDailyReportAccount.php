<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BkashDailyReportAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'daily_report_id',
        'agent_account_id',
        'account_name',
        'account_number',
        'account_type',
        'amount',
        'capital_added',
        'capital_withdrawn',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'capital_added' => 'decimal:2',
        'capital_withdrawn' => 'decimal:2',
    ];

    public function report()
    {
        return $this->belongsTo(BkashDailyReport::class, 'daily_report_id');
    }

    public function agentAccount()
    {
        return $this->belongsTo(BkashAgentAccount::class, 'agent_account_id');
    }
}
