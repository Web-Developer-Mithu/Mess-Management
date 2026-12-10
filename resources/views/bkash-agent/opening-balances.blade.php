<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0f172a">
    <meta name="application-name" content="{{ auth()->user()->bkashSettings?->organization_name ?? auth()->user()->name }}">
    <title>ওপেনিং ব্যালেন্স · {{ auth()->user()->name }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Noto+Serif+Bengali:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>body{font-family:'Noto Serif Bengali','Inter',system-ui,sans-serif}</style>
</head>
<body class="min-h-screen bg-slate-100 pb-24 text-slate-800 antialiased md:pb-8">
    <main class="mx-auto max-w-5xl px-3 py-4 sm:px-5 sm:py-7 md:mx-0 md:ml-64 md:max-w-none md:px-8">
        @include('bkash-agent.partials.header')
        @include('bkash-agent.partials.navigation', ['current' => 'opening'])

        @if(session('success'))
            <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
        @endif

        <section class="mb-5 overflow-hidden rounded-2xl bg-gradient-to-br from-slate-950 via-indigo-950 to-indigo-800 p-5 text-white shadow-lg sm:p-7">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-indigo-200">শুরুর হিসাব</p>
            <h1 class="mt-1 text-2xl font-black sm:text-3xl">ওপেনিং ব্যালেন্স যোগ</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-indigo-100">শুরুর তারিখে প্রতিটি খাতের টাকা এবং কার কাছে কত পাবেন বা কাকে কত দেবেন লিখুন। পাওনা মূলধনে যোগ হবে, দেনা বাদ যাবে—মোটটি সঙ্গে সঙ্গে দেখাবে।</p>
        </section>

        @php
            $partyReceivable = $openingReceivable;
            $partyPayable = $openingPayable;
            $partyNet = $openingReceivable - $openingPayable;
            $initialNet = $openingCapital ?? $partyNet;
        @endphp

        @if(!$openingCanEdit)
            <div class="mb-5 flex flex-col gap-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900 sm:flex-row sm:items-center sm:justify-between">
                <span>লেনদেন শুরু হয়েছে, তাই ওপেনিং ব্যালেন্স লক করা আছে। আনলক করলে একবার পরিবর্তন করে সংরক্ষণ করতে পারবেন।</span>
                <form method="POST" action="{{ route('bkash-agent.opening-balances.unlock') }}" class="shrink-0">
                    @csrf
                    <button class="w-full rounded-lg bg-amber-700 px-4 py-2 font-bold text-white hover:bg-amber-800 sm:w-auto">🔓 আনলক করুন</button>
                </form>
            </div>
        @elseif($opening?->is_unlocked)
            <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                ওপেনিং ব্যালেন্স একবারের জন্য আনলক আছে। সংরক্ষণ করলে আবার লক হবে।
            </div>
        @endif

        <form method="POST" action="{{ route('bkash-agent.opening-balances.update') }}" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
            @csrf @method('PUT')
            <div class="mb-5 grid gap-4 sm:grid-cols-[minmax(0,1fr)_minmax(220px,.7fr)] sm:items-end">
                <div>
                    <label for="opening_date" class="mb-1.5 block text-sm font-bold text-slate-700">ওপেনিং তারিখ *</label>
                    <input id="opening_date" type="date" name="opening_date" value="{{ old('opening_date', $openingDate) }}" required @disabled(!$openingCanEdit) class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm disabled:bg-slate-100">
                </div>
                <div class="rounded-xl bg-indigo-50 p-4">
                    <p class="text-xs font-bold text-indigo-700">প্রাথমিক নিট মূলধন</p>
                    <p id="opening-capital-total" class="mt-1 text-2xl font-black text-indigo-900">৳{{ number_format($initialNet / 100, 2) }}</p>
                    <p class="mt-1 text-[11px] text-indigo-700">সম্পদ + পাওনা − দায় − দেনা</p>
                </div>
            </div>

            @if($parties->isNotEmpty())
                <div class="mb-4 grid grid-cols-2 gap-3">
                    <div class="rounded-xl bg-emerald-50 p-3 text-xs text-emerald-800">শুরুর মোট পাওনা <b id="opening-receivable-total" class="mt-1 block text-base">৳{{ number_format($partyReceivable / 100, 2) }}</b></div>
                    <div class="rounded-xl bg-rose-50 p-3 text-xs text-rose-800">শুরুর মোট দেনা <b id="opening-payable-total" class="mt-1 block text-base">৳{{ number_format($partyPayable / 100, 2) }}</b></div>
                </div>
            @endif

            <div class="space-y-3">
                @foreach($accounts as $account)
                    @php
                        $isLiability = $account->isLiability();
                        $amount = old('balances.'.$account->id, $balanceRows->get($account->id)?->amount ?? 0);
                    @endphp
                    <label class="flex flex-col gap-3 rounded-xl border border-slate-200 bg-slate-50 p-3 sm:flex-row sm:items-center sm:justify-between sm:px-4">
                        <span class="min-w-0">
                            <span class="flex flex-wrap items-center gap-2 text-sm font-bold text-slate-800">
                                {{ $account->account_name }}
                                @if($account->isHandCash())
                                    <span class="rounded-full bg-indigo-100 px-2 py-0.5 text-[10px] font-bold text-indigo-700">ডিফল্ট খাত</span>
                                @endif
                            </span>
                            <span class="mt-1 block text-xs text-slate-500">
                                {{ $account->isHandCash() ? 'নগদ' : ($account->account_number && !str_starts_with($account->account_number, 'HEAD-') ? $account->account_number : '') }}
                                · {{ $isLiability ? 'দায়' : 'সম্পদ' }}
                                @if($account->isHandCash()) · ঋণাত্মক হলে দায় @endif
                            </span>
                        </span>
                        <span class="relative w-full sm:max-w-xs">
                            <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-sm text-slate-400">৳</span>
                            <input type="number" step="0.01" @unless($account->isHandCash()) min="0" @endunless name="balances[{{ $account->id }}]" value="{{ $amount }}" required @disabled(!$openingCanEdit) data-opening-balance data-nature="{{ $isLiability ? 'liability' : 'asset' }}" class="w-full rounded-lg border border-slate-300 bg-white py-2.5 pl-8 pr-3 text-right text-sm font-bold disabled:bg-slate-100">
                        </span>
                    </label>
                @endforeach
            </div>

            <section class="mt-6 border-t border-slate-200 pt-5">
                <h2 class="text-base font-black text-slate-900">ব্যক্তি / পক্ষের পাওনা ও দেনা</h2>
                <p class="mt-1 mb-3 text-xs text-slate-500">কার কাছে টাকা পাবেন তা পাওনা ঘরে, আর কাকে টাকা দিতে হবে তা দেনা ঘরে লিখুন। পাওনা মোট মূলধনে যোগ হবে, দেনা বাদ যাবে।</p>
                <div class="space-y-3">
                    @forelse($parties as $party)
                        @php($partyAmount = $partyOpeningBalances->get($party->id))
                        <div class="grid gap-3 rounded-xl border border-slate-200 bg-slate-50 p-3 sm:grid-cols-[minmax(0,1fr)_1fr_1fr] sm:items-center">
                            <span class="min-w-0">
                                <span class="block truncate text-sm font-bold text-slate-800">{{ $party->name }}</span>
                                <span class="text-xs text-slate-500">{{ $party->phone ?: 'ফোন নম্বর নেই' }}</span>
                            </span>
                            <label class="text-xs font-bold text-emerald-700">
                                আমার পাওনা
                                <span class="relative mt-1 block">
                                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-sm text-slate-400">৳</span>
                                    <input type="number" step="0.01" min="0" name="party_balances[{{ $party->id }}][receivable]" value="{{ old('party_balances.'.$party->id.'.receivable', $partyAmount['receivable']) }}" required @disabled(!$openingCanEdit) data-opening-party="receivable" class="w-full rounded-lg border border-slate-300 bg-white py-2.5 pl-8 pr-3 text-right text-sm font-bold text-slate-800 disabled:bg-slate-100">
                                </span>
                            </label>
                            <label class="text-xs font-bold text-rose-700">
                                আমার দেনা
                                <span class="relative mt-1 block">
                                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-sm text-slate-400">৳</span>
                                    <input type="number" step="0.01" min="0" name="party_balances[{{ $party->id }}][payable]" value="{{ old('party_balances.'.$party->id.'.payable', $partyAmount['payable']) }}" required @disabled(!$openingCanEdit) data-opening-party="payable" class="w-full rounded-lg border border-slate-300 bg-white py-2.5 pl-8 pr-3 text-right text-sm font-bold text-slate-800 disabled:bg-slate-100">
                                </span>
                            </label>
                        </div>
                    @empty
                        <p class="rounded-xl border border-dashed border-slate-300 p-4 text-sm text-slate-500">পাওনা/দেনা থাকলে আগে ড্যাশবোর্ডের “পাওনা” মেনু থেকে ব্যক্তি বা পক্ষ তৈরি করুন।</p>
                    @endforelse
                </div>
            </section>

            <div class="mt-5 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <a href="{{ route('bkash-agent.dashboard') }}" class="rounded-xl border border-slate-300 px-5 py-3 text-center text-sm font-bold text-slate-700 hover:bg-slate-50">ড্যাশবোর্ড</a>
                <button @disabled(!$openingCanEdit) class="rounded-xl bg-indigo-600 px-6 py-3 text-sm font-bold text-white shadow-sm hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-50">ওপেনিং ব্যালেন্স সংরক্ষণ</button>
            </div>
        </form>

        <p class="mt-4 text-center text-xs text-slate-500">প্রাথমিক মূলধন = ওপেনিং সম্পদ − দায় + ব্যক্তি/পক্ষের পাওনা − দেনা। পরে প্রতিটি পরিবর্তন ভাউচারে যোগ হবে।</p>
    </main>

    <script>
        const openingInputs = document.querySelectorAll('[data-opening-balance]');
        const partyInputs = document.querySelectorAll('[data-opening-party]');
        const totalElement = document.getElementById('opening-capital-total');
        const receivableElement = document.getElementById('opening-receivable-total');
        const payableElement = document.getElementById('opening-payable-total');

        function updateOpeningTotal() {
            let total = 0;
            let receivable = 0;
            let payable = 0;
            openingInputs.forEach((input) => {
                const amount = Math.round((Number(input.value) || 0) * 100);
                total += input.dataset.nature === 'liability' ? -amount : amount;
            });
            partyInputs.forEach((input) => {
                const amount = Math.round((Number(input.value) || 0) * 100);
                if (input.dataset.openingParty === 'receivable') {
                    receivable += amount;
                } else {
                    payable += amount;
                }
            });
            total += receivable - payable;
            totalElement.textContent = '৳' + (total / 100).toLocaleString('en-BD', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            });
            if (receivableElement) {
                receivableElement.textContent = '৳' + (receivable / 100).toLocaleString('en-BD', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                payableElement.textContent = '৳' + (payable / 100).toLocaleString('en-BD', {minimumFractionDigits: 2, maximumFractionDigits: 2});
            }
        }

        openingInputs.forEach((input) => input.addEventListener('input', updateOpeningTotal));
        partyInputs.forEach((input) => input.addEventListener('input', updateOpeningTotal));
        updateOpeningTotal();
    </script>
</body>
</html>
