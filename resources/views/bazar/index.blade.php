<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>বাজারের ফর্দ ও চাহিদাপত্র | Mess Manager</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 font-sans text-slate-800 antialiased" x-data="{ addModal: false, convertModal: false, activeItem: null }">
    <x-toast />

    <div class="mx-auto max-w-7xl px-4 py-8">
        <!-- HEADER -->
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-emerald-600">
                    <span>মেস বাজার ব্যবস্থাপনা</span>
                    <span>•</span>
                    <span>দৈনিক চাহিদাপত্র</span>
                </div>
                <h1 class="mt-1 text-2xl sm:text-3xl font-black text-slate-900 flex items-center gap-2">
                    <span>🛒 বাজারের ফর্দ ও চাহিদাপত্র</span>
                </h1>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('dashboard') }}"
                    class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                    ← ড্যাশবোর্ড
                </a>
                <button @click="addModal = true"
                    class="rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white shadow-lg shadow-emerald-600/30 transition hover:bg-emerald-700">
                    + নতুন বাজার ফর্দ যোগ
                </button>
            </div>
        </div>

        <!-- STATS TILES -->
        <div class="mb-6 grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
            <div class="rounded-2xl border border-amber-100 bg-white p-4 shadow-sm">
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wide">কেনা বাকি (Pending)</p>
                <p class="mt-1.5 text-xl sm:text-2xl font-black text-amber-600">{{ $pendingCount }} টি</p>
                <p class="text-[11px] text-slate-400 mt-0.5">আনুমানিক ৳{{ number_format($estimatedPendingTotal, 2) }}</p>
            </div>
            <div class="rounded-2xl border border-emerald-100 bg-white p-4 shadow-sm">
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wide">কেনা সম্পন্ন</p>
                <p class="mt-1.5 text-xl sm:text-2xl font-black text-emerald-600">{{ $purchasedCount }} টি</p>
                <p class="text-[11px] text-slate-400 mt-0.5">প্রকৃত খরচ ৳{{ number_format($actualPurchasedTotal, 2) }}</p>
            </div>
            <div class="rounded-2xl border border-blue-100 bg-white p-4 shadow-sm">
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wide">সাপ্তাহিক শিডিউল</p>
                <div class="mt-1.5">
                    <a href="{{ route('menus.weekly') }}" class="text-sm font-bold text-blue-600 hover:underline">
                        বাজার রুটিন দেখুন →
                    </a>
                </div>
                <p class="text-[11px] text-slate-400 mt-0.5">কে কোন দিন বাজার করবে</p>
            </div>
            <div class="rounded-2xl border border-purple-100 bg-white p-4 shadow-sm">
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wide">মেস খরচ তালিকা</p>
                <div class="mt-1.5">
                    <a href="{{ route('expenses.index') }}" class="text-sm font-bold text-purple-600 hover:underline">
                        সকল খরচ দেখুন →
                    </a>
                </div>
                <p class="text-[11px] text-slate-400 mt-0.5">১-ক্লিকে এক্সপেন্স যুক্ত হয়</p>
            </div>
        </div>

        <!-- FILTER TABS -->
        <div class="mb-4 flex items-center gap-2 border-b border-slate-200 pb-3">
            <a href="{{ route('bazar.index') }}"
                class="rounded-xl px-3.5 py-1.5 text-xs font-bold transition {{ $status === 'all' ? 'bg-slate-900 text-white' : 'bg-white text-slate-600 hover:bg-slate-200' }}">
                সকল আইটেম
            </a>
            <a href="{{ route('bazar.index', ['status' => 'pending']) }}"
                class="rounded-xl px-3.5 py-1.5 text-xs font-bold transition {{ $status === 'pending' ? 'bg-amber-500 text-white' : 'bg-white text-slate-600 hover:bg-slate-200' }}">
                কেনা বাকি ({{ $pendingCount }})
            </a>
            <a href="{{ route('bazar.index', ['status' => 'purchased']) }}"
                class="rounded-xl px-3.5 py-1.5 text-xs font-bold transition {{ $status === 'purchased' ? 'bg-emerald-600 text-white' : 'bg-white text-slate-600 hover:bg-slate-200' }}">
                কেনা শেষ ({{ $purchasedCount }})
            </a>
        </div>

        <!-- BAZAR ITEMS LIST -->
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3.5 w-12 text-center">স্ট্যাটাস</th>
                            <th class="px-4 py-3.5">বাজারের আইটেম</th>
                            <th class="px-4 py-3.5">পরিমাণ</th>
                            <th class="px-4 py-3.5">দায়িত্বপ্রাপ্ত মেম্বার</th>
                            <th class="px-4 py-3.5">আনুমানিক / প্রকৃত দাম</th>
                            <th class="px-4 py-3.5">নোট</th>
                            <th class="px-4 py-3.5 text-right">একশন</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @forelse ($items as $item)
                            <tr class="hover:bg-slate-50/75 transition {{ $item->status === 'purchased' ? 'bg-slate-50/40 text-slate-400' : '' }}">
                                <td class="px-4 py-3 text-center">
                                    <form method="POST" action="{{ route('bazar.toggle', $item) }}">
                                        @csrf
                                        <button type="submit" title="স্ট্যাটাস পরিবর্তন করুন" class="text-xl">
                                            @if($item->status === 'purchased')
                                                <span class="text-emerald-500">✅</span>
                                            @else
                                                <span class="text-slate-300 hover:text-amber-500">⬜</span>
                                            @endif
                                        </button>
                                    </form>
                                </td>
                                <td class="px-4 py-3 font-bold text-slate-900">
                                    <span class="{{ $item->status === 'purchased' ? 'line-through text-slate-400' : '' }}">
                                        {{ $item->item_name }}
                                    </span>
                                    @if ($item->expense_id)
                                        <span class="ml-1.5 inline-flex items-center rounded bg-purple-100 px-1.5 py-0.5 text-[10px] font-bold text-purple-700">
                                            খরচে যুক্ত ✓
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-slate-700">
                                    {{ $item->quantity ?: '-' }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @if ($item->assignedMember)
                                        <span class="inline-flex items-center rounded-lg bg-blue-50 px-2 py-0.5 text-xs font-semibold text-blue-700">
                                            👤 {{ $item->assignedMember->name }}
                                        </span>
                                    @else
                                        <span class="text-slate-400 text-xs">নির্ধারিত নেই</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @if ($item->status === 'purchased')
                                        <span class="font-extrabold text-emerald-600">
                                            ৳{{ number_format($item->actual_cost ?: $item->estimated_cost, 2) }}
                                        </span>
                                    @else
                                        <span class="text-slate-600">
                                            ৳{{ number_format($item->estimated_cost, 2) }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-slate-500 max-w-xs truncate text-xs">
                                    {{ $item->notes ?: '-' }}
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                                    @if (!$item->expense_id)
                                        <button @click="activeItem = { id: {{ $item->id }}, name: '{{ addslashes($item->item_name) }}', cost: '{{ $item->actual_cost ?: $item->estimated_cost }}' }; convertModal = true"
                                            title="মেসের খরচে যুক্ত করুন"
                                            class="inline-flex items-center gap-1 rounded-lg border border-purple-200 bg-purple-50 px-2.5 py-1 text-xs font-bold text-purple-700 hover:bg-purple-100 shadow-sm">
                                            ⚡ খরচে যোগ
                                        </button>
                                    @endif
                                    <form method="POST" action="{{ route('bazar.destroy', $item) }}" class="inline" onsubmit="return confirm('ফর্দ থেকে এই আইটেম মুছে ফেলতে চান?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="ডিলিট" class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-2 py-1 text-xs font-semibold text-red-600 hover:bg-red-50">
                                            🗑️
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-12 text-center text-slate-400">
                                    কোনো বাজারের আইটেম পাওয়া যায়নি।
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($items->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $items->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- MODAL: ADD BAZAR ITEM -->
    <div x-show="addModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4 backdrop-blur-sm">
        <div @click.away="addModal = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                <h3 class="text-lg font-black text-slate-900">নতুন বাজারের আইটেম যোগ করুন</h3>
                <button @click="addModal = false" class="text-slate-400 hover:text-slate-600 text-xl">&times;</button>
            </div>
            <form method="POST" action="{{ route('bazar.store') }}" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">আইটেমের নাম <span class="text-red-500">*</span></label>
                    <input type="text" name="item_name" required placeholder="যেমন: পেঁয়াজ, সয়াবিন তেল, ডিম"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">পরিমাণ</label>
                        <input type="text" name="quantity" placeholder="যেমন: ৫ কেজি, ২ লিটার"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">আনুমানিক দাম (৳)</label>
                        <input type="number" step="0.01" name="estimated_cost" placeholder="0.00"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">দায়িত্বপ্রাপ্ত মেম্বার (যে বাজার করবে)</label>
                    <select name="assigned_member_id" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                        <option value="">নির্বাচন করুন (ঐচ্ছিক)</option>
                        @foreach ($members as $mem)
                            <option value="{{ $mem->id }}">{{ $mem->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">বিশেষ নোট</label>
                    <input type="text" name="notes" placeholder="যেমন: দেশি পেঁয়াজ নিবেন"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                </div>
                <div class="pt-3 flex items-center justify-end gap-2">
                    <button type="button" @click="addModal = false" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-100">
                        বাতিল
                    </button>
                    <button type="submit" class="rounded-xl bg-emerald-600 px-5 py-2 text-sm font-bold text-white hover:bg-emerald-700 shadow">
                        আইটেম সংরক্ষণ
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: CONVERT TO EXPENSE -->
    <div x-show="convertModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4 backdrop-blur-sm">
        <div @click.away="convertModal = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                <h3 class="text-lg font-black text-slate-900">মেসের খরচে অন্তর্ভুক্ত করুন</h3>
                <button @click="convertModal = false" class="text-slate-400 hover:text-slate-600 text-xl">&times;</button>
            </div>
            <form :action="'/bazar/' + activeItem?.id + '/convert-to-expense'" method="POST" class="space-y-3.5">
                @csrf
                <div class="rounded-xl bg-purple-50 p-3 text-xs text-purple-900 font-medium">
                    আইটেম: <strong x-text="activeItem?.name"></strong>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">প্রকৃত খরচ (৳) <span class="text-red-500">*</span></label>
                    <input type="number" step="0.01" name="actual_cost" required :value="activeItem?.cost"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-purple-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">খরচের ক্যাটাগরি</label>
                    <select name="category" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-purple-500 focus:outline-none">
                        <option value="কাঁচাবাজার">কাঁচাবাজার</option>
                        <option value="মাছ/মাংস">মাছ/মাংস</option>
                        <option value="মুদি বাজার">মুদি বাজার</option>
                        <option value="মসলা/তেল">মসলা/তেল</option>
                        <option value="সাধারণ বাজার">সাধারণ বাজার</option>
                    </select>
                </div>
                <div class="pt-3 flex items-center justify-end gap-2">
                    <button type="button" @click="convertModal = false" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-100">
                        বাতিল
                    </button>
                    <button type="submit" class="rounded-xl bg-purple-600 px-5 py-2 text-sm font-bold text-white hover:bg-purple-700 shadow">
                        খরচে যোগ করুন
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
