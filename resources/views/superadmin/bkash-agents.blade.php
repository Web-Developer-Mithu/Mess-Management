<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>বিকাশ এজেন্ট হিসাব - Super Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Serif+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>body{font-family:'Noto Serif Bengali','Inter',system-ui,sans-serif}</style>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">
    <main class="max-w-6xl mx-auto px-4 py-8">
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('superadmin.dashboard') }}" class="text-sm font-semibold text-indigo-600">← সুপার অ্যাডমিন ড্যাশবোর্ড</a>
                <h1 class="mt-1 text-2xl font-bold text-slate-900">💳 বিকাশ এজেন্ট হিসাব</h1>
                <p class="text-sm text-slate-500">এজেন্ট অ্যাকাউন্ট তৈরি করুন, পাসওয়ার্ড পরিচালনা করুন এবং সরাসরি লগইন করুন।</p>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
        @endif

        <section class="mb-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="mb-4 text-base font-bold text-slate-900">নতুন বিকাশ এজেন্ট অ্যাকাউন্ট</h2>
            <form method="POST" action="{{ route('superadmin.bkash-agents.store') }}" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4 items-end">
                @csrf
                <div>
                    <label class="mb-1 block text-xs font-semibold text-slate-700">নাম *</label>
                    <input name="name" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" placeholder="এজেন্টের নাম">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-slate-700">ইমেইল *</label>
                    <input type="email" name="email" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" placeholder="agent@example.com">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-slate-700">পাসওয়ার্ড *</label>
                    <input type="password" name="password" required minlength="6" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" placeholder="কমপক্ষে ৬ অক্ষর">
                </div>
                <button class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-indigo-700">+ অ্যাকাউন্ট তৈরি</button>
            </form>
        </section>

        <section class="space-y-4">
            @forelse($agents as $agent)
                @php($latest = $agent->bkashReports->first())
                @php($ledgerSummary = $agentLedgerSummaries[$agent->id])
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-lg font-bold text-slate-900">{{ $agent->name }}</h3>
                                <span class="rounded-full bg-pink-50 px-2.5 py-0.5 text-[11px] font-bold text-pink-700">bKash Agent</span>
                            </div>
                            <p class="mt-0.5 text-xs text-slate-500">{{ $agent->email }}</p>
                            @if($ledgerSummary['opening'])
                                <div class="mt-3 grid grid-cols-2 gap-2 text-xs sm:grid-cols-3 xl:grid-cols-6">
                                    <div class="rounded-lg bg-slate-50 p-2"><span class="block text-slate-500">ওপেনিং তারিখ</span><b>{{ $ledgerSummary['opening']->opening_date->format('d M Y') }}</b></div>
                                    <div class="rounded-lg bg-blue-50 p-2"><span class="block text-blue-600">প্রাথমিক মূলধন</span><b>৳{{ number_format($ledgerSummary['openingCapital'] / 100, 2) }}</b></div>
                                    <div class="rounded-lg bg-amber-50 p-2"><span class="block text-amber-700">মোট সম্পদ</span><b>৳{{ number_format($ledgerSummary['totalAssets'] / 100, 2) }}</b></div>
                                    <div class="rounded-lg bg-rose-50 p-2"><span class="block text-rose-700">দায় / দেনা</span><b>৳{{ number_format(($ledgerSummary['totalLiabilities'] + $ledgerSummary['payable']) / 100, 2) }}</b></div>
                                    <div class="rounded-lg bg-slate-100 p-2"><span class="block text-slate-600">বর্তমান মূলধন</span><b>৳{{ number_format($ledgerSummary['netAssets'] / 100, 2) }}</b></div>
                                    <div class="{{ ($latestProfits[$agent->id] ?? 0) >= 0 ? 'bg-emerald-50 text-emerald-800' : 'bg-rose-50 text-rose-800' }} rounded-lg p-2"><span class="block">মোট {{ ($latestProfits[$agent->id] ?? 0) >= 0 ? 'লাভ' : 'লস' }}</span><b>৳{{ number_format(abs($latestProfits[$agent->id] ?? 0), 2) }}</b></div>
                                </div>
                                <div class="mt-2 flex flex-wrap gap-2">
                                    @foreach($ledgerSummary['headBalances'] as $balance)
                                        <span class="rounded-lg border border-slate-200 px-2.5 py-1 text-xs">
                                            {{ $balance->account->account_name }}:
                                            <b>৳{{ number_format($balance->amount / 100, 2) }}</b>
                                            @if($balance->account->isLiability()) <span class="text-rose-700">(দায়)</span> @endif
                                        </span>
                                    @endforeach
                                </div>
                                @if(($agentPartyBalances[$agent->id] ?? collect())->isNotEmpty())
                                    <div class="mt-2 flex flex-wrap gap-2">
                                        @foreach($agentPartyBalances[$agent->id] as $balance)
                                            <span class="rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-1 text-xs">
                                                {{ $balance->party->name }}
                                                @if($balance->receivable) · পাওনা <b>৳{{ number_format($balance->receivable / 100,2) }}</b> @endif
                                                @if($balance->payable) · দেনা <b>৳{{ number_format($balance->payable / 100,2) }}</b> @endif
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            @elseif($latest)
                                <p class="mt-3 text-xs text-slate-400">পুরোনো রিপোর্ট আছে, কিন্তু নতুন ওপেনিং ব্যালেন্স এখনো দেওয়া হয়নি।</p>
                            @else
                                <p class="mt-3 text-xs text-slate-400">এখনও ওপেনিং ব্যালেন্স দেওয়া হয়নি।</p>
                            @endif
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <form method="POST" action="{{ route('superadmin.bkash-agents.login', $agent) }}">
                                @csrf
                                <button class="rounded-lg bg-emerald-600 px-4 py-2 text-xs font-bold text-white">🔑 সরাসরি লগইন</button>
                            </form>
                            <button type="button" onclick='openEdit({{ $agent->id }}, @json($agent->name), @json($agent->email))'
                                class="rounded-lg border border-slate-300 px-4 py-2 text-xs font-bold text-slate-700">✏️ Edit</button>
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-500">কোনো বিকাশ এজেন্ট অ্যাকাউন্ট নেই।</div>
            @endforelse
        </section>
    </main>

    <div id="editModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
        <form id="editForm" method="POST" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
            @csrf @method('PUT')
            <h3 class="mb-4 text-lg font-bold">এজেন্ট তথ্য Edit করুন</h3>
            <div class="space-y-3">
                <div><label class="mb-1 block text-xs font-semibold">নাম</label><input id="editName" name="name" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
                <div><label class="mb-1 block text-xs font-semibold">ইমেইল</label><input id="editEmail" type="email" name="email" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
                <div><label class="mb-1 block text-xs font-semibold">নতুন পাসওয়ার্ড (ঐচ্ছিক)</label><input type="password" name="password" minlength="6" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            </div>
            <div class="mt-5 flex justify-end gap-2">
                <button type="button" onclick="closeEdit()" class="rounded-lg border border-slate-300 px-4 py-2 text-sm">Cancel</button>
                <button class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-bold text-white">Save</button>
            </div>
        </form>
    </div>
    <script>
        function openEdit(id,name,email){
            document.getElementById('editForm').action="{{ url('/superadmin/bkash-agents') }}/"+id;
            document.getElementById('editName').value=name;
            document.getElementById('editEmail').value=email;
            const modal=document.getElementById('editModal');modal.classList.remove('hidden');modal.classList.add('flex');
        }
        function closeEdit(){const modal=document.getElementById('editModal');modal.classList.add('hidden');modal.classList.remove('flex')}
    </script>
</body>
</html>
