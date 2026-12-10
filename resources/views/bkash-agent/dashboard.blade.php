<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>বিকাশ এজেন্ট পোর্টাল</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Serif+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>body{font-family:'Noto Serif Bengali','Inter',system-ui,sans-serif}</style>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800">
    <div class="mx-auto max-w-6xl px-4 py-6 sm:py-8">
        <header class="mb-6 flex flex-col gap-4 rounded-2xl bg-slate-900 px-5 py-5 text-white sm:flex-row sm:items-center sm:justify-between">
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

        @if(session('success'))
            <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
        @endif

        <div class="grid gap-6 lg:grid-cols-[minmax(0,1.15fr)_minmax(280px,.85fr)]">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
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

                    <div class="mb-2 flex items-center justify-between">
                        <label class="text-sm font-bold text-slate-800">একাউন্ট অনুযায়ী টাকা</label>
                        <button type="button" onclick="addAccountRow()" class="rounded-lg bg-pink-50 px-3 py-1.5 text-xs font-bold text-pink-700">+ একাউন্ট যোগ করুন</button>
                    </div>
                    <div id="accountRows" class="space-y-2">
                        @if($report && $report->accounts->isNotEmpty())
                            @foreach($report->accounts as $account)
                                <div class="account-row grid grid-cols-[1fr_120px_36px] gap-2">
                                    <input name="account_names[]" value="{{ $account->account_name }}" placeholder="যেমন: বিকাশ পার্সোনাল" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                    <input type="number" step="0.01" min="0" name="account_amounts[]" value="{{ $account->amount }}" placeholder="টাকা" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                    <button type="button" onclick="removeAccountRow(this)" class="rounded-lg bg-rose-50 text-rose-600">×</button>
                                </div>
                            @endforeach
                        @else
                            <div class="account-row grid grid-cols-[1fr_120px_36px] gap-2">
                                <input name="account_names[]" value="বিকাশ পার্সোনাল" placeholder="একাউন্টের নাম" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                <input type="number" step="0.01" min="0" name="account_amounts[]" value="0" placeholder="টাকা" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                <button type="button" onclick="removeAccountRow(this)" class="rounded-lg bg-rose-50 text-rose-600">×</button>
                            </div>
                        @endif
                    </div>

                    <div class="mt-4">
                        <label class="mb-1 block text-xs font-bold text-slate-600">নোট (ঐচ্ছিক)</label>
                        <textarea name="notes" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" placeholder="আজকের হিসাব বা বিশেষ নোট">{{ old('notes', $report->notes ?? '') }}</textarea>
                    </div>
                    <button class="mt-4 w-full rounded-xl bg-indigo-600 px-5 py-3 text-sm font-bold text-white hover:bg-indigo-700">হিসাব সেভ করুন</button>
                </form>
            </section>

            <aside class="space-y-6">
                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="mb-3 text-sm font-bold text-slate-900">পাসওয়ার্ড পরিবর্তন</h2>
                    <form method="POST" action="{{ route('bkash-agent.password.update') }}" class="space-y-2">
                        @csrf @method('PUT')
                        <input type="password" name="current_password" required placeholder="বর্তমান পাসওয়ার্ড" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <input type="password" name="password" required minlength="6" placeholder="নতুন পাসওয়ার্ড" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <input type="password" name="password_confirmation" required placeholder="পাসওয়ার্ড পুনরায় লিখুন" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <button class="w-full rounded-lg bg-slate-800 px-4 py-2 text-xs font-bold text-white">পাসওয়ার্ড আপডেট</button>
                    </form>
                </section>
                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="mb-3 text-sm font-bold text-slate-900">সাম্প্রতিক হিসাব</h2>
                    <div class="space-y-2">
                        @forelse($reports as $item)
                            <a href="{{ route('bkash-agent.dashboard', ['date' => $item->report_date->toDateString()]) }}" class="block rounded-xl border border-slate-200 p-3 hover:border-indigo-300 hover:bg-indigo-50/40">
                                <div class="flex justify-between text-xs"><b>{{ $item->report_date->format('d M Y') }}</b><b class="text-emerald-700">৳{{ number_format((float)$item->hand_cash,2) }} হাত</b></div>
                                <div class="mt-1 text-[11px] text-slate-500">মুলধন ৳{{ number_format((float)$item->capital_deposit,2) }} · একাউন্ট ৳{{ number_format($item->totalAccountBalance(),2) }}</div>
                            </a>
                        @empty
                            <p class="text-xs text-slate-400">এখনও হিসাব নেই।</p>
                        @endforelse
                    </div>
                    <div class="mt-3">{{ $reports->links() }}</div>
                </section>
            </aside>
        </div>
    </div>
    <script>
        function addAccountRow(){
            const row=document.createElement('div');
            row.className='account-row grid grid-cols-[1fr_120px_36px] gap-2';
            row.innerHTML='<input name="account_names[]" placeholder="একাউন্টের নাম" class="rounded-lg border border-slate-300 px-3 py-2 text-sm"><input type="number" step="0.01" min="0" name="account_amounts[]" value="0" placeholder="টাকা" class="rounded-lg border border-slate-300 px-3 py-2 text-sm"><button type="button" onclick="removeAccountRow(this)" class="rounded-lg bg-rose-50 text-rose-600">×</button>';
            document.getElementById('accountRows').appendChild(row);
        }
        function removeAccountRow(button){button.closest('.account-row').remove();}
    </script>
</body>
</html>
