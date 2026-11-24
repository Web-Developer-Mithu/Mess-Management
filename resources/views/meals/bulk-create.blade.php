<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>সবার মিল এন্ট্রি | Mess Manager</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 font-sans text-slate-800 antialiased">
    <div class="mx-auto max-w-2xl px-4 py-8">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-teal-600">বাল্ক মিল এন্ট্রি</p>
                <h1 class="mt-1 text-2xl sm:text-3xl font-black text-slate-900">সবার মিল একসাথে দিন</h1>
                <p class="mt-1 text-xs sm:text-sm text-slate-500">নির্দিষ্ট তারিখে সকল সক্রিয় সদস্যের মিল ও মেহমান মিল যোগ করুন।</p>
            </div>
            <a href="{{ route('dashboard') }}"
                class="rounded-xl bg-slate-900 px-4 py-2 text-xs sm:text-sm font-semibold text-white shadow">
                ← ড্যাশবোর্ড
            </a>
        </div>

        <x-toast />

        <form method="POST" action="{{ route('meals.bulk.store') }}" class="space-y-5 rounded-2xl bg-white p-5 sm:p-6 shadow-sm border border-slate-200">
            @csrf

            <div class="rounded-xl border border-teal-200 bg-teal-50/80 p-3.5 text-xs text-teal-950 leading-relaxed">
                💡 <strong>নির্দেশনা:</strong> প্রত্যেক সদস্যের নিজস্ব মিল এবং মেহমান মিল (যদি থাকে) সংখ্যা লিখুন। মেহমান না থাকলে ০ রাখুন। একই তারিখে আগের এন্ট্রি থাকলে তা স্বয়ংক্রিয়ভাবে আপডেট হবে।
            </div>

            <div>
                <label class="mb-1 block text-xs font-bold text-slate-700">তারিখ <span class="text-red-500">*</span></label>
                <input type="date" name="date" value="{{ old('date', now()->toDateString()) }}" required
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-teal-500 focus:outline-none">
            </div>

            <div>
                <div class="mb-2 flex items-center justify-between gap-3 border-b border-slate-100 pb-2">
                    <label class="text-xs font-bold text-slate-700 uppercase tracking-wider">সদস্যদের তালিকা</label>
                    <div class="flex items-center gap-6 text-[11px] font-bold text-slate-500 pr-1">
                        <span>নিজস্ব মিল</span>
                        <span>মেহমান মিল</span>
                    </div>
                </div>

                <div class="space-y-2.5">
                    @forelse ($members as $member)
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 rounded-xl border border-slate-200 bg-slate-50/70 p-3">
                            <div class="min-w-0 flex-1">
                                <div class="truncate font-bold text-slate-800 text-sm">{{ $member->name }}</div>
                                <div class="text-[11px] text-slate-400">
                                    {{ $member->room_no ? 'রুম: '.$member->room_no : ($member->phone ?: 'ফোন নম্বর নেই') }}
                                </div>
                            </div>
                            <div class="flex items-center gap-2 self-end sm:self-auto">
                                <div class="text-center">
                                    <span class="sm:hidden text-[10px] text-slate-400 block mb-0.5">নিজস্ব</span>
                                    <input type="number" name="meal_counts[{{ $member->id }}]" min="0" step="0.01"
                                        value="{{ old('meal_counts.' . $member->id, 1) }}" required
                                        placeholder="নিজস্ব"
                                        class="w-20 rounded-xl border border-slate-300 px-2.5 py-1.5 text-center text-sm font-bold text-slate-800 focus:border-teal-500 focus:outline-none">
                                </div>
                                <div class="text-center">
                                    <span class="sm:hidden text-[10px] text-slate-400 block mb-0.5">মেহমান</span>
                                    <input type="number" name="guest_meal_counts[{{ $member->id }}]" min="0" step="0.01"
                                        value="{{ old('guest_meal_counts.' . $member->id, 0) }}"
                                        placeholder="মেহমান"
                                        class="w-20 rounded-xl border border-slate-300 px-2.5 py-1.5 text-center text-sm font-bold text-teal-700 focus:border-teal-500 focus:outline-none bg-teal-50/50">
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800 text-center">
                            কোনো সক্রিয় সদস্য পাওয়া যায়নি।
                        </p>
                    @endforelse
                </div>
            </div>

            <div>
                <label class="mb-1 block text-xs font-bold text-slate-700">নোট / মন্তব্য</label>
                <textarea name="note" rows="2" placeholder="ঐচ্ছিক মন্তব্য..."
                    class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">{{ old('note') }}</textarea>
            </div>

            <div class="pt-2 flex items-center gap-3">
                <button type="submit" class="rounded-xl bg-teal-600 px-6 py-2.5 text-sm font-bold text-white shadow-lg shadow-teal-600/30 hover:bg-teal-700 transition">
                    সবার মিল সংরক্ষণ করুন
                </button>
                <a href="{{ route('dashboard') }}" class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-100">
                    বাতিল
                </a>
            </div>
        </form>
    </div>
</body>

</html>
