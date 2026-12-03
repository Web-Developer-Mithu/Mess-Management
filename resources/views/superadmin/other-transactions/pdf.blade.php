<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ledger PDF Report — {{ $account->name }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
        @media print {
            .no-print { display: none !important; }
            body { background: #ffffff !important; }
            .print-container { box-shadow: none !important; border: none !important; padding: 0 !important; }
        }
    </style>
</head>

<body class="bg-slate-100 text-slate-900 antialiased py-8 px-4">
    <div class="max-w-4xl mx-auto">
        <div class="no-print flex items-center justify-between mb-4">
            <a href="{{ route('superadmin.other-transactions.show', array_merge(['account' => $account], request()->query())) }}"
                class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                ← Back to Account
            </a>
            <button onclick="window.print()"
                class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 transition">
                🖨️ Print / Save as PDF
            </button>
        </div>

        <div class="print-container rounded-xl border border-slate-200 bg-white p-8 shadow-sm">
            <!-- Report Header -->
            <div class="flex items-start justify-between border-b border-slate-200 pb-6 mb-6">
                <div class="flex items-center gap-4">
                    @if ($account->logo_path)
                        <img src="{{ asset('storage/' . $account->logo_path) }}" alt="{{ $account->name }}"
                            class="w-16 h-16 rounded-lg object-cover border border-slate-200">
                    @endif
                    <div>
                        <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                            {{ $account->type === 'organization' ? 'Organization' : 'Person' }} — Transaction Ledger Report
                        </div>
                        <h1 class="text-2xl font-bold text-slate-900 mt-0.5">{{ $account->name }}</h1>
                        @if ($account->address)
                            <p class="text-sm text-slate-600 mt-0.5">{{ $account->address }}</p>
                        @endif
                    </div>
                </div>
                <div class="text-right text-xs text-slate-500 space-y-1">
                    <div>Generated: <span class="font-semibold text-slate-800">{{ now()->format('d M, Y') }}</span></div>
                    @if ($filters['category'] !== '')
                        <div>Category: <span class="font-semibold text-slate-800">{{ $filters['category'] === '__uncategorized__' ? 'Uncategorized' : $filters['category'] }}</span></div>
                    @endif
                    @if ($filters['month'] !== '')
                        <div>Month: <span class="font-semibold text-slate-800">{{ \Carbon\Carbon::createFromFormat('Y-m', $filters['month'])->format('F Y') }}</span></div>
                    @endif
                    @if ($filters['from_date'] !== '' || $filters['to_date'] !== '')
                        <div>Period: <span class="font-semibold text-slate-800">{{ $filters['from_date'] ?: 'Start' }} to {{ $filters['to_date'] ?: 'Present' }}</span></div>
                    @endif
                </div>
            </div>

            <!-- Summary -->
            <div class="grid grid-cols-3 gap-4 mb-6">
                <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                    <div class="text-xs font-semibold text-slate-500">Total Expense</div>
                    <div class="text-lg font-bold text-rose-700 mt-1">৳ {{ number_format($totalExpense, 2) }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                    <div class="text-xs font-semibold text-slate-500">Total Receive</div>
                    <div class="text-lg font-bold text-emerald-700 mt-1">৳ {{ number_format($totalReceive, 2) }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                    <div class="text-xs font-semibold text-slate-500">Net Balance</div>
                    <div class="text-lg font-bold {{ $netBalance >= 0 ? 'text-emerald-700' : 'text-rose-700' }} mt-1">
                        ৳ {{ number_format($netBalance, 2) }}
                    </div>
                </div>
            </div>

            <!-- Category Summary -->
            @if ($categorySummary->isNotEmpty())
                <div class="mb-6">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Category-wise Summary</h2>
                    <table class="w-full text-left text-xs border-collapse border border-slate-200">
                        <thead class="bg-slate-50 text-slate-600 uppercase">
                            <tr>
                                <th class="py-2 px-3 border-b border-slate-200">Category</th>
                                <th class="py-2 px-3 border-b border-slate-200 text-center">Entries</th>
                                <th class="py-2 px-3 border-b border-slate-200 text-right">Expense (৳)</th>
                                <th class="py-2 px-3 border-b border-slate-200 text-right">Receive (৳)</th>
                                <th class="py-2 px-3 border-b border-slate-200 text-right">Net (৳)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @foreach ($categorySummary as $row)
                                <tr>
                                    <td class="py-1.5 px-3 font-medium text-slate-800">{{ $row['category'] }}</td>
                                    <td class="py-1.5 px-3 text-center text-slate-500">{{ $row['count'] }}</td>
                                    <td class="py-1.5 px-3 text-right text-rose-700">{{ number_format($row['expense'], 2) }}</td>
                                    <td class="py-1.5 px-3 text-right text-emerald-700">{{ number_format($row['receive'], 2) }}</td>
                                    <td class="py-1.5 px-3 text-right font-semibold {{ $row['net'] >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                                        {{ number_format($row['net'], 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            <!-- Transactions Table -->
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Detailed Transactions</h2>
            <table class="w-full text-left text-sm border-collapse">
                <thead>
                    <tr class="border-b-2 border-slate-300 text-xs font-semibold uppercase text-slate-600">
                        <th class="py-2.5 pr-3">#</th>
                        <th class="py-2.5 px-3">Date</th>
                        <th class="py-2.5 px-3">Type</th>
                        <th class="py-2.5 px-3">Category &amp; Note</th>
                        <th class="py-2.5 pl-3 text-right">Amount (৳)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach ($transactions as $index => $transaction)
                        <tr>
                            <td class="py-2.5 pr-3 text-slate-500 align-top">{{ $index + 1 }}</td>
                            <td class="py-2.5 px-3 whitespace-nowrap text-slate-700 align-top">
                                {{ $transaction->transaction_date ? $transaction->transaction_date->format('d M, Y') : '—' }}
                            </td>
                            <td class="py-2.5 px-3 whitespace-nowrap font-medium align-top {{ $transaction->type === 'expense' ? 'text-rose-700' : 'text-emerald-700' }}">
                                {{ $transaction->type === 'expense' ? 'Expense' : 'Receive' }}
                            </td>
                            <td class="py-2.5 px-3 align-top">
                                <div class="font-medium text-slate-800">{{ $transaction->category ?: 'Uncategorized' }}</div>
                                @if ($transaction->note)
                                    <div class="text-[11px] text-slate-500 mt-0.5">{{ $transaction->note }}</div>
                                @endif
                            </td>
                            <td class="py-2.5 pl-3 whitespace-nowrap text-right font-semibold align-top {{ $transaction->type === 'expense' ? 'text-rose-700' : 'text-emerald-700' }}">
                                {{ number_format($transaction->amount, 2) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>
