<?php

namespace App\Http\Controllers;

use App\Models\OtherPartyAccount;
use App\Models\OtherPartyCategory;
use App\Models\OtherPartyTransaction;
use Illuminate\Database\Eloquent\Relations\HasMany;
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
            ->with('success', 'Account created successfully.');
    }

    public function show(Request $request, OtherPartyAccount $account): View
    {
        $data = $this->buildLedgerData($request, $account);

        return view('superadmin.other-transactions.show', $data);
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
            ->with('success', 'Account updated successfully.');
    }

    public function destroy(OtherPartyAccount $account): RedirectResponse
    {
        if ($account->logo_path) {
            Storage::disk('public')->delete($account->logo_path);
        }

        $account->delete();

        return redirect()
            ->route('superadmin.other-transactions.index')
            ->with('success', 'Account deleted successfully.');
    }

    public function storeTransaction(Request $request, OtherPartyAccount $account): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:' . OtherPartyTransaction::TYPE_EXPENSE . ',' . OtherPartyTransaction::TYPE_RECEIVE],
            'category' => ['nullable', 'string', 'max:100'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'transaction_date' => ['nullable', 'date'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $account->transactions()->create($validated);

        return redirect()
            ->route('superadmin.other-transactions.show', $account)
            ->with('success', 'Transaction added successfully.');
    }

    public function updateTransaction(Request $request, OtherPartyAccount $account, OtherPartyTransaction $transaction): RedirectResponse
    {
        abort_unless($transaction->other_party_account_id === $account->id, 404);

        $validated = $request->validate([
            'type' => ['required', 'in:' . OtherPartyTransaction::TYPE_EXPENSE . ',' . OtherPartyTransaction::TYPE_RECEIVE],
            'category' => ['nullable', 'string', 'max:100'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'transaction_date' => ['nullable', 'date'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $transaction->update($validated);

        return redirect()
            ->route('superadmin.other-transactions.show', $account)
            ->with('success', 'Transaction updated successfully.');
    }

    public function pdfReport(Request $request, OtherPartyAccount $account): View
    {
        $data = $this->buildLedgerData($request, $account);

        return view('superadmin.other-transactions.pdf', $data);
    }

    public function destroyTransaction(OtherPartyAccount $account, OtherPartyTransaction $transaction): RedirectResponse
    {
        abort_unless($transaction->other_party_account_id === $account->id, 404);

        $transaction->delete();

        return redirect()
            ->route('superadmin.other-transactions.show', $account)
            ->with('success', 'Transaction deleted successfully.');
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:other_party_categories,name'],
        ]);

        OtherPartyCategory::create(['name' => trim($validated['name'])]);

        return back()->with('success', 'Category created successfully.');
    }

    public function destroyCategory(OtherPartyCategory $category): RedirectResponse
    {
        $category->delete();

        return back()->with('success', 'Category deleted successfully.');
    }

    private function buildLedgerData(Request $request, OtherPartyAccount $account): array
    {
        $category = trim((string) $request->query('category', ''));
        $month = trim((string) $request->query('month', ''));
        $fromDate = trim((string) $request->query('from_date', ''));
        $toDate = trim((string) $request->query('to_date', ''));

        $query = $account->transactions();

        if ($category !== '') {
            if ($category === '__uncategorized__') {
                $query->where(fn ($q) => $q->whereNull('category')->orWhere('category', ''));
            } else {
                $query->where('category', $category);
            }
        }

        if ($month !== '' && preg_match('/^\d{4}-\d{2}$/', $month)) {
            [$year, $mon] = explode('-', $month);
            $query->whereYear('transaction_date', (int) $year)
                ->whereMonth('transaction_date', (int) $mon);
        }

        if ($fromDate !== '') {
            $query->whereDate('transaction_date', '>=', $fromDate);
        }

        if ($toDate !== '') {
            $query->whereDate('transaction_date', '<=', $toDate);
        }

        $transactions = $query
            ->orderByRaw('transaction_date IS NULL, transaction_date ASC, id ASC')
            ->get();

        $totalExpense = $transactions->where('type', OtherPartyTransaction::TYPE_EXPENSE)->sum('amount');
        $totalReceive = $transactions->where('type', OtherPartyTransaction::TYPE_RECEIVE)->sum('amount');
        $netBalance = $totalReceive - $totalExpense;

        $categorySummary = $transactions
            ->groupBy(fn ($t) => $t->category ?: 'Uncategorized')
            ->map(function ($items, $catName) {
                $exp = $items->where('type', OtherPartyTransaction::TYPE_EXPENSE)->sum('amount');
                $rcv = $items->where('type', OtherPartyTransaction::TYPE_RECEIVE)->sum('amount');

                return [
                    'category' => $catName,
                    'count' => $items->count(),
                    'expense' => $exp,
                    'receive' => $rcv,
                    'net' => $rcv - $exp,
                ];
            })
            ->sortByDesc('expense')
            ->values();

        $availableCategories = $account->transactions()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $categories = OtherPartyCategory::orderBy('name')->get();

        return [
            'account' => $account,
            'transactions' => $transactions,
            'totalExpense' => $totalExpense,
            'totalReceive' => $totalReceive,
            'netBalance' => $netBalance,
            'categorySummary' => $categorySummary,
            'availableCategories' => $availableCategories,
            'categories' => $categories,
            'filters' => [
                'category' => $category,
                'month' => $month,
                'from_date' => $fromDate,
                'to_date' => $toDate,
            ],
        ];
    }
}
