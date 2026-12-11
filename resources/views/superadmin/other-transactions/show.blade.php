<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $account->name }} — Mithu's Transaction With Others</title>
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
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <a href="{{ route('superadmin.other-transactions.index') }}"
                class="inline-flex items-center gap-1.5 text-sm font-medium text-indigo-600 hover:text-indigo-800">
                ← Back to All Accounts
            </a>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('superadmin.other-transactions.pdf', array_merge(['account' => $account], request()->query())) }}"
                    target="_blank"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-700 transition shadow-sm">
                    📄 PDF Report
                </a>
                <a href="{{ route('superadmin.other-transactions.edit', $account) }}"
                    class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                    Edit Account / Logo
                </a>
                <form method="POST" action="{{ route('superadmin.other-transactions.destroy', $account) }}"
                    onsubmit="return confirm('Are you sure you want to delete this account and all its transactions?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-600 hover:text-white transition">
                        Delete Account
                    </button>
                </form>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if (session('shared_link'))
            <div class="mb-6 rounded-xl border border-indigo-200 bg-indigo-50 p-4">
                <div class="text-xs font-bold uppercase tracking-wider text-indigo-700 mb-1">
                    Shareable Snapshot Link Generated (Valid until {{ session('shared_expires') }})
                </div>
                <div class="flex flex-col sm:flex-row sm:items-center gap-2">
                    <input type="text" readonly value="{{ session('shared_link') }}" id="generatedShareLink"
                        class="flex-1 rounded-lg border border-indigo-200 bg-white px-3 py-2 text-xs font-mono text-slate-800">
                    <button type="button" onclick="navigator.clipboard.writeText(document.getElementById('generatedShareLink').value); this.textContent='Copied!';"
                        class="rounded-lg bg-indigo-600 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-700 transition">
                        Copy Link
                    </button>
                </div>
                <p class="text-[11px] text-indigo-600 mt-1.5">
                    Note: Anyone with this link can view this report until expiry, and any new entries added later will NOT be visible.
                </p>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Account Header -->
        <div class="rounded-xl border border-slate-200 bg-white p-6 mb-6 shadow-sm flex flex-col sm:flex-row sm:items-center gap-5">
            @if ($account->logo_path)
                <img src="{{ asset('storage/' . $account->logo_path) }}" alt="{{ $account->name }}"
                    class="w-20 h-20 rounded-xl object-cover border border-slate-200 shrink-0">
            @else
                <div class="w-20 h-20 rounded-xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-3xl font-bold text-indigo-600 shrink-0">
                    {{ mb_substr($account->name, 0, 1) }}
                </div>
            @endif
            <div class="flex-1 min-w-0">
                <span class="inline-block rounded-full px-3 py-0.5 text-xs font-semibold {{ $account->type === 'organization' ? 'bg-sky-50 text-sky-700 border border-sky-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                    {{ $account->type === 'organization' ? 'Organization' : 'Person' }}
                </span>
                <h1 class="mt-1.5 text-2xl font-bold text-slate-900">{{ $account->name }}</h1>
                @if ($account->address)
                    <p class="text-sm text-slate-500 mt-1">{{ $account->address }}</p>
                @endif
            </div>
        </div>

        <!-- Summary -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-{{ $openingBalance !== null ? '5' : '3' }} gap-4 mb-6">
            @if ($openingBalance !== null)
                <div class="rounded-xl border border-amber-200 bg-amber-50/50 p-5 shadow-sm">
                    <div class="text-xs font-semibold uppercase tracking-wider text-amber-700">Previous Closing Balance</div>
                    <div class="mt-2 text-2xl font-bold {{ $openingBalance >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                        ৳ {{ number_format($openingBalance, 2) }}
                    </div>
                </div>
            @endif
            <div class="rounded-xl border border-rose-200 bg-white p-5 shadow-sm">
                <div class="text-xs font-semibold uppercase tracking-wider text-rose-600">Total Payment</div>
                <div class="mt-2 text-2xl font-bold text-rose-700">৳ {{ number_format($totalExpense, 2) }}</div>
            </div>
            <div class="rounded-xl border border-emerald-200 bg-white p-5 shadow-sm">
                <div class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Total Receive</div>
                <div class="mt-2 text-2xl font-bold text-emerald-700">৳ {{ number_format($totalReceive, 2) }}</div>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Period Net</div>
                <div class="mt-2 text-2xl font-bold {{ $netBalance >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                    ৳ {{ number_format($netBalance, 2) }}
                </div>
            </div>
            @if ($openingBalance !== null)
                <div class="rounded-xl border border-indigo-200 bg-indigo-50/50 p-5 shadow-sm">
                    <div class="text-xs font-semibold uppercase tracking-wider text-indigo-700">Closing Balance</div>
                    <div class="mt-2 text-2xl font-bold {{ $closingBalance >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                        ৳ {{ number_format($closingBalance, 2) }}
                    </div>
                </div>
            @endif
        </div>

        <!-- Manage Categories -->
        <div class="rounded-xl border border-slate-200 bg-white p-5 mb-6 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Categories</h2>
                    <p class="text-xs text-slate-500">Create categories first, then select them when adding or editing transactions.</p>
                </div>
                <form method="POST" action="{{ route('superadmin.other-transactions.categories.store') }}" class="flex items-center gap-2">
                    @csrf
                    <input type="text" name="name" required placeholder="New category name..."
                        class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                    <button type="submit"
                        class="rounded-lg bg-slate-800 px-4 py-2 text-xs font-semibold text-white hover:bg-slate-900 transition whitespace-nowrap">
                        + Create Category
                    </button>
                </form>
            </div>
            @if ($categories->isNotEmpty())
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach ($categories as $cat)
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 border border-slate-200 px-3 py-1 text-xs font-medium text-slate-700">
                            {{ $cat->name }}
                            <form method="POST" action="{{ route('superadmin.other-transactions.categories.destroy', $cat) }}"
                                onsubmit="return confirm('Delete category {{ $cat->name }}?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-slate-400 hover:text-rose-600 font-bold leading-none">&times;</button>
                            </form>
                        </span>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Add Transaction Form -->
        <div class="rounded-xl border border-slate-200 bg-white p-6 mb-6 shadow-sm">
            <h2 class="text-base font-bold text-slate-900 mb-4">Add New Transaction</h2>
            <form method="POST" action="{{ route('superadmin.other-transactions.transactions.store', $account) }}"
                class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4 items-end">
                @csrf

                <div>
                    <label for="type" class="block text-xs font-semibold text-slate-700 mb-1.5">Type *</label>
                    <select id="type" name="type" required
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                        <option value="expense" {{ old('type') === 'expense' ? 'selected' : '' }}>Payment</option>
                        <option value="receive" {{ old('type') === 'receive' ? 'selected' : '' }}>Receive</option>
                    </select>
                </div>

                <div>
                    <label for="category" class="block text-xs font-semibold text-slate-700 mb-1.5">Category</label>
                    <select id="category" name="category"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                        <option value="">-- Select Category --</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->name }}" {{ old('category') === $cat->name ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="amount" class="block text-xs font-semibold text-slate-700 mb-1.5">Amount *</label>
                    <input type="number" step="0.01" min="0.01" id="amount" name="amount" value="{{ old('amount') }}" required
                        placeholder="0.00"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                </div>

                <div>
                    <label for="transaction_date" class="block text-xs font-semibold text-slate-700 mb-1.5">Date (Optional)</label>
                    <input type="date" id="transaction_date" name="transaction_date"
                        value="{{ old('transaction_date') }}"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                </div>

                <div>
                    <label for="note" class="block text-xs font-semibold text-slate-700 mb-1.5">Description / Note</label>
                    <input type="text" id="note" name="note" value="{{ old('note') }}" placeholder="Details..."
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                </div>

                <div>
                    <button type="submit"
                        class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700 transition">
                        + Add
                    </button>
                </div>
            </form>
        </div>

        <!-- Filter Ledger Bar -->
        <div class="rounded-xl border border-slate-200 bg-white p-5 mb-6 shadow-sm">
            <form method="GET" action="{{ route('superadmin.other-transactions.show', $account) }}"
                class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
                <div>
                    <label for="filter_category" class="block text-xs font-semibold text-slate-700 mb-1.5">Filter by Category</label>
                    <select id="filter_category" name="category"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                        <option value="">All Categories</option>
                        <option value="__uncategorized__" {{ $filters['category'] === '__uncategorized__' ? 'selected' : '' }}>Uncategorized</option>
                        @foreach ($categories->pluck('name')->merge($availableCategories)->unique()->sort() as $cat)
                            <option value="{{ $cat }}" {{ $filters['category'] === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="filter_month" class="block text-xs font-semibold text-slate-700 mb-1.5">Month</label>
                    <input type="month" id="filter_month" name="month" value="{{ $filters['month'] }}"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                </div>

                <div>
                    <label for="filter_from_date" class="block text-xs font-semibold text-slate-700 mb-1.5">From Date</label>
                    <input type="date" id="filter_from_date" name="from_date" value="{{ $filters['from_date'] }}"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                </div>

                <div>
                    <label for="filter_to_date" class="block text-xs font-semibold text-slate-700 mb-1.5">To Date</label>
                    <input type="date" id="filter_to_date" name="to_date" value="{{ $filters['to_date'] }}"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit"
                        class="flex-1 rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-900 transition">
                        Filter
                    </button>
                    <a href="{{ route('superadmin.other-transactions.show', $account) }}"
                        class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Generate Time-Limited Share Link -->
        <div class="rounded-xl border border-slate-200 bg-white p-5 mb-6 shadow-sm">
            <form method="POST" action="{{ route('superadmin.other-transactions.share', $account) }}" class="space-y-4">
                @csrf
                <input type="hidden" name="category" value="{{ $filters['category'] }}">
                <input type="hidden" name="month" value="{{ $filters['month'] }}">
                <input type="hidden" name="from_date" value="{{ $filters['from_date'] }}">
                <input type="hidden" name="to_date" value="{{ $filters['to_date'] }}">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Share Snapshot Report Link</h2>
                        <p class="text-xs text-slate-500">Set expiry time, view limit, download &amp; screenshot permissions. New entries added later remain hidden.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Valid For</label>
                        <select name="duration_hours"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-800 focus:border-indigo-500 focus:outline-none">
                            <option value="1">1 Hour</option>
                            <option value="6">6 Hours</option>
                            <option value="24" selected>24 Hours</option>
                            <option value="72">3 Days</option>
                            <option value="168">7 Days</option>
                            <option value="720">30 Days</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Max Views (Optional)</label>
                        <input type="number" name="max_views" min="1" max="10000" placeholder="Unlimited"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900 focus:border-indigo-500 focus:outline-none">
                    </div>

                    <label class="flex items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 cursor-pointer">
                        <input type="checkbox" name="allow_download" value="1" checked class="rounded text-indigo-600">
                        <span class="text-xs font-semibold text-slate-700">Allow Download / Print</span>
                    </label>

                    <label class="flex items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 cursor-pointer">
                        <input type="checkbox" name="allow_screenshot" value="1" checked class="rounded text-indigo-600">
                        <span class="text-xs font-semibold text-slate-700">Allow Screenshot</span>
                    </label>

                    <button type="submit"
                        class="w-full rounded-lg bg-indigo-600 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-700 transition whitespace-nowrap">
                        🔗 Generate Share Link
                    </button>
                </div>
            </form>
        </div>

        <!-- Category-wise Ledger Summary -->
        @if ($categorySummary->isNotEmpty())
            <div class="rounded-xl border border-slate-200 bg-white shadow-sm overflow-hidden mb-6">
                <div class="px-6 py-3.5 border-b border-slate-200 bg-slate-50/60">
                    <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Category-wise Ledger Summary</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500 border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-2.5">Category</th>
                                <th class="px-6 py-2.5 text-center">Entries</th>
                                <th class="px-6 py-2.5 text-right">Payment</th>
                                <th class="px-6 py-2.5 text-right">Receive</th>
                                <th class="px-6 py-2.5 text-right">Net</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($categorySummary as $row)
                                <tr class="hover:bg-slate-50/80">
                                    <td class="px-6 py-2.5 font-medium text-slate-800">
                                        <a href="{{ route('superadmin.other-transactions.show', array_merge(['account' => $account], request()->except('category'), ['category' => $row['category'] === 'Uncategorized' ? '__uncategorized__' : $row['category']])) }}"
                                            class="text-indigo-600 hover:underline">
                                            {{ $row['category'] }}
                                        </a>
                                    </td>
                                    <td class="px-6 py-2.5 text-center text-slate-500">{{ $row['count'] }}</td>
                                    <td class="px-6 py-2.5 text-right font-medium text-rose-700">৳ {{ number_format($row['expense'], 2) }}</td>
                                    <td class="px-6 py-2.5 text-right font-medium text-emerald-700">৳ {{ number_format($row['receive'], 2) }}</td>
                                    <td class="px-6 py-2.5 text-right font-semibold {{ $row['net'] >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                                        ৳ {{ number_format($row['net'], 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <!-- Quick Category Filter Pills -->
        <div class="flex flex-wrap items-center gap-2 mb-4">
            <span class="text-xs font-semibold text-slate-500 mr-1">Category Filter:</span>
            <a href="{{ route('superadmin.other-transactions.show', array_merge(['account' => $account], request()->except('category'))) }}"
                class="rounded-full px-3 py-1 text-xs font-semibold transition {{ $filters['category'] === '' ? 'bg-indigo-600 text-white' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' }}">
                All
            </a>
            @foreach ($categories->pluck('name')->merge($availableCategories)->unique()->sort() as $cat)
                <a href="{{ route('superadmin.other-transactions.show', array_merge(['account' => $account], request()->except('category'), ['category' => $cat])) }}"
                    class="rounded-full px-3 py-1 text-xs font-semibold transition {{ $filters['category'] === $cat ? 'bg-indigo-600 text-white' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' }}">
                    {{ $cat }}
                </a>
            @endforeach
            <a href="{{ route('superadmin.other-transactions.show', array_merge(['account' => $account], request()->except('category'), ['category' => '__uncategorized__'])) }}"
                class="rounded-full px-3 py-1 text-xs font-semibold transition {{ $filters['category'] === '__uncategorized__' ? 'bg-indigo-600 text-white' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' }}">
                Uncategorized
            </a>
        </div>

        <!-- Transactions Table -->
        <div class="rounded-xl border border-slate-200 bg-white shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50/60">
                <h2 class="text-base font-bold text-slate-900">Transaction Ledger</h2>
                <span class="text-xs font-medium text-slate-500">Total {{ $transactions->count() }} entries</span>
            </div>

            @if ($transactions->isEmpty())
                <div class="p-8 text-center text-sm text-slate-500">
                    No transactions found for the selected criteria.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500 border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-3">#</th>
                                <th class="px-6 py-3">Date</th>
                                <th class="px-6 py-3">Type</th>
                                <th class="px-6 py-3">Category</th>
                                <th class="px-6 py-3">Description</th>
                                <th class="px-6 py-3 text-right">Amount</th>
                                <th class="px-6 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($transactions as $index => $transaction)
                                <tr class="hover:bg-slate-50/80">
                                    <td class="px-6 py-3.5 text-slate-400 text-xs">{{ $index + 1 }}</td>
                                    <td class="px-6 py-3.5 whitespace-nowrap text-slate-700">
                                        {{ $transaction->transaction_date ? $transaction->transaction_date->format('d M, Y') : '—' }}
                                    </td>
                                    <td class="px-6 py-3.5 whitespace-nowrap">
                                        @if ($transaction->type === 'expense')
                                            <span class="rounded-full bg-rose-50 border border-rose-200 px-2.5 py-0.5 text-xs font-semibold text-rose-700">Payment</span>
                                        @else
                                            <span class="rounded-full bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">Receive</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3.5 whitespace-nowrap">
                                        @if ($transaction->category)
                                            <span class="rounded-md bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-700">{{ $transaction->category }}</span>
                                        @else
                                            <span class="text-xs text-slate-400">Uncategorized</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3.5 text-slate-800">
                                        {{ $transaction->note ?: '—' }}
                                    </td>
                                    <td class="px-6 py-3.5 whitespace-nowrap text-right font-semibold {{ $transaction->type === 'expense' ? 'text-rose-700' : 'text-emerald-700' }}">
                                        ৳ {{ number_format($transaction->amount, 2) }}
                                    </td>
                                    <td class="px-6 py-3.5 whitespace-nowrap text-right">
                                        <div class="inline-flex items-center gap-3">
                                            <a href="{{ route('superadmin.other-transactions.voucher', [$account, $transaction]) }}" target="_blank"
                                                class="text-xs font-semibold text-emerald-600 hover:text-emerald-800">
                                                Voucher
                                            </a>
                                            <button type="button"
                                                onclick="openEditModal({{ $transaction->id }}, '{{ $transaction->type }}', {{ json_encode($transaction->category ?? '') }}, '{{ $transaction->amount }}', '{{ $transaction->transaction_date ? $transaction->transaction_date->format('Y-m-d') : '' }}', {{ json_encode($transaction->note ?? '') }})"
                                                class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                                                Edit
                                            </button>
                                            <form method="POST"
                                                action="{{ route('superadmin.other-transactions.transactions.destroy', [$account, $transaction]) }}"
                                                onsubmit="return confirm('Delete this transaction?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-800">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <!-- Edit Transaction Modal -->
    <div id="editModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
        <div class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl border border-slate-200">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-slate-900">Edit Transaction</h3>
                <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
            </div>

            <form id="editTransactionForm" method="POST" action="" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="edit_type" class="block text-xs font-semibold text-slate-700 mb-1.5">Type *</label>
                    <select id="edit_type" name="type" required
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                        <option value="expense">Payment</option>
                        <option value="receive">Receive</option>
                    </select>
                </div>

                <div>
                    <label for="edit_category" class="block text-xs font-semibold text-slate-700 mb-1.5">Category</label>
                    <select id="edit_category" name="category"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                        <option value="">-- Select Category --</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="edit_amount" class="block text-xs font-semibold text-slate-700 mb-1.5">Amount *</label>
                    <input type="number" step="0.01" min="0.01" id="edit_amount" name="amount" required
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                </div>

                <div>
                    <label for="edit_transaction_date" class="block text-xs font-semibold text-slate-700 mb-1.5">Date (Optional)</label>
                    <input type="date" id="edit_transaction_date" name="transaction_date"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                </div>

                <div>
                    <label for="edit_note" class="block text-xs font-semibold text-slate-700 mb-1.5">Description / Note</label>
                    <input type="text" id="edit_note" name="note"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" onclick="closeEditModal()"
                        class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        Cancel
                    </button>
                    <button type="submit"
                        class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditModal(id, type, category, amount, date, note) {
            const form = document.getElementById('editTransactionForm');
            form.action = "{{ url('/superadmin/other-transactions/' . $account->id . '/transactions') }}/" + id;
            document.getElementById('edit_type').value = type;
            document.getElementById('edit_category').value = category || '';
            document.getElementById('edit_amount').value = amount;
            document.getElementById('edit_transaction_date').value = date || '';
            document.getElementById('edit_note').value = note || '';

            const modal = document.getElementById('editModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeEditModal() {
            const modal = document.getElementById('editModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
</body>

</html>
