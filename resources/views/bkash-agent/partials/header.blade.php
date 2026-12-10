<header class="no-print mb-4 flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-slate-950 px-4 py-4 text-white shadow-lg sm:px-5">
    <a href="{{ route('bkash-agent.dashboard') }}#overview" class="flex min-w-0 items-center gap-3">
        @if($agentSettings->logo_url)
            <img src="{{ $agentSettings->logo_url }}" alt="{{ $agentSettings->organization_name }}" class="h-12 w-12 shrink-0 rounded-xl bg-white object-contain p-1">
        @else
            <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-indigo-500 text-xl font-black text-white">SM</span>
        @endif
        <span class="min-w-0">
            <span class="block text-[10px] font-bold uppercase tracking-[0.2em] text-indigo-300">Smart Management</span>
            <span class="block truncate text-base font-black sm:text-lg">{{ $agentSettings->organization_name }}</span>
            <span class="block truncate text-[11px] text-slate-300">স্বাগতম, {{ auth()->user()->name }}</span>
        </span>
    </a>

    <div class="flex items-center gap-2">
        <a href="{{ route('bkash-agent.settings') }}" class="rounded-xl border border-white/15 bg-white/10 px-3 py-2 text-xs font-bold hover:bg-white/15">⚙️ সেটিংস</a>
        @if(session()->has('impersonate_by'))
            <form method="POST" action="{{ route('bkash-agent.impersonate.leave') }}">@csrf<button class="rounded-xl bg-indigo-600 px-3 py-2 text-xs font-bold">← Admin</button></form>
        @endif
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="rounded-xl bg-white/10 px-3 py-2 text-xs font-bold hover:bg-white/15">লগআউট</button></form>
    </div>
</header>
