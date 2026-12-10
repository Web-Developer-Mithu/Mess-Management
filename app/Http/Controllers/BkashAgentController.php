<?php

namespace App\Http\Controllers;

use App\Models\BkashAgentAccount;
use App\Models\BkashDailyReport;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BkashAgentController extends Controller
{
    public function agentAccess(): View
    {
        $agents = User::where('role', User::ROLE_BKASH_AGENT)
            ->with(['bkashReports' => function ($query) {
                $query->latest('report_date')->latest('id')->limit(1)->with(['accounts', 'dues']);
            }])
            ->latest()
            ->get();

        $latestProfits = [];
        foreach ($agents as $agent) {
            $latest = $agent->bkashReports->first();
            if ($latest) {
                $latestProfits[$agent->id] = $latest->dailyProfit($this->previousReportFor($latest));
            }
        }

        return view('superadmin.bkash-agents', compact('agents', 'latestProfits'));
    }

    public function storeAgent(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => User::ROLE_BKASH_AGENT,
        ]);

        return back()->with('success', 'বিকাশ এজেন্ট অ্যাকাউন্ট তৈরি হয়েছে।');
    }

    public function updateAgent(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->isBkashAgent(), 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,'.$user->id],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];
        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }
        $user->update($data);

        return back()->with('success', 'বিকাশ এজেন্টের তথ্য আপডেট হয়েছে।');
    }

    public function impersonateAgent(User $user): RedirectResponse
    {
        abort_unless($user->isBkashAgent(), 404);

        session(['impersonate_by' => auth()->id()]);
        Auth::login($user);

        return redirect()->route('bkash-agent.dashboard')->with('success', "Logged in as {$user->name}.");
    }

    public function dashboard(Request $request): View
    {
        $user = auth()->user();
        $selectedDate = $request->validate([
            'date' => ['sometimes', 'date'],
        ])['date'] ?? now()->toDateString();

        $report = BkashDailyReport::where('agent_id', $user->id)
            ->where('report_date', $selectedDate)
            ->with(['accounts', 'dues'])
            ->first();

        $agentAccounts = $user->bkashAccounts()->orderBy('account_name')->get();
        $summaryReport = BkashDailyReport::where('agent_id', $user->id)
            ->with(['accounts', 'dues'])
            ->latest('report_date')
            ->latest('id')
            ->first();
        $totalCapitalAddedInMinorUnits = BkashDailyReport::where('agent_id', $user->id)
            ->sum('capital_deposit');
        $totalCapitalWithdrawnInMinorUnits = BkashDailyReport::where('agent_id', $user->id)
            ->sum('capital_withdrawal');
        $netCapitalInMinorUnits = BkashDailyReport::toMinorUnits($totalCapitalAddedInMinorUnits)
            - BkashDailyReport::toMinorUnits($totalCapitalWithdrawnInMinorUnits);
        $totalCurrentBalanceInMinorUnits = $summaryReport
            ? $summaryReport->netAssetsInMinorUnits()
            : 0;
        $totalProfitLoss = ($totalCurrentBalanceInMinorUnits - $netCapitalInMinorUnits) / 100;
        $previousReport = $report
            ? $this->previousReportFor($report)
            : $this->previousReportBeforeDate($user->id, $selectedDate);
        $reportDues = $report ? $report->dues : ($previousReport?->dues ?? collect());
        $reportProfit = $report ? $report->dailyProfit($previousReport) : null;
        $reportPreviousClosing = $previousReport ? $previousReport->netAssetsInMinorUnits() / 100 : 0;

        $reports = BkashDailyReport::where('agent_id', $user->id)
            ->with(['accounts', 'dues'])
            ->latest('report_date')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $reportProfits = [];
        foreach ($reports as $item) {
            $reportProfits[$item->id] = $item->dailyProfit($this->previousReportFor($item));
        }

        return view('bkash-agent.dashboard', compact(
            'agentAccounts',
            'report',
            'reportDues',
            'previousReport',
            'reportPreviousClosing',
            'reportProfit',
            'reportProfits',
            'reports',
            'selectedDate',
            'summaryReport',
            'netCapitalInMinorUnits',
            'totalCurrentBalanceInMinorUnits',
            'totalProfitLoss'
        ));
    }

    public function storeAccount(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'account_name' => ['required', 'string', 'max:255'],
            'account_number' => [
                'required',
                'string',
                'max:32',
                Rule::unique('bkash_agent_accounts', 'account_number')
                    ->where(fn ($query) => $query->where('agent_id', auth()->id())),
            ],
            'account_type' => ['required', Rule::in(['agent', 'personal'])],
        ]);

        auth()->user()->bkashAccounts()->create($validated);

        return back()->with('success', 'একাউন্ট তৈরি হয়েছে। এখন দৈনিক রিপোর্টে এর ক্লোজিং ব্যালেন্স দিতে পারবেন।');
    }

    public function updateAccount(Request $request, BkashAgentAccount $account): RedirectResponse
    {
        $this->ensureCurrentAgentOwnsAccount($account);

        $validated = $request->validate([
            'account_name' => ['required', 'string', 'max:255'],
            'account_number' => [
                'required',
                'string',
                'max:32',
                Rule::unique('bkash_agent_accounts', 'account_number')
                    ->where(fn ($query) => $query->where('agent_id', auth()->id()))
                    ->ignore($account->id),
            ],
            'account_type' => ['required', Rule::in(['agent', 'personal'])],
        ]);

        $account->update($validated);

        return back()->with('success', 'একাউন্টের তথ্য আপডেট হয়েছে।');
    }

    public function destroyAccount(BkashAgentAccount $account): RedirectResponse
    {
        $this->ensureCurrentAgentOwnsAccount($account);
        $account->delete();

        return back()->with('success', 'একাউন্টটি তালিকা থেকে সরানো হয়েছে। আগের রিপোর্টের তথ্য অক্ষত আছে।');
    }

    public function storeReport(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'report_date' => ['required', 'date'],
            'hand_cash' => ['required', 'numeric', 'decimal:0,2', 'min:0'],
            'hand_cash_capital_added' => ['required', 'numeric', 'decimal:0,2', 'min:0'],
            'hand_cash_capital_withdrawn' => ['required', 'numeric', 'decimal:0,2', 'min:0'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'account_balances' => ['nullable', 'array'],
            'account_balances.*' => ['required', 'numeric', 'decimal:0,2', 'min:0'],
            'account_capital_added' => ['nullable', 'array'],
            'account_capital_added.*' => ['required', 'numeric', 'decimal:0,2', 'min:0'],
            'account_capital_withdrawn' => ['nullable', 'array'],
            'account_capital_withdrawn.*' => ['required', 'numeric', 'decimal:0,2', 'min:0'],
            'dues' => ['nullable', 'array', 'max:100'],
            'dues.*.party_name' => ['nullable', 'string', 'max:255'],
            'dues.*.direction' => ['nullable', Rule::in(['receivable', 'payable'])],
            'dues.*.amount' => ['nullable', 'numeric', 'decimal:0,2', 'min:0'],
            'dues.*.notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $accounts = auth()->user()->bkashAccounts()->orderBy('id')->get();
        $balances = $validated['account_balances'] ?? [];
        $accountCapitalAdded = $validated['account_capital_added'] ?? [];
        $accountCapitalWithdrawn = $validated['account_capital_withdrawn'] ?? [];
        $ownedIds = $accounts->modelKeys();
        $accountInputs = [$balances, $accountCapitalAdded, $accountCapitalWithdrawn];

        foreach ($accountInputs as $input) {
            if (array_diff(array_map('intval', array_keys($input)), $ownedIds)) {
                throw ValidationException::withMessages([
                    'account_balances' => 'অন্য এজেন্টের একাউন্টে হিসাব দেওয়া যাবে না।',
                ]);
            }
        }

        foreach ($accounts as $account) {
            if (! array_key_exists($account->id, $balances)
                || ! array_key_exists($account->id, $accountCapitalAdded)
                || ! array_key_exists($account->id, $accountCapitalWithdrawn)) {
                throw ValidationException::withMessages([
                    'account_balances' => 'প্রতিটি একাউন্টের ব্যালেন্স, মূলধন যোগ ও উত্তোলনের হিসাব দিতে হবে।',
                ]);
            }
        }

        $dues = [];
        foreach ($validated['dues'] ?? [] as $due) {
            $partyName = trim($due['party_name'] ?? '');
            $direction = $due['direction'] ?? null;
            $amount = $due['amount'] ?? null;
            $notes = trim($due['notes'] ?? '');

            if ($partyName === '' && $direction === null && ($amount === null || BkashDailyReport::toMinorUnits($amount) === 0) && $notes === '') {
                continue;
            }

            if ($partyName === '' || $direction === null || $amount === null) {
                throw ValidationException::withMessages([
                    'dues' => 'প্রতিটি বাকি এন্ট্রিতে পক্ষের নাম, পাওনা/দেনা এবং পরিমাণ পূরণ করুন।',
                ]);
            }

            $dues[] = [
                'party_name' => $partyName,
                'direction' => $direction,
                'amount' => $amount,
                'notes' => $notes ?: null,
            ];
        }

        $capitalAddedInMinorUnits = BkashDailyReport::toMinorUnits($validated['hand_cash_capital_added']);
        $capitalWithdrawnInMinorUnits = BkashDailyReport::toMinorUnits($validated['hand_cash_capital_withdrawn']);
        foreach ($accounts as $account) {
            $capitalAddedInMinorUnits += BkashDailyReport::toMinorUnits($accountCapitalAdded[$account->id]);
            $capitalWithdrawnInMinorUnits += BkashDailyReport::toMinorUnits($accountCapitalWithdrawn[$account->id]);
        }

        DB::transaction(function () use ($validated, $accounts, $balances, $accountCapitalAdded, $accountCapitalWithdrawn, $capitalAddedInMinorUnits, $capitalWithdrawnInMinorUnits, $dues) {
            $report = BkashDailyReport::updateOrCreate(
                [
                    'agent_id' => auth()->id(),
                    'report_date' => $validated['report_date'],
                ],
                [
                    'capital_deposit' => number_format($capitalAddedInMinorUnits / 100, 2, '.', ''),
                    'capital_withdrawal' => number_format($capitalWithdrawnInMinorUnits / 100, 2, '.', ''),
                    'hand_cash' => $validated['hand_cash'],
                    'hand_cash_capital_added' => $validated['hand_cash_capital_added'],
                    'hand_cash_capital_withdrawn' => $validated['hand_cash_capital_withdrawn'],
                    'notes' => $validated['notes'] ?? null,
                ]
            );

            $report->accounts()->delete();
            $report->dues()->delete();

            foreach ($accounts as $account) {
                $report->accounts()->create([
                    'agent_account_id' => $account->id,
                    'account_name' => $account->account_name,
                    'account_number' => $account->account_number,
                    'account_type' => $account->account_type,
                    'amount' => $balances[$account->id],
                    'capital_added' => $accountCapitalAdded[$account->id],
                    'capital_withdrawn' => $accountCapitalWithdrawn[$account->id],
                ]);
            }

            $report->dues()->createMany($dues);
        });

        return redirect()->route('bkash-agent.dashboard', ['date' => $validated['report_date']])
            ->with('success', 'দৈনিক বিকাশ এজেন্ট হিসাব সেভ হয়েছে।');
    }

    private function previousReportFor(BkashDailyReport $report): ?BkashDailyReport
    {
        return BkashDailyReport::where('agent_id', $report->agent_id)
            ->where('report_date', '<', $report->report_date->toDateString())
            ->with(['accounts', 'dues'])
            ->latest('report_date')
            ->first();
    }

    private function previousReportBeforeDate(int $agentId, string $date): ?BkashDailyReport
    {
        return BkashDailyReport::where('agent_id', $agentId)
            ->where('report_date', '<', $date)
            ->with(['accounts', 'dues'])
            ->latest('report_date')
            ->first();
    }

    private function ensureCurrentAgentOwnsAccount(BkashAgentAccount $account): void
    {
        abort_unless((int) $account->agent_id === (int) auth()->id(), 404);
    }

    public function leaveImpersonation(): RedirectResponse
    {
        if (session()->has('impersonate_by')) {
            $superAdminId = session()->pull('impersonate_by');
            Auth::loginUsingId($superAdminId);

            return redirect()->route('superadmin.bkash-agents.index')->with('success', 'Returned to Super Admin.');
        }

        return redirect()->route('bkash-agent.dashboard');
    }

    public function updateOwnPassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        auth()->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Password changed successfully.');
    }
}
