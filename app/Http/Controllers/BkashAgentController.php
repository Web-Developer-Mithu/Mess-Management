<?php

namespace App\Http\Controllers;

use App\Models\BkashAgentAccount;
use App\Models\BkashAgentLedgerEntry;
use App\Models\BkashAgentParty;
use App\Models\BkashDailyReport;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BkashAgentController extends Controller
{
    public function agentAccess(): View
    {
        $agents = User::where('role', User::ROLE_BKASH_AGENT)
            ->with(['bkashReports' => function ($query) {
                $query->latest('report_date')->latest('id')->limit(1)->with('accounts');
            }])
            ->latest()
            ->get();

        $latestProfits = [];
        $agentPartyBalances = [];
        foreach ($agents as $agent) {
            $latest = $agent->bkashReports->first();
            if ($latest) {
                $latestProfits[$agent->id] = $latest->dailyProfit($this->previousReportFor($latest));
                $agentPartyBalances[$agent->id] = BkashAgentParty::balancesForAgentAsOf($agent->id, $latest->report_date->toDateString())
                    ->filter(fn ($balance) => $balance->receivable !== 0 || $balance->payable !== 0);
            }
        }

        return view('superadmin.bkash-agents', compact('agents', 'latestProfits', 'agentPartyBalances'));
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
        $agentSettings = $user->bkashSettings()->firstOrCreate([], [
            'organization_name' => $user->name,
        ]);
        $selectedDate = $request->validate([
            'date' => ['sometimes', 'date'],
        ])['date'] ?? now()->toDateString();

        $report = BkashDailyReport::where('agent_id', $user->id)
            ->where('report_date', $selectedDate)
            ->with('accounts')
            ->first();

        $agentAccounts = $user->bkashAccounts()->orderBy('account_name')->get();
        $parties = $user->bkashParties()->withCount('ledgerEntries')->orderBy('name')->get();
        $partyBalances = BkashAgentParty::balancesForAgentAsOf($user->id, $selectedDate);
        $activePartyBalances = $partyBalances->filter(fn ($balance) => $balance->receivable !== 0 || $balance->payable !== 0);
        $ledgerEntries = BkashAgentLedgerEntry::whereHas('party', fn ($query) => $query->where('agent_id', $user->id))
            ->where('entry_date', $selectedDate)
            ->with('party')
            ->latest('id')
            ->get();
        $ledgerTypeLabels = [
            BkashAgentLedgerEntry::TYPE_RECEIVABLE_INCREASE => 'আমার পাওনা বাড়ল',
            BkashAgentLedgerEntry::TYPE_RECEIVABLE_DECREASE => 'পাওনা আদায়',
            BkashAgentLedgerEntry::TYPE_PAYABLE_INCREASE => 'আমার দেনা বাড়ল',
            BkashAgentLedgerEntry::TYPE_PAYABLE_DECREASE => 'দেনা পরিশোধ',
        ];
        $summaryReport = BkashDailyReport::where('agent_id', $user->id)
            ->with('accounts')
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
        $reportProfit = $report ? $report->dailyProfit($previousReport) : null;
        $reportPreviousClosing = $previousReport ? $previousReport->netAssetsInMinorUnits() / 100 : 0;

        $reports = BkashDailyReport::where('agent_id', $user->id)
            ->with('accounts')
            ->latest('report_date')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $reportProfits = [];
        foreach ($reports as $item) {
            $reportProfits[$item->id] = $item->dailyProfit($this->previousReportFor($item));
        }

        return view('bkash-agent.dashboard', compact(
            'agentSettings',
            'agentAccounts',
            'parties',
            'partyBalances',
            'activePartyBalances',
            'ledgerEntries',
            'ledgerTypeLabels',
            'report',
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

    public function settings(): View
    {
        $user = auth()->user();
        $agentSettings = $user->bkashSettings()->firstOrCreate([], [
            'organization_name' => $user->name,
        ]);

        return view('bkash-agent.settings', compact('agentSettings'));
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $user = auth()->user();
        $agentSettings = $user->bkashSettings()->firstOrCreate([], [
            'organization_name' => $user->name,
        ]);
        $validated = $request->validate([
            'organization_name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:32'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_logo' => ['nullable', 'boolean'],
        ]);

        $oldLogo = $agentSettings->logo_path;
        $attributes = [
            'organization_name' => $validated['organization_name'],
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
            'address' => $validated['address'] ?? null,
        ];

        if ($request->boolean('remove_logo')) {
            $attributes['logo_path'] = null;
        } elseif ($request->hasFile('logo')) {
            $attributes['logo_path'] = $request->file('logo')->store('bkash-agent-logos', 'public');
        }

        $agentSettings->update($attributes);

        if ($oldLogo && $oldLogo !== $agentSettings->logo_path) {
            Storage::disk('public')->delete($oldLogo);
        }

        return redirect()->route('bkash-agent.settings')->with('success', 'প্রতিষ্ঠানের তথ্য আপডেট হয়েছে।');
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

    public function storeParty(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:32'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        auth()->user()->bkashParties()->create($validated);

        return back()->with('success', 'ব্যক্তি/পক্ষ লেজারে যোগ হয়েছে। এখন তারিখসহ লেনদেন এন্ট্রি করতে পারবেন।');
    }

    public function updateParty(Request $request, BkashAgentParty $party): RedirectResponse
    {
        $this->ensureCurrentAgentOwnsParty($party);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:32'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $party->update($validated);

        return back()->with('success', 'ব্যক্তি/পক্ষের তথ্য আপডেট হয়েছে।');
    }

    public function destroyParty(BkashAgentParty $party): RedirectResponse
    {
        $this->ensureCurrentAgentOwnsParty($party);

        if ($party->ledgerEntries()->exists()) {
            return back()->withErrors(['party' => 'লেনদেনের ইতিহাস আছে এমন পক্ষ মুছতে পারবেন না।']);
        }

        $party->delete();

        return back()->with('success', 'ব্যক্তি/পক্ষ লেজার থেকে সরানো হয়েছে।');
    }

    public function storeLedgerEntry(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'party_id' => [
                'required',
                Rule::exists('bkash_agent_parties', 'id')
                    ->where(fn ($query) => $query->where('agent_id', auth()->id())),
            ],
            'entry_date' => ['required', 'date'],
            'transaction_type' => ['required', Rule::in(BkashAgentLedgerEntry::TYPES)],
            'amount' => ['required', 'numeric', 'decimal:0,2', 'gt:0'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($validated) {
            $party = BkashAgentParty::where('agent_id', auth()->id())
                ->lockForUpdate()
                ->findOrFail($validated['party_id']);
            $balance = BkashAgentParty::balancesForAgentAsOf(
                (int) auth()->id(),
                $validated['entry_date']
            )->firstWhere('party.id', $party->id);
            $outstanding = match ($validated['transaction_type']) {
                BkashAgentLedgerEntry::TYPE_RECEIVABLE_DECREASE => $balance->receivable,
                BkashAgentLedgerEntry::TYPE_PAYABLE_DECREASE => $balance->payable,
                default => null,
            };

            if ($outstanding !== null && BkashDailyReport::toMinorUnits($validated['amount']) > $outstanding) {
                throw ValidationException::withMessages([
                    'amount' => $validated['transaction_type'] === BkashAgentLedgerEntry::TYPE_RECEIVABLE_DECREASE
                        ? 'এই তারিখ পর্যন্ত পাওনার চেয়ে বেশি টাকা আদায় করা যাবে না।'
                        : 'এই তারিখ পর্যন্ত দেনার চেয়ে বেশি টাকা পরিশোধ করা যাবে না।',
                ]);
            }

            $party->ledgerEntries()->create($validated);
        });

        return redirect()->route('bkash-agent.dashboard', ['date' => $validated['entry_date']])
            ->with('success', 'তারিখসহ লেজার লেনদেন সংরক্ষিত হয়েছে।');
    }

    public function destroyLedgerEntry(BkashAgentLedgerEntry $entry): RedirectResponse
    {
        $entry->load('party');
        $this->ensureCurrentAgentOwnsParty($entry->party);
        $date = $entry->entry_date->toDateString();

        DB::transaction(function () use ($entry) {
            $party = BkashAgentParty::whereKey($entry->party_id)
                ->lockForUpdate()
                ->firstOrFail();
            $balances = ['receivable' => 0, 'payable' => 0];
            $remainingEntries = $party->ledgerEntries()
                ->where('id', '<>', $entry->id)
                ->orderBy('entry_date')
                ->orderBy('id')
                ->get();

            foreach ($remainingEntries as $remainingEntry) {
                $balanceType = str_starts_with($remainingEntry->transaction_type, 'receivable_')
                    ? 'receivable'
                    : 'payable';
                $balances[$balanceType] += $remainingEntry->outstandingEffectInMinorUnits();

                if ($balances[$balanceType] < 0) {
                    throw ValidationException::withMessages([
                        'ledger' => 'এই এন্ট্রি মুছলে পরবর্তী আদায় বা পরিশোধের হিসাব বকেয়ার চেয়ে বেশি হবে।',
                    ]);
                }
            }

            $entry->delete();
        });

        return redirect()->route('bkash-agent.dashboard', ['date' => $date])
            ->with('success', 'লেজার এন্ট্রি মুছে ফেলা হয়েছে।');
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

        $capitalAddedInMinorUnits = BkashDailyReport::toMinorUnits($validated['hand_cash_capital_added']);
        $capitalWithdrawnInMinorUnits = BkashDailyReport::toMinorUnits($validated['hand_cash_capital_withdrawn']);
        foreach ($accounts as $account) {
            $capitalAddedInMinorUnits += BkashDailyReport::toMinorUnits($accountCapitalAdded[$account->id]);
            $capitalWithdrawnInMinorUnits += BkashDailyReport::toMinorUnits($accountCapitalWithdrawn[$account->id]);
        }

        DB::transaction(function () use ($validated, $accounts, $balances, $accountCapitalAdded, $accountCapitalWithdrawn, $capitalAddedInMinorUnits, $capitalWithdrawnInMinorUnits) {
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
        });

        return redirect()->route('bkash-agent.dashboard', ['date' => $validated['report_date']])
            ->with('success', 'দৈনিক বিকাশ এজেন্ট হিসাব সেভ হয়েছে।');
    }

    private function previousReportFor(BkashDailyReport $report): ?BkashDailyReport
    {
        return BkashDailyReport::where('agent_id', $report->agent_id)
            ->where('report_date', '<', $report->report_date->toDateString())
            ->with('accounts')
            ->latest('report_date')
            ->first();
    }

    private function previousReportBeforeDate(int $agentId, string $date): ?BkashDailyReport
    {
        return BkashDailyReport::where('agent_id', $agentId)
            ->where('report_date', '<', $date)
            ->with('accounts')
            ->latest('report_date')
            ->first();
    }

    private function ensureCurrentAgentOwnsAccount(BkashAgentAccount $account): void
    {
        abort_unless((int) $account->agent_id === (int) auth()->id(), 404);
    }

    private function ensureCurrentAgentOwnsParty(BkashAgentParty $party): void
    {
        abort_unless((int) $party->agent_id === (int) auth()->id(), 404);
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
