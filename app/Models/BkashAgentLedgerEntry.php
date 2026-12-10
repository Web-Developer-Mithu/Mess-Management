<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BkashAgentLedgerEntry extends Model
{
    use HasFactory;

    public const TYPE_RECEIVABLE_INCREASE = 'receivable_increase';

    public const TYPE_RECEIVABLE_DECREASE = 'receivable_decrease';

    public const TYPE_PAYABLE_INCREASE = 'payable_increase';

    public const TYPE_PAYABLE_DECREASE = 'payable_decrease';

    public const TYPES = [
        self::TYPE_RECEIVABLE_INCREASE,
        self::TYPE_RECEIVABLE_DECREASE,
        self::TYPE_PAYABLE_INCREASE,
        self::TYPE_PAYABLE_DECREASE,
    ];

    protected $fillable = [
        'party_id',
        'voucher_id',
        'entry_date',
        'transaction_type',
        'amount',
        'description',
    ];

    protected $casts = [
        'entry_date' => 'date',
        'amount' => 'decimal:2',
    ];

    public function party(): BelongsTo
    {
        return $this->belongsTo(BkashAgentParty::class, 'party_id');
    }

    public function voucher(): BelongsTo
    {
        return $this->belongsTo(BkashAgentVoucher::class, 'voucher_id');
    }

    public function outstandingEffectInMinorUnits(): int
    {
        $amount = BkashDailyReport::toMinorUnits($this->amount);

        return match ($this->transaction_type) {
            self::TYPE_RECEIVABLE_INCREASE,
            self::TYPE_PAYABLE_INCREASE => $amount,
            self::TYPE_RECEIVABLE_DECREASE,
            self::TYPE_PAYABLE_DECREASE => -$amount,
        };
    }

    public function netAssetEffectInMinorUnits(): int
    {
        return match ($this->transaction_type) {
            self::TYPE_RECEIVABLE_INCREASE => BkashDailyReport::toMinorUnits($this->amount),
            self::TYPE_RECEIVABLE_DECREASE => -BkashDailyReport::toMinorUnits($this->amount),
            self::TYPE_PAYABLE_INCREASE => -BkashDailyReport::toMinorUnits($this->amount),
            self::TYPE_PAYABLE_DECREASE => BkashDailyReport::toMinorUnits($this->amount),
        };
    }

    public static function netDuesForAgentAsOf(int $agentId, string $date): int
    {
        return static::whereHas('party', fn ($query) => $query->where('agent_id', $agentId))
            ->where('entry_date', '<=', $date)
            ->get(['transaction_type', 'amount'])
            ->sum(fn (self $entry) => $entry->netAssetEffectInMinorUnits());
    }
}
