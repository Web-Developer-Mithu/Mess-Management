@php
    $dashboardUrl = route('bkash-agent.dashboard');
    $menuItems = [
        ['key' => 'overview', 'label' => 'হোম', 'icon' => '⌂', 'anchor' => '#overview'],
        ['key' => 'opening', 'label' => 'ওপেনিং', 'icon' => '◉', 'anchor' => null],
        ['key' => 'transactions', 'label' => 'লেনদেন', 'icon' => '↔', 'anchor' => null],
        ['key' => 'accounts', 'label' => 'খাত', 'icon' => '▣', 'anchor' => '#accounts'],
        ['key' => 'ledger', 'label' => 'পাওনা', 'icon' => '৳', 'anchor' => '#ledger'],
        ['key' => 'reports', 'label' => 'রিপোর্ট', 'icon' => '▤', 'anchor' => '#history'],
        ['key' => 'settings', 'label' => 'সেটিং', 'icon' => '⚙', 'anchor' => null],
    ];
@endphp

<aside class="no-print fixed inset-y-0 left-0 z-40 hidden w-64 flex-col border-r border-slate-200 bg-white px-4 py-5 shadow-sm md:flex">
    <a href="{{ route('bkash-agent.dashboard') }}#overview" class="mb-7 flex items-center gap-3 rounded-xl px-2">
        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-indigo-600 text-lg font-black text-white">SM</span>
        <span>
            <span class="block text-xs font-black uppercase tracking-wider text-slate-900">Smart Management</span>
            <span class="mt-0.5 block text-[11px] text-slate-500">এজেন্ট পোর্টাল</span>
        </span>
    </a>
    <p class="mb-2 px-3 text-[10px] font-black uppercase tracking-widest text-slate-400">প্রধান মেনু</p>
    <nav aria-label="এজেন্ট পোর্টাল মেনু" class="space-y-1">
    @foreach($menuItems as $item)
        @php
            $href = match ($item['key']) {
                'settings' => route('bkash-agent.settings'),
                'opening' => route('bkash-agent.opening-balances'),
                'transactions' => route('bkash-agent.transactions'),
                default => $current === 'dashboard' ? $item['anchor'] : $dashboardUrl.$item['anchor'],
            };
            $active = $current === $item['key'] || ($current === 'dashboard' && $item['key'] === 'overview');
        @endphp
        <a href="{{ $href }}" @if($active) aria-current="page" @endif class="{{ $active ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }} flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold transition">
            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg {{ $active ? 'bg-indigo-100' : 'bg-slate-100' }} text-lg leading-none" aria-hidden="true">{{ $item['icon'] }}</span>
            <span>{{ $item['label'] }}</span>
        </a>
    @endforeach
    </nav>
    <div class="mt-auto rounded-xl bg-slate-50 p-3 text-xs">
        <p class="font-bold text-slate-700">{{ auth()->user()->name }}</p>
        <p class="mt-0.5 truncate text-slate-500">{{ auth()->user()->email }}</p>
    </div>
</aside>

<nav aria-label="মোবাইল এজেন্ট পোর্টাল মেনু" class="no-print fixed inset-x-0 bottom-0 z-40 border-t border-slate-200 bg-white/95 pb-[env(safe-area-inset-bottom)] shadow-[0_-8px_24px_rgba(15,23,42,.08)] backdrop-blur md:hidden">
    <div class="mx-auto grid max-w-3xl grid-cols-7 px-0.5 pt-1">
        @foreach($menuItems as $item)
            @php
                $href = match ($item['key']) {
                    'settings' => route('bkash-agent.settings'),
                    'opening' => route('bkash-agent.opening-balances'),
                    'transactions' => route('bkash-agent.transactions'),
                    default => $current === 'dashboard' ? $item['anchor'] : $dashboardUrl.$item['anchor'],
                };
                $active = $current === $item['key'] || ($current === 'dashboard' && $item['key'] === 'overview');
            @endphp
            <a href="{{ $href }}" @if($active) aria-current="page" @endif class="{{ $active ? 'text-indigo-700' : 'text-slate-500' }} flex min-w-0 flex-col items-center gap-0.5 rounded-xl px-0.5 py-1.5 text-[9px] font-bold sm:text-[10px]">
                <span class="{{ $active ? 'bg-indigo-100' : 'bg-slate-100' }} grid h-7 w-7 place-items-center rounded-xl text-base leading-none sm:h-8 sm:w-8 sm:text-lg" aria-hidden="true">{{ $item['icon'] }}</span>
                <span class="truncate">{{ $item['label'] }}</span>
            </a>
        @endforeach
    </div>
</nav>
