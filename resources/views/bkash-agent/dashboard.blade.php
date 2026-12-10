<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0f172a">
    <meta name="application-name" content="{{ $agentSettings->organization_name }}">
    <title>{{ $agentSettings->organization_name }} · এজেন্ট হিসাব</title>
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
<body class="min-h-screen bg-slate-100 pb-24 text-slate-800 md:pb-8">
    <div class="mx-auto max-w-6xl px-3 py-4 sm:px-5 sm:py-7">
        @include('bkash-agent.partials.header')
        @include('bkash-agent.partials.navigation', ['current' => 'dashboard'])

        <section id="overview" class="no-print mb-6 scroll-mt-5 overflow-hidden rounded-2xl border border-indigo-100 bg-gradient-to-br from-white via-indigo-50 to-sky-50 p-4 shadow-sm sm:p-6">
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
                    <p class="text-xs font-semibold text-slate-500">মোট মূলধন (নিট)</p>
                    <p class="mt-2 break-words text-2xl font-black text-blue-700 sm:text-3xl">৳{{ number_format($netCapitalInMinorUnits / 100, 2) }}</p>
                    <p class="mt-1 text-[11px] text-slate-400">মোট যোগ − মোট উত্তোলন</p>
                </div>
                <div class="min-w-0 rounded-xl border {{ $totalProfitLoss >= 0 ? 'border-emerald-100 bg-emerald-50/80' : 'border-rose-100 bg-rose-50/80' }} p-4 shadow-sm">
                    <p class="text-xs font-semibold {{ $totalProfitLoss >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">সামগ্রিক {{ $totalProfitLoss >= 0 ? 'লাভ' : 'লস' }}</p>
                    <p class="mt-2 break-words text-2xl font-black {{ $totalProfitLoss >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">৳{{ number_format(abs($totalProfitLoss), 2) }}</p>
                    <p class="mt-1 text-[11px] {{ $totalProfitLoss >= 0 ? 'text-emerald-700/70' : 'text-rose-700/70' }}">নিট সম্পদ থেকে নিট মূলধন বাদে</p>
                </div>
                <div class="min-w-0 rounded-xl border border-indigo-100 bg-indigo-600 p-4 text-white shadow-sm">
                    <p class="text-xs font-semibold text-indigo-100">টোটাল মূলধন / নিট সম্পদ</p>
                    <p class="mt-2 break-words text-2xl font-black sm:text-3xl">৳{{ number_format($totalCurrentBalanceInMinorUnits / 100, 2) }}</p>
                    <p class="mt-1 text-[11px] text-indigo-100">একাউন্ট + ক্যাশ + পাওনা − দেনা</p>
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

        <section id="accounts" class="no-print mb-6 scroll-mt-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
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

        <div id="ledger" class="scroll-mt-5">
        <section class="no-print mb-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="mb-4">
                <h2 class="text-lg font-bold text-slate-900">পাওনা / দেনার ব্যক্তি বা পক্ষ তৈরি</h2>
                <p class="mt-1 text-xs text-slate-500">আগে যার সঙ্গে লেনদেন হবে তার নাম সংরক্ষণ করুন। একই ব্যক্তির কাছে পাওনা ও দেনা দুটোই লেজারে রাখা যাবে।</p>
            </div>
            <form method="POST" action="{{ route('bkash-agent.parties.store') }}" class="mb-5 grid items-end gap-3 sm:grid-cols-2 lg:grid-cols-4">
                @csrf
                <div>
                    <label class="mb-1 block text-xs font-bold text-slate-600">ব্যক্তি/পক্ষের নাম *</label>
                    <input name="name" required maxlength="255" value="{{ old('name') }}" placeholder="নাম লিখুন" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold text-slate-600">মোবাইল নম্বর</label>
                    <input name="phone" maxlength="32" value="{{ old('phone') }}" placeholder="01XXXXXXXXX" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="mb-1 block text-xs font-bold text-slate-600">নোট (ঐচ্ছিক)</label>
                    <input name="notes" maxlength="1000" value="{{ old('notes') }}" placeholder="পরিচয়ের জন্য নোট" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                </div>
                <button class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-indigo-700 sm:col-span-2 lg:col-span-4">+ ব্যক্তি / পক্ষ তৈরি</button>
            </form>

            <div class="grid gap-3 md:grid-cols-2">
                @forelse($parties as $party)
                    @php
                        $partyBalance = $partyBalances->firstWhere('party.id', $party->id);
                    @endphp
                    <details class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-3">
                            <span class="min-w-0">
                                <span class="block truncate text-sm font-bold text-slate-800">{{ $party->name }}</span>
                                <span class="mt-0.5 block text-xs text-slate-500">{{ $party->phone ?: 'নম্বর দেওয়া হয়নি' }}</span>
                            </span>
                            <span class="shrink-0 rounded-full bg-white px-2.5 py-1 text-[11px] font-bold text-indigo-700">তথ্য / ব্যালেন্স</span>
                        </summary>
                        <div class="mt-3 grid grid-cols-2 gap-2 text-xs">
                            <div class="rounded-lg bg-emerald-50 p-2 text-emerald-800">আমার পাওনা <b class="block">৳{{ number_format(($partyBalance->receivable ?? 0) / 100, 2) }}</b></div>
                            <div class="rounded-lg bg-rose-50 p-2 text-rose-800">আমার দেনা <b class="block">৳{{ number_format(($partyBalance->payable ?? 0) / 100, 2) }}</b></div>
                        </div>
                        <form method="POST" action="{{ route('bkash-agent.parties.update', $party) }}" class="mt-3 grid gap-2 sm:grid-cols-2">
                            @csrf @method('PUT')
                            <input name="name" required maxlength="255" value="{{ $party->name }}" aria-label="ব্যক্তি/পক্ষের নাম" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <input name="phone" maxlength="32" value="{{ $party->phone }}" aria-label="মোবাইল নম্বর" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <input name="notes" maxlength="1000" value="{{ $party->notes }}" aria-label="নোট" placeholder="নোট" class="rounded-lg border border-slate-300 px-3 py-2 text-sm sm:col-span-2">
                            <button class="rounded-lg bg-slate-800 px-3 py-2 text-xs font-bold text-white">তথ্য আপডেট</button>
                        </form>
                        @if($party->ledger_entries_count === 0)
                            <form method="POST" action="{{ route('bkash-agent.parties.destroy', $party) }}" class="mt-2" onsubmit="return confirm('পক্ষটি সরাতে চান?')">
                                @csrf @method('DELETE')
                                <button class="rounded-lg border border-rose-200 px-3 py-2 text-xs font-bold text-rose-700">পক্ষ সরান</button>
                            </form>
                        @else
                            <p class="mt-2 text-[11px] text-slate-500">লেনদেনের ইতিহাস থাকায় পক্ষটি মোছা যাবে না।</p>
                        @endif
                    </details>
                @empty
                    <p class="rounded-xl border border-dashed border-slate-300 p-4 text-sm text-slate-500 md:col-span-2">লেনদেন শুরু করার আগে উপরে ব্যক্তি বা পক্ষ তৈরি করুন।</p>
                @endforelse
            </div>
        </section>

        <section class="no-print mb-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">তারিখভিত্তিক পাওনা / দেনার লেজার</h2>
                    <p class="mt-1 text-xs text-slate-500">পাওনা বাড়া/আদায় এবং দেনা বাড়া/পরিশোধ আলাদা এন্ট্রি করুন।</p>
                </div>
                <form method="GET" action="{{ route('bkash-agent.dashboard') }}" class="flex items-end gap-2">
                    <div>
                        <label class="mb-1 block text-xs font-bold text-slate-600">লেজারের তারিখ</label>
                        <input type="date" name="date" value="{{ $selectedDate }}" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <button class="rounded-lg bg-slate-800 px-3 py-2 text-xs font-bold text-white">দেখুন</button>
                </form>
            </div>

            <form method="POST" action="{{ route('bkash-agent.ledger.store') }}" class="grid items-end gap-3 rounded-xl border border-indigo-100 bg-indigo-50/60 p-4 sm:grid-cols-2 lg:grid-cols-5">
                @csrf
                <div>
                    <label class="mb-1 block text-xs font-bold text-slate-600">তারিখ *</label>
                    <input type="date" name="entry_date" value="{{ old('entry_date', $selectedDate) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold text-slate-600">ব্যক্তি / পক্ষ *</label>
                    <select name="party_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="">পক্ষ নির্বাচন করুন</option>
                        @foreach($parties as $party)
                            <option value="{{ $party->id }}" {{ old('party_id') == $party->id ? 'selected' : '' }}>{{ $party->name }}{{ $party->phone ? ' · '.$party->phone : '' }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold text-slate-600">লেনদেনের ধরন *</label>
                    <select name="transaction_type" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="receivable_increase" {{ old('transaction_type') === 'receivable_increase' ? 'selected' : '' }}>আমার পাওনা বাড়ল</option>
                        <option value="receivable_decrease" {{ old('transaction_type') === 'receivable_decrease' ? 'selected' : '' }}>পাওনা আদায়</option>
                        <option value="payable_increase" {{ old('transaction_type') === 'payable_increase' ? 'selected' : '' }}>আমার দেনা বাড়ল</option>
                        <option value="payable_decrease" {{ old('transaction_type') === 'payable_decrease' ? 'selected' : '' }}>দেনা পরিশোধ</option>
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold text-slate-600">টাকার পরিমাণ *</label>
                    <input type="number" step="0.01" min="0.01" name="amount" value="{{ old('amount') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold text-slate-600">বিবরণ</label>
                    <input name="description" maxlength="1000" value="{{ old('description') }}" placeholder="লেনদেনের কারণ" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <button @disabled($parties->isEmpty()) class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-50 sm:col-span-2 lg:col-span-5">+ লেজার এন্ট্রি সংরক্ষণ</button>
            </form>

            <div class="mt-5">
                <h3 class="mb-2 text-sm font-bold text-slate-800">{{ \Carbon\Carbon::parse($selectedDate)->format('d M Y') }} তারিখের লেনদেন</h3>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[700px] text-left text-sm">
                        <thead><tr class="border-b border-slate-200 text-xs text-slate-500"><th class="py-2 pr-3">সময়/পক্ষ</th><th class="py-2 pr-3">লেনদেন</th><th class="py-2 pr-3">বিবরণ</th><th class="py-2 text-right">টাকা</th><th class="no-print py-2 text-right">অ্যাকশন</th></tr></thead>
                        <tbody>
                            @forelse($ledgerEntries as $entry)
                                <tr class="border-b border-slate-100">
                                    <td class="py-2 pr-3"><b>{{ $entry->party->name }}</b><span class="block text-[11px] text-slate-500">{{ $entry->created_at->format('h:i A') }}</span></td>
                                    <td class="py-2 pr-3">{{ $ledgerTypeLabels[$entry->transaction_type] }}</td>
                                    <td class="py-2 pr-3">{{ $entry->description ?: '—' }}</td>
                                    <td class="py-2 text-right font-bold">৳{{ number_format((float) $entry->amount, 2) }}</td>
                                    <td class="no-print py-2 text-right">
                                        <form method="POST" action="{{ route('bkash-agent.ledger.destroy', $entry) }}" onsubmit="return confirm('এই লেজার এন্ট্রি মুছতে চান?')">
                                            @csrf @method('DELETE')
                                            <button class="rounded border border-rose-200 px-2 py-1 text-xs text-rose-700">মুছুন</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="py-4 text-center text-sm text-slate-500">এই তারিখে কোনো লেনদেন নেই।</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-5">
                <h3 class="mb-2 text-sm font-bold text-slate-800">এই তারিখ পর্যন্ত পক্ষভিত্তিক বকেয়া</h3>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[560px] text-left text-sm">
                        <thead><tr class="border-b border-slate-200 text-xs text-slate-500"><th class="py-2 pr-3">ব্যক্তি / পক্ষ</th><th class="py-2 pr-3">মোবাইল</th><th class="py-2 text-right">আমার পাওনা</th><th class="py-2 text-right">আমার দেনা</th></tr></thead>
                        <tbody>
                            @forelse($partyBalances as $balance)
                                <tr class="border-b border-slate-100">
                                    <td class="py-2 pr-3 font-semibold">{{ $balance->party->name }}</td>
                                    <td class="py-2 pr-3">{{ $balance->party->phone ?: '—' }}</td>
                                    <td class="py-2 text-right font-bold text-emerald-700">৳{{ number_format($balance->receivable / 100, 2) }}</td>
                                    <td class="py-2 text-right font-bold text-rose-700">৳{{ number_format($balance->payable / 100, 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="py-4 text-center text-sm text-slate-500">এখনও কোনো পক্ষ তৈরি করা হয়নি।</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
        </div>

        <div class="grid gap-6 lg:grid-cols-[minmax(0,1.15fr)_minmax(280px,.85fr)]">
            <section id="daily-report" class="no-print scroll-mt-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="mb-4 text-lg font-bold text-slate-900">দৈনিক হিসাব</h2>
                <form method="POST" action="{{ route('bkash-agent.reports.store') }}">
                    @csrf
                    <div class="mb-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                        <div>
                            <label class="mb-1 block text-xs font-bold text-slate-600">তারিখ *</label>
                            <input type="date" name="report_date" value="{{ old('report_date', $selectedDate) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-bold text-slate-600">আগের হ্যান্ড ক্যাশ</label>
                            <div class="rounded-lg bg-slate-100 px-3 py-2.5 text-sm font-bold text-slate-700">৳{{ number_format($previousReport?->hand_cash ?? 0, 2) }}</div>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-bold text-slate-600">হ্যান্ড ক্যাশে মূলধন যোগ</label>
                            <input type="number" step="0.01" min="0" name="hand_cash_capital_added" value="{{ old('hand_cash_capital_added', $report->hand_cash_capital_added ?? 0) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-bold text-slate-600">হ্যান্ড ক্যাশ থেকে মূলধন উত্তোলন</label>
                            <input type="number" step="0.01" min="0" name="hand_cash_capital_withdrawn" value="{{ old('hand_cash_capital_withdrawn', $report->hand_cash_capital_withdrawn ?? 0) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                        </div>
                        <div class="sm:col-span-2 lg:col-span-4">
                            <label class="mb-1 block text-xs font-bold text-slate-600">দিনশেষে হ্যান্ড ক্যাশ</label>
                            <input type="number" step="0.01" min="0" name="hand_cash" value="{{ old('hand_cash', $report->hand_cash ?? $previousReport?->hand_cash ?? 0) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="text-sm font-bold text-slate-800">একাউন্টভিত্তিক মূলধন ও দিনশেষের ব্যালেন্স</label>
                    </div>
                    @if($agentAccounts->isEmpty())
                        <p class="rounded-xl border border-amber-200 bg-amber-50 p-3 text-xs text-amber-800">রিপোর্ট দেওয়ার আগে উপরের অংশ থেকে অন্তত একটি একাউন্ট তৈরি করুন।</p>
                    @else
                        <div class="space-y-2">
                            @foreach($agentAccounts as $account)
                                @php
                                    $balanceEntry = $report?->accounts->firstWhere('agent_account_id', $account->id);
                                    $openingEntry = $previousReport?->accounts->firstWhere('agent_account_id', $account->id);
                                    $openingBalance = $openingEntry->amount ?? 0;
                                @endphp
                                <div class="rounded-xl border border-slate-200 p-3">
                                    <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                                        <div>
                                            <span class="block text-sm font-bold text-slate-800">{{ $account->account_name }}</span>
                                            <span class="block text-xs text-slate-500">{{ $account->account_number }} · {{ $account->account_type === 'agent' ? 'এজেন্ট' : 'পারসোনাল' }}</span>
                                        </div>
                                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">আগের ব্যালেন্স: ৳{{ number_format($openingBalance, 2) }}</span>
                                    </div>
                                    <div class="grid gap-2 sm:grid-cols-3">
                                        <div>
                                            <label class="mb-1 block text-[11px] font-semibold text-slate-500">আজকের মূলধন যোগ</label>
                                            <input type="number" step="0.01" min="0" required name="account_capital_added[{{ $account->id }}]" value="{{ old('account_capital_added.'.$account->id, $balanceEntry->capital_added ?? 0) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                        </div>
                                        <div>
                                            <label class="mb-1 block text-[11px] font-semibold text-slate-500">মূলধন উত্তোলন</label>
                                            <input type="number" step="0.01" min="0" required name="account_capital_withdrawn[{{ $account->id }}]" value="{{ old('account_capital_withdrawn.'.$account->id, $balanceEntry->capital_withdrawn ?? 0) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                        </div>
                                        <div>
                                            <label class="mb-1 block text-[11px] font-semibold text-slate-500">দিনশেষের ব্যালেন্স</label>
                                            <input type="number" step="0.01" min="0" required name="account_balances[{{ $account->id }}]" value="{{ old('account_balances.'.$account->id, $balanceEntry->amount ?? $openingBalance) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                        </div>
                                    </div>
                                </div>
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
                <section class="no-print scroll-mt-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="mb-3 text-sm font-bold text-slate-900">পাসওয়ার্ড পরিবর্তন</h2>
                    <form method="POST" action="{{ route('bkash-agent.password.update') }}" class="space-y-2">
                        @csrf @method('PUT')
                        <input type="password" name="current_password" required placeholder="বর্তমান পাসওয়ার্ড" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <input type="password" name="password" required minlength="6" placeholder="নতুন পাসওয়ার্ড" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <input type="password" name="password_confirmation" required placeholder="পাসওয়ার্ড পুনরায় লিখুন" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <button class="w-full rounded-lg bg-slate-800 px-4 py-2 text-xs font-bold text-white">পাসওয়ার্ড আপডেট</button>
                    </form>
                </section>
                <section id="history" class="no-print scroll-mt-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="mb-3 flex items-center justify-between gap-2">
                        <h2 class="text-sm font-bold text-slate-900">সাম্প্রতিক হিসাব</h2>
                        <a href="#daily-report" class="rounded-lg bg-indigo-50 px-3 py-2 text-[11px] font-bold text-indigo-700">+ নতুন রিপোর্ট</a>
                    </div>
                    <div class="space-y-2">
                        @forelse($reports as $item)
                            <a href="{{ route('bkash-agent.dashboard', ['date' => $item->report_date->toDateString()]) }}" class="block rounded-xl border border-slate-200 p-3 hover:border-indigo-300 hover:bg-indigo-50/40">
                                <div class="flex justify-between text-xs"><b>{{ $item->report_date->format('d M Y') }}</b><b class="{{ $reportProfits[$item->id] >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">লাভ/ক্ষতি ৳{{ number_format($reportProfits[$item->id],2) }}</b></div>
                                <div class="mt-1 text-[11px] text-slate-500">যোগ ৳{{ number_format((float)$item->capital_deposit,2) }} · উত্তোলন ৳{{ number_format((float)$item->capital_withdrawal,2) }} · নিট সম্পদ ৳{{ number_format($item->netAssetsInMinorUnits() / 100,2) }}</div>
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
                    <div class="flex items-start gap-3">
                        @if($agentSettings->logo_url)
                            <img src="{{ $agentSettings->logo_url }}" alt="{{ $agentSettings->organization_name }}" class="h-14 w-14 rounded-xl border border-slate-200 bg-white object-contain p-1">
                        @endif
                        <div>
                            <p class="text-xs font-bold uppercase tracking-widest text-indigo-600">দিনশেষের আর্থিক রিপোর্ট</p>
                            <h2 class="mt-1 text-xl font-black text-slate-900">{{ $agentSettings->organization_name }}</h2>
                            <p class="mt-1 text-sm text-slate-500">{{ $report->report_date->format('d M Y') }}</p>
                            <p class="mt-1 text-xs text-slate-500">প্রস্তুত করেছেন: {{ auth()->user()->name }}</p>
                            @if($agentSettings->phone || $agentSettings->email)
                                <p class="mt-1 text-xs text-slate-500">{{ $agentSettings->phone }}{{ $agentSettings->phone && $agentSettings->email ? ' · ' : '' }}{{ $agentSettings->email }}</p>
                            @endif
                            @if($agentSettings->address)
                                <p class="mt-1 text-xs text-slate-500">{{ $agentSettings->address }}</p>
                            @endif
                        </div>
                    </div>
                    <button type="button" onclick="window.print()" class="no-print rounded-lg bg-slate-800 px-4 py-2 text-xs font-bold text-white">রিপোর্ট প্রিন্ট / PDF</button>
                </div>
                <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-xl bg-blue-50 p-3"><span class="block text-xs text-blue-700">আজকের মূলধন যোগ</span><b class="mt-1 block text-lg">৳{{ number_format((float)$report->capital_deposit,2) }}</b></div>
                    <div class="rounded-xl bg-amber-50 p-3"><span class="block text-xs text-amber-700">আজকের মূলধন উত্তোলন</span><b class="mt-1 block text-lg">৳{{ number_format((float)$report->capital_withdrawal,2) }}</b></div>
                    <div class="rounded-xl bg-slate-100 p-3"><span class="block text-xs text-slate-600">দিনশেষে নিট সম্পদ</span><b class="mt-1 block text-lg">৳{{ number_format($report->netAssetsInMinorUnits() / 100,2) }}</b></div>
                    <div class="{{ $reportProfit >= 0 ? 'bg-emerald-50 text-emerald-800' : 'bg-rose-50 text-rose-800' }} rounded-xl p-3"><span class="block text-xs">দিনের {{ $reportProfit >= 0 ? 'লাভ' : 'লস' }}</span><b class="mt-1 block text-lg">৳{{ number_format(abs($reportProfit),2) }}</b></div>
                </div>
                <div class="mt-5 overflow-x-auto">
                    <table class="w-full min-w-[560px] text-left text-sm">
                        <thead><tr class="border-b border-slate-200 text-xs text-slate-500"><th class="py-2 pr-3">একাউন্ট</th><th class="py-2 pr-3">নম্বর / ধরন</th><th class="py-2 pr-3 text-right">আগের ব্যালেন্স</th><th class="py-2 pr-3 text-right">মূলধন যোগ</th><th class="py-2 pr-3 text-right">উত্তোলন</th><th class="py-2 text-right">দিনশেষ</th></tr></thead>
                        <tbody>
                            @foreach($report->accounts as $entry)
                                @php
                                    $openingEntry = $previousReport?->accounts->firstWhere('agent_account_id', $entry->agent_account_id);
                                @endphp
                                <tr class="border-b border-slate-100">
                                    <td class="py-2 pr-3 font-semibold">{{ $entry->account_name }}</td>
                                    <td class="py-2 pr-3">{{ $entry->account_number ?: '—' }} · {{ $entry->account_type === 'agent' ? 'এজেন্ট' : ($entry->account_type === 'personal' ? 'পারসোনাল' : '—') }}</td>
                                    <td class="py-2 pr-3 text-right">৳{{ number_format((float)($openingEntry->amount ?? 0),2) }}</td>
                                    <td class="py-2 pr-3 text-right">৳{{ number_format((float)$entry->capital_added,2) }}</td>
                                    <td class="py-2 pr-3 text-right">৳{{ number_format((float)$entry->capital_withdrawn,2) }}</td>
                                    <td class="py-2 text-right font-bold">৳{{ number_format((float)$entry->amount,2) }}</td>
                                </tr>
                            @endforeach
                            <tr class="border-b border-slate-100">
                                <td class="py-2 pr-3 font-semibold">হ্যান্ড ক্যাশ</td><td class="py-2 pr-3">নগদ</td>
                                <td class="py-2 pr-3 text-right">৳{{ number_format((float)($previousReport?->hand_cash ?? 0),2) }}</td>
                                <td class="py-2 pr-3 text-right">৳{{ number_format((float)$report->hand_cash_capital_added,2) }}</td>
                                <td class="py-2 pr-3 text-right">৳{{ number_format((float)$report->hand_cash_capital_withdrawn,2) }}</td>
                                <td class="py-2 text-right font-bold">৳{{ number_format((float)$report->hand_cash,2) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="mt-5">
                    <h3 class="mb-2 text-sm font-bold text-slate-800">এই তারিখ পর্যন্ত পাওনা ও দেনা</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[420px] text-left text-sm">
                            <thead><tr class="border-b border-slate-200 text-xs text-slate-500"><th class="py-2 pr-3">ব্যক্তি/পক্ষ</th><th class="py-2 pr-3">মোবাইল</th><th class="py-2 pr-3 text-right">আমার পাওনা</th><th class="py-2 text-right">আমার দেনা</th></tr></thead>
                            <tbody>
                                @forelse($activePartyBalances as $balance)
                                    <tr class="border-b border-slate-100"><td class="py-2 pr-3 font-semibold">{{ $balance->party->name }}</td><td class="py-2 pr-3">{{ $balance->party->phone ?: '—' }}</td><td class="py-2 pr-3 text-right font-bold">৳{{ number_format($balance->receivable / 100,2) }}</td><td class="py-2 text-right font-bold">৳{{ number_format($balance->payable / 100,2) }}</td></tr>
                                @empty
                                    <tr><td colspan="4" class="py-2 text-slate-500">কোনো বাকি নেই</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="mt-4 border-t border-slate-200 pt-3 text-xs text-slate-500">
                    <p>আগের রিপোর্টের নিট সম্পদ: ৳{{ number_format($reportPreviousClosing,2) }}</p>
                    <p class="mt-1">লাভ/ক্ষতি = আজকের নিট সম্পদ − আগের নিট সম্পদ − মূলধন যোগ + মূলধন উত্তোলন</p>
                    <p class="mt-1">নিট সম্পদ = একাউন্ট ও হ্যান্ড ক্যাশ + পাওনা − দেনা</p>
                    @if($report->notes)<p class="mt-2 text-slate-700">নোট: {{ $report->notes }}</p>@endif
                </div>
            </section>
        @endif
    </div>
</body>
</html>
