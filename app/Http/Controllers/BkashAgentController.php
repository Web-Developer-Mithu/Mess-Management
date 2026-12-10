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
                $query->latest('report_date')->latest('id')->limit(1)->with('accounts');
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
            ->with('accounts')
            ->first();

        $agentAccounts = $user->bkashAccounts()->orderBy('account_name')->get();
        $summaryReport = BkashDailyReport::where('agent_id', $user->id)
            ->with('accounts')
            ->latest('report_date')
            ->latest('id')
            ->first();
        $totalDepositsInMinorUnits = BkashDailyReport::where('agent_id', $user->id)
            ->sum('capital_deposit');
        $totalDepositsInMinorUnits = BkashDailyReport::toMinorUnits($totalDepositsInMinorUnits);
        $totalCurrentBalanceInMinorUnits = $summaryReport
            ? $summaryReport->closingBalanceInMinorUnits()
            : 0;
        $totalProfitLoss = ($totalCurrentBalanceInMinorUnits - $totalDepositsInMinorUnits) / 100;
        $previousReport = $report ? $this->previousReportFor($report) : null;
        $reportProfit = $report ? $report->dailyProfit($previousReport) : null;
        $reportPreviousClosing = $previousReport ? $previousReport->closingBalance() : 0;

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
            'agentAccounts',
            'report',
            'reportPreviousClosing',
            'reportProfit',
            'reportProfits',
            'reports',
            'selectedDate',
            'summaryReport',
            'totalDepositsInMinorUnits',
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
            'capital_deposit' => ['required', 'numeric', 'min:0'],
            'hand_cash' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'account_balances' => ['nullable', 'array'],
            'account_balances.*' => ['required', 'numeric', 'min:0'],
        ]);

        $accounts = auth()->user()->bkashAccounts()->orderBy('id')->get();
        $balances = $validated['account_balances'] ?? [];
        $ownedIds = $accounts->modelKeys();
        $submittedIds = array_map('intval', array_keys($balances));

        if (array_diff($submittedIds, $ownedIds)) {
            throw ValidationException::withMessages([
                'account_balances' => 'অন্য এজেন্টের একাউন্টে হিসাব দেওয়া যাবে না।',
            ]);
        }

        if (array_diff($ownedIds, $submittedIds)) {
            throw ValidationException::withMessages([
                'account_balances' => 'তালিকার প্রতিটি একাউন্টের দিনের শেষ ব্যালেন্স দিতে হবে।',
            ]);
        }

        DB::transaction(function () use ($validated, $accounts, $balances) {
            $report = BkashDailyReport::updateOrCreate(
                [
                    'agent_id' => auth()->id(),
                    'report_date' => $validated['report_date'],
                ],
                [
                    'capital_deposit' => $validated['capital_deposit'],
                    'hand_cash' => $validated['hand_cash'],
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
