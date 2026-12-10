<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class BkashAgentAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'agent_id',
        'account_name',
        'account_number',
        'account_type',
        'is_hand_cash',
    ];

    protected $casts = [
        'is_hand_cash' => 'boolean',
    ];

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function dailyBalances()
    {
        return $this->hasMany(BkashDailyReportAccount::class, 'agent_account_id');
    }

    public function openingBalance(): HasOne
    {
        return $this->hasOne(BkashAgentOpeningBalance::class, 'account_id');
    }

    public function vouchers(): HasMany
    {
        return $this->hasMany(BkashAgentVoucher::class, 'head_id');
    }

    public function isLiability(): bool
    {
        return $this->account_type === 'liability';
    }

    public function isHandCash(): bool
    {
        return $this->is_hand_cash;
    }
}
