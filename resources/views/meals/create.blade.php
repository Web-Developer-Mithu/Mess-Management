<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>মিল এন্ট্রি | Mess Manager</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 font-sans text-slate-800 antialiased">
    <x-toast />
    <div class="mx-auto max-w-2xl px-4 py-10">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-emerald-600">মিল ব্যবস্থাপনা</p>
                <h1 class="mt-1 text-2xl font-black text-slate-900">একক মিল এন্ট্রি</h1>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('meals.bulk.create') }}"
                    class="rounded-xl border border-emerald-300 bg-emerald-50 px-3.5 py-2 text-xs font-bold text-emerald-700 hover:bg-emerald-100">
                    সবার মিল একসাথে →
                </a>
                <a href="{{ route('dashboard') }}"
                    class="rounded-xl bg-slate-900 px-4 py-2 text-xs font-bold text-white">
                    ড্যাশবোর্ড
                </a>
            </div>
        </div>

        <form method="POST" action="{{ route('meals.store') }}" class="space-y-4 rounded-2xl bg-white p-6 shadow-sm border border-slate-200">
            @csrf

            <div>
                <label class="mb-1 block text-xs font-bold text-slate-700">মেম্বার নির্বাচন <span class="text-red-500">*</span></label>
                <select name="member_id" required class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-emerald-500 focus:outline-none">
                    <option value="">মেম্বার সিলেক্ট করুন</option>
                    @foreach ($members as $member)
                        <option value="{{ $member->id }}">
                            {{ $member->name }} @if($member->room_no) (রুম: {{ $member->room_no }}) @endif
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-1 block text-xs font-bold text-slate-700">তারিখ <span class="text-red-500">*</span></label>
                <input type="date" name="date" required value="{{ now()->toDateString() }}"
                    class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-emerald-500 focus:outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="mb-1 block text-xs font-bold text-slate-700">নিজস্ব মিল সংখ্যা <span class="text-red-500">*</span></label>
                    <input type="number" name="meal_count" min="0" step="0.01" value="1" required
                        class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold text-slate-700">মেহমান মিল সংখ্যা (Guest Meals)</label>
                    <input type="number" name="guest_meal_count" min="0" step="0.01" value="0"
                        class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-emerald-500 focus:outline-none">
                    <span class="text-[10px] text-slate-400">মেহমান না থাকলে ০ রাখুন</span>
                </div>
            </div>

            <div>
                <label class="mb-1 block text-xs font-bold text-slate-700">নোট / মন্তব্য</label>
                <textarea name="note" rows="2" placeholder="যেমন: দুপুরে ভাত খেয়েছে, রাতে মিল অফ"
                    class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none"></textarea>
            </div>

            <div class="pt-2 flex items-center gap-3">
                <button type="submit" class="rounded-xl bg-emerald-600 px-6 py-2.5 text-sm font-bold text-white shadow-lg shadow-emerald-600/30 hover:bg-emerald-700 transition">
                    মিল সংরক্ষণ করুন
                </button>
                <a href="{{ route('dashboard') }}" class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-100">
                    বাতিল
                </a>
            </div>
        </form>
    </div>
</body>

</html>
