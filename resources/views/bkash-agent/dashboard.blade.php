<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>বিকাশ এজেন্ট পোর্টাল</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Serif+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body{font-family:'Noto Serif Bengali','Inter',system-ui,sans-serif}
        @media print {
            body{background:#fff!important}
            .no-print{display:none!important}
            .print-report{display:block!important;box-shadow:none!important;border-color:#cbd5e1!important}
        }
    </style>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800">
    <div class="mx-auto max-w-6xl px-4 py-6 sm:py-8">
        <header class="no-print mb-6 flex flex-col gap-4 rounded-2xl bg-slate-900 px-5 py-5 text-white sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="text-xs font-bold uppercase tracking-widest text-pink-300">bKash Agent Portal</div>
                <h1 class="mt-1 text-xl font-bold">স্বাগতম, {{ auth()->user()->name }}</h1>
            </div>
            <div class="flex flex-wrap gap-2">
                @if(session()->has('impersonate_by'))
                    <form method="POST" action="{{ route('bkash-agent.impersonate.leave') }}">@csrf<button class="rounded-lg bg-indigo-600 px-3 py-2 text-xs font-bold">← Super Admin</button></form>
                @endif
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="rounded-lg bg-white/10 px-3 py-2 text-xs font-bold">লগআউট</button></form>
            </div>
        </header>

        <section class="no-print mb-6 overflow-hidden rounded-2xl border border-indigo-100 bg-gradient-to-br from-white via-indigo-50 to-sky-50 p-4 shadow-sm sm:p-6">
            <div class="mb-4 flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-indigo-600">সামগ্রিক আর্থিক সারাংশ</p>
                    <h2 class="mt-1 text-lg font-black text-slate-900">মূলধন, লাভ/ক্ষতি ও বর্তমান মোট</h2>
                </div>
                <p class="text-xs text-slate-500">
                    @if($summaryReport)
                        সর্বশেষ রিপোর্ট: {{ $summaryReport->report_date->format('d M Y') }}
                    @else
                        প্রথম রিপোর্ট জমা হলে সারাংশ এখানে দেখা যাবে
                    @endif
                </p>
            </div>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                <div class="min-w-0 rounded-xl border border-blue-100 bg-white/90 p-4 shadow-sm">
                    <p class="text-xs font-semibold text-slate-500">মোট মূলধন (সব ডিপোজিট)</p>
                    <p class="mt-2 break-words text-2xl font-black text-blue-700 sm:text-3xl">৳{{ number_format($totalDepositsInMinorUnits / 100, 2) }}</p>
                    <p class="mt-1 text-[11px] text-slate-400">এ পর্যন্ত জমা দেওয়া মূলধন</p>
                </div>
                <div class="min-w-0 rounded-xl border {{ $totalProfitLoss >= 0 ? 'border-emerald-100 bg-emerald-50/80' : 'border-rose-100 bg-rose-50/80' }} p-4 shadow-sm">
                    <p class="text-xs font-semibold {{ $totalProfitLoss >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">সামগ্রিক {{ $totalProfitLoss >= 0 ? 'লাভ' : 'লস' }}</p>
                    <p class="mt-2 break-words text-2xl font-black {{ $totalProfitLoss >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">৳{{ number_format(abs($totalProfitLoss), 2) }}</p>
                    <p class="mt-1 text-[11px] {{ $totalProfitLoss >= 0 ? 'text-emerald-700/70' : 'text-rose-700/70' }}">মোট ব্যালেন্স থেকে ডিপোজিটকৃত মূলধন বাদে</p>
                </div>
                <div class="min-w-0 rounded-xl border border-indigo-100 bg-indigo-600 p-4 text-white shadow-sm">
                    <p class="text-xs font-semibold text-indigo-100">টোটাল মূলধন / বর্তমান মোট</p>
                    <p class="mt-2 break-words text-2xl font-black sm:text-3xl">৳{{ number_format($totalCurrentBalanceInMinorUnits / 100, 2) }}</p>
                    <p class="mt-1 text-[11px] text-indigo-100">সব একাউন্টের ব্যালেন্স + হ্যান্ড ক্যাশ</p>
                </div>
            </div>
        </section>

        @if(session('success'))
            <div class="no-print mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="no-print mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
        @endif

        <section class="no-print mb-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="mb-4">
                <h2 class="text-lg font-bold text-slate-900">আমার এজেন্ট ও পারসোনাল একাউন্ট</h2>
                <p class="mt-1 text-xs text-slate-500">প্রথমে একাউন্টের নাম, নম্বর ও ধরন সংরক্ষণ করুন। এগুলো আপনার দিনের রিপোর্টে ব্যবহার হবে।</p>
            </div>
            <form method="POST" action="{{ route('bkash-agent.accounts.store') }}" class="mb-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-4 items-end">
                @csrf
                <div>
                    <label class="mb-1 block text-xs font-bold text-slate-600">একাউন্টের নাম *</label>
                    <input name="account_name" required maxlength="255" value="{{ old('account_name') }}" placeholder="যেমন: দোকানের এজেন্ট একাউন্ট" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold text-slate-600">একাউন্ট নম্বর *</label>
                    <input name="account_number" required maxlength="32" value="{{ old('account_number') }}" placeholder="01XXXXXXXXX" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold text-slate-600">একাউন্টের ধরন *</label>
                    <select name="account_type" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                        <option value="">ধরন নির্বাচন করুন</option>
                        <option value="agent" @selected(old('account_type') === 'agent')>এজেন্ট</option>
                        <option value="personal" @selected(old('account_type') === 'personal')>পারসোনাল</option>
                    </select>
                </div>
                <button class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-indigo-700">+ একাউন্ট তৈরি</button>
            </form>

            <div class="grid gap-3 md:grid-cols-2">
                @forelse($agentAccounts as $account)
                    <details class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-3">
                            <span class="min-w-0">
                                <span class="block truncate text-sm font-bold text-slate-800">{{ $account->account_name }}</span>
                                <span class="mt-0.5 block text-xs text-slate-500">{{ $account->account_number }} · {{ $account->account_type === 'agent' ? 'এজেন্ট' : 'পারসোনাল' }}</span>
                            </span>
                            <span class="shrink-0 rounded-full bg-white px-2.5 py-1 text-[11px] font-bold text-indigo-700">সম্পাদনা</span>
                        </summary>
                        <form method="POST" action="{{ route('bkash-agent.accounts.update', $account) }}" class="mt-4 grid gap-2 sm:grid-cols-3">
                            @csrf @method('PUT')
                            <input name="account_name" required maxlength="255" value="{{ $account->account_name }}" aria-label="একাউন্টের নাম" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <input name="account_number" required maxlength="32" value="{{ $account->account_number }}" aria-label="একাউন্ট নম্বর" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <select name="account_type" required aria-label="একাউন্টের ধরন" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                <option value="agent" @selected($account->account_type === 'agent')>এজেন্ট</option>
                                <option value="personal" @selected($account->account_type === 'personal')>পারসোনাল</option>
                            </select>
                            <button class="rounded-lg bg-slate-800 px-3 py-2 text-xs font-bold text-white">তথ্য আপডেট</button>
                        </form>
                        <form method="POST" action="{{ route('bkash-agent.accounts.destroy', $account) }}" class="mt-2" onsubmit="return confirm('একাউন্টটি সরাতে চান? আগের রিপোর্টের তথ্য থাকবে।')">
                            @csrf @method('DELETE')
                            <button class="rounded-lg border border-rose-200 px-3 py-2 text-xs font-bold text-rose-700">একাউন্ট সরান</button>
                        </form>
                    </details>
                @empty
                    <p class="rounded-xl border border-dashed border-slate-300 p-4 text-sm text-slate-500 md:col-span-2">দৈনিক রিপোর্ট শুরু করতে উপরে প্রথম একাউন্টটি তৈরি করুন।</p>
                @endforelse
            </div>
        </section>

        <div class="grid gap-6 lg:grid-cols-[minmax(0,1.15fr)_minmax(280px,.85fr)]">
            <section class="no-print rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="mb-4 text-lg font-bold text-slate-900">দৈনিক হিসাব</h2>
                <form method="POST" action="{{ route('bkash-agent.reports.store') }}">
                    @csrf
                    <div class="mb-4 grid gap-3 sm:grid-cols-3">
                        <div>
                            <label class="mb-1 block text-xs font-bold text-slate-600">তারিখ *</label>
                            <input type="date" name="report_date" value="{{ old('report_date', $selectedDate) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-bold text-slate-600">মুলধন ডিপোজিট *</label>
                            <input type="number" step="0.01" min="0" name="capital_deposit" value="{{ old('capital_deposit', $report->capital_deposit ?? 0) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-bold text-slate-600">হ্যান্ড ক্যাশ *</label>
                            <input type="number" step="0.01" min="0" name="hand_cash" value="{{ old('hand_cash', $report->hand_cash ?? 0) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="text-sm font-bold text-slate-800">প্রতিটি একাউন্টের দিনের শেষ ব্যালেন্স</label>
                    </div>
                    @if($agentAccounts->isEmpty())
                        <p class="rounded-xl border border-amber-200 bg-amber-50 p-3 text-xs text-amber-800">রিপোর্ট দেওয়ার আগে উপরের অংশ থেকে অন্তত একটি একাউন্ট তৈরি করুন।</p>
                    @else
                        <div class="space-y-2">
                            @foreach($agentAccounts as $account)
                                @php($balanceEntry = $report?->accounts->firstWhere('agent_account_id', $account->id))
                                <label class="grid grid-cols-[minmax(0,1fr)_130px] items-center gap-2 rounded-xl border border-slate-200 p-3">
                                    <span class="min-w-0">
                                        <span class="block truncate text-sm font-bold text-slate-800">{{ $account->account_name }}</span>
                                        <span class="block text-xs text-slate-500">{{ $account->account_number }} · {{ $account->account_type === 'agent' ? 'এজেন্ট' : 'পারসোনাল' }}</span>
                                    </span>
                                    <input type="number" step="0.01" min="0" required name="account_balances[{{ $account->id }}]" value="{{ old('account_balances.'.$account->id, $balanceEntry->amount ?? 0) }}" placeholder="ক্লোজিং টাকা" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                </label>
                            @endforeach
                        </div>
                    @endif

                    <div class="mt-4">
                        <label class="mb-1 block text-xs font-bold text-slate-600">নোট (ঐচ্ছিক)</label>
                        <textarea name="notes" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" placeholder="আজকের হিসাব বা বিশেষ নোট">{{ old('notes', $report->notes ?? '') }}</textarea>
                    </div>
                    <button @disabled($agentAccounts->isEmpty()) class="mt-4 w-full rounded-xl bg-indigo-600 px-5 py-3 text-sm font-bold text-white hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-50">দিনশেষের হিসাব সেভ করুন</button>
                </form>
            </section>

            <aside class="space-y-6">
                <section class="no-print rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="mb-3 text-sm font-bold text-slate-900">পাসওয়ার্ড পরিবর্তন</h2>
                    <form method="POST" action="{{ route('bkash-agent.password.update') }}" class="space-y-2">
                        @csrf @method('PUT')
                        <input type="password" name="current_password" required placeholder="বর্তমান পাসওয়ার্ড" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <input type="password" name="password" required minlength="6" placeholder="নতুন পাসওয়ার্ড" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <input type="password" name="password_confirmation" required placeholder="পাসওয়ার্ড পুনরায় লিখুন" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <button class="w-full rounded-lg bg-slate-800 px-4 py-2 text-xs font-bold text-white">পাসওয়ার্ড আপডেট</button>
                    </form>
                </section>
                <section class="no-print rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="mb-3 text-sm font-bold text-slate-900">সাম্প্রতিক হিসাব</h2>
                    <div class="space-y-2">
                        @forelse($reports as $item)
                            <a href="{{ route('bkash-agent.dashboard', ['date' => $item->report_date->toDateString()]) }}" class="block rounded-xl border border-slate-200 p-3 hover:border-indigo-300 hover:bg-indigo-50/40">
                                <div class="flex justify-between text-xs"><b>{{ $item->report_date->format('d M Y') }}</b><b class="{{ $reportProfits[$item->id] >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">লাভ/ক্ষতি ৳{{ number_format($reportProfits[$item->id],2) }}</b></div>
                                <div class="mt-1 text-[11px] text-slate-500">মুলধন ৳{{ number_format((float)$item->capital_deposit,2) }} · ক্লোজিং ৳{{ number_format($item->closingBalance(),2) }}</div>
                            </a>
                        @empty
                            <p class="text-xs text-slate-400">এখনও হিসাব নেই।</p>
                        @endforelse
                    </div>
                    <div class="mt-3">{{ $reports->links() }}</div>
                </section>
            </aside>
        </div>
        @if($report)
            <section class="print-report mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-3 border-b border-slate-200 pb-4 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-indigo-600">দিনশেষের আর্থিক রিপোর্ট</p>
                        <h2 class="mt-1 text-xl font-black text-slate-900">{{ auth()->user()->name }}</h2>
                        <p class="mt-1 text-sm text-slate-500">{{ $report->report_date->format('d M Y') }}</p>
                    </div>
                    <button type="button" onclick="window.print()" class="no-print rounded-lg bg-slate-800 px-4 py-2 text-xs font-bold text-white">রিপোর্ট প্রিন্ট / PDF</button>
                </div>
                <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-xl bg-blue-50 p-3"><span class="block text-xs text-blue-700">নতুন মূলধন</span><b class="mt-1 block text-lg">৳{{ number_format((float)$report->capital_deposit,2) }}</b></div>
                    <div class="rounded-xl bg-amber-50 p-3"><span class="block text-xs text-amber-700">হ্যান্ড ক্যাশ</span><b class="mt-1 block text-lg">৳{{ number_format((float)$report->hand_cash,2) }}</b></div>
                    <div class="rounded-xl bg-slate-100 p-3"><span class="block text-xs text-slate-600">মোট ক্লোজিং ব্যালেন্স</span><b class="mt-1 block text-lg">৳{{ number_format($report->closingBalance(),2) }}</b></div>
                    <div class="{{ $reportProfit >= 0 ? 'bg-emerald-50 text-emerald-800' : 'bg-rose-50 text-rose-800' }} rounded-xl p-3"><span class="block text-xs">দিনের লাভ / ক্ষতি</span><b class="mt-1 block text-lg">৳{{ number_format($reportProfit,2) }}</b></div>
                </div>
                <div class="mt-5 overflow-x-auto">
                    <table class="w-full min-w-[560px] text-left text-sm">
                        <thead><tr class="border-b border-slate-200 text-xs text-slate-500"><th class="py-2 pr-3">একাউন্ট</th><th class="py-2 pr-3">নম্বর</th><th class="py-2 pr-3">ধরন</th><th class="py-2 text-right">ক্লোজিং ব্যালেন্স</th></tr></thead>
                        <tbody>
                            @foreach($report->accounts as $entry)
                                <tr class="border-b border-slate-100"><td class="py-2 pr-3 font-semibold">{{ $entry->account_name }}</td><td class="py-2 pr-3">{{ $entry->account_number ?: '—' }}</td><td class="py-2 pr-3">{{ $entry->account_type === 'agent' ? 'এজেন্ট' : ($entry->account_type === 'personal' ? 'পারসোনাল' : '—') }}</td><td class="py-2 text-right font-bold">৳{{ number_format((float)$entry->amount,2) }}</td></tr>
                            @endforeach
                            <tr class="border-b border-slate-100"><td class="py-2 pr-3 font-semibold">হ্যান্ড ক্যাশ</td><td class="py-2 pr-3">—</td><td class="py-2 pr-3">নগদ</td><td class="py-2 text-right font-bold">৳{{ number_format((float)$report->hand_cash,2) }}</td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="mt-4 border-t border-slate-200 pt-3 text-xs text-slate-500">
                    <p>আগের রিপোর্টের ক্লোজিং: ৳{{ number_format($reportPreviousClosing,2) }}</p>
                    <p class="mt-1">লাভ/ক্ষতি = বর্তমান ক্লোজিং − আগের ক্লোজিং − আজকের নতুন মূলধন</p>
                    @if($report->notes)<p class="mt-2 text-slate-700">নোট: {{ $report->notes }}</p>@endif
                </div>
            </section>
        @endif
    </div>
</body>
</html>
