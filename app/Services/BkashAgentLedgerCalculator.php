<?php

namespace App\Services;

use App\Models\BkashAgentAccount;
use App\Models\BkashAgentLedgerEntry;
use App\Models\BkashAgentOpening;
use App\Models\BkashAgentParty;
use App\Models\BkashAgentVoucher;
use App\Models\BkashDailyReport;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class BkashAgentLedgerCalculator
{
    public function summary(User $agent, string $date): array
    {
        $opening = $agent->bkashOpening()->with('balances.account')->first();
        $headBalances = $this->headBalancesAsOf($agent->id, $date);
        $partyBalances = $this->partyBalancesAsOf($agent->id, $date);
        $totalAssets = 0;
        $totalLiabilities = 0;

        foreach ($headBalances as $balance) {
            [$assetAmount, $liabilityAmount] = $this->assetAndLiabilityAmounts($balance->account, $balance->amount);
            $totalAssets += $assetAmount;
            $totalLiabilities += $liabilityAmount;
        }

        $receivable = $partyBalances->sum('receivable');
        $payable = $partyBalances->sum('payable');
        $netAssets = $totalAssets - $totalLiabilities + $receivable - $payable;
        $openingCapital = $opening ? $this->openingCapitalInMinorUnits($opening) : null;
        $capitalFlow = $opening ? $this->capitalFlowAsOf($agent->id, $opening->opening_date->toDateString(), $date) : 0;
        $profitToDate = $opening && $date >= $opening->opening_date->toDateString()
            ? $netAssets - $openingCapital - $capitalFlow
            : null;
        $previousProfit = $opening
            ? $this->profitAsOf($agent, Carbon::parse($date)->subDay()->toDateString())
            : null;
        $dailyProfit = $profitToDate === null ? null : $profitToDate - ($previousProfit ?? 0);

        return [
            'opening' => $opening,
            'headBalances' => $headBalances,
            'partyBalances' => $partyBalances,
            'totalAssets' => $totalAssets,
            'totalLiabilities' => $totalLiabilities,
            'receivable' => $receivable,
            'payable' => $payable,
            'netAssets' => $netAssets,
            'openingCapital' => $openingCapital,
            'capitalFlow' => $capitalFlow,
            'profitToDate' => $profitToDate,
            'dailyProfit' => $dailyProfit,
        ];
    }

    public function headBalancesAsOf(int $agentId, string $date): Collection
    {
        $heads = BkashAgentAccount::where('agent_id', $agentId)
            ->orderBy('is_hand_cash', 'desc')
            ->orderBy('account_name')
            ->get();
        $opening = BkashAgentOpening::where('agent_id', $agentId)
            ->with('balances')
            ->first();
        $openingAmounts = $opening
            ? $opening->balances->keyBy('account_id')
            : collect();
        $balances = $heads->mapWithKeys(fn (BkashAgentAccount $head) => [
            $head->id => BkashDailyReport::toMinorUnits($openingAmounts->get($head->id)?->amount ?? 0),
        ]);

        if (! $opening || $date < $opening->opening_date->toDateString()) {
            return $heads->map(fn (BkashAgentAccount $head) => (object) [
                'account' => $head,
                'amount' => 0,
            ]);
        }

        $vouchers = BkashAgentVoucher::where('agent_id', $agentId)
            ->whereDate('entry_date', '>=', $opening->opening_date->toDateString())
            ->whereDate('entry_date', '<=', $date)
            ->orderBy('entry_date')
            ->orderBy('id')
            ->get();

        foreach ($vouchers as $voucher) {
            foreach ($voucher->headEffectsInMinorUnits() as $headId => $effect) {
                if ($balances->has($headId)) {
                    $balances[$headId] += $effect;
                }
            }
        }

        return $heads->map(fn (BkashAgentAccount $head) => (object) [
            'account' => $head,
            'amount' => $balances[$head->id],
        ]);
    }

    public function partyBalancesAsOf(int $agentId, string $date): Collection
    {
        $opening = BkashAgentOpening::where('agent_id', $agentId)
            ->with('partyBalances')
            ->first();

        if (! $opening || $date < $opening->opening_date->toDateString()) {
            return BkashAgentParty::balancesForAgentAsOf($agentId, $date);
        }

        $parties = BkashAgentParty::where('agent_id', $agentId)->orderBy('name')->get();
        $openingBalances = $opening->partyBalances->keyBy('party_id');
        $balances = $parties->mapWithKeys(fn (BkashAgentParty $party) => [
            $party->id => [
                'receivable' => BkashDailyReport::toMinorUnits($openingBalances->get($party->id)?->receivable ?? 0),
                'payable' => BkashDailyReport::toMinorUnits($openingBalances->get($party->id)?->payable ?? 0),
            ],
        ])->all();
        $entries = BkashAgentLedgerEntry::whereNotNull('voucher_id')
            ->whereHas('party', fn ($query) => $query->where('agent_id', $agentId))
            ->whereDate('entry_date', '>=', $opening->opening_date->toDateString())
            ->whereDate('entry_date', '<=', $date)
            ->orderBy('entry_date')
            ->orderBy('id')
            ->get();

        foreach ($entries as $entry) {
            $balanceType = str_starts_with($entry->transaction_type, 'receivable_')
                ? 'receivable'
                : 'payable';
            $balances[$entry->party_id][$balanceType] += $entry->outstandingEffectInMinorUnits();
        }

        return $parties->map(fn (BkashAgentParty $party) => (object) [
            'party' => $party,
            'receivable' => $balances[$party->id]['receivable'],
            'payable' => $balances[$party->id]['payable'],
        ]);
    }

    public function profitAsOf(User $agent, string $date): ?int
    {
        $opening = $agent->bkashOpening()->with('balances.account')->first();
        if (! $opening || $date < $opening->opening_date->toDateString()) {
            return null;
        }

        $summary = $this->summaryWithoutProfit($agent, $date);

        return $summary['netAssets']
            - $this->openingCapitalInMinorUnits($opening)
            - $this->capitalFlowAsOf($agent->id, $opening->opening_date->toDateString(), $date);
    }

    private function summaryWithoutProfit(User $agent, string $date): array
    {
        $headBalances = $this->headBalancesAsOf($agent->id, $date);
        $totalAssets = 0;
        $totalLiabilities = 0;

        foreach ($headBalances as $balance) {
            [$assetAmount, $liabilityAmount] = $this->assetAndLiabilityAmounts($balance->account, $balance->amount);
            $totalAssets += $assetAmount;
            $totalLiabilities += $liabilityAmount;
        }

        $partyBalances = $this->partyBalancesAsOf($agent->id, $date);

        return [
            'netAssets' => $totalAssets - $totalLiabilities
                + $partyBalances->sum('receivable')
                - $partyBalances->sum('payable'),
        ];
    }

    private function openingCapitalInMinorUnits(BkashAgentOpening $opening): int
    {
        $netAssets = $opening->opening_receivable === null
            ? 0
            : BkashDailyReport::toMinorUnits($opening->opening_receivable)
                - BkashDailyReport::toMinorUnits($opening->opening_payable);

        foreach ($opening->balances as $balance) {
            $amount = BkashDailyReport::toMinorUnits($balance->amount);
            $netAssets += $balance->account->account_type === 'liability' ? -$amount : $amount;
        }

        return $netAssets;
    }

    private function assetAndLiabilityAmounts(BkashAgentAccount $account, int $balance): array
    {
        if ($account->isLiability()) {
            return [0, $balance];
        }
        if ($account->isHandCash() && $balance < 0) {
            return [0, -$balance];
        }

        return [$balance, 0];
    }

    private function capitalFlowAsOf(int $agentId, string $openingDate, string $date): int
    {
        return BkashAgentVoucher::where('agent_id', $agentId)
            ->whereDate('entry_date', '>=', $openingDate)
            ->whereDate('entry_date', '<=', $date)
            ->get(['transaction_type', 'amount'])
            ->sum(fn (BkashAgentVoucher $voucher) => $voucher->capitalEffectInMinorUnits());
    }
}
