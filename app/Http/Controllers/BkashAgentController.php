<?php

namespace App\Http\Controllers;

use App\Models\BkashAgentAccount;
use App\Models\BkashAgentLedgerEntry;
use App\Models\BkashAgentOpening;
use App\Models\BkashAgentParty;
use App\Models\BkashAgentVoucher;
use App\Models\BkashDailyReport;
use App\Models\User;
use App\Services\BkashAgentLedgerCalculator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BkashAgentController extends Controller
{
    private const API_TOKEN_NAME = 'bkash-read-only-api';

    public function agentAccess(BkashAgentLedgerCalculator $ledgerCalculator): View
    {
        $agents = User::where('role', User::ROLE_BKASH_AGENT)
            ->with(['bkashReports' => function ($query) {
                $query->latest('report_date')->latest('id')->limit(1)->with('accounts');
            }])
            ->latest()
            ->get();

        $latestProfits = [];
        $agentPartyBalances = [];
        $agentLedgerSummaries = [];
        foreach ($agents as $agent) {
            $summary = $ledgerCalculator->summary($agent, now()->toDateString());
            $agentLedgerSummaries[$agent->id] = $summary;
            $latestProfits[$agent->id] = $summary['profitToDate'] === null
                ? null
                : $summary['profitToDate'] / 100;
            $agentPartyBalances[$agent->id] = $summary['partyBalances']
                ->filter(fn ($balance) => $balance->receivable !== 0 || $balance->payable !== 0);
        }

        return view('superadmin.bkash-agents', compact('agents', 'latestProfits', 'agentPartyBalances', 'agentLedgerSummaries'));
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

    public function dashboard(Request $request, BkashAgentLedgerCalculator $ledgerCalculator): View
    {
        $user = auth()->user();
        $agentSettings = $user->bkashSettings()->firstOrCreate([], [
            'organization_name' => $user->name,
        ]);
        $this->ensureHandCashAccount($user);
        $selectedDate = $request->validate([
            'date' => ['sometimes', 'date'],
        ])['date'] ?? now()->toDateString();

        $agentAccounts = $user->bkashAccounts()->where('is_hand_cash', false)->orderBy('account_name')->get();
        $parties = $user->bkashParties()->withCount('ledgerEntries')->orderBy('name')->get();
        $ledgerSummary = $ledgerCalculator->summary($user, $selectedDate);
        $partyBalances = $ledgerSummary['partyBalances'];
        $activePartyBalances = $partyBalances->filter(fn ($balance) => $balance->receivable !== 0 || $balance->payable !== 0);
        $opening = $ledgerSummary['opening'];
        $legacyReports = BkashDailyReport::where('agent_id', $user->id)
            ->with('accounts')
            ->latest('report_date')
            ->latest('id')
            ->limit(15)
            ->get();
        $reportProfits = [];
        foreach ($legacyReports as $legacyReport) {
            $reportProfits[$legacyReport->id] = $legacyReport->dailyProfit($this->previousReportFor($legacyReport));
        }

        return view('bkash-agent.dashboard', compact(
            'agentSettings',
            'agentAccounts',
            'parties',
            'partyBalances',
            'activePartyBalances',
            'opening',
            'ledgerSummary',
            'legacyReports',
            'reportProfits',
            'selectedDate',
        ));
    }

    public function destroyLegacyReport(BkashDailyReport $report): RedirectResponse
    {
        abort_unless((int) $report->agent_id === (int) auth()->id(), 404);
        $reportDate = $report->report_date->format('d M Y');

        DB::transaction(function () use ($report) {
            $ownedReport = auth()->user()->bkashReports()->lockForUpdate()->findOrFail($report->id);
            $ownedReport->delete();
        });

        return redirect()->route('bkash-agent.dashboard')
            ->with('success', "{$reportDate} তারিখের পুরোনো রিপোর্ট মুছে ফেলা হয়েছে। নতুন ওপেনিং ও ভাউচার অক্ষত আছে।");
    }

    public function openingBalances(BkashAgentLedgerCalculator $ledgerCalculator): View
    {
        $user = auth()->user();
        $agentSettings = $user->bkashSettings()->firstOrCreate([], [
            'organization_name' => $user->name,
        ]);
        $this->ensureHandCashAccount($user);
        $opening = $user->bkashOpening()->with(['balances', 'partyBalances'])->first();
        $accounts = $user->bkashAccounts()->orderBy('is_hand_cash', 'desc')->orderBy('account_name')->get();
        $parties = $user->bkashParties()->orderBy('name')->get();
        $balanceRows = $opening ? $opening->balances->keyBy('account_id') : collect();
        $partyBalanceRows = $opening ? $opening->partyBalances->keyBy('party_id') : collect();
        $openingDate = $opening?->opening_date->toDateString() ?? now()->toDateString();
        $partyBalances = BkashAgentParty::balancesForAgentAsOf($user->id, $openingDate);
        $partyOpeningBalances = $parties->mapWithKeys(function (BkashAgentParty $party) use ($opening, $partyBalanceRows, $partyBalances) {
            $savedBalance = $partyBalanceRows->get($party->id);
            $existingBalance = $partyBalances->firstWhere('party.id', $party->id);

            return [$party->id => [
                'receivable' => $savedBalance?->receivable
                    ?? ($opening ? '0.00' : number_format(($existingBalance->receivable ?? 0) / 100, 2, '.', '')),
                'payable' => $savedBalance?->payable
                    ?? ($opening ? '0.00' : number_format(($existingBalance->payable ?? 0) / 100, 2, '.', '')),
            ]];
        });
        $openingCanEdit = ! $user->bkashVouchers()->exists() || (bool) $opening?->is_unlocked;
        $openingReceivable = $opening
            ? BkashDailyReport::toMinorUnits($opening->opening_receivable)
            : $partyBalances->sum('receivable');
        $openingPayable = $opening
            ? BkashDailyReport::toMinorUnits($opening->opening_payable)
            : $partyBalances->sum('payable');
        $openingCapital = $opening ? $ledgerCalculator->summary($user, $openingDate)['openingCapital'] : null;

        return view('bkash-agent.opening-balances', compact(
            'agentSettings',
            'accounts',
            'parties',
            'balanceRows',
            'partyOpeningBalances',
            'opening',
            'openingDate',
            'openingCanEdit',
            'openingCapital',
            'openingReceivable',
            'openingPayable',
            'partyBalances'
        ));
    }

    public function transactions(Request $request, BkashAgentLedgerCalculator $ledgerCalculator): View
    {
        $user = auth()->user();
        $agentSettings = $user->bkashSettings()->firstOrCreate([], [
            'organization_name' => $user->name,
        ]);
        $this->ensureHandCashAccount($user);
        $selectedDate = $request->validate([
            'date' => ['sometimes', 'date'],
        ])['date'] ?? now()->toDateString();
        $accounts = $user->bkashAccounts()->orderBy('is_hand_cash', 'desc')->orderBy('account_name')->get();
        $parties = $user->bkashParties()->orderBy('name')->get();
        $opening = $user->bkashOpening()->first();
        $ledgerSummary = $ledgerCalculator->summary($user, $selectedDate);
        $vouchers = $user->bkashVouchers()
            ->whereDate('entry_date', $selectedDate)
            ->with(['head', 'counterHead', 'party'])
            ->latest('id')
            ->get();
        $voucherTypeLabels = [
            BkashAgentVoucher::TYPE_INCREASE => 'খাতে টাকা বৃদ্ধি',
            BkashAgentVoucher::TYPE_DECREASE => 'খাত থেকে টাকা হ্রাস',
            BkashAgentVoucher::TYPE_CAPITAL_ADDITION => 'মূলধন যোগ',
            BkashAgentVoucher::TYPE_CAPITAL_WITHDRAWAL => 'মূলধন উত্তোলন',
            BkashAgentVoucher::TYPE_TRANSFER => 'এক খাত থেকে অন্য খাতে',
            BkashAgentVoucher::TYPE_RECEIVABLE_INCREASE => 'পাওনা তৈরি',
            BkashAgentVoucher::TYPE_RECEIVABLE_DECREASE => 'পাওনা আদায়',
            BkashAgentVoucher::TYPE_PAYABLE_INCREASE => 'দেনা তৈরি',
            BkashAgentVoucher::TYPE_PAYABLE_DECREASE => 'দেনা পরিশোধ',
        ];

        return view('bkash-agent.transactions', compact(
            'agentSettings',
            'accounts',
            'parties',
            'opening',
            'ledgerSummary',
            'selectedDate',
            'vouchers',
            'voucherTypeLabels'
        ));
    }

    public function unlockOpeningBalances(): RedirectResponse
    {
        $user = auth()->user();

        DB::transaction(function () use ($user) {
            $lockedUser = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            if (! $lockedUser->bkashVouchers()->exists()) {
                throw ValidationException::withMessages([
                    'opening' => 'লেনদেন শুরু হয়নি, ওপেনিং ব্যালেন্স আগে থেকেই সম্পাদনযোগ্য।',
                ]);
            }

            $opening = $lockedUser->bkashOpening()->lockForUpdate()->first();
            if (! $opening) {
                throw ValidationException::withMessages([
                    'opening' => 'ওপেনিং ব্যালেন্স পাওয়া যায়নি।',
                ]);
            }

            $opening->is_unlocked = true;
            $opening->save();
        });

        return redirect()->route('bkash-agent.opening-balances')
            ->with('success', 'ওপেনিং ব্যালেন্স একবারের জন্য আনলক হয়েছে। সংরক্ষণ করলে আবার লক হবে।');
    }

    public function updateOpeningBalances(Request $request): RedirectResponse
    {
        $user = auth()->user();
        $this->ensureHandCashAccount($user);

        $validated = $request->validate([
            'opening_date' => ['required', 'date', 'before_or_equal:today'],
            'balances' => ['required', 'array'],
            'balances.*' => ['required', 'numeric', 'decimal:0,2'],
            'party_balances' => ['nullable', 'array'],
            'party_balances.*' => ['required', 'array'],
            'party_balances.*.receivable' => ['required', 'numeric', 'decimal:0,2', 'min:0'],
            'party_balances.*.payable' => ['required', 'numeric', 'decimal:0,2', 'min:0'],
        ]);

        DB::transaction(function () use ($user, $validated) {
            $lockedUser = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            $openingRecord = $lockedUser->bkashOpening()->lockForUpdate()->first();
            if ($lockedUser->bkashVouchers()->exists() && ! $openingRecord?->is_unlocked) {
                throw ValidationException::withMessages([
                    'opening' => 'লেনদেন শুরু হওয়ার পর ওপেনিং ব্যালেন্স পরিবর্তন করা যাবে না।',
                ]);
            }
            $accounts = $lockedUser->bkashAccounts()->get();
            $submittedIds = array_map('intval', array_keys($validated['balances']));
            if (array_diff($accounts->modelKeys(), $submittedIds) || array_diff($submittedIds, $accounts->modelKeys())) {
                throw ValidationException::withMessages([
                    'balances' => 'সব খাতের ওপেনিং ব্যালেন্স একসঙ্গে দিতে হবে।',
                ]);
            }

            foreach ($accounts as $account) {
                if (! $account->isHandCash() && (float) $validated['balances'][$account->id] < 0) {
                    throw ValidationException::withMessages([
                        'balances.'.$account->id => 'হ্যান্ডক্যাশ ছাড়া অন্য খাতের ওপেনিং ব্যালেন্স ঋণাত্মক হতে পারবে না।',
                    ]);
                }
            }

            $parties = $lockedUser->bkashParties()->get();
            $partyAmounts = $validated['party_balances'] ?? [];
            $submittedPartyIds = array_map('intval', array_keys($partyAmounts));
            if (array_diff($parties->modelKeys(), $submittedPartyIds) || array_diff($submittedPartyIds, $parties->modelKeys())) {
                throw ValidationException::withMessages([
                    'party_balances' => 'সব ব্যক্তি/পক্ষের পাওনা ও দেনার ওপেনিং একসঙ্গে দিতে হবে।',
                ]);
            }

            $receivable = 0;
            $payable = 0;
            foreach ($parties as $party) {
                $receivable += BkashDailyReport::toMinorUnits($partyAmounts[$party->id]['receivable']);
                $payable += BkashDailyReport::toMinorUnits($partyAmounts[$party->id]['payable']);
            }
            $openingRecord ??= new BkashAgentOpening(['agent_id' => $user->id]);
            $openingRecord->fill([
                'opening_date' => $validated['opening_date'],
                'opening_receivable' => number_format($receivable / 100, 2, '.', ''),
                'opening_payable' => number_format($payable / 100, 2, '.', ''),
                'is_unlocked' => false,
            ]);
            $lockedUser->bkashOpening()->save($openingRecord);
            $openingRecord->balances()->delete();
            $openingRecord->partyBalances()->delete();

            foreach ($accounts as $account) {
                $openingRecord->balances()->create([
                    'account_id' => $account->id,
                    'amount' => $validated['balances'][$account->id],
                ]);
            }
            foreach ($parties as $party) {
                $openingRecord->partyBalances()->create([
                    'party_id' => $party->id,
                    'receivable' => $partyAmounts[$party->id]['receivable'],
                    'payable' => $partyAmounts[$party->id]['payable'],
                ]);
            }
        });

        return redirect()->route('bkash-agent.opening-balances')
            ->with('success', 'সব খাত ও ব্যক্তি/পক্ষের ওপেনিং ব্যালেন্স সংরক্ষণ হয়েছে।');
    }

    public function settings(): View
    {
        $user = auth()->user();
        $agentSettings = $user->bkashSettings()->firstOrCreate([], [
            'organization_name' => $user->name,
        ]);
        $hasApiToken = $user->tokens()->where('name', self::API_TOKEN_NAME)->exists();
        $canManageApiToken = $user->isBkashAgent() && ! session()->has('impersonate_by');

        return view('bkash-agent.settings', compact('agentSettings', 'hasApiToken', 'canManageApiToken'));
    }

    public function createApiToken(Request $request): RedirectResponse
    {
        abort_unless(auth()->user()->isBkashAgent() && ! session()->has('impersonate_by'), 403);
        if (! $request->isSecure() && app()->environment('production')) {
            return back()->withErrors([
                'api' => 'API token তৈরির আগে HTTPS/SSL চালু করুন। HTTP connection-এ secret token নিরাপদ নয়।',
            ]);
        }

        $user = auth()->user();
        $user->tokens()->where('name', self::API_TOKEN_NAME)->delete();
        $token = $user->createToken(self::API_TOKEN_NAME, ['bkash:read']);

        return redirect()->route('bkash-agent.settings')
            ->with('generatedApiToken', $token->plainTextToken)
            ->with('success', 'Read-only API token তৈরি হয়েছে। নিরাপদ স্থানে কপি করুন—পরে আর দেখা যাবে না।');
    }

    public function revokeApiToken(): RedirectResponse
    {
        abort_unless(auth()->user()->isBkashAgent() && ! session()->has('impersonate_by'), 403);

        auth()->user()->tokens()->where('name', self::API_TOKEN_NAME)->delete();

        return redirect()->route('bkash-agent.settings')
            ->with('success', 'API token বাতিল করা হয়েছে। সংযুক্ত সফটওয়্যার আর API ব্যবহার করতে পারবে না।');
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
                Rule::requiredIf(in_array($request->input('account_type'), ['agent', 'personal'], true)),
                'nullable',
                'string',
                'max:32',
            ],
            'account_type' => ['required', Rule::in(['agent', 'personal', 'asset', 'liability'])],
        ]);

        $user = auth()->user();
        DB::transaction(function () use ($user, $validated) {
            $lockedUser = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            $account = $lockedUser->bkashAccounts()->create([
                ...$validated,
                'account_number' => $validated['account_number'] ?? 'HEAD-'.Str::ulid(),
            ]);
            if ($opening = $lockedUser->bkashOpening()->first()) {
                $opening->balances()->create(['account_id' => $account->id, 'amount' => 0]);
            }
        });

        return back()->with('success', 'নতুন খাত তৈরি হয়েছে। ওপেনিংয়ের পর লেনদেন ভাউচার দিয়ে ব্যালেন্স আপডেট করুন।');
    }

    public function updateAccount(Request $request, BkashAgentAccount $account): RedirectResponse
    {
        $this->ensureCurrentAgentOwnsAccount($account);
        abort_if($account->isHandCash(), 404);

        $validated = $request->validate([
            'account_name' => ['required', 'string', 'max:255'],
            'account_number' => [
                Rule::requiredIf(in_array($request->input('account_type'), ['agent', 'personal'], true)),
                'nullable',
                'string',
                'max:32',
            ],
            'account_type' => ['required', Rule::in(['agent', 'personal', 'asset', 'liability'])],
        ]);

        $hasVouchers = auth()->user()->bkashVouchers()
            ->where(fn ($query) => $query->where('head_id', $account->id)->orWhere('counter_head_id', $account->id))
            ->exists();
        if ($hasVouchers && $validated['account_type'] !== $account->account_type) {
            return back()->withErrors(['account_type' => 'এই খাতে লেনদেন আছে, তাই খাতের ধরন বদলানো যাবে না।']);
        }

        $account->update([
            ...$validated,
            'account_number' => $validated['account_number'] ?? $account->account_number,
        ]);

        return back()->with('success', 'একাউন্টের তথ্য আপডেট হয়েছে।');
    }

    public function destroyAccount(BkashAgentAccount $account): RedirectResponse
    {
        $this->ensureCurrentAgentOwnsAccount($account);
        if ($account->isHandCash()) {
            return back()->withErrors(['account' => 'ডিফল্ট হ্যান্ডক্যাশ খাত মুছতে পারবেন না।']);
        }

        $hasVouchers = auth()->user()->bkashVouchers()
            ->where(fn ($query) => $query->where('head_id', $account->id)->orWhere('counter_head_id', $account->id))
            ->exists();
        if ($hasVouchers) {
            return back()->withErrors(['account' => 'লেনদেনের ইতিহাস আছে এমন খাত মুছতে পারবেন না।']);
        }

        $account->openingBalance()->delete();
        $account->delete();

        return back()->with('success', 'খাতটি সরানো হয়েছে।');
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

    public function storeVoucher(Request $request): RedirectResponse
    {
        $user = auth()->user();
        $validated = $this->validateVoucher($request, $user->id);

        DB::transaction(function () use ($user, $validated) {
            $lockedUser = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            $opening = $lockedUser->bkashOpening()->first();
            if (! $opening || $validated['entry_date'] < $opening->opening_date->toDateString()) {
                throw ValidationException::withMessages([
                    'entry_date' => 'লেনদেনের তারিখ ওপেনিং ব্যালেন্সের তারিখের আগে হতে পারবে না।',
                ]);
            }
            $party = $validated['party_id']
                ? BkashAgentParty::where('agent_id', $user->id)->lockForUpdate()->findOrFail($validated['party_id'])
                : null;
            $voucher = $lockedUser->bkashVouchers()->create($validated);
            $this->syncVoucherPartyEntry($voucher);

            if ($party && ! $party->hasNonNegativeLedgerBalances()) {
                throw ValidationException::withMessages([
                    'amount' => 'এই তারিখ পর্যন্ত পাওনা বা দেনার চেয়ে বেশি আদায়/পরিশোধ করা যাবে না।',
                ]);
            }
        });

        return redirect()->route('bkash-agent.dashboard', ['date' => $validated['entry_date']])
            ->with('success', 'লেনদেন ভাউচার সংরক্ষিত হয়েছে।');
    }

    public function updateVoucher(Request $request, BkashAgentVoucher $voucher): RedirectResponse
    {
        $this->ensureCurrentAgentOwnsVoucher($voucher);
        $user = auth()->user();
        $validated = $this->validateVoucher($request, $user->id);
        $date = $validated['entry_date'];

        DB::transaction(function () use ($user, $voucher, $validated) {
            $voucher = $user->bkashVouchers()->lockForUpdate()->findOrFail($voucher->id);
            $oldParty = $voucher->party;
            $party = $validated['party_id']
                ? BkashAgentParty::where('agent_id', $user->id)->lockForUpdate()->findOrFail($validated['party_id'])
                : null;
            $voucher->update($validated);
            $this->syncVoucherPartyEntry($voucher);

            foreach (collect([$oldParty, $party])->filter()->unique('id') as $affectedParty) {
                if (! $affectedParty->fresh()->hasNonNegativeLedgerBalances()) {
                    throw ValidationException::withMessages([
                        'amount' => 'এই পরিবর্তনে কোনো তারিখে আদায় বা পরিশোধ বকেয়ার চেয়ে বেশি হবে।',
                    ]);
                }
            }
        });

        return redirect()->route('bkash-agent.dashboard', ['date' => $date])
            ->with('success', 'লেনদেন ভাউচার আপডেট হয়েছে।');
    }

    public function destroyVoucher(BkashAgentVoucher $voucher): RedirectResponse
    {
        $this->ensureCurrentAgentOwnsVoucher($voucher);
        $date = $voucher->entry_date->toDateString();

        DB::transaction(function () use ($voucher) {
            $voucher = auth()->user()->bkashVouchers()->lockForUpdate()->findOrFail($voucher->id);
            $party = $voucher->party;
            $voucher->delete();

            if ($party && ! $party->fresh()->hasNonNegativeLedgerBalances()) {
                throw ValidationException::withMessages([
                    'ledger' => 'এই ভাউচার মুছলে পরবর্তী আদায় বা পরিশোধের হিসাব বকেয়ার চেয়ে বেশি হবে।',
                ]);
            }
        });

        return redirect()->route('bkash-agent.dashboard', ['date' => $date])
            ->with('success', 'লেনদেন ভাউচার মুছে ফেলা হয়েছে।');
    }

    public function destroyLedgerEntry(BkashAgentLedgerEntry $entry): RedirectResponse
    {
        $entry->load('party');
        $this->ensureCurrentAgentOwnsParty($entry->party);
        if ($entry->voucher_id) {
            return $this->destroyVoucher($entry->voucher);
        }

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

    private function previousReportFor(BkashDailyReport $report): ?BkashDailyReport
    {
        return BkashDailyReport::where('agent_id', $report->agent_id)
            ->where('report_date', '<', $report->report_date->toDateString())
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

    private function validateVoucher(Request $request, int $agentId): array
    {
        $validated = $request->validate([
            'entry_date' => ['required', 'date'],
            'transaction_type' => ['required', Rule::in(BkashAgentVoucher::TYPES)],
            'head_id' => [
                'nullable',
                Rule::exists('bkash_agent_accounts', 'id')->where(fn ($query) => $query->where('agent_id', $agentId)),
            ],
            'counter_head_id' => [
                'nullable',
                Rule::exists('bkash_agent_accounts', 'id')->where(fn ($query) => $query->where('agent_id', $agentId)),
            ],
            'party_id' => [
                'nullable',
                Rule::exists('bkash_agent_parties', 'id')->where(fn ($query) => $query->where('agent_id', $agentId)),
            ],
            'amount' => ['required', 'numeric', 'decimal:0,2', 'gt:0'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);
        $opening = BkashAgentOpening::where('agent_id', $agentId)->first();

        if (! $opening) {
            throw ValidationException::withMessages([
                'opening' => 'লেনদেন শুরু করার আগে সব খাতের ওপেনিং ব্যালেন্স দিন।',
            ]);
        }
        if ($validated['entry_date'] < $opening->opening_date->toDateString()) {
            throw ValidationException::withMessages([
                'entry_date' => 'লেনদেনের তারিখ ওপেনিং ব্যালেন্সের তারিখের আগে হতে পারবে না।',
            ]);
        }

        $type = $validated['transaction_type'];
        $requiresHead = in_array($type, [
            BkashAgentVoucher::TYPE_INCREASE,
            BkashAgentVoucher::TYPE_DECREASE,
            BkashAgentVoucher::TYPE_CAPITAL_ADDITION,
            BkashAgentVoucher::TYPE_CAPITAL_WITHDRAWAL,
            BkashAgentVoucher::TYPE_TRANSFER,
            BkashAgentVoucher::TYPE_RECEIVABLE_DECREASE,
            BkashAgentVoucher::TYPE_PAYABLE_DECREASE,
        ], true);
        $requiresParty = in_array($type, [
            BkashAgentVoucher::TYPE_RECEIVABLE_INCREASE,
            BkashAgentVoucher::TYPE_RECEIVABLE_DECREASE,
            BkashAgentVoucher::TYPE_PAYABLE_INCREASE,
            BkashAgentVoucher::TYPE_PAYABLE_DECREASE,
        ], true);
        $head = ! empty($validated['head_id'])
            ? BkashAgentAccount::where('agent_id', $agentId)->findOrFail($validated['head_id'])
            : null;
        $counterHead = ! empty($validated['counter_head_id'])
            ? BkashAgentAccount::where('agent_id', $agentId)->findOrFail($validated['counter_head_id'])
            : null;

        if ($requiresHead && ! $head) {
            throw ValidationException::withMessages(['head_id' => 'লেনদেনের খাত নির্বাচন করুন।']);
        }
        if ($requiresParty && empty($validated['party_id'])) {
            throw ValidationException::withMessages(['party_id' => 'পাওনা/দেনার জন্য ব্যক্তি বা পক্ষ নির্বাচন করুন।']);
        }
        if ($type === BkashAgentVoucher::TYPE_TRANSFER) {
            if (! $counterHead || $head->id === $counterHead->id) {
                throw ValidationException::withMessages(['counter_head_id' => 'ভিন্ন গন্তব্য খাত নির্বাচন করুন।']);
            }
            if ($head->isLiability() || $counterHead->isLiability()) {
                throw ValidationException::withMessages(['counter_head_id' => 'ট্রান্সফারের দুই খাতই সম্পদ হতে হবে।']);
            }
        } elseif ($counterHead) {
            throw ValidationException::withMessages(['counter_head_id' => 'শুধু খাত ট্রান্সফারে দ্বিতীয় খাত নির্বাচন করতে হবে।']);
        }
        if (in_array($type, [
            BkashAgentVoucher::TYPE_CAPITAL_ADDITION,
            BkashAgentVoucher::TYPE_CAPITAL_WITHDRAWAL,
        ], true) && $head->isLiability()) {
            throw ValidationException::withMessages(['head_id' => 'মূলধন যোগ বা উত্তোলনের জন্য সম্পদ খাত নির্বাচন করুন।']);
        }
        if ($requiresParty && $head?->isLiability()) {
            throw ValidationException::withMessages(['head_id' => 'পক্ষের লেনদেনে ক্যাশ বা সম্পদ খাত নির্বাচন করুন।']);
        }

        return [
            'entry_date' => $validated['entry_date'],
            'transaction_type' => $type,
            'head_id' => $head?->id,
            'counter_head_id' => $counterHead?->id,
            'party_id' => $requiresParty ? $validated['party_id'] : null,
            'amount' => $validated['amount'],
            'description' => $validated['description'] ?? null,
        ];
    }

    private function syncVoucherPartyEntry(BkashAgentVoucher $voucher): void
    {
        $partyTransactionTypes = [
            BkashAgentVoucher::TYPE_RECEIVABLE_INCREASE => BkashAgentLedgerEntry::TYPE_RECEIVABLE_INCREASE,
            BkashAgentVoucher::TYPE_RECEIVABLE_DECREASE => BkashAgentLedgerEntry::TYPE_RECEIVABLE_DECREASE,
            BkashAgentVoucher::TYPE_PAYABLE_INCREASE => BkashAgentLedgerEntry::TYPE_PAYABLE_INCREASE,
            BkashAgentVoucher::TYPE_PAYABLE_DECREASE => BkashAgentLedgerEntry::TYPE_PAYABLE_DECREASE,
        ];
        $ledgerEntry = $voucher->ledgerEntry()->first();

        if (! isset($partyTransactionTypes[$voucher->transaction_type])) {
            $ledgerEntry?->delete();

            return;
        }

        $attributes = [
            'party_id' => $voucher->party_id,
            'entry_date' => $voucher->entry_date,
            'transaction_type' => $partyTransactionTypes[$voucher->transaction_type],
            'amount' => $voucher->amount,
            'description' => $voucher->description,
            'voucher_id' => $voucher->id,
        ];

        if ($ledgerEntry) {
            $ledgerEntry->update($attributes);
        } else {
            BkashAgentLedgerEntry::create($attributes);
        }
    }

    private function ensureHandCashAccount(User $user): BkashAgentAccount
    {
        return DB::transaction(function () use ($user) {
            $lockedUser = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            $account = $lockedUser->bkashAccounts()->firstOrCreate(
                ['is_hand_cash' => true],
                [
                    'account_name' => 'হ্যান্ডক্যাশ',
                    'account_number' => 'HAND-CASH-'.$user->id,
                    'account_type' => 'cash',
                ]
            );
            if ($opening = $lockedUser->bkashOpening()->first()) {
                $opening->balances()->firstOrCreate(
                    ['account_id' => $account->id],
                    ['amount' => 0]
                );
            }

            return $account;
        });
    }

    private function ensureCurrentAgentOwnsVoucher(BkashAgentVoucher $voucher): void
    {
        abort_unless((int) $voucher->agent_id === (int) auth()->id(), 404);
    }
}
