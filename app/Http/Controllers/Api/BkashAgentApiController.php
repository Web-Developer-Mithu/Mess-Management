<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BkashAgentVoucher;
use App\Models\User;
use App\Services\BkashAgentLedgerCalculator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class BkashAgentApiController extends Controller
{
    public function summary(Request $request, BkashAgentLedgerCalculator $ledgerCalculator): JsonResponse
    {
        $validated = $request->validate([
            'date' => ['sometimes', 'date_format:Y-m-d', 'before_or_equal:today'],
        ]);
        $agent = $this->agentWithReadAccess($request);
        $date = $validated['date'] ?? now()->toDateString();
        $summary = $ledgerCalculator->summary($agent, $date);

        return response()->json([
            'data' => [
                'date' => $date,
                'opening_date' => $summary['opening']?->opening_date?->toDateString(),
                'currency' => 'BDT',
                'opening_capital' => $this->money($summary['openingCapital']),
                'total_assets' => $this->money($summary['totalAssets']),
                'total_liabilities' => $this->money($summary['totalLiabilities']),
                'receivable' => $this->money($summary['receivable']),
                'payable' => $this->money($summary['payable']),
                'net_capital' => $this->money($summary['netAssets']),
                'capital_flow' => $this->money($summary['capitalFlow']),
                'profit_to_date' => $this->money($summary['profitToDate']),
                'daily_profit' => $this->money($summary['dailyProfit']),
            ],
        ]);
    }

    public function accounts(Request $request, BkashAgentLedgerCalculator $ledgerCalculator): JsonResponse
    {
        $validated = $request->validate([
            'date' => ['sometimes', 'date_format:Y-m-d', 'before_or_equal:today'],
        ]);
        $agent = $this->agentWithReadAccess($request);
        $date = $validated['date'] ?? now()->toDateString();
        $balances = $ledgerCalculator->headBalancesAsOf($agent->id, $date);

        return response()->json([
            'data' => $balances->map(fn ($balance) => [
                'id' => $balance->account->id,
                'name' => $balance->account->account_name,
                'number' => $balance->account->account_number,
                'type' => $balance->account->account_type,
                'is_hand_cash' => $balance->account->isHandCash(),
                'balance' => $this->money($balance->amount),
            ])->values(),
            'meta' => ['date' => $date, 'currency' => 'BDT'],
        ]);
    }

    public function parties(Request $request, BkashAgentLedgerCalculator $ledgerCalculator): JsonResponse
    {
        $validated = $request->validate([
            'date' => ['sometimes', 'date_format:Y-m-d', 'before_or_equal:today'],
        ]);
        $agent = $this->agentWithReadAccess($request);
        $date = $validated['date'] ?? now()->toDateString();
        $balances = $ledgerCalculator->partyBalancesAsOf($agent->id, $date);

        return response()->json([
            'data' => $balances->map(fn ($balance) => [
                'id' => $balance->party->id,
                'name' => $balance->party->name,
                'receivable' => $this->money($balance->receivable),
                'payable' => $this->money($balance->payable),
            ])->values(),
            'meta' => ['date' => $date, 'currency' => 'BDT'],
        ]);
    }

    public function vouchers(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'from' => ['sometimes', 'date_format:Y-m-d', 'before_or_equal:today'],
            'to' => ['sometimes', 'date_format:Y-m-d', 'before_or_equal:today'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);
        if (isset($validated['from'], $validated['to']) && $validated['from'] > $validated['to']) {
            throw ValidationException::withMessages([
                'from' => 'শুরুর তারিখ শেষ তারিখের পরে হতে পারবে না।',
            ]);
        }

        $agent = $this->agentWithReadAccess($request);
        $vouchers = $agent->bkashVouchers()
            ->with(['head:id,account_name', 'counterHead:id,account_name', 'party:id,name'])
            ->when(isset($validated['from']), fn ($query) => $query->whereDate('entry_date', '>=', $validated['from']))
            ->when(isset($validated['to']), fn ($query) => $query->whereDate('entry_date', '<=', $validated['to']))
            ->latest('entry_date')
            ->latest('id')
            ->paginate($validated['per_page'] ?? 50);

        $vouchers->through(fn (BkashAgentVoucher $voucher) => [
            'id' => $voucher->id,
            'date' => $voucher->entry_date->toDateString(),
            'type' => $voucher->transaction_type,
            'amount' => $voucher->amount,
            'description' => $voucher->description,
            'account' => $voucher->head ? [
                'id' => $voucher->head->id,
                'name' => $voucher->head->account_name,
            ] : null,
            'counter_account' => $voucher->counterHead ? [
                'id' => $voucher->counterHead->id,
                'name' => $voucher->counterHead->account_name,
            ] : null,
            'party' => $voucher->party ? [
                'id' => $voucher->party->id,
                'name' => $voucher->party->name,
            ] : null,
        ]);

        return response()->json($vouchers);
    }

    private function agentWithReadAccess(Request $request): User
    {
        abort_unless($request->isSecure() || ! app()->environment('production'), 426, 'HTTPS connection required.');

        $agent = $request->user();
        abort_unless($agent instanceof User && $agent->isBkashAgent(), 403);
        abort_unless($agent->currentAccessToken()?->can('bkash:read'), 403);

        return $agent;
    }

    private function money(?int $minorUnits): ?string
    {
        if ($minorUnits === null) {
            return null;
        }

        $sign = $minorUnits < 0 ? '-' : '';
        $absoluteAmount = abs($minorUnits);

        return $sign.intdiv($absoluteAmount, 100).'.'.str_pad((string) ($absoluteAmount % 100), 2, '0', STR_PAD_LEFT);
    }
}
