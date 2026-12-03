<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mithu's Transaction With Others — Super Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <a href="{{ route('superadmin.dashboard') }}"
                    class="inline-flex items-center gap-2 text-sm font-semibold text-indigo-300 hover:text-white mb-2">
                    ← Super Admin ড্যাশবোর্ডে ফিরুন
                </a>
                <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight">
                    Mithu's Transaction With Others
                </h1>
                <p class="text-sm text-slate-400 mt-1">
                    প্রতিষ্ঠান বা ব্যক্তির নামে হিসাব খুলুন এবং নিয়মিত খরচ ও রিসিভ আপডেট করুন।
                </p>
            </div>
            <a href="{{ route('superadmin.other-transactions.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-500 px-5 py-3 text-sm font-bold text-slate-950 shadow-lg shadow-emerald-500/20 hover:bg-emerald-400 transition">
                + নতুন হিসাব খুলুন
            </a>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm font-semibold text-emerald-300">
                {{ session('success') }}
            </div>
        @endif

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
            <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                <div class="text-xs font-bold uppercase tracking-wider text-slate-400">মোট হিসাব</div>
                <div class="mt-2 text-2xl font-black text-white">{{ $accounts->count() }} টি</div>
            </div>
            <div class="rounded-2xl border border-rose-500/20 bg-rose-500/10 p-5">
                <div class="text-xs font-bold uppercase tracking-wider text-rose-300">মোট খরচ (Expense)</div>
                <div class="mt-2 text-2xl font-black text-rose-200">৳ {{ number_format($overallExpense, 2) }}</div>
            </div>
            <div class="rounded-2xl border border-emerald-500/20 bg-emerald-500/10 p-5">
                <div class="text-xs font-bold uppercase tracking-wider text-emerald-300">মোট রিসিভ (Receive)</div>
                <div class="mt-2 text-2xl font-black text-emerald-200">৳ {{ number_format($overallReceive, 2) }}</div>
            </div>
        </div>

        <!-- Accounts List -->
        @if ($accounts->isEmpty())
            <div class="rounded-2xl border border-dashed border-white/15 bg-white/5 p-12 text-center">
                <p class="text-slate-400 text-sm mb-4">এখনো কোনো প্রতিষ্ঠান বা ব্যক্তির হিসাব খোলা হয়নি।</p>
                <a href="{{ route('superadmin.other-transactions.create') }}"
                    class="inline-flex items-center gap-2 rounded-xl bg-indigo-500 px-5 py-2.5 text-sm font-bold text-white hover:bg-indigo-400">
                    + প্রথম হিসাব খুলুন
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
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-5 flex flex-col justify-between hover:border-indigo-400/40 transition">
                        <div>
                            <div class="flex items-start gap-4">
                                @if ($account->logo_path)
                                    <img src="{{ asset('storage/' . $account->logo_path) }}" alt="{{ $account->name }}"
                                        class="w-14 h-14 rounded-xl object-cover border border-white/15 shrink-0">
                                @else
                                    <div class="w-14 h-14 rounded-xl bg-indigo-500/20 border border-indigo-400/30 flex items-center justify-center text-xl font-black text-indigo-300 shrink-0">
                                        {{ mb_substr($account->name, 0, 1) }}
                                    </div>
                                @endif
                                <div class="min-w-0 flex-1">
                                    <span class="inline-block rounded-full px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wide {{ $account->type === 'organization' ? 'bg-sky-500/20 text-sky-300' : 'bg-amber-500/20 text-amber-300' }}">
                                        {{ $account->type === 'organization' ? 'প্রতিষ্ঠান' : 'ব্যক্তি' }}
                                    </span>
                                    <h2 class="mt-1 text-lg font-bold text-white truncate">{{ $account->name }}</h2>
                                    @if ($account->address)
                                        <p class="text-xs text-slate-400 line-clamp-2 mt-0.5">{{ $account->address }}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="mt-5 grid grid-cols-3 gap-2 rounded-xl bg-black/30 p-3 text-center">
                                <div>
                                    <div class="text-[11px] text-rose-300 font-semibold">খরচ</div>
                                    <div class="text-xs font-bold text-white mt-0.5">৳{{ number_format($expense, 0) }}</div>
                                </div>
                                <div>
                                    <div class="text-[11px] text-emerald-300 font-semibold">রিসিভ</div>
                                    <div class="text-xs font-bold text-white mt-0.5">৳{{ number_format($receive, 0) }}</div>
                                </div>
                                <div>
                                    <div class="text-[11px] text-slate-300 font-semibold">ব্যালেন্স</div>
                                    <div class="text-xs font-bold mt-0.5 {{ $balance >= 0 ? 'text-emerald-300' : 'text-rose-300' }}">
                                        ৳{{ number_format($balance, 0) }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 flex items-center gap-2">
                            <a href="{{ route('superadmin.other-transactions.show', $account) }}"
                                class="flex-1 text-center rounded-xl bg-indigo-500/20 border border-indigo-400/30 px-3 py-2 text-xs font-bold text-indigo-200 hover:bg-indigo-500 hover:text-white transition">
                                লেনদেন দেখুন / আপডেট করুন
                            </a>
                            <a href="{{ route('superadmin.other-transactions.edit', $account) }}"
                                class="rounded-xl bg-white/10 px-3 py-2 text-xs font-bold text-slate-200 hover:bg-white/20 transition">
                                এডিট
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</body>

</html>

