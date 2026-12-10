<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BkashAgentOpening extends Model
{
    use HasFactory;

    protected $fillable = [
        'agent_id',
        'opening_date',
        'opening_receivable',
        'opening_payable',
        'is_unlocked',
    ];

    protected $casts = [
        'opening_date' => 'date',
        'opening_receivable' => 'decimal:2',
        'opening_payable' => 'decimal:2',
        'is_unlocked' => 'boolean',
    ];

    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function balances(): HasMany
    {
        return $this->hasMany(BkashAgentOpeningBalance::class, 'opening_id');
    }

    public function partyBalances(): HasMany
    {
        return $this->hasMany(BkashAgentOpeningPartyBalance::class, 'opening_id');
    }
}
