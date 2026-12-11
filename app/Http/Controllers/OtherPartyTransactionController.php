<?php

namespace App\Http\Controllers;

use App\Models\OtherPartyAccount;
use App\Models\OtherPartyCategory;
use App\Models\OtherPartyReportShare;
use App\Models\OtherPartyTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OtherPartyTransactionController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'category' => ['sometimes', Rule::in(['all', ...array_keys(OtherPartyAccount::CATEGORY_LABELS)])],
            'categories' => ['sometimes', 'array'],
            'categories.*' => ['string', Rule::in(['all', ...array_keys(OtherPartyAccount::CATEGORY_LABELS)])],
            'search' => ['sometimes', 'nullable', 'string', 'max:255'],
        ]);
        $selectedCategories = $this->normalizeAccountCategories($validated);
        $search = trim($validated['search'] ?? '');

        $accountsQuery = OtherPartyAccount::query();
        if ($search !== '') {
            $accountsQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', '%'.$search.'%')
                    ->orWhere('address', 'like', '%'.$search.'%');
            });
        }

        $allAccounts = $accountsQuery
            ->withSum(['transactions as total_expense' => fn ($q) => $q->where('type', OtherPartyTransaction::TYPE_EXPENSE)], 'amount')
            ->withSum(['transactions as total_receive' => fn ($q) => $q->where('type', OtherPartyTransaction::TYPE_RECEIVE)], 'amount')
            ->orderByDesc('is_pinned')
            ->latest()
            ->get();
        $allAccounts->each(function (OtherPartyAccount $account) {
            $balance = round((float) ($account->total_receive ?? 0) - (float) ($account->total_expense ?? 0), 2);
            $account->current_balance = $balance;
            $account->effective_category = $account->effectiveCategory($balance);
        });
        $accounts = in_array('all', $selectedCategories, true)
            ? $allAccounts
            : $allAccounts->whereIn('effective_category', $selectedCategories)->values();

        $overallExpense = $accounts->sum('total_expense');
        $overallReceive = $accounts->sum('total_receive');

        return view('superadmin.other-transactions.index', compact(
            'accounts',
            'overallExpense',
            'overallReceive',
            'selectedCategories',
            'search'
        ));
    }

    public function create(): View
    {
        return view('superadmin.other-transactions.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:'.OtherPartyAccount::TYPE_ORGANIZATION.','.OtherPartyAccount::TYPE_PERSON],
            'category' => ['sometimes', Rule::in(array_keys(OtherPartyAccount::EDITABLE_CATEGORIES))],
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
            'category' => $validated['category'] ?? OtherPartyAccount::CATEGORY_REGULAR,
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
            'type' => ['required', 'in:'.OtherPartyAccount::TYPE_ORGANIZATION.','.OtherPartyAccount::TYPE_PERSON],
            'category' => ['sometimes', Rule::in(array_keys(OtherPartyAccount::EDITABLE_CATEGORIES))],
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
            'category' => $validated['category'] ?? $account->category,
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

    public function togglePin(Request $request, OtherPartyAccount $account): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['sometimes', Rule::in(['all', ...array_keys(OtherPartyAccount::CATEGORY_LABELS)])],
            'categories' => ['sometimes', 'array'],
            'categories.*' => ['string', Rule::in(['all', ...array_keys(OtherPartyAccount::CATEGORY_LABELS)])],
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        $account->update(['is_pinned' => ! $account->is_pinned]);

        $filters = ['categories' => $this->normalizeAccountCategories($validated)];
        $search = trim($validated['search'] ?? '');
        if ($search !== '') {
            $filters['search'] = $search;
        }

        return redirect()
            ->route('superadmin.other-transactions.index', $filters)
            ->with('success', $account->is_pinned ? 'Account pinned to the top.' : 'Account unpinned.');
    }

    private function normalizeAccountCategories(array $validated): array
    {
        $categories = array_key_exists('categories', $validated)
            ? array_values(array_unique($validated['categories']))
            : [$validated['category'] ?? OtherPartyAccount::CATEGORY_REGULAR];

        if (in_array('all', $categories, true)) {
            return ['all'];
        }

        return $categories ?: [OtherPartyAccount::CATEGORY_REGULAR];
    }

    public function storeTransaction(Request $request, OtherPartyAccount $account): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:'.OtherPartyTransaction::TYPE_EXPENSE.','.OtherPartyTransaction::TYPE_RECEIVE],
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
            'type' => ['required', 'in:'.OtherPartyTransaction::TYPE_EXPENSE.','.OtherPartyTransaction::TYPE_RECEIVE],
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
        $data['isShared'] = false;

        return view('superadmin.other-transactions.pdf', $data);
    }

    public function voucher(OtherPartyAccount $account, OtherPartyTransaction $transaction): View
    {
        abort_unless($transaction->other_party_account_id === $account->id, 404);

        return view('superadmin.other-transactions.voucher', compact('account', 'transaction'));
    }

    public function generateShareLink(Request $request, OtherPartyAccount $account): RedirectResponse
    {
        $validated = $request->validate([
            'duration_hours' => ['required', 'integer', 'min:1', 'max:720'],
            'max_views' => ['nullable', 'integer', 'min:1', 'max:10000'],
            'allow_download' => ['nullable', 'boolean'],
            'allow_screenshot' => ['nullable', 'boolean'],
            'category' => ['nullable', 'string'],
            'month' => ['nullable', 'string'],
            'from_date' => ['nullable', 'string'],
            'to_date' => ['nullable', 'string'],
        ]);

        $maxId = (int) $account->transactions()->max('id');

        $share = OtherPartyReportShare::create([
            'other_party_account_id' => $account->id,
            'token' => Str::random(40),
            'filters' => [
                'category' => trim((string) ($validated['category'] ?? '')),
                'month' => trim((string) ($validated['month'] ?? '')),
                'from_date' => trim((string) ($validated['from_date'] ?? '')),
                'to_date' => trim((string) ($validated['to_date'] ?? '')),
            ],
            'snapshot_max_transaction_id' => $maxId,
            'max_views' => $validated['max_views'] ?? null,
            'view_count' => 0,
            'allow_download' => $request->boolean('allow_download'),
            'allow_screenshot' => $request->boolean('allow_screenshot'),
            'expires_at' => now()->addHours((int) $validated['duration_hours']),
        ]);

        return redirect()
            ->route('superadmin.other-transactions.show', array_merge(['account' => $account], array_filter($share->filters ?? [])))
            ->with('shared_link', route('other-transactions.shared', $share->token))
            ->with('shared_expires', $share->expires_at->format('d M, Y h:i A'));
    }

    public function viewSharedReport(Request $request, string $token)
    {
        $share = OtherPartyReportShare::where('token', $token)->firstOrFail();

        if ($share->expires_at->isPast()) {
            return response()->view('superadmin.other-transactions.share-expired', [
                'reason' => 'This shared report link has expired.',
            ], 410);
        }

        if ($share->max_views !== null && $share->view_count >= $share->max_views) {
            return response()->view('superadmin.other-transactions.share-expired', [
                'reason' => 'This shared report link has reached its maximum view limit.',
            ], 410);
        }

        $share->increment('view_count');

        $data = $this->buildLedgerData(
            $request,
            $share->account,
            $share->filters ?? [],
            $share->snapshot_max_transaction_id
        );
        $data['isShared'] = true;
        $data['expiresAt'] = $share->expires_at;
        $data['allowDownload'] = $share->allow_download;
        $data['allowScreenshot'] = $share->allow_screenshot;
        $data['maxViews'] = $share->max_views;
        $data['viewCount'] = $share->view_count;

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

    private function buildLedgerData(
        Request $request,
        OtherPartyAccount $account,
        ?array $overrideFilters = null,
        ?int $maxTransactionId = null
    ): array {
        $category = trim((string) ($overrideFilters['category'] ?? $request->query('category', '')));
        $month = trim((string) ($overrideFilters['month'] ?? $request->query('month', '')));
        $fromDate = trim((string) ($overrideFilters['from_date'] ?? $request->query('from_date', '')));
        $toDate = trim((string) ($overrideFilters['to_date'] ?? $request->query('to_date', '')));

        $query = $account->transactions();

        if ($maxTransactionId !== null) {
            $query->where('id', '<=', $maxTransactionId);
        }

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

        $periodStartDate = null;
        if ($fromDate !== '') {
            $periodStartDate = $fromDate;
        } elseif ($month !== '' && preg_match('/^\d{4}-\d{2}$/', $month)) {
            $periodStartDate = $month.'-01';
        }

        $openingBalance = null;
        $closingBalance = $netBalance;

        if ($periodStartDate !== null) {
            $prevQuery = $account->transactions()
                ->whereNotNull('transaction_date')
                ->whereDate('transaction_date', '<', $periodStartDate);

            if ($maxTransactionId !== null) {
                $prevQuery->where('id', '<=', $maxTransactionId);
            }

            if ($category !== '') {
                if ($category === '__uncategorized__') {
                    $prevQuery->where(fn ($q) => $q->whereNull('category')->orWhere('category', ''));
                } else {
                    $prevQuery->where('category', $category);
                }
            }

            $prevReceive = (float) (clone $prevQuery)->where('type', OtherPartyTransaction::TYPE_RECEIVE)->sum('amount');
            $prevExpense = (float) (clone $prevQuery)->where('type', OtherPartyTransaction::TYPE_EXPENSE)->sum('amount');
            $openingBalance = $prevReceive - $prevExpense;
            $closingBalance = $openingBalance + $netBalance;
        }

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
            'openingBalance' => $openingBalance,
            'closingBalance' => $closingBalance,
            'periodStartDate' => $periodStartDate,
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
