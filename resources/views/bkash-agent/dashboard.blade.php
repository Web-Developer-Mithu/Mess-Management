<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0f172a">
    <meta name="application-name" content="{{ $agentSettings->organization_name }}">
    <title>{{ $agentSettings->organization_name }} · এজেন্ট হিসাব</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Noto+Serif+Bengali:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>body{font-family:'Noto Serif Bengali','Inter',system-ui,sans-serif}</style>
</head>
<body class="min-h-screen bg-slate-100 pb-24 text-slate-800 antialiased md:pb-8">
    <main class="mx-auto max-w-6xl px-3 py-4 sm:px-5 sm:py-7 md:mx-0 md:ml-64 md:max-w-none md:px-8">
        @include('bkash-agent.partials.header')
        @include('bkash-agent.partials.navigation', ['current' => 'dashboard'])

        @if(session('success'))
            <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
        @endif

        <section id="overview" class="mb-6 scroll-mt-5 overflow-hidden rounded-2xl border border-indigo-100 bg-gradient-to-br from-white via-indigo-50 to-sky-50 p-4 shadow-sm sm:p-6">
            <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-indigo-600">সামগ্রিক আর্থিক সারাংশ</p>
                    <h1 class="mt-1 text-xl font-black text-slate-900 sm:text-2xl">মূলধন, লাভ / ক্ষতি</h1>
                    @if($opening)
                        <p class="mt-1 text-xs text-slate-500">ওপেনিং: {{ $opening->opening_date->format('d M Y') }} · হিসাবের তারিখ: {{ \Carbon\Carbon::parse($selectedDate)->format('d M Y') }}</p>
                    @else
                        <p class="mt-1 text-xs text-amber-700">হিসাব শুরু করতে আগে সব খাতের ওপেনিং ব্যালেন্স দিন।</p>
                    @endif
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('bkash-agent.opening-balances') }}" class="rounded-xl border border-indigo-200 bg-white px-4 py-2.5 text-center text-xs font-bold text-indigo-700">ওপেনিং ব্যালেন্স</a>
                    <a href="{{ route('bkash-agent.transactions') }}" class="rounded-xl bg-indigo-600 px-4 py-2.5 text-center text-xs font-bold text-white shadow-sm">+ লেনদেন যোগ করুন</a>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                <div class="rounded-xl border border-blue-100 bg-white p-3 sm:p-4">
                    <p class="text-xs font-semibold text-slate-500">মোট সম্পদ</p>
                    <p class="mt-1 break-words text-lg font-black text-blue-700 sm:text-2xl">৳{{ number_format($ledgerSummary['totalAssets'] / 100, 2) }}</p>
                </div>
                <div class="rounded-xl border border-emerald-100 bg-emerald-50 p-3 sm:p-4">
                    <p class="text-xs font-semibold text-emerald-700">পাওনা</p>
                    <p class="mt-1 break-words text-lg font-black text-emerald-700 sm:text-2xl">৳{{ number_format($ledgerSummary['receivable'] / 100, 2) }}</p>
                </div>
                <div class="rounded-xl border border-rose-100 bg-rose-50 p-3 sm:p-4">
                    <p class="text-xs font-semibold text-rose-700">দায় / দেনা</p>
                    <p class="mt-1 break-words text-lg font-black text-rose-700 sm:text-2xl">৳{{ number_format(($ledgerSummary['totalLiabilities'] + $ledgerSummary['payable']) / 100, 2) }}</p>
                </div>
                <div class="rounded-xl border border-indigo-100 bg-indigo-600 p-3 text-white sm:p-4">
                    <p class="text-xs font-semibold text-indigo-100">মোট মূলধন</p>
                    <p class="mt-1 break-words text-lg font-black sm:text-2xl">৳{{ number_format($ledgerSummary['netAssets'] / 100, 2) }}</p>
                </div>
            </div>
            @if($opening)
                <div class="mt-3 flex flex-wrap items-center justify-between gap-2 rounded-xl bg-white/80 p-3 text-xs">
                    <p class="text-slate-600">প্রাথমিক মূলধন: <b class="text-slate-900">৳{{ number_format($ledgerSummary['openingCapital'] / 100, 2) }}</b></p>
                    <p class="font-bold {{ ($ledgerSummary['dailyProfit'] ?? 0) >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                        {{ ($ledgerSummary['dailyProfit'] ?? 0) >= 0 ? 'দিনের লাভ' : 'দিনের লস' }}:
                        ৳{{ number_format(abs(($ledgerSummary['dailyProfit'] ?? 0) / 100), 2) }}
                    </p>
                    <p class="font-bold {{ ($ledgerSummary['profitToDate'] ?? 0) >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                        মোট {{ ($ledgerSummary['profitToDate'] ?? 0) >= 0 ? 'লাভ' : 'লস' }}:
                        ৳{{ number_format(abs(($ledgerSummary['profitToDate'] ?? 0) / 100), 2) }}
                    </p>
                </div>
            @endif
        </section>

        <section id="accounts" class="mb-6 scroll-mt-5 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
            <div class="mb-4">
                <h2 class="text-lg font-black text-slate-900">খাত / একাউন্ট তৈরি</h2>
                <p class="mt-1 text-xs text-slate-500">এজেন্ট, পারসোনাল, সম্পদ বা দায়ের খাত তৈরি করুন। হ্যান্ডক্যাশ ডিফল্ট খাত হিসেবে আছে।</p>
            </div>
            <form method="POST" action="{{ route('bkash-agent.accounts.store') }}" class="account-form mb-5 grid items-end gap-3 sm:grid-cols-2 lg:grid-cols-4">
                @csrf
                <div>
                    <label class="mb-1 block text-xs font-bold text-slate-600">খাতের নাম *</label>
                    <input name="account_name" required maxlength="255" value="{{ old('account_name') }}" placeholder="যেমন: বিকাশ এজেন্ট" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                </div>
                <div data-account-number-field>
                    <label class="mb-1 block text-xs font-bold text-slate-600">একাউন্ট নম্বর</label>
                    <input name="account_number" maxlength="32" value="{{ old('account_number') }}" placeholder="01XXXXXXXXX" data-account-number class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold text-slate-600">খাতের ধরন *</label>
                    <select name="account_type" required data-account-type class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                        <option value="agent" @selected(old('account_type', 'agent') === 'agent')>এজেন্ট একাউন্ট · সম্পদ</option>
                        <option value="personal" @selected(old('account_type') === 'personal')>পারসোনাল একাউন্ট · সম্পদ</option>
                        <option value="asset" @selected(old('account_type') === 'asset')>অন্যান্য সম্পদ</option>
                        <option value="liability" @selected(old('account_type') === 'liability')>দায়ের খাত</option>
                    </select>
                </div>
                <button class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-indigo-700">+ খাত তৈরি</button>
            </form>

            <div class="grid gap-3 md:grid-cols-2">
                @forelse($agentAccounts as $account)
                    <details class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-3">
                            <span class="min-w-0">
                                <span class="block truncate text-sm font-bold text-slate-800">{{ $account->account_name }}</span>
                                <span class="mt-0.5 block text-xs text-slate-500">
                                    {{ $account->account_number && !str_starts_with($account->account_number, 'HEAD-') ? $account->account_number.' · ' : '' }}
                                    {{ match($account->account_type) {'agent' => 'এজেন্ট সম্পদ', 'personal' => 'পারসোনাল সম্পদ', 'liability' => 'দায়', default => 'অন্যান্য সম্পদ'} }}
                                </span>
                            </span>
                            <span class="shrink-0 rounded-full bg-white px-2.5 py-1 text-[11px] font-bold text-indigo-700">সম্পাদনা</span>
                        </summary>
                        <form method="POST" action="{{ route('bkash-agent.accounts.update', $account) }}" class="account-form mt-4 grid gap-2 sm:grid-cols-3">
                            @csrf @method('PUT')
                            <input name="account_name" required maxlength="255" value="{{ $account->account_name }}" aria-label="খাতের নাম" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <input name="account_number" maxlength="32" value="{{ in_array($account->account_type, ['agent', 'personal'], true) ? $account->account_number : '' }}" aria-label="একাউন্ট নম্বর" data-account-number class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <select name="account_type" required aria-label="খাতের ধরন" data-account-type class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                <option value="agent" @selected($account->account_type === 'agent')>এজেন্ট সম্পদ</option>
                                <option value="personal" @selected($account->account_type === 'personal')>পারসোনাল সম্পদ</option>
                                <option value="asset" @selected($account->account_type === 'asset')>অন্যান্য সম্পদ</option>
                                <option value="liability" @selected($account->account_type === 'liability')>দায়ের খাত</option>
                            </select>
                            <button class="rounded-lg bg-slate-800 px-3 py-2 text-xs font-bold text-white">তথ্য আপডেট</button>
                        </form>
                        <form method="POST" action="{{ route('bkash-agent.accounts.destroy', $account) }}" class="mt-2" onsubmit="return confirm('খাতটি মুছতে চান?')">
                            @csrf @method('DELETE')
                            <button class="rounded-lg border border-rose-200 px-3 py-2 text-xs font-bold text-rose-700">খাত মুছুন</button>
                        </form>
                    </details>
                @empty
                    <p class="rounded-xl border border-dashed border-slate-300 p-4 text-sm text-slate-500 md:col-span-2">এজেন্ট/পারসোনাল একাউন্ট বা অন্য সম্পদ/দায়ের খাত যোগ করুন।</p>
                @endforelse
            </div>
        </section>

        <section id="ledger" class="mb-6 scroll-mt-5 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
            <div class="mb-4">
                <h2 class="text-lg font-black text-slate-900">পাওনা / দেনার ব্যক্তি বা পক্ষ</h2>
                <p class="mt-1 text-xs text-slate-500">আগে যার সঙ্গে লেনদেন হবে তার নাম রাখুন; পরে লেনদেন ভাউচারে তাকে বেছে নিন।</p>
            </div>
            <form method="POST" action="{{ route('bkash-agent.parties.store') }}" class="mb-5 grid items-end gap-3 sm:grid-cols-2 lg:grid-cols-4">
                @csrf
                <div>
                    <label class="mb-1 block text-xs font-bold text-slate-600">ব্যক্তি / পক্ষের নাম *</label>
                    <input name="name" required maxlength="255" value="{{ old('name') }}" placeholder="নাম লিখুন" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold text-slate-600">মোবাইল নম্বর</label>
                    <input name="phone" maxlength="32" value="{{ old('phone') }}" placeholder="01XXXXXXXXX" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold text-slate-600">নোট</label>
                    <input name="notes" maxlength="1000" value="{{ old('notes') }}" placeholder="পরিচয়ের জন্য নোট" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                </div>
                <button class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-indigo-700">+ ব্যক্তি / পক্ষ তৈরি</button>
            </form>

            <div class="grid gap-3 md:grid-cols-2">
                @forelse($parties as $party)
                    @php $partyBalance = $partyBalances->firstWhere('party.id', $party->id); @endphp
                    <details class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-3">
                            <span class="min-w-0">
                                <span class="block truncate text-sm font-bold text-slate-800">{{ $party->name }}</span>
                                <span class="mt-0.5 block text-xs text-slate-500">{{ $party->phone ?: 'নম্বর দেওয়া হয়নি' }}</span>
                            </span>
                            <span class="shrink-0 rounded-full bg-white px-2.5 py-1 text-[11px] font-bold text-indigo-700">ব্যালেন্স / এডিট</span>
                        </summary>
                        <div class="mt-3 grid grid-cols-2 gap-2 text-xs">
                            <div class="rounded-lg bg-emerald-50 p-2 text-emerald-800">আমার পাওনা <b class="block">৳{{ number_format(($partyBalance->receivable ?? 0) / 100, 2) }}</b></div>
                            <div class="rounded-lg bg-rose-50 p-2 text-rose-800">আমার দেনা <b class="block">৳{{ number_format(($partyBalance->payable ?? 0) / 100, 2) }}</b></div>
                        </div>
                        <form method="POST" action="{{ route('bkash-agent.parties.update', $party) }}" class="mt-3 grid gap-2 sm:grid-cols-2">
                            @csrf @method('PUT')
                            <input name="name" required maxlength="255" value="{{ $party->name }}" aria-label="ব্যক্তি / পক্ষের নাম" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <input name="phone" maxlength="32" value="{{ $party->phone }}" aria-label="মোবাইল নম্বর" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <input name="notes" maxlength="1000" value="{{ $party->notes }}" aria-label="নোট" placeholder="নোট" class="rounded-lg border border-slate-300 px-3 py-2 text-sm sm:col-span-2">
                            <button class="rounded-lg bg-slate-800 px-3 py-2 text-xs font-bold text-white">তথ্য আপডেট</button>
                        </form>
                        @if($party->ledger_entries_count === 0)
                            <form method="POST" action="{{ route('bkash-agent.parties.destroy', $party) }}" class="mt-2" onsubmit="return confirm('পক্ষটি সরাতে চান?')">
                                @csrf @method('DELETE')
                                <button class="rounded-lg border border-rose-200 px-3 py-2 text-xs font-bold text-rose-700">পক্ষ মুছুন</button>
                            </form>
                        @endif
                    </details>
                @empty
                    <p class="rounded-xl border border-dashed border-slate-300 p-4 text-sm text-slate-500 md:col-span-2">লেনদেনের আগে ব্যক্তি বা পক্ষ যোগ করুন।</p>
                @endforelse
            </div>

            @if($activePartyBalances->isNotEmpty())
                <div class="mt-5 border-t border-slate-200 pt-4">
                    <h3 class="mb-3 text-sm font-bold text-slate-800">এই তারিখ পর্যন্ত বকেয়া</h3>
                    <div class="grid gap-2 sm:grid-cols-2">
                        @foreach($activePartyBalances as $balance)
                            <div class="rounded-xl border border-slate-200 bg-white p-3">
                                <p class="text-sm font-bold">{{ $balance->party->name }}</p>
                                <div class="mt-2 flex justify-between gap-2 text-xs">
                                    <span class="text-emerald-700">পাওনা ৳{{ number_format($balance->receivable / 100, 2) }}</span>
                                    <span class="text-rose-700">দেনা ৳{{ number_format($balance->payable / 100, 2) }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>

        <section id="history" class="mb-6 scroll-mt-5 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
            <h2 class="mb-3 text-lg font-black text-slate-900">পুরোনো দিনশেষের রিপোর্ট</h2>
            <p class="mb-4 text-xs text-slate-500">নতুন হিসাব ওপেনিং ও ভাউচার থেকে তৈরি হয়। প্রতিটি পুরোনো রিপোর্ট আলাদাভাবে মুছতে পারবেন; এতে নতুন লেজার মুছবে না।</p>
            <div class="space-y-2">
                @forelse($legacyReports as $legacyReport)
                    <div class="flex flex-col gap-2 rounded-xl border border-slate-200 p-3 sm:flex-row sm:items-center sm:justify-between">
                        <a href="{{ route('bkash-agent.transactions', ['date' => $legacyReport->report_date->toDateString()]) }}" class="min-w-0 flex-1 rounded-lg hover:text-indigo-700">
                            <div class="flex flex-wrap justify-between gap-2 text-xs">
                                <b>{{ $legacyReport->report_date->format('d M Y') }}</b>
                                <b class="{{ $reportProfits[$legacyReport->id] >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">পুরোনো লাভ/ক্ষতি ৳{{ number_format($reportProfits[$legacyReport->id], 2) }}</b>
                            </div>
                            <div class="mt-1 text-[11px] text-slate-500">নিট সম্পদ ৳{{ number_format($legacyReport->netAssetsInMinorUnits() / 100, 2) }}</div>
                        </a>
                        <form method="POST" action="{{ route('bkash-agent.legacy-reports.destroy', $legacyReport) }}" onsubmit="return confirm('এই তারিখের পুরোনো রিপোর্ট ও তার snapshot মুছে যাবে। নতুন ওপেনিং ও ভাউচার অক্ষত থাকবে। মুছবেন?')">
                            @csrf @method('DELETE')
                            <button class="rounded-lg border border-rose-200 px-3 py-2 text-xs font-bold text-rose-700 hover:bg-rose-50">রিপোর্ট মুছুন</button>
                        </form>
                    </div>
                @empty
                    <p class="rounded-xl border border-dashed border-slate-300 p-4 text-sm text-slate-500">এখনও কোনো পুরোনো রিপোর্ট নেই।</p>
                @endforelse
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
            <h2 class="mb-3 text-sm font-bold text-slate-900">পাসওয়ার্ড পরিবর্তন</h2>
            <form method="POST" action="{{ route('bkash-agent.password.update') }}" class="grid gap-2 sm:grid-cols-2 lg:grid-cols-4">
                @csrf @method('PUT')
                <input type="password" name="current_password" required placeholder="বর্তমান পাসওয়ার্ড" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <input type="password" name="password" required minlength="6" placeholder="নতুন পাসওয়ার্ড" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <input type="password" name="password_confirmation" required placeholder="নতুন পাসওয়ার্ড আবার লিখুন" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <button class="rounded-lg bg-slate-800 px-4 py-2 text-xs font-bold text-white">পাসওয়ার্ড আপডেট</button>
            </form>
        </section>
    </main>

    <script>
        document.querySelectorAll('.account-form').forEach((form) => {
            const type = form.querySelector('[data-account-type]');
            const number = form.querySelector('[data-account-number]');

            function updateAccountNumberRequirement() {
                number.required = ['agent', 'personal'].includes(type.value);
                number.closest('[data-account-number-field]')?.classList.toggle('hidden', false);
            }

            type.addEventListener('change', updateAccountNumberRequirement);
            updateAccountNumberRequirement();
        });
    </script>
</body>
</html>
