<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BkashAgentAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'agent_id',
        'account_name',
        'account_number',
        'account_type',
    ];

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function dailyBalances()
    {
        return $this->hasMany(BkashDailyReportAccount::class, 'agent_account_id');
    }
}
