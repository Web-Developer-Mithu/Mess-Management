<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>রান্নাঘরের স্টক ও মজুদ ট্র্যাকার (Inventory) | Mess Manager</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 font-sans text-slate-800 antialiased" x-data="{ addItemModal: false, adjustModal: false, activeItem: null, adjustAction: 'add' }">
    <x-toast />

    <div class="mx-auto max-w-7xl px-3 py-6 sm:px-6 lg:px-8">
        
        <!-- TOP HEADER -->
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-emerald-600">
                    <span>মেস কিচেন ম্যানেজমেন্ট</span>
                    <span>•</span>
                    <span>প্যান্ট্রি ও স্টক ট্র্যাকার</span>
                </div>
                <h1 class="mt-1 text-2xl sm:text-3xl font-black text-slate-900 tracking-tight flex items-center gap-2">
                    <span>📦 রান্নাঘরের স্টক ও মজুদ খাতা</span>
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 font-medium mt-1">
                    চাল, ডাল, তেল, মসলা ও রান্নার নিত্যপ্রয়োজনীয় জিনিসপত্রের বর্তমান মজুদ
                </p>
            </div>

            <div class="flex items-center gap-2 flex-wrap">
                <a href="{{ route('dashboard') }}"
                    class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs sm:text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50 transition">
                    ← ড্যাশবোর্ড
                </a>
                <a href="{{ route('bazar.index') }}"
                    class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-2.5 text-xs sm:text-sm font-bold text-amber-700 shadow-sm hover:bg-amber-100 transition">
                    🛒 বাজার ফর্দ
                </a>
                <button @click="addItemModal = true"
                    class="rounded-xl bg-emerald-600 px-4 py-2.5 text-xs sm:text-sm font-bold text-white shadow-lg shadow-emerald-600/30 hover:bg-emerald-700 transition">
                    + নতুন স্টক যোগ
                </button>
            </div>
        </div>

        <!-- STATS TILES -->
        <div class="mb-6 grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">মোট মজুদ আইটেম</p>
                    <span class="rounded-lg bg-slate-100 p-1.5 text-slate-700 text-sm">📋</span>
                </div>
                <p class="mt-2 text-2xl font-black text-slate-900">{{ $totalItems }} টি</p>
                <p class="mt-0.5 text-xs text-slate-400">ট্র্যাক করা পণ্যের সংখ্যা</p>
            </div>

            <div class="rounded-2xl border {{ $lowStockCount > 0 ? 'border-rose-300 bg-rose-50/50' : 'border-emerald-100 bg-white' }} p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-bold uppercase tracking-wider {{ $lowStockCount > 0 ? 'text-rose-700 font-black' : 'text-slate-400' }}">
                        স্টক শেষ পর্যায়ে (Low Stock)
                    </p>
                    <span class="rounded-lg {{ $lowStockCount > 0 ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }} p-1.5 text-sm">
                        {{ $lowStockCount > 0 ? '⚠️' : '✓' }}
                    </span>
                </div>
                <p class="mt-2 text-2xl font-black {{ $lowStockCount > 0 ? 'text-rose-700' : 'text-emerald-600' }}">
                    {{ $lowStockCount }} টি
                </p>
                <p class="mt-0.5 text-xs {{ $lowStockCount > 0 ? 'text-rose-600' : 'text-slate-400' }}">
                    {{ $lowStockCount > 0 ? 'দ্রুত বাজারে ফর্দ দেওয়া প্রয়োজন' : 'সবকিছুর পর্যাপ্ত মজুদ রয়েছে' }}
                </p>
            </div>

            <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">১-ক্লিক বাজার ফর্দ</p>
                    <span class="rounded-lg bg-blue-50 p-1.5 text-blue-600 text-sm">🛒</span>
                </div>
                <p class="mt-2 text-sm font-bold text-blue-700">স্বয়ংক্রিয় রি-অর্ডার</p>
                <p class="mt-0.5 text-xs text-slate-400">যেকোনো আইটেম এক ক্লিকেই বাজারে চলে যায়</p>
            </div>
        </div>

        <!-- LOW STOCK WARNING BANNER -->
        @if ($lowStockCount > 0)
            <div class="mb-6 rounded-2xl border border-rose-300 bg-rose-50 p-4 shadow-sm">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="text-2xl">⚠️</span>
                        <div>
                            <strong class="text-sm font-black text-rose-900">রান্নাঘরের কিছু জিনিসের স্টক শেষ পর্যায়ে!</strong>
                            <p class="text-xs text-rose-700 mt-0.5">
                                @foreach ($lowStockItems as $li)
                                    <span class="inline-block bg-white/80 rounded px-2 py-0.5 text-rose-800 font-bold mr-1 border border-rose-200">
                                        {{ $li->item_name }}: আর মাত্র {{ $li->current_stock }} {{ $li->unit }}
                                    </span>
                                @endforeach
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- INVENTORY TABLE -->
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm mb-6">
            <div class="border-b border-slate-100 p-4 flex items-center justify-between">
                <h2 class="font-bold text-slate-800 text-sm sm:text-base">মজুদ পণ্যের তালিকা ({{ $totalItems }} টি)</h2>
            </div>

            <div class="overflow-x-auto" style="-webkit-overflow-scrolling: touch;">
                <table class="w-full text-left text-xs sm:text-sm text-slate-600">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3">পণ্যের নাম</th>
                            <th class="px-4 py-3 whitespace-nowrap">বর্তমান মজুদ</th>
                            <th class="px-4 py-3 whitespace-nowrap">সতর্কবার্তা মাত্রা</th>
                            <th class="px-4 py-3 whitespace-nowrap">স্ট্যাটাস</th>
                            <th class="px-4 py-3 whitespace-nowrap">সর্বশেষ রিস্টক</th>
                            <th class="px-4 py-3">নোট</th>
                            <th class="px-4 py-3 text-right whitespace-nowrap">স্টক নিয়ন্ত্রণ ও একশন</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @forelse ($items as $item)
                            <tr class="hover:bg-slate-50/80 transition {{ $item->isLowStock() ? 'bg-rose-50/30' : '' }}">
                                <td class="px-4 py-3 font-bold text-slate-900 whitespace-nowrap">
                                    {{ $item->item_name }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="text-base font-black {{ $item->isLowStock() ? 'text-rose-600' : 'text-slate-800' }}">
                                        {{ $item->current_stock }}
                                    </span>
                                    <span class="text-xs font-semibold text-slate-500">{{ $item->unit }}</span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-slate-500 text-xs">
                                    {{ $item->min_alert_stock }} {{ $item->unit }} বা কম
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @if ($item->isLowStock())
                                        <span class="inline-flex items-center rounded-full bg-rose-100 px-2.5 py-0.5 text-[10px] font-black text-rose-700 border border-rose-200">
                                            🚨 স্টক শেষ পর্যায়ে
                                        </span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-[10px] font-bold text-emerald-700">
                                            ✓ পর্যাপ্ত মজুদ
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-xs text-slate-500">
                                    {{ $item->last_restocked_date ? \Carbon\Carbon::parse($item->last_restocked_date)->format('d M, Y') : '-' }}
                                </td>
                                <td class="px-4 py-3 text-xs text-slate-400 max-w-xs truncate">
                                    {{ $item->notes ?: '-' }}
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                                    <!-- QUICK ADJUST BUTTON -->
                                    <button @click="activeItem = { id: {{ $item->id }}, name: '{{ addslashes($item->item_name) }}', unit: '{{ $item->unit }}', stock: {{ $item->current_stock }} }; adjustAction = 'add'; adjustModal = true"
                                        title="স্টক বৃদ্ধি করুন (+)"
                                        class="inline-flex items-center gap-1 rounded-lg border border-emerald-200 bg-emerald-50 px-2 py-1 text-xs font-bold text-emerald-700 hover:bg-emerald-100 transition shadow-sm">
                                        + যোগ
                                    </button>
                                    <button @click="activeItem = { id: {{ $item->id }}, name: '{{ addslashes($item->item_name) }}', unit: '{{ $item->unit }}', stock: {{ $item->current_stock }} }; adjustAction = 'subtract'; adjustModal = true"
                                        title="স্টক খরচ করুন (-)"
                                        class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2 py-1 text-xs font-bold text-slate-600 hover:bg-slate-100 transition shadow-sm">
                                        - খরচ
                                    </button>

                                    <!-- SEND TO BAZAR LIST BUTTON -->
                                    <form method="POST" action="{{ route('inventory.send_to_bazar', $item) }}" class="inline">
                                        @csrf
                                        <button type="submit" title="সরাসরি বাজার ফর্দে যুক্ত করুন"
                                            class="inline-flex items-center gap-1 rounded-lg border border-amber-300 bg-amber-50 px-2 py-1 text-xs font-bold text-amber-800 hover:bg-amber-100 transition shadow-sm">
                                            🛒 বাজারে দাও
                                        </button>
                                    </form>

                                    <!-- DELETE BUTTON -->
                                    <form method="POST" action="{{ route('inventory.destroy', $item) }}" class="inline" onsubmit="return confirm('এই স্টক আইটেমটি মুছে ফেলতে চান?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="ডিলিট" class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-2 py-1 text-xs font-semibold text-rose-600 hover:bg-rose-50">
                                            🗑️
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-12 text-center text-slate-400">
                                    কোনো পণ্য বা স্টক রেকর্ড পাওয়া যায়নি। উপরের "+ নতুন স্টক যোগ" দিয়ে আইটেম যোগ করুন।
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- MODAL: ADD STOCK ITEM -->
    <div x-show="addItemModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4 backdrop-blur-sm">
        <div @click.away="addItemModal = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                <h3 class="text-lg font-black text-slate-900">নতুন স্টক আইটেম যোগ করুন</h3>
                <button @click="addItemModal = false" class="text-slate-400 hover:text-slate-600 text-xl">&times;</button>
            </div>
            <form method="POST" action="{{ route('inventory.store') }}" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">আইটেমের নাম <span class="text-red-500">*</span></label>
                    <input type="text" name="item_name" required placeholder="যেমন: মিনিকেট চাল, সয়াবিন তেল, মসুর ডাল, পেঁয়াজ"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">একক (Unit) <span class="text-red-500">*</span></label>
                        <select name="unit" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                            <option value="কেজি">কেজি (Kg)</option>
                            <option value="লিটার">লিটার (Ltr)</option>
                            <option value="বস্তা">বস্তা (Bag)</option>
                            <option value="প্যাকেট">প্যাকেট (Pkt)</option>
                            <option value="পিস">পিস (Pcs)</option>
                            <option value="গ্রাম">গ্রাম (Gm)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">বর্তমান মজুদ পরিমাণ <span class="text-red-500">*</span></label>
                        <input type="number" step="0.01" name="current_stock" required placeholder="0.00"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">সতর্কবার্তা মাত্রা (Low Stock Alert Level)</label>
                    <input type="number" step="0.01" name="min_alert_stock" value="2.00" required
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                    <span class="text-[11px] text-slate-400">এই পরিমাণের নিচে নামলে সিস্টেমে সতর্কবার্তা দেখাবে</span>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">নোট / বিবরণ</label>
                    <input type="text" name="notes" placeholder="যেমন: কিচেনের ডানপাশের তাক"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                </div>
                <div class="pt-3 flex items-center justify-end gap-2">
                    <button type="button" @click="addItemModal = false" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-100">
                        বাতিল
                    </button>
                    <button type="submit" class="rounded-xl bg-emerald-600 px-5 py-2 text-sm font-bold text-white hover:bg-emerald-700 shadow">
                        আইটেম সংরক্ষণ
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: QUICK ADJUST STOCK (+ / -) -->
    <div x-show="adjustModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4 backdrop-blur-sm">
        <div @click.away="adjustModal = false" class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                <h3 class="text-base font-black text-slate-900" x-text="adjustAction === 'add' ? 'স্টকে নতুন পণ্য যোগ' : 'স্টক থেকে পণ্য খরচ'"></h3>
                <button @click="adjustModal = false" class="text-slate-400 hover:text-slate-600 text-xl">&times;</button>
            </div>
            <form :action="'/inventory/' + activeItem?.id + '/adjust'" method="POST" class="space-y-3.5">
                @csrf
                <input type="hidden" name="action" :value="adjustAction">
                
                <div class="rounded-xl p-3 text-xs" :class="adjustAction === 'add' ? 'bg-emerald-50 text-emerald-900' : 'bg-slate-100 text-slate-800'">
                    পণ্য: <strong class="text-sm" x-text="activeItem?.name"></strong><br>
                    বর্তমান মজুদ: <span class="font-bold" x-text="activeItem?.stock + ' ' + activeItem?.unit"></span>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1" x-text="adjustAction === 'add' ? 'যোগ করার পরিমাণ (' + activeItem?.unit + ')' : 'খরচের পরিমাণ (' + activeItem?.unit + ')'"></label>
                    <input type="number" step="0.01" name="quantity" required placeholder="0.00"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                </div>

                <div class="pt-3 flex items-center justify-end gap-2">
                    <button type="button" @click="adjustModal = false" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-100">
                        বাতিল
                    </button>
                    <button type="submit" class="rounded-xl px-5 py-2 text-sm font-bold text-white shadow"
                        :class="adjustAction === 'add' ? 'bg-emerald-600 hover:bg-emerald-700' : 'bg-slate-900 hover:bg-slate-800'">
                        আপডেট করুন
                    </button>
                </div>
            </form>
        </div>
    </div>

</body>

</html>
