<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class BkashAgentParty extends Model
{
    use HasFactory;

    protected $fillable = [
        'agent_id',
        'name',
        'phone',
        'notes',
    ];

    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function ledgerEntries(): HasMany
    {
        return $this->hasMany(BkashAgentLedgerEntry::class, 'party_id');
    }

    public function hasNonNegativeLedgerBalances(): bool
    {
        $balances = ['receivable' => 0, 'payable' => 0];
        $opening = $this->agent->bkashOpening()->with('partyBalances')->first();
        $entries = $this->ledgerEntries();

        if ($opening) {
            $openingBalance = $opening->partyBalances->firstWhere('party_id', $this->id);
            $balances = [
                'receivable' => BkashDailyReport::toMinorUnits($openingBalance?->receivable ?? 0),
                'payable' => BkashDailyReport::toMinorUnits($openingBalance?->payable ?? 0),
            ];
            $entries->whereNotNull('voucher_id')
                ->whereDate('entry_date', '>=', $opening->opening_date->toDateString());
        }

        foreach ($entries->orderBy('entry_date')->orderBy('id')->get() as $entry) {
            $balanceType = str_starts_with($entry->transaction_type, 'receivable_')
                ? 'receivable'
                : 'payable';
            $balances[$balanceType] += $entry->outstandingEffectInMinorUnits();

            if ($balances[$balanceType] < 0) {
                return false;
            }
        }

        return true;
    }

    public static function balancesForAgentAsOf(int $agentId, string $date): Collection
    {
        $parties = static::where('agent_id', $agentId)
            ->with(['ledgerEntries' => fn ($query) => $query
                ->where('entry_date', '<=', $date)
                ->orderBy('entry_date')
                ->orderBy('id')])
            ->orderBy('name')
            ->get();

        return $parties->map(function (self $party) {
            $balances = ['receivable' => 0, 'payable' => 0];

            foreach ($party->ledgerEntries as $entry) {
                $balanceType = str_starts_with($entry->transaction_type, 'receivable_')
                    ? 'receivable'
                    : 'payable';
                $balances[$balanceType] += $entry->outstandingEffectInMinorUnits();
            }

            return (object) [
                'party' => $party,
                'receivable' => $balances['receivable'],
                'payable' => $balances['payable'],
            ];
        });
    }
}
