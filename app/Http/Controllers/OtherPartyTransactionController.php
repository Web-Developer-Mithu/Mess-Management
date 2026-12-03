<?php

namespace App\Http\Controllers;

use App\Models\OtherPartyAccount;
use App\Models\OtherPartyTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class OtherPartyTransactionController extends Controller
{
    public function index(): View
    {
        $accounts = OtherPartyAccount::query()
            ->withSum(['transactions as total_expense' => fn ($q) => $q->where('type', OtherPartyTransaction::TYPE_EXPENSE)], 'amount')
            ->withSum(['transactions as total_receive' => fn ($q) => $q->where('type', OtherPartyTransaction::TYPE_RECEIVE)], 'amount')
            ->latest()
            ->get();

        $overallExpense = $accounts->sum('total_expense');
        $overallReceive = $accounts->sum('total_receive');

        return view('superadmin.other-transactions.index', compact('accounts', 'overallExpense', 'overallReceive'));
    }

    public function create(): View
    {
        return view('superadmin.other-transactions.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:' . OtherPartyAccount::TYPE_ORGANIZATION . ',' . OtherPartyAccount::TYPE_PERSON],
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'logo' => ['nullable', 'image', 'max:2048'],
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('other-party-logos', 'public');
        }

        $account = OtherPartyAccount::create([
            'type' => $validated['type'],
            'name' => $validated['name'],
            'address' => $validated['address'] ?? null,
            'logo_path' => $logoPath,
        ]);

        return redirect()
            ->route('superadmin.other-transactions.show', $account)
            ->with('success', 'হিসাব সফলভাবে খোলা হয়েছে।');
    }

    public function show(OtherPartyAccount $account): View
    {
        $transactions = $account->transactions()
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->get();

        $totalExpense = $transactions->where('type', OtherPartyTransaction::TYPE_EXPENSE)->sum('amount');
        $totalReceive = $transactions->where('type', OtherPartyTransaction::TYPE_RECEIVE)->sum('amount');
        $netBalance = $totalReceive - $totalExpense;

        return view('superadmin.other-transactions.show', compact(
            'account',
            'transactions',
            'totalExpense',
            'totalReceive',
            'netBalance'
        ));
    }

    public function edit(OtherPartyAccount $account): View
    {
        return view('superadmin.other-transactions.edit', compact('account'));
    }

    public function update(Request $request, OtherPartyAccount $account): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:' . OtherPartyAccount::TYPE_ORGANIZATION . ',' . OtherPartyAccount::TYPE_PERSON],
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'logo' => ['nullable', 'image', 'max:2048'],
            'remove_logo' => ['nullable', 'boolean'],
        ]);

        $logoPath = $account->logo_path;

        if ($request->boolean('remove_logo') && $logoPath) {
            Storage::disk('public')->delete($logoPath);
            $logoPath = null;
        }

        if ($request->hasFile('logo')) {
            if ($logoPath) {
                Storage::disk('public')->delete($logoPath);
            }
            $logoPath = $request->file('logo')->store('other-party-logos', 'public');
        }

        $account->update([
            'type' => $validated['type'],
            'name' => $validated['name'],
            'address' => $validated['address'] ?? null,
            'logo_path' => $logoPath,
        ]);

        return redirect()
            ->route('superadmin.other-transactions.show', $account)
            ->with('success', 'হিসাবের তথ্য সফলভাবে আপডেট করা হয়েছে।');
    }

    public function destroy(OtherPartyAccount $account): RedirectResponse
    {
        if ($account->logo_path) {
            Storage::disk('public')->delete($account->logo_path);
        }

        $account->delete();

        return redirect()
            ->route('superadmin.other-transactions.index')
            ->with('success', 'হিসাবটি মুছে ফেলা হয়েছে।');
    }

    public function storeTransaction(Request $request, OtherPartyAccount $account): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:' . OtherPartyTransaction::TYPE_EXPENSE . ',' . OtherPartyTransaction::TYPE_RECEIVE],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'transaction_date' => ['nullable', 'date'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $account->transactions()->create($validated);

        return redirect()
            ->route('superadmin.other-transactions.show', $account)
            ->with('success', 'লেনদেন সফলভাবে যোগ করা হয়েছে।');
    }

    public function updateTransaction(Request $request, OtherPartyAccount $account, OtherPartyTransaction $transaction): RedirectResponse
    {
        abort_unless($transaction->other_party_account_id === $account->id, 404);

        $validated = $request->validate([
            'type' => ['required', 'in:' . OtherPartyTransaction::TYPE_EXPENSE . ',' . OtherPartyTransaction::TYPE_RECEIVE],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'transaction_date' => ['nullable', 'date'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $transaction->update($validated);

        return redirect()
            ->route('superadmin.other-transactions.show', $account)
            ->with('success', 'লেনদেন সফলভাবে আপডেট করা হয়েছে।');
    }

    public function pdfReport(OtherPartyAccount $account): View
    {
        $transactions = $account->transactions()
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->get();

        $totalExpense = $transactions->where('type', OtherPartyTransaction::TYPE_EXPENSE)->sum('amount');
        $totalReceive = $transactions->where('type', OtherPartyTransaction::TYPE_RECEIVE)->sum('amount');
        $netBalance = $totalReceive - $totalExpense;

        return view('superadmin.other-transactions.pdf', compact(
            'account',
            'transactions',
            'totalExpense',
            'totalReceive',
            'netBalance'
        ));
    }

    public function destroyTransaction(OtherPartyAccount $account, OtherPartyTransaction $transaction): RedirectResponse
    {
        abort_unless($transaction->other_party_account_id === $account->id, 404);

        $transaction->delete();

        return redirect()
            ->route('superadmin.other-transactions.show', $account)
            ->with('success', 'লেনদেনটি মুছে ফেলা হয়েছে।');
    }
}

