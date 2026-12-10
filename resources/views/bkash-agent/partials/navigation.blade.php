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

<nav aria-label="এজেন্ট পোর্টাল মেনু" class="no-print mb-5 hidden grid-cols-7 gap-2 rounded-2xl border border-slate-200 bg-white p-2 shadow-sm md:grid">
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
        <a href="{{ $href }}" @if($active) aria-current="page" @endif class="{{ $active ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }} flex items-center justify-center gap-2 rounded-xl px-2 py-3 text-sm font-bold transition">
            <span class="text-lg leading-none" aria-hidden="true">{{ $item['icon'] }}</span>
            <span>{{ $item['label'] }}</span>
        </a>
    @endforeach
</nav>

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
