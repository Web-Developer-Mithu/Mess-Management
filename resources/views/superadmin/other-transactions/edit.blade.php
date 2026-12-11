<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Account — {{ $account->name }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
    </style>
</head>

<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 py-8">
        <a href="{{ route('superadmin.other-transactions.show', $account) }}"
            class="inline-flex items-center gap-1.5 text-sm font-medium text-indigo-600 hover:text-indigo-800 mb-4">
            ← Back to Account
        </a>

        <div class="rounded-xl border border-slate-200 bg-white p-6 sm:p-8 shadow-sm">
            <h1 class="text-2xl font-bold text-slate-900 mb-1">Edit Account</h1>
            <p class="text-sm text-slate-500 mb-6">Update name, address, or logo.</p>

            @if ($errors->any())
                <div class="mb-5 rounded-lg border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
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
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Account Type</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="flex items-center gap-2 rounded-lg border border-slate-300 bg-slate-50 px-4 py-3 cursor-pointer hover:border-indigo-500">
                            <input type="radio" name="type" value="organization" {{ old('type', $account->type) === 'organization' ? 'checked' : '' }} class="text-indigo-600">
                            <span class="text-sm font-medium text-slate-800">Organization</span>
                        </label>
                        <label class="flex items-center gap-2 rounded-lg border border-slate-300 bg-slate-50 px-4 py-3 cursor-pointer hover:border-indigo-500">
                            <input type="radio" name="type" value="person" {{ old('type', $account->type) === 'person' ? 'checked' : '' }} class="text-indigo-600">
                            <span class="text-sm font-medium text-slate-800">Person</span>
                        </label>
                    </div>
                </div>

                <div>
                    <label for="category" class="block text-sm font-semibold text-slate-700 mb-2">Account Category</label>
                    <select id="category" name="category"
                        class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                        @foreach (\App\Models\OtherPartyAccount::EDITABLE_CATEGORIES as $value => $label)
                            <option value="{{ $value }}" @selected(old('category', $account->category) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-xs text-slate-500">A zero outstanding balance is automatically shown as Closed.</p>
                </div>

                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">Name *</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $account->name) }}" required
                        class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                </div>

                <div>
                    <label for="address" class="block text-sm font-semibold text-slate-700 mb-2">Address (Optional)</label>
                    <textarea id="address" name="address" rows="3"
                        class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">{{ old('address', $account->address) }}</textarea>
                </div>

                <div>
                    <label for="logo" class="block text-sm font-semibold text-slate-700 mb-2">Logo / Photo</label>
                    @if ($account->logo_path)
                        <div class="mb-3 flex items-center gap-4">
                            <img src="{{ asset('storage/' . $account->logo_path) }}" alt="{{ $account->name }}"
                                class="w-16 h-16 rounded-lg object-cover border border-slate-200">
                            <label class="inline-flex items-center gap-2 text-xs font-semibold text-rose-600 cursor-pointer">
                                <input type="checkbox" name="remove_logo" value="1" class="rounded">
                                Remove current logo
                            </label>
                        </div>
                    @endif
                    <input type="file" id="logo" name="logo" accept="image/*"
                        class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-600 file:mr-4 file:rounded-md file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100">
                </div>

                <div class="pt-2 flex items-center justify-end gap-3">
                    <a href="{{ route('superadmin.other-transactions.show', $account) }}"
                        class="rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        Cancel
                    </a>
                    <button type="submit"
                        class="rounded-lg bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700 transition">
                        Update Account
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
