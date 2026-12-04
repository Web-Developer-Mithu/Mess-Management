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
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <a href="{{ route('superadmin.dashboard') }}"
                    class="inline-flex items-center gap-1.5 text-sm font-medium text-indigo-600 hover:text-indigo-800 mb-2">
                    ← Back to Super Admin Dashboard
                </a>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                    Mithu's Transaction With Others
                </h1>
                <p class="text-sm text-slate-500 mt-1">
                    Open accounts for organizations or individuals and manage category-wise expenses, receipts, and PDF reports.
                </p>
            </div>
            <a href="{{ route('superadmin.other-transactions.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 transition">
                + Open New Account
            </a>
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
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Accounts</div>
                <div class="mt-2 text-2xl font-bold text-slate-900">{{ $accounts->count() }}</div>
                <div class="mt-1 text-xs text-slate-500">{{ $orgCount }} Organization • {{ $personCount }} Person</div>
            </div>
            <div class="rounded-xl border border-rose-200 bg-rose-50/40 p-5 shadow-sm">
                <div class="text-xs font-semibold uppercase tracking-wider text-rose-600">Total Expense</div>
                <div class="mt-2 text-2xl font-bold text-rose-700">৳ {{ number_format($overallExpense, 2) }}</div>
                <div class="mt-1 text-xs text-rose-600/80">Total Paid / Spent</div>
            </div>
            <div class="rounded-xl border border-emerald-200 bg-emerald-50/40 p-5 shadow-sm">
                <div class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Total Receive</div>
                <div class="mt-2 text-2xl font-bold text-emerald-700">৳ {{ number_format($overallReceive, 2) }}</div>
                <div class="mt-1 text-xs text-emerald-600/80">Total Received</div>
            </div>
            <div class="rounded-xl border {{ $overallBalance >= 0 ? 'border-indigo-200 bg-indigo-50/40' : 'border-amber-200 bg-amber-50/40' }} p-5 shadow-sm">
                <div class="text-xs font-semibold uppercase tracking-wider {{ $overallBalance >= 0 ? 'text-indigo-700' : 'text-amber-700' }}">Overall Net Balance</div>
                <div class="mt-2 text-2xl font-bold {{ $overallBalance >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                    ৳ {{ number_format($overallBalance, 2) }}
                </div>
                <div class="mt-1 text-xs text-slate-500">
                    {{ $overallBalance >= 0 ? 'Net Surplus (Receive > Expense)' : 'Net Due / Spent More' }}
                </div>
            </div>
        </div>

        <!-- Accounts List -->
        @if ($accounts->isEmpty())
            <div class="rounded-xl border border-dashed border-slate-300 bg-white p-12 text-center shadow-sm">
                <p class="text-slate-500 text-sm mb-4">No organization or person accounts have been created yet.</p>
                <a href="{{ route('superadmin.other-transactions.create') }}"
                    class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
                    + Open First Account
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($accounts as $account)
                    @php
                        $expense = (float) ($account->total_expense ?? 0);
                        $receive = (float) ($account->total_receive ?? 0);
                        $balance = $receive - $expense;
                    @endphp
                    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm flex flex-col justify-between hover:border-indigo-300 transition">
                        <div>
                            <div class="flex items-start gap-4">
                                @if ($account->logo_path)
                                    <img src="{{ asset('storage/' . $account->logo_path) }}" alt="{{ $account->name }}"
                                        class="w-14 h-14 rounded-lg object-cover border border-slate-200 shrink-0">
                                @else
                                    <div class="w-14 h-14 rounded-lg bg-indigo-50 border border-indigo-100 flex items-center justify-center text-xl font-bold text-indigo-600 shrink-0">
                                        {{ mb_substr($account->name, 0, 1) }}
                                    </div>
                                @endif
                                <div class="min-w-0 flex-1">
                                    <span class="inline-block rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $account->type === 'organization' ? 'bg-sky-50 text-sky-700 border border-sky-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                        {{ $account->type === 'organization' ? 'Organization' : 'Person' }}
                                    </span>
                                    <h2 class="mt-1 text-lg font-bold text-slate-900 truncate">{{ $account->name }}</h2>
                                    @if ($account->address)
                                        <p class="text-xs text-slate-500 line-clamp-2 mt-0.5">{{ $account->address }}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="mt-5 grid grid-cols-3 gap-2 rounded-lg bg-slate-50 border border-slate-100 p-3 text-center">
                                <div>
                                    <div class="text-[11px] text-rose-600 font-medium">Expense</div>
                                    <div class="text-xs font-bold text-slate-900 mt-0.5">৳{{ number_format($expense, 0) }}</div>
                                </div>
                                <div>
                                    <div class="text-[11px] text-emerald-600 font-medium">Receive</div>
                                    <div class="text-xs font-bold text-slate-900 mt-0.5">৳{{ number_format($receive, 0) }}</div>
                                </div>
                                <div>
                                    <div class="text-[11px] text-slate-500 font-medium">Balance</div>
                                    <div class="text-xs font-bold mt-0.5 {{ $balance >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                                        ৳{{ number_format($balance, 0) }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 flex items-center gap-2">
                            <a href="{{ route('superadmin.other-transactions.show', $account) }}"
                                class="flex-1 text-center rounded-lg bg-indigo-600 px-3 py-2 text-xs font-semibold text-white hover:bg-indigo-700 transition">
                                View Ledger / Update
                            </a>
                            <a href="{{ route('superadmin.other-transactions.edit', $account) }}"
                                class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                                Edit
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</body>

</html>
