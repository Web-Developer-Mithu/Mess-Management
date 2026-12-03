<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $account->name }} — Mithu's Transaction With Others</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 py-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <a href="{{ route('superadmin.other-transactions.index') }}"
                class="inline-flex items-center gap-2 text-sm font-semibold text-indigo-300 hover:text-white">
                ← সকল হিসাবে ফিরুন
            </a>
            <div class="flex items-center gap-2">
                <a href="{{ route('superadmin.other-transactions.edit', $account) }}"
                    class="rounded-xl bg-white/10 px-4 py-2 text-xs font-bold text-slate-200 hover:bg-white/20">
                    তথ্য / লোগো এডিট করুন
                </a>
                <form method="POST" action="{{ route('superadmin.other-transactions.destroy', $account) }}"
                    onsubmit="return confirm('আপনি কি নিশ্চিতভাবে এই হিসাব এবং এর সকল লেনদেন মুছে ফেলতে চান?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="rounded-xl bg-rose-500/20 border border-rose-500/30 px-4 py-2 text-xs font-bold text-rose-300 hover:bg-rose-500 hover:text-white transition">
                        হিসাব মুছুন
                    </button>
                </form>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm font-semibold text-emerald-300">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-rose-500/30 bg-rose-500/10 p-4 text-sm text-rose-200">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Account Header -->
        <div class="rounded-2xl border border-white/10 bg-white/5 p-6 mb-6 flex flex-col sm:flex-row sm:items-center gap-5">
            @if ($account->logo_path)
                <img src="{{ asset('storage/' . $account->logo_path) }}" alt="{{ $account->name }}"
                    class="w-20 h-20 rounded-2xl object-cover border border-white/15 shrink-0">
            @else
                <div class="w-20 h-20 rounded-2xl bg-indigo-500/20 border border-indigo-400/30 flex items-center justify-center text-3xl font-black text-indigo-300 shrink-0">
                    {{ mb_substr($account->name, 0, 1) }}
                </div>
            @endif
            <div class="flex-1 min-w-0">
                <span class="inline-block rounded-full px-3 py-0.5 text-xs font-bold uppercase tracking-wide {{ $account->type === 'organization' ? 'bg-sky-500/20 text-sky-300' : 'bg-amber-500/20 text-amber-300' }}">
                    {{ $account->type === 'organization' ? 'প্রতিষ্ঠান' : 'ব্যক্তি' }}
                </span>
                <h1 class="mt-1.5 text-2xl font-black text-white">{{ $account->name }}</h1>
                @if ($account->address)
                    <p class="text-sm text-slate-400 mt-1">{{ $account->address }}</p>
                @endif
            </div>
        </div>

        <!-- Summary -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            <div class="rounded-2xl border border-rose-500/20 bg-rose-500/10 p-5">
                <div class="text-xs font-bold uppercase tracking-wider text-rose-300">মোট খরচ (Expense)</div>
                <div class="mt-2 text-2xl font-black text-rose-200">৳ {{ number_format($totalExpense, 2) }}</div>
            </div>
            <div class="rounded-2xl border border-emerald-500/20 bg-emerald-500/10 p-5">
                <div class="text-xs font-bold uppercase tracking-wider text-emerald-300">মোট রিসিভ (Receive)</div>
                <div class="mt-2 text-2xl font-black text-emerald-200">৳ {{ number_format($totalReceive, 2) }}</div>
            </div>
            <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                <div class="text-xs font-bold uppercase tracking-wider text-slate-300">নিট ব্যালেন্স (Receive - Expense)</div>
                <div class="mt-2 text-2xl font-black {{ $netBalance >= 0 ? 'text-emerald-300' : 'text-rose-300' }}">
                    ৳ {{ number_format($netBalance, 2) }}
                </div>
            </div>
        </div>

        <!-- Add Transaction Form -->
        <div class="rounded-2xl border border-white/10 bg-white/5 p-6 mb-6">
            <h2 class="text-lg font-bold text-white mb-4">নতুন লেনদেন যোগ করুন</h2>
            <form method="POST" action="{{ route('superadmin.other-transactions.transactions.store', $account) }}"
                class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
                @csrf

                <div>
                    <label for="type" class="block text-xs font-bold text-slate-300 mb-1.5">ধরন *</label>
                    <select id="type" name="type" required
                        class="w-full rounded-xl border border-white/15 bg-slate-900 px-3 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
                        <option value="expense" {{ old('type') === 'expense' ? 'selected' : '' }}>খরচ (Expense)</option>
                        <option value="receive" {{ old('type') === 'receive' ? 'selected' : '' }}>রিসিভ (Receive)</option>
                    </select>
                </div>

                <div>
                    <label for="amount" class="block text-xs font-bold text-slate-300 mb-1.5">টাকার পরিমাণ *</label>
                    <input type="number" step="0.01" min="0.01" id="amount" name="amount" value="{{ old('amount') }}" required
                        placeholder="0.00"
                        class="w-full rounded-xl border border-white/15 bg-black/30 px-3 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
                </div>

                <div>
                    <label for="transaction_date" class="block text-xs font-bold text-slate-300 mb-1.5">তারিখ (ঐচ্ছিক)</label>
                    <input type="date" id="transaction_date" name="transaction_date"
                        value="{{ old('transaction_date') }}"
                        class="w-full rounded-xl border border-white/15 bg-black/30 px-3 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
                </div>

                <div>
                    <label for="note" class="block text-xs font-bold text-slate-300 mb-1.5">বিবরণ / নোট</label>
                    <input type="text" id="note" name="note" value="{{ old('note') }}" placeholder="কী বাবদ..."
                        class="w-full rounded-xl border border-white/15 bg-black/30 px-3 py-2.5 text-sm text-white focus:border-indigo-400 focus:outline-none">
                </div>

                <div>
                    <button type="submit"
                        class="w-full rounded-xl bg-emerald-500 px-4 py-2.5 text-sm font-bold text-slate-950 hover:bg-emerald-400 transition">
                        + যোগ করুন
                    </button>
                </div>
            </form>
        </div>

        <!-- Transactions Table -->
        <div class="rounded-2xl border border-white/10 bg-white/5 overflow-hidden">
            <div class="px-6 py-4 border-b border-white/10 flex items-center justify-between">
                <h2 class="text-lg font-bold text-white">লেনদেনের তালিকা</h2>
                <span class="text-xs text-slate-400">মোট {{ $transactions->count() }} টি লেনদেন</span>
            </div>

            @if ($transactions->isEmpty())
                <div class="p-8 text-center text-sm text-slate-400">
                    এখনো কোনো লেনদেন যোগ করা হয়নি।
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-black/30 text-xs uppercase text-slate-400">
                            <tr>
                                <th class="px-6 py-3">তারিখ</th>
                                <th class="px-6 py-3">ধরন</th>
                                <th class="px-6 py-3">বিবরণ</th>
                                <th class="px-6 py-3 text-right">পরিমাণ</th>
                                <th class="px-6 py-3 text-right">অ্যাকশন</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/10">
                            @foreach ($transactions as $transaction)
                                <tr class="hover:bg-white/5">
                                    <td class="px-6 py-3.5 whitespace-nowrap text-slate-300">
                                        {{ $transaction->transaction_date?->format('d M, Y') ?? '—' }}
                                    </td>
                                    <td class="px-6 py-3.5 whitespace-nowrap">
                                        @if ($transaction->type === 'expense')
                                            <span class="rounded-full bg-rose-500/20 px-2.5 py-1 text-xs font-bold text-rose-300">খরচ</span>
                                        @else
                                            <span class="rounded-full bg-emerald-500/20 px-2.5 py-1 text-xs font-bold text-emerald-300">রিসিভ</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3.5 text-slate-300">
                                        {{ $transaction->note ?: '—' }}
                                    </td>
                                    <td class="px-6 py-3.5 whitespace-nowrap text-right font-bold {{ $transaction->type === 'expense' ? 'text-rose-300' : 'text-emerald-300' }}">
                                        ৳ {{ number_format($transaction->amount, 2) }}
                                    </td>
                                    <td class="px-6 py-3.5 whitespace-nowrap text-right">
                                        <form method="POST"
                                            action="{{ route('superadmin.other-transactions.transactions.destroy', [$account, $transaction]) }}"
                                            onsubmit="return confirm('এই লেনদেনটি মুছে ফেলতে চান?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-semibold text-rose-400 hover:text-rose-300">
                                                মুছুন
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</body>

</html>

