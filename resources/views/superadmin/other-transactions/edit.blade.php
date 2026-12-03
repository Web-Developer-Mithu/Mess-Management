<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>হিসাব আপডেট করুন — {{ $account->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 py-8">
        <a href="{{ route('superadmin.other-transactions.show', $account) }}"
            class="inline-flex items-center gap-2 text-sm font-semibold text-indigo-300 hover:text-white mb-4">
            ← হিসাবে ফিরুন
        </a>

        <div class="rounded-2xl border border-white/10 bg-white/5 p-6 sm:p-8">
            <h1 class="text-2xl font-black text-white mb-1">হিসাব আপডেট করুন</h1>
            <p class="text-sm text-slate-400 mb-6">নাম, ঠিকানা বা লোগো পরিবর্তন করুন।</p>

            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-rose-500/30 bg-rose-500/10 p-4 text-sm text-rose-200">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('superadmin.other-transactions.update', $account) }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-bold text-slate-200 mb-2">হিসাবের ধরন</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="flex items-center gap-2 rounded-xl border border-white/15 bg-black/20 px-4 py-3 cursor-pointer hover:border-indigo-400">
                            <input type="radio" name="type" value="organization" {{ old('type', $account->type) === 'organization' ? 'checked' : '' }} class="text-indigo-500">
                            <span class="text-sm font-semibold">প্রতিষ্ঠান (Organization)</span>
                        </label>
                        <label class="flex items-center gap-2 rounded-xl border border-white/15 bg-black/20 px-4 py-3 cursor-pointer hover:border-indigo-400">
                            <input type="radio" name="type" value="person" {{ old('type', $account->type) === 'person' ? 'checked' : '' }} class="text-indigo-500">
                            <span class="text-sm font-semibold">ব্যক্তি (Person)</span>
                        </label>
                    </div>
                </div>

                <div>
                    <label for="name" class="block text-sm font-bold text-slate-200 mb-2">নাম *</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $account->name) }}" required
                        class="w-full rounded-xl border border-white/15 bg-black/30 px-4 py-3 text-sm text-white focus:border-indigo-400 focus:outline-none">
                </div>

                <div>
                    <label for="address" class="block text-sm font-bold text-slate-200 mb-2">ঠিকানা (ঐচ্ছিক)</label>
                    <textarea id="address" name="address" rows="3"
                        class="w-full rounded-xl border border-white/15 bg-black/30 px-4 py-3 text-sm text-white focus:border-indigo-400 focus:outline-none">{{ old('address', $account->address) }}</textarea>
                </div>

                <div>
                    <label for="logo" class="block text-sm font-bold text-slate-200 mb-2">লোগো / ছবি</label>
                    @if ($account->logo_path)
                        <div class="mb-3 flex items-center gap-4">
                            <img src="{{ asset('storage/' . $account->logo_path) }}" alt="{{ $account->name }}"
                                class="w-16 h-16 rounded-xl object-cover border border-white/15">
                            <label class="inline-flex items-center gap-2 text-xs font-semibold text-rose-300 cursor-pointer">
                                <input type="checkbox" name="remove_logo" value="1" class="rounded">
                                বর্তমান লোগো মুছে ফেলুন
                            </label>
                        </div>
                    @endif
                    <input type="file" id="logo" name="logo" accept="image/*"
                        class="w-full rounded-xl border border-white/15 bg-black/30 px-4 py-2.5 text-sm text-slate-300 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-500 file:px-4 file:py-2 file:text-xs file:font-bold file:text-white hover:file:bg-indigo-400">
                </div>

                <div class="pt-2 flex items-center justify-end gap-3">
                    <a href="{{ route('superadmin.other-transactions.show', $account) }}"
                        class="rounded-xl bg-white/10 px-5 py-3 text-sm font-bold text-slate-200 hover:bg-white/20">
                        বাতিল
                    </a>
                    <button type="submit"
                        class="rounded-xl bg-indigo-500 px-6 py-3 text-sm font-bold text-white hover:bg-indigo-400 transition">
                        আপডেট করুন
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>

