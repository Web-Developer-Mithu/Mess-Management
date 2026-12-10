<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class BkashAgentVoucher extends Model
{
    use HasFactory;

    public const TYPE_INCREASE = 'increase';

    public const TYPE_DECREASE = 'decrease';

    public const TYPE_CAPITAL_ADDITION = 'capital_addition';

    public const TYPE_CAPITAL_WITHDRAWAL = 'capital_withdrawal';

    public const TYPE_TRANSFER = 'transfer';

    public const TYPE_RECEIVABLE_INCREASE = 'receivable_increase';

    public const TYPE_RECEIVABLE_DECREASE = 'receivable_decrease';

    public const TYPE_PAYABLE_INCREASE = 'payable_increase';

    public const TYPE_PAYABLE_DECREASE = 'payable_decrease';

    public const TYPES = [
        self::TYPE_INCREASE,
        self::TYPE_DECREASE,
        self::TYPE_CAPITAL_ADDITION,
        self::TYPE_CAPITAL_WITHDRAWAL,
        self::TYPE_TRANSFER,
        self::TYPE_RECEIVABLE_INCREASE,
        self::TYPE_RECEIVABLE_DECREASE,
        self::TYPE_PAYABLE_INCREASE,
        self::TYPE_PAYABLE_DECREASE,
    ];

    protected $fillable = [
        'agent_id',
        'entry_date',
        'transaction_type',
        'head_id',
        'counter_head_id',
        'party_id',
        'amount',
        'description',
    ];

    protected $casts = [
        'entry_date' => 'date',
        'amount' => 'decimal:2',
    ];

    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function head(): BelongsTo
    {
        return $this->belongsTo(BkashAgentAccount::class, 'head_id');
    }

    public function counterHead(): BelongsTo
    {
        return $this->belongsTo(BkashAgentAccount::class, 'counter_head_id');
    }

    public function party(): BelongsTo
    {
        return $this->belongsTo(BkashAgentParty::class, 'party_id');
    }

    public function ledgerEntry(): HasOne
    {
        return $this->hasOne(BkashAgentLedgerEntry::class, 'voucher_id');
    }

    public function headEffectsInMinorUnits(): array
    {
        $amount = BkashDailyReport::toMinorUnits($this->amount);

        return match ($this->transaction_type) {
            self::TYPE_INCREASE,
            self::TYPE_CAPITAL_ADDITION => [$this->head_id => $amount],
            self::TYPE_DECREASE,
            self::TYPE_CAPITAL_WITHDRAWAL => [$this->head_id => -$amount],
            self::TYPE_TRANSFER => [
                $this->head_id => -$amount,
                $this->counter_head_id => $amount,
            ],
            self::TYPE_RECEIVABLE_INCREASE,
            self::TYPE_PAYABLE_DECREASE => $this->head_id ? [$this->head_id => -$amount] : [],
            self::TYPE_RECEIVABLE_DECREASE,
            self::TYPE_PAYABLE_INCREASE => $this->head_id ? [$this->head_id => $amount] : [],
        };
    }

    public function capitalEffectInMinorUnits(): int
    {
        $amount = BkashDailyReport::toMinorUnits($this->amount);

        return match ($this->transaction_type) {
            self::TYPE_CAPITAL_ADDITION => $amount,
            self::TYPE_CAPITAL_WITHDRAWAL => -$amount,
            default => 0,
        };
    }
}
