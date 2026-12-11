<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mithu's Transaction With Others — Super Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
    </style>
</head>

<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">
            <div>
                <a href="{{ route('superadmin.dashboard') }}"
                    class="inline-flex items-center gap-1.5 text-sm font-medium text-indigo-600 hover:text-indigo-800 mb-2">
                    ← Back to Super Admin Dashboard
                </a>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                    Mithu's Transaction With Others
                </h1>
                <p class="text-sm text-slate-500 mt-1">
                    Manage account-wise payments, receipts, dues, and reports.
                </p>
            </div>
            <div class="flex flex-col gap-2 sm:items-end">
                <a href="{{ route('superadmin.other-transactions.create') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 transition">
                    + Open New Account
                </a>
                <form id="account-filter-form" method="GET" action="{{ route('superadmin.other-transactions.index') }}" class="flex flex-wrap items-center justify-end gap-2">
                    <label for="account_search" class="sr-only">Search accounts</label>
                    <input id="account_search" type="search" name="search" value="{{ $search }}"
                        placeholder="Search name or address"
                        class="w-48 rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-indigo-500 focus:outline-none">
                    <button type="submit"
                        class="rounded-lg bg-slate-800 px-3 py-2 text-sm font-semibold text-white hover:bg-slate-700 transition">
                        Search
                    </button>
                    <details class="relative">
                        <summary class="cursor-pointer rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-800">
                            <span id="category-filter-label">Categories ({{ in_array('all', $selectedCategories, true) ? 'All' : count($selectedCategories) }})</span>
                        </summary>
                        <div class="absolute right-0 z-10 mt-2 w-48 rounded-lg border border-slate-200 bg-white p-3 shadow-lg">
                            <label class="flex items-center gap-2 py-1 text-sm text-slate-700">
                                <input type="checkbox" name="categories[]" value="all"
                                    @checked(in_array('all', $selectedCategories, true))
                                    class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                All Categories
                            </label>
                            @foreach (\App\Models\OtherPartyAccount::CATEGORY_LABELS as $categoryValue => $categoryLabel)
                                <label class="flex items-center gap-2 py-1 text-sm text-slate-700">
                                    <input type="checkbox" name="categories[]" value="{{ $categoryValue }}"
                                        @checked(in_array($categoryValue, $selectedCategories, true))
                                        class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                    {{ $categoryLabel }}
                                </label>
                            @endforeach
                        </div>
                    </details>
                    <a id="clear_account_search"
                        href="{{ route('superadmin.other-transactions.index', ['categories' => $selectedCategories]) }}"
                        class="text-sm font-semibold text-slate-600 hover:text-slate-900 {{ $search === '' ? 'hidden' : '' }}">
                        Clear
                    </a>
                    <span id="account_search_status" role="status" aria-live="polite" class="text-xs text-slate-500"></span>
                </form>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @php
            $overallBalance = $overallReceive - $overallExpense;
            $orgCount = $accounts->where('type', 'organization')->count();
            $personCount = $accounts->where('type', 'person')->count();
        @endphp

        <!-- Summary Cards -->
        <div id="account-summary" class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-5">
            <div class="rounded-xl border border-slate-200 bg-white p-3.5 shadow-sm">
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Accounts</div>
                <div class="mt-1.5 text-xl font-bold text-slate-900">{{ $accounts->count() }}</div>
                <div class="mt-0.5 text-[11px] text-slate-500">{{ $orgCount }} Organization • {{ $personCount }} Person</div>
            </div>
            <div class="rounded-xl border border-rose-200 bg-rose-50/40 p-3.5 shadow-sm">
                <div class="text-[11px] font-semibold uppercase tracking-wider text-rose-600">Total Payment</div>
                <div class="mt-1.5 text-xl font-bold text-rose-700">৳ {{ number_format($overallExpense, 2) }}</div>
                <div class="mt-0.5 text-[11px] text-rose-600/80">Total Paid</div>
            </div>
            <div class="rounded-xl border border-emerald-200 bg-emerald-50/40 p-3.5 shadow-sm">
                <div class="text-[11px] font-semibold uppercase tracking-wider text-emerald-600">Total Receive</div>
                <div class="mt-1.5 text-xl font-bold text-emerald-700">৳ {{ number_format($overallReceive, 2) }}</div>
                <div class="mt-0.5 text-[11px] text-emerald-600/80">Total Received</div>
            </div>
            <div class="rounded-xl border {{ $overallBalance >= 0 ? 'border-indigo-200 bg-indigo-50/40' : 'border-amber-200 bg-amber-50/40' }} p-3.5 shadow-sm">
                <div class="text-[11px] font-semibold uppercase tracking-wider {{ $overallBalance >= 0 ? 'text-indigo-700' : 'text-amber-700' }}">Overall Net Balance</div>
                <div class="mt-1.5 text-xl font-bold {{ $overallBalance >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                    ৳ {{ number_format($overallBalance, 2) }}
                </div>
                <div class="mt-0.5 text-[11px] text-slate-500">
                    {{ $overallBalance >= 0 ? 'Receive > Payment' : 'Payment > Receive' }}
                </div>
            </div>
        </div>

        <!-- Accounts List -->
        <div id="accounts-list">
        @if ($accounts->isEmpty())
            <div class="rounded-xl border border-dashed border-slate-300 bg-white p-12 text-center shadow-sm">
                @if ($selectedCategories === ['regular'] && !\App\Models\OtherPartyAccount::exists())
                    <p class="text-slate-500 text-sm mb-4">No organization or person accounts have been created yet.</p>
                    <a href="{{ route('superadmin.other-transactions.create') }}"
                        class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
                        + Open First Account
                    </a>
                @else
                    <p class="text-slate-500 text-sm mb-4">
                        {{ $search !== '' ? 'No accounts matched your search.' : 'No accounts in this category.' }}
                    </p>
                    <a href="{{ route('superadmin.other-transactions.index', ['categories' => ['all'], 'search' => $search]) }}"
                        class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        View All Categories
                    </a>
                @endif
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3.5">
                @foreach ($accounts as $account)
                    @php
                        $expense = (float) ($account->total_expense ?? 0);
                        $receive = (float) ($account->total_receive ?? 0);
                        $balance = $account->current_balance;
                    @endphp
                    <div class="rounded-xl border border-slate-200 bg-white p-3.5 shadow-sm flex flex-col justify-between hover:border-indigo-300 hover:shadow-md transition">
                        <div>
                            <div class="flex items-center gap-3">
                                @if ($account->logo_path)
                                    <img src="{{ asset('storage/' . $account->logo_path) }}" alt="{{ $account->name }}"
                                        class="w-11 h-11 rounded-lg object-cover border border-slate-200 shrink-0">
                                @else
                                    <div class="w-11 h-11 rounded-lg bg-indigo-50 border border-indigo-100 flex items-center justify-center text-lg font-bold text-indigo-600 shrink-0">
                                        {{ mb_substr($account->name, 0, 1) }}
                                    </div>
                                @endif
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $account->type === 'organization' ? 'bg-sky-50 text-sky-700 border border-sky-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                            {{ $account->type === 'organization' ? 'Organization' : 'Person' }}
                                        </span>
                                        @if ($account->is_pinned)
                                            <span class="rounded-full bg-indigo-50 px-2 py-0.5 text-[10px] font-semibold text-indigo-700">Pinned</span>
                                        @endif
                                        <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $account->effective_category === 'closed' ? 'bg-slate-100 text-slate-600' : ($account->effective_category === 'delayed' ? 'bg-amber-50 text-amber-700' : ($account->effective_category === 'uncertain' ? 'bg-rose-50 text-rose-700' : 'bg-emerald-50 text-emerald-700')) }}">
                                            {{ \App\Models\OtherPartyAccount::CATEGORY_LABELS[$account->effective_category] }}
                                        </span>
                                    </div>
                                    <h2 class="mt-0.5 text-base font-bold text-slate-900 truncate">{{ $account->name }}</h2>
                                    @if ($account->address)
                                        <p class="text-[11px] text-slate-500 truncate mt-0.5">{{ $account->address }}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="mt-3 grid grid-cols-3 gap-1 rounded-lg bg-slate-50 border border-slate-100 p-2 text-center">
                                <div>
                                    <div class="text-[10px] text-rose-600 font-medium">Payment</div>
                                    <div class="text-[11px] font-bold text-slate-900 mt-0.5">৳{{ number_format($expense, 0) }}</div>
                                </div>
                                <div>
                                    <div class="text-[10px] text-emerald-600 font-medium">Receive</div>
                                    <div class="text-[11px] font-bold text-slate-900 mt-0.5">৳{{ number_format($receive, 0) }}</div>
                                </div>
                                <div>
                                    <div class="text-[10px] text-slate-500 font-medium">Balance</div>
                                    <div class="text-[11px] font-bold mt-0.5 {{ $balance >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                                        ৳{{ number_format($balance, 0) }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3 flex items-center gap-2">
                            <form method="POST" action="{{ route('superadmin.other-transactions.pin', $account) }}">
                                @csrf
                                @foreach ($selectedCategories as $categoryValue)
                                    <input type="hidden" name="categories[]" value="{{ $categoryValue }}">
                                @endforeach
                                <input type="hidden" name="search" value="{{ $search }}">
                                <button type="submit"
                                    class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-[11px] font-semibold text-slate-700 hover:bg-slate-50 transition">
                                    {{ $account->is_pinned ? 'Unpin' : 'Pin' }}
                                </button>
                            </form>
                            <a href="{{ route('superadmin.other-transactions.show', $account) }}"
                                class="flex-1 text-center rounded-lg bg-indigo-600 px-3 py-1.5 text-[11px] font-semibold text-white hover:bg-indigo-700 transition">
                                View Ledger / Update
                            </a>
                            <a href="{{ route('superadmin.other-transactions.edit', $account) }}"
                                class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-[11px] font-semibold text-slate-700 hover:bg-slate-50 transition">
                                Edit
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
        </div>
    </div>
    <script>
        (() => {
            const form = document.getElementById('account-filter-form');
            const searchInput = document.getElementById('account_search');
            const status = document.getElementById('account_search_status');
            const clearLink = document.getElementById('clear_account_search');
            const categoryInputs = Array.from(form.querySelectorAll('input[name="categories[]"]'));
            const categoryLabel = document.getElementById('category-filter-label');
            let debounceTimer;
            let activeRequest;

            const updateCategoryLabel = () => {
                const selected = categoryInputs.filter((input) => input.checked);
                categoryLabel.textContent = selected.some((input) => input.value === 'all')
                    ? 'Categories (All)'
                    : `Categories (${selected.length})`;
            };

            const updateResults = async () => {
                if (activeRequest) {
                    activeRequest.abort();
                }

                activeRequest = new AbortController();
                const request = activeRequest;
                const url = new URL(form.action, window.location.origin);
                url.search = new URLSearchParams(new FormData(form)).toString();
                status.textContent = 'Updating...';
                clearLink.classList.toggle('hidden', searchInput.value.trim() === '');

                try {
                    const response = await fetch(url, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        signal: request.signal,
                    });
                    if (!response.ok) {
                        throw new Error(`Search request failed with status ${response.status}.`);
                    }

                    const page = new DOMParser().parseFromString(await response.text(), 'text/html');
                    if (activeRequest !== request) {
                        return;
                    }

                    const summary = page.getElementById('account-summary');
                    const accounts = page.getElementById('accounts-list');
                    if (!summary || !accounts) {
                        throw new Error('Search response did not contain account results.');
                    }

                    document.getElementById('account-summary').replaceWith(summary);
                    document.getElementById('accounts-list').replaceWith(accounts);
                    window.history.replaceState({}, '', `${url.pathname}${url.search}`);
                    status.textContent = '';
                } catch (error) {
                    if (error.name === 'AbortError') {
                        return;
                    }

                    console.error(error);
                    status.textContent = 'Could not update results. Press Search to retry.';
                }
            };

            const scheduleUpdate = () => {
                window.clearTimeout(debounceTimer);
                debounceTimer = window.setTimeout(updateResults, 300);
            };

            form.addEventListener('submit', (event) => {
                event.preventDefault();
                window.clearTimeout(debounceTimer);
                updateResults();
            });
            searchInput.addEventListener('input', scheduleUpdate);
            clearLink.addEventListener('click', (event) => {
                event.preventDefault();
                searchInput.value = '';
                updateResults();
            });
            categoryInputs.forEach((input) => {
                input.addEventListener('change', () => {
                    const allCategories = categoryInputs.find((category) => category.value === 'all');
                    if (input.checked && input.value === 'all') {
                        categoryInputs.filter((category) => category !== input).forEach((category) => {
                            category.checked = false;
                        });
                    } else if (input.checked && allCategories) {
                        allCategories.checked = false;
                    }

                    if (!categoryInputs.some((category) => category.checked)) {
                        const regular = categoryInputs.find((category) => category.value === 'regular');
                        if (regular) {
                            regular.checked = true;
                        }
                    }

                    updateCategoryLabel();
                    scheduleUpdate();
                });
            });
        })();
    </script>
</body>

</html>
