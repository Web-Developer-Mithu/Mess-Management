<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>নতুন হিসাব খুলুন — Mithu's Transaction With Others</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 py-8">
        <a href="{{ route('superadmin.other-transactions.index') }}"
            class="inline-flex items-center gap-2 text-sm font-semibold text-indigo-300 hover:text-white mb-4">
            ← তালিকায় ফিরুন
        </a>

        <div class="rounded-2xl border border-white/10 bg-white/5 p-6 sm:p-8">
            <h1 class="text-2xl font-black text-white mb-1">নতুন হিসাব খুলুন</h1>
            <p class="text-sm text-slate-400 mb-6">প্রতিষ্ঠান বা ব্যক্তির নাম, ঠিকানা এবং লোগো দিয়ে হিসাব তৈরি করুন।</p>

            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-rose-500/30 bg-rose-500/10 p-4 text-sm text-rose-200">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('superadmin.other-transactions.store') }}" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-bold text-slate-200 mb-2">হিসাবের ধরন</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="flex items-center gap-2 rounded-xl border border-white/15 bg-black/20 px-4 py-3 cursor-pointer hover:border-indigo-400">
                            <input type="radio" name="type" value="organization" {{ old('type', 'organization') === 'organization' ? 'checked' : '' }} class="text-indigo-500">
                            <span class="text-sm font-semibold">প্রতিষ্ঠান (Organization)</span>
                        </label>
                        <label class="flex items-center gap-2 rounded-xl border border-white/15 bg-black/20 px-4 py-3 cursor-pointer hover:border-indigo-400">
                            <input type="radio" name="type" value="person" {{ old('type') === 'person' ? 'checked' : '' }} class="text-indigo-500">
                            <span class="text-sm font-semibold">ব্যক্তি (Person)</span>
                        </label>
                    </div>
                </div>

                <div>
                    <label for="name" class="block text-sm font-bold text-slate-200 mb-2">নাম *</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required
                        placeholder="প্রতিষ্ঠান বা ব্যক্তির নাম লিখুন"
                        class="w-full rounded-xl border border-white/15 bg-black/30 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-indigo-400 focus:outline-none">
                </div>

                <div>
                    <label for="address" class="block text-sm font-bold text-slate-200 mb-2">ঠিকানা (ঐচ্ছিক)</label>
                    <textarea id="address" name="address" rows="3" placeholder="প্রতিষ্ঠান বা ব্যক্তির ঠিকানা লিখুন"
                        class="w-full rounded-xl border border-white/15 bg-black/30 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-indigo-400 focus:outline-none">{{ old('address') }}</textarea>
                </div>

                <div>
                    <label for="logo" class="block text-sm font-bold text-slate-200 mb-2">লোগো / ছবি (ঐচ্ছিক)</label>
                    <input type="file" id="logo" name="logo" accept="image/*"
                        class="w-full rounded-xl border border-white/15 bg-black/30 px-4 py-2.5 text-sm text-slate-300 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-500 file:px-4 file:py-2 file:text-xs file:font-bold file:text-white hover:file:bg-indigo-400">
                </div>

                <div class="pt-2 flex items-center justify-end gap-3">
                    <a href="{{ route('superadmin.other-transactions.index') }}"
                        class="rounded-xl bg-white/10 px-5 py-3 text-sm font-bold text-slate-200 hover:bg-white/20">
                        বাতিল
                    </a>
                    <button type="submit"
                        class="rounded-xl bg-emerald-500 px-6 py-3 text-sm font-bold text-slate-950 hover:bg-emerald-400 transition">
                        হিসাব খুলুন
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>

