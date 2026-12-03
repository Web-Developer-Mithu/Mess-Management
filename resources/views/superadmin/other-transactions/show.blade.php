<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $account->name }} — Mithu's Transaction With Others</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Sans+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', 'Noto Sans Bengali', system-ui, -apple-system, sans-serif; }
    </style>
</head>

<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 py-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <a href="{{ route('superadmin.other-transactions.index') }}"
                class="inline-flex items-center gap-1.5 text-sm font-medium text-indigo-600 hover:text-indigo-800">
                ← সকল হিসাবে ফিরুন
            </a>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('superadmin.other-transactions.pdf', $account) }}" target="_blank"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-700 transition shadow-sm">
                    📄 PDF রিপোর্ট
                </a>
                <a href="{{ route('superadmin.other-transactions.edit', $account) }}"
                    class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                    তথ্য / লোগো এডিট করুন
                </a>
                <form method="POST" action="{{ route('superadmin.other-transactions.destroy', $account) }}"
                    onsubmit="return confirm('আপনি কি নিশ্চিতভাবে এই হিসাব এবং এর সকল লেনদেন মুছে ফেলতে চান?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-600 hover:text-white transition">
                        হিসাব মুছুন
                    </button>
                </form>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                {{ session('success') }}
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
                    {{ $account->type === 'organization' ? 'প্রতিষ্ঠান' : 'ব্যক্তি' }}
                </span>
                <h1 class="mt-1.5 text-2xl font-bold text-slate-900">{{ $account->name }}</h1>
                @if ($account->address)
                    <p class="text-sm text-slate-500 mt-1">{{ $account->address }}</p>
                @endif
            </div>
        </div>

        <!-- Summary -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            <div class="rounded-xl border border-rose-200 bg-white p-5 shadow-sm">
                <div class="text-xs font-semibold uppercase tracking-wider text-rose-600">মোট খরচ (Expense)</div>
                <div class="mt-2 text-2xl font-bold text-rose-700">৳ {{ number_format($totalExpense, 2) }}</div>
            </div>
            <div class="rounded-xl border border-emerald-200 bg-white p-5 shadow-sm">
                <div class="text-xs font-semibold uppercase tracking-wider text-emerald-600">মোট রিসিভ (Receive)</div>
                <div class="mt-2 text-2xl font-bold text-emerald-700">৳ {{ number_format($totalReceive, 2) }}</div>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">নিট ব্যালেন্স (Receive - Expense)</div>
                <div class="mt-2 text-2xl font-bold {{ $netBalance >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                    ৳ {{ number_format($netBalance, 2) }}
                </div>
            </div>
        </div>

        <!-- Add Transaction Form -->
        <div class="rounded-xl border border-slate-200 bg-white p-6 mb-6 shadow-sm">
            <h2 class="text-base font-bold text-slate-900 mb-4">নতুন লেনদেন যোগ করুন</h2>
            <form method="POST" action="{{ route('superadmin.other-transactions.transactions.store', $account) }}"
                class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
                @csrf

                <div>
                    <label for="type" class="block text-xs font-semibold text-slate-700 mb-1.5">ধরন *</label>
                    <select id="type" name="type" required
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                        <option value="expense" {{ old('type') === 'expense' ? 'selected' : '' }}>খরচ (Expense)</option>
                        <option value="receive" {{ old('type') === 'receive' ? 'selected' : '' }}>রিসিভ (Receive)</option>
                    </select>
                </div>

                <div>
                    <label for="amount" class="block text-xs font-semibold text-slate-700 mb-1.5">টাকার পরিমাণ *</label>
                    <input type="number" step="0.01" min="0.01" id="amount" name="amount" value="{{ old('amount') }}" required
                        placeholder="0.00"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                </div>

                <div>
                    <label for="transaction_date" class="block text-xs font-semibold text-slate-700 mb-1.5">তারিখ (ঐচ্ছিক)</label>
                    <input type="date" id="transaction_date" name="transaction_date"
                        value="{{ old('transaction_date') }}"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                </div>

                <div>
                    <label for="note" class="block text-xs font-semibold text-slate-700 mb-1.5">বিবরণ / নোট</label>
                    <input type="text" id="note" name="note" value="{{ old('note') }}" placeholder="কী বাবদ..."
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                </div>

                <div>
                    <button type="submit"
                        class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700 transition">
                        + যোগ করুন
                    </button>
                </div>
            </form>
        </div>

        <!-- Transactions Table -->
        <div class="rounded-xl border border-slate-200 bg-white shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50/60">
                <h2 class="text-base font-bold text-slate-900">লেনদেনের তালিকা</h2>
                <span class="text-xs font-medium text-slate-500">মোট {{ $transactions->count() }} টি লেনদেন</span>
            </div>

            @if ($transactions->isEmpty())
                <div class="p-8 text-center text-sm text-slate-500">
                    এখনো কোনো লেনদেন যোগ করা হয়নি।
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500 border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-3">#</th>
                                <th class="px-6 py-3">তারিখ</th>
                                <th class="px-6 py-3">ধরন</th>
                                <th class="px-6 py-3">বিবরণ</th>
                                <th class="px-6 py-3 text-right">পরিমাণ</th>
                                <th class="px-6 py-3 text-right">অ্যাকশন</th>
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
                                            <span class="rounded-full bg-rose-50 border border-rose-200 px-2.5 py-0.5 text-xs font-semibold text-rose-700">খরচ</span>
                                        @else
                                            <span class="rounded-full bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">রিসিভ</span>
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
                                            <button type="button"
                                                onclick="openEditModal({{ $transaction->id }}, '{{ $transaction->type }}', '{{ $transaction->amount }}', '{{ $transaction->transaction_date ? $transaction->transaction_date->format('Y-m-d') : '' }}', {{ json_encode($transaction->note ?? '') }})"
                                                class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                                                এডিট
                                            </button>
                                            <form method="POST"
                                                action="{{ route('superadmin.other-transactions.transactions.destroy', [$account, $transaction]) }}"
                                                onsubmit="return confirm('এই লেনদেনটি মুছে ফেলতে চান?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-800">
                                                    মুছুন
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
                <h3 class="text-lg font-bold text-slate-900">লেনদেন এডিট করুন</h3>
                <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
            </div>

            <form id="editTransactionForm" method="POST" action="" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="edit_type" class="block text-xs font-semibold text-slate-700 mb-1.5">ধরন *</label>
                    <select id="edit_type" name="type" required
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                        <option value="expense">খরচ (Expense)</option>
                        <option value="receive">রিসিভ (Receive)</option>
                    </select>
                </div>

                <div>
                    <label for="edit_amount" class="block text-xs font-semibold text-slate-700 mb-1.5">টাকার পরিমাণ *</label>
                    <input type="number" step="0.01" min="0.01" id="edit_amount" name="amount" required
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                </div>

                <div>
                    <label for="edit_transaction_date" class="block text-xs font-semibold text-slate-700 mb-1.5">তারিখ (ঐচ্ছিক)</label>
                    <input type="date" id="edit_transaction_date" name="transaction_date"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                </div>

                <div>
                    <label for="edit_note" class="block text-xs font-semibold text-slate-700 mb-1.5">বিবরণ / নোট</label>
                    <input type="text" id="edit_note" name="note"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" onclick="closeEditModal()"
                        class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        বাতিল
                    </button>
                    <button type="submit"
                        class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                        আপডেট করুন
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditModal(id, type, amount, date, note) {
            const form = document.getElementById('editTransactionForm');
            form.action = "{{ url('/superadmin/other-transactions/' . $account->id . '/transactions') }}/" + id;
            document.getElementById('edit_type').value = type;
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
