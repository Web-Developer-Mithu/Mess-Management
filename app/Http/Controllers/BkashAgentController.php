<?php

namespace App\Http\Controllers;

use App\Models\BkashDailyReport;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class BkashAgentController extends Controller
{
    public function agentAccess(): View
    {
        $agents = User::where('role', User::ROLE_BKASH_AGENT)
            ->with(['bkashReports' => function ($query) {
                $query->latest('report_date')->latest('id')->with('accounts');
            }])
            ->latest()
            ->get();

        return view('superadmin.bkash-agents', compact('agents'));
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
            'email' => ['required', 'email', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];
        if (!empty($validated['password'])) {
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
        $selectedDate = $request->query('date', now()->toDateString());

        $report = BkashDailyReport::where('agent_id', $user->id)
            ->where('report_date', $selectedDate)
            ->with('accounts')
            ->first();

        $reports = BkashDailyReport::where('agent_id', $user->id)
            ->with('accounts')
            ->latest('report_date')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('bkash-agent.dashboard', compact('report', 'reports', 'selectedDate'));
    }

    public function storeReport(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'report_date' => ['required', 'date'],
            'capital_deposit' => ['required', 'numeric', 'min:0'],
            'hand_cash' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'account_names' => ['nullable', 'array'],
            'account_names.*' => ['nullable', 'string', 'max:255'],
            'account_amounts' => ['nullable', 'array'],
            'account_amounts.*' => ['nullable', 'numeric', 'min:0'],
        ]);

        $names = $validated['account_names'] ?? [];
        $amounts = $validated['account_amounts'] ?? [];

        DB::transaction(function () use ($validated, $names, $amounts) {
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

            $seenNames = [];
            foreach ($names as $index => $name) {
                $name = trim((string) $name);
                if ($name === '' || isset($seenNames[$name])) {
                    continue;
                }
                $seenNames[$name] = true;
                $report->accounts()->create([
                    'account_name' => $name,
                    'amount' => $amounts[$index] ?? 0,
                ]);
            }
        });

        return redirect()->route('bkash-agent.dashboard', ['date' => $validated['report_date']])
            ->with('success', 'দৈনিক বিকাশ এজেন্ট হিসাব সেভ হয়েছে।');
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
