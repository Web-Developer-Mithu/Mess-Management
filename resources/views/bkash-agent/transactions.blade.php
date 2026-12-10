<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0f172a">
    <meta name="application-name" content="{{ $agentSettings->organization_name }}">
    <title>লেনদেন · {{ $agentSettings->organization_name }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Noto+Serif+Bengali:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body{font-family:'Noto Serif Bengali','Inter',system-ui,sans-serif}
        @media print {.no-print{display:none!important}.voucher-card{break-inside:avoid;border:1px solid #cbd5e1!important;box-shadow:none!important}}
    </style>
</head>
<body class="min-h-screen bg-slate-100 pb-24 text-slate-800 antialiased md:pb-8">
    <main class="mx-auto max-w-6xl px-3 py-4 sm:px-5 sm:py-7 md:mx-0 md:ml-64 md:max-w-none md:px-8">
        @include('bkash-agent.partials.header')
        @include('bkash-agent.partials.navigation', ['current' => 'transactions'])

        @if(session('success'))
            <div class="no-print mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="no-print mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
        @endif

        @if(!$opening)
            <div class="no-print mb-5 flex flex-col gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-amber-900 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm">লেনদেন শুরু করার আগে সব খাতের ওপেনিং ব্যালেন্স দিতে হবে।</p>
                <a href="{{ route('bkash-agent.opening-balances') }}" class="rounded-xl bg-amber-800 px-4 py-2.5 text-center text-xs font-bold text-white">ওপেনিং ব্যালেন্স যোগ করুন</a>
            </div>
        @endif

        <section id="overview" class="mb-5 overflow-hidden rounded-2xl border border-indigo-100 bg-gradient-to-br from-white via-indigo-50 to-sky-50 p-4 shadow-sm sm:p-6">
            <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-indigo-600">খাতভিত্তিক হিসাব</p>
                    <h1 class="mt-1 text-xl font-black text-slate-900 sm:text-2xl">লেনদেন যোগ করুন</h1>
                </div>
                <form method="GET" action="{{ route('bkash-agent.transactions') }}" class="no-print flex items-end gap-2">
                    <div>
                        <label for="ledger-date" class="mb-1 block text-xs font-bold text-slate-600">লেনদেনের তারিখ</label>
                        <input id="ledger-date" type="date" name="date" value="{{ $selectedDate }}" required class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                    </div>
                    <button class="rounded-lg bg-slate-800 px-3 py-2 text-xs font-bold text-white">দেখুন</button>
                </form>
            </div>
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                <div class="rounded-xl border border-blue-100 bg-white p-4">
                    <p class="text-xs font-semibold text-slate-500">মোট সম্পদ</p>
                    <p class="mt-1 text-xl font-black text-blue-700">৳{{ number_format($ledgerSummary['totalAssets'] / 100, 2) }}</p>
                </div>
                <div class="rounded-xl border border-emerald-100 bg-emerald-50 p-4">
                    <p class="text-xs font-semibold text-emerald-700">পাওনা</p>
                    <p class="mt-1 text-xl font-black text-emerald-700">৳{{ number_format($ledgerSummary['receivable'] / 100, 2) }}</p>
                </div>
                <div class="rounded-xl border border-rose-100 bg-rose-50 p-4">
                    <p class="text-xs font-semibold text-rose-700">মোট দায় / দেনা</p>
                    <p class="mt-1 text-xl font-black text-rose-700">৳{{ number_format(($ledgerSummary['totalLiabilities'] + $ledgerSummary['payable']) / 100, 2) }}</p>
                    <p class="mt-1 text-[11px] text-rose-700/70">দায় খাত + পক্ষের দেনা</p>
                </div>
                <div class="rounded-xl border border-indigo-100 bg-indigo-600 p-4 text-white">
                    <p class="text-xs font-semibold text-indigo-100">বর্তমান মোট মূলধন</p>
                    <p class="mt-1 text-xl font-black">৳{{ number_format($ledgerSummary['netAssets'] / 100, 2) }}</p>
                    <p class="mt-1 text-[11px] text-indigo-100">সম্পদ − দায় − দেনা + পাওনা</p>
                </div>
            </div>
            @if($opening)
                <div class="mt-3 grid gap-2 rounded-xl bg-white/80 p-3 text-xs sm:grid-cols-3">
                    <p class="text-slate-600">ওপেনিং: <b class="text-slate-900">{{ $opening->opening_date->format('d M Y') }}</b></p>
                    <p class="font-bold {{ ($ledgerSummary['dailyProfit'] ?? 0) >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                        {{ $selectedDate === now()->toDateString() ? 'আজকের' : 'দিনের' }} {{ ($ledgerSummary['dailyProfit'] ?? 0) >= 0 ? 'লাভ' : 'লস' }}:
                        ৳{{ number_format(abs(($ledgerSummary['dailyProfit'] ?? 0) / 100), 2) }}
                    </p>
                    <p class="text-slate-600">ওপেনিং মূলধন: <b class="text-slate-900">৳{{ number_format($ledgerSummary['openingCapital'] / 100, 2) }}</b></p>
                </div>
            @endif
        </section>

        <section id="transactions" class="mb-6 scroll-mt-5 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
            <div class="mb-4">
                <h2 class="text-lg font-black text-slate-900">নতুন লেনদেন ভাউচার</h2>
                <p class="mt-1 text-xs leading-5 text-slate-500">খাতের বৃদ্ধি/হ্রাস, মূলধন যোগ/উত্তোলন, খাত স্থানান্তর এবং ব্যক্তি/পক্ষের পাওনা-দেনা এখান থেকে এন্ট্রি করুন।</p>
            </div>

            <form method="POST" action="{{ route('bkash-agent.vouchers.store') }}" class="voucher-form grid gap-3 rounded-2xl border border-indigo-100 bg-indigo-50/50 p-4 sm:grid-cols-2 lg:grid-cols-3">
                @csrf
                <div>
                    <label class="mb-1 block text-xs font-bold text-slate-600">তারিখ *</label>
                    <input type="date" name="entry_date" value="{{ old('entry_date', $selectedDate) }}" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold text-slate-600">লেনদেনের ধরন *</label>
                    <select name="transaction_type" data-voucher-type required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm">
                        @foreach($voucherTypeLabels as $type => $label)
                            <option value="{{ $type }}" @selected(old('transaction_type') === $type)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div data-head-field>
                    <label class="mb-1 block text-xs font-bold text-slate-600">খাত *</label>
                    <select name="head_id" data-head-select class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm">
                        <option value="">খাত নির্বাচন করুন</option>
                        @foreach($accounts as $account)
                            <option value="{{ $account->id }}" @selected(old('head_id') == $account->id)>{{ $account->account_name }}{{ $account->isLiability() ? ' · দায়' : '' }}</option>
                        @endforeach
                    </select>
                </div>
                <div data-counter-field class="hidden">
                    <label class="mb-1 block text-xs font-bold text-slate-600">গন্তব্য খাত *</label>
                    <select name="counter_head_id" data-counter-select class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm">
                        <option value="">গন্তব্য খাত নির্বাচন করুন</option>
                        @foreach($accounts->where('account_type', '!=', 'liability') as $account)
                            <option value="{{ $account->id }}" @selected(old('counter_head_id') == $account->id)>{{ $account->account_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div data-party-field class="hidden">
                    <label class="mb-1 block text-xs font-bold text-slate-600">ব্যক্তি / পক্ষ *</label>
                    <select name="party_id" data-party-select class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm">
                        <option value="">পক্ষ নির্বাচন করুন</option>
                        @foreach($parties as $party)
                            <option value="{{ $party->id }}" @selected(old('party_id') == $party->id)>{{ $party->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold text-slate-600">টাকার পরিমাণ *</label>
                    <input type="number" step="0.01" min="0.01" name="amount" value="{{ old('amount') }}" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm">
                </div>
                <div class="sm:col-span-2 lg:col-span-3">
                    <label class="mb-1 block text-xs font-bold text-slate-600">বিবরণ / নোট</label>
                    <input name="description" maxlength="1000" value="{{ old('description') }}" placeholder="লেনদেনের বিবরণ" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm">
                </div>
                <p class="text-[11px] leading-5 text-slate-500 sm:col-span-2 lg:col-span-3">পাওনা আদায় ও দেনা পরিশোধে সংশ্লিষ্ট ক্যাশ/একাউন্ট খাত দিতে হবে। পাওনা বা দেনা তৈরি করার সময় খাত ফাঁকা রাখলে তা বিক্রয় বা খরচ হিসেবে মূলধনে প্রভাব ফেলবে।</p>
                <button @disabled(!$opening) class="rounded-xl bg-indigo-600 px-4 py-3 text-sm font-bold text-white hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-50 sm:col-span-2 lg:col-span-3">+ লেনদেন যোগ করুন</button>
            </form>
        </section>

        <section id="history" class="scroll-mt-5 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="text-lg font-black text-slate-900">ভাউচার তালিকা</h2>
                    <p class="mt-1 text-xs text-slate-500">{{ \Carbon\Carbon::parse($selectedDate)->format('d M Y') }} তারিখের সব লেনদেন</p>
                </div>
                <button type="button" onclick="window.print()" class="no-print rounded-lg border border-slate-300 px-3 py-2 text-xs font-bold text-slate-700">ভাউচার প্রিন্ট</button>
            </div>
            <div class="space-y-3">
                @forelse($vouchers as $voucher)
                    @php
                        $isPartyVoucher = in_array($voucher->transaction_type, ['receivable_increase', 'receivable_decrease', 'payable_increase', 'payable_decrease'], true);
                    @endphp
                    <article class="voucher-card rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="rounded-lg bg-slate-100 px-2.5 py-1 text-[11px] font-black text-slate-700">ভাউচার #{{ str_pad((string) $voucher->id, 5, '0', STR_PAD_LEFT) }}</span>
                                    <span class="rounded-full bg-indigo-50 px-2.5 py-1 text-[10px] font-bold text-indigo-700">{{ $voucherTypeLabels[$voucher->transaction_type] }}</span>
                                </div>
                                <p class="mt-2 text-xs text-slate-500">{{ $voucher->entry_date->format('d M Y') }} · {{ $voucher->created_at->format('h:i A') }}</p>
                            </div>
                            <p class="text-lg font-black text-slate-900">৳{{ number_format((float) $voucher->amount, 2) }}</p>
                        </div>
                        <div class="mt-3 grid gap-2 rounded-xl bg-slate-50 p-3 text-xs sm:grid-cols-2">
                            @if($voucher->head)
                                <p><span class="text-slate-500">{{ $voucher->transaction_type === 'transfer' ? 'যে খাত থেকে' : 'খাত' }}:</span> <b>{{ $voucher->head->account_name }}</b></p>
                            @endif
                            @if($voucher->counterHead)
                                <p><span class="text-slate-500">গন্তব্য:</span> <b>{{ $voucher->counterHead->account_name }}</b></p>
                            @endif
                            @if($voucher->party)
                                <p><span class="text-slate-500">ব্যক্তি / পক্ষ:</span> <b>{{ $voucher->party->name }}</b></p>
                            @endif
                            @if($voucher->description)
                                <p class="sm:col-span-2"><span class="text-slate-500">বিবরণ:</span> {{ $voucher->description }}</p>
                            @endif
                        </div>
                        <div class="no-print mt-3 flex flex-wrap gap-2">
                            <details class="flex-1 basis-36">
                                <summary class="cursor-pointer rounded-lg border border-indigo-200 px-3 py-2 text-center text-xs font-bold text-indigo-700">এডিট / আপডেট</summary>
                                <form method="POST" action="{{ route('bkash-agent.vouchers.update', $voucher) }}" class="voucher-form mt-3 grid gap-2 rounded-xl border border-slate-200 bg-slate-50 p-3 sm:grid-cols-2">
                                    @csrf @method('PUT')
                                    <label class="sr-only" for="voucher-date-{{ $voucher->id }}">তারিখ</label>
                                    <input id="voucher-date-{{ $voucher->id }}" type="date" name="entry_date" value="{{ $voucher->entry_date->toDateString() }}" required aria-label="তারিখ" class="rounded-lg border border-slate-300 bg-white px-2.5 py-2 text-xs">
                                    <label class="sr-only" for="voucher-type-{{ $voucher->id }}">লেনদেনের ধরন</label>
                                    <select id="voucher-type-{{ $voucher->id }}" name="transaction_type" data-voucher-type required aria-label="লেনদেনের ধরন" class="rounded-lg border border-slate-300 bg-white px-2.5 py-2 text-xs">
                                        @foreach($voucherTypeLabels as $type => $label)
                                            <option value="{{ $type }}" @selected($voucher->transaction_type === $type)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <div data-head-field>
                                        <label class="sr-only" for="voucher-head-{{ $voucher->id }}">খাত</label>
                                        <select id="voucher-head-{{ $voucher->id }}" name="head_id" data-head-select aria-label="খাত" class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-2 text-xs">
                                            <option value="">খাত নির্বাচন করুন</option>
                                            @foreach($accounts as $account)
                                                <option value="{{ $account->id }}" @selected($voucher->head_id === $account->id)>{{ $account->account_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div data-counter-field class="{{ $voucher->transaction_type === 'transfer' ? '' : 'hidden' }}">
                                        <label class="sr-only" for="voucher-counter-{{ $voucher->id }}">গন্তব্য খাত</label>
                                        <select id="voucher-counter-{{ $voucher->id }}" name="counter_head_id" data-counter-select aria-label="গন্তব্য খাত" class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-2 text-xs">
                                            <option value="">গন্তব্য খাত</option>
                                            @foreach($accounts->where('account_type', '!=', 'liability') as $account)
                                                <option value="{{ $account->id }}" @selected($voucher->counter_head_id === $account->id)>{{ $account->account_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div data-party-field class="{{ $isPartyVoucher ? '' : 'hidden' }}">
                                        <label class="sr-only" for="voucher-party-{{ $voucher->id }}">পক্ষ</label>
                                        <select id="voucher-party-{{ $voucher->id }}" name="party_id" data-party-select aria-label="ব্যক্তি বা পক্ষ" class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-2 text-xs">
                                            <option value="">পক্ষ নির্বাচন করুন</option>
                                            @foreach($parties as $party)
                                                <option value="{{ $party->id }}" @selected($voucher->party_id === $party->id)>{{ $party->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <label class="sr-only" for="voucher-amount-{{ $voucher->id }}">টাকার পরিমাণ</label>
                                    <input id="voucher-amount-{{ $voucher->id }}" type="number" step="0.01" min="0.01" name="amount" value="{{ $voucher->amount }}" required aria-label="টাকার পরিমাণ" class="rounded-lg border border-slate-300 bg-white px-2.5 py-2 text-xs">
                                    <label class="sr-only" for="voucher-description-{{ $voucher->id }}">বিবরণ</label>
                                    <input id="voucher-description-{{ $voucher->id }}" name="description" maxlength="1000" value="{{ $voucher->description }}" placeholder="বিবরণ" aria-label="বিবরণ" class="rounded-lg border border-slate-300 bg-white px-2.5 py-2 text-xs sm:col-span-2">
                                    <button class="rounded-lg bg-indigo-600 px-3 py-2 text-xs font-bold text-white sm:col-span-2">আপডেট সংরক্ষণ</button>
                                </form>
                            </details>
                            <form method="POST" action="{{ route('bkash-agent.vouchers.destroy', $voucher) }}" onsubmit="return confirm('এই ভাউচারটি মুছতে চান?')">
                                @csrf @method('DELETE')
                                <button class="rounded-lg border border-rose-200 px-3 py-2 text-xs font-bold text-rose-700">ডিলিট</button>
                            </form>
                        </div>
                    </article>
                @empty
                    <p class="rounded-xl border border-dashed border-slate-300 p-6 text-center text-sm text-slate-500">এই তারিখে কোনো ভাউচার নেই। উপরের ফর্ম থেকে প্রথম লেনদেনটি যোগ করুন।</p>
                @endforelse
            </div>
        </section>
    </main>

    <script>
        document.querySelectorAll('.voucher-form').forEach((form) => {
            const type = form.querySelector('[data-voucher-type]');
            const head = form.querySelector('[data-head-select]');
            const counter = form.querySelector('[data-counter-select]');
            const party = form.querySelector('[data-party-select]');
            const headField = form.querySelector('[data-head-field]');
            const counterField = form.querySelector('[data-counter-field]');
            const partyField = form.querySelector('[data-party-field]');
            const partyTypes = ['receivable_increase', 'receivable_decrease', 'payable_increase', 'payable_decrease'];
            const requiredHeadTypes = ['increase', 'decrease', 'capital_addition', 'capital_withdrawal', 'transfer', 'receivable_decrease', 'payable_decrease'];

            function updateFields() {
                const isTransfer = type.value === 'transfer';
                const isPartyTransaction = partyTypes.includes(type.value);
                headField.classList.toggle('hidden', false);
                counterField.classList.toggle('hidden', !isTransfer);
                partyField.classList.toggle('hidden', !isPartyTransaction);
                head.required = requiredHeadTypes.includes(type.value);
                counter.required = isTransfer;
                party.required = isPartyTransaction;
                if (!isTransfer) counter.value = '';
                if (!isPartyTransaction) party.value = '';
                const headLabel = headField.querySelector('label');
                if (headLabel) {
                    headLabel.textContent = head.required
                        ? (['capital_addition', 'capital_withdrawal'].includes(type.value) ? 'সম্পদ খাত *' : 'খাত *')
                        : 'লেনদেনে ব্যবহৃত খাত (ঐচ্ছিক)';
                }
            }

            type.addEventListener('change', updateFields);
            updateFields();
        });
    </script>
</body>
</html>
