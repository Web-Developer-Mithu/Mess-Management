<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Badge Setup — Mess Profile & Logo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 text-slate-800 antialiased">
    <x-toast />
    <div class="mx-auto max-w-2xl px-4 py-10">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <p class="text-sm font-bold uppercase tracking-[0.25em] text-emerald-600">Mess Profile</p>
                <h1 class="mt-1 text-3xl font-black text-slate-900">Badge Setup (মেসের নাম ও লোগো)</h1>
                <p class="text-xs text-slate-500 mt-1">আপনার নিজস্ব মেসের নাম ও স্পেশাল লোগো সেট করুন</p>
            </div>
            <a href="{{ route('dashboard') }}"
                class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-bold text-white hover:bg-slate-800 transition">← ড্যাশবোর্ডে ফিরুন</a>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-red-700 shadow-sm">
                <ul class="list-disc list-inside text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('mess.settings.update') }}" enctype="multipart/form-data"
            class="space-y-6 rounded-3xl bg-white p-6 sm:p-8 shadow-sm border border-slate-200">
            @csrf
            @method('PUT')

            <div>
                <label class="mb-1.5 block text-sm font-bold text-slate-700">মেসের নাম (Mess Name)</label>
                <input type="text" name="name" value="{{ old('name', $mess?->name ?? '') }}" required
                    placeholder="যেমন: Smart Soft X InterX"
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 font-semibold text-slate-800 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none transition">
                <p class="mt-1 text-xs text-slate-400">ড্যাশবোর্ড, রসিদ এবং মেসের সকল হিসাবে এই নামটি থাকবে।</p>
            </div>

            <!-- Mess Logo Section -->
            <div class="rounded-2xl border border-slate-200 bg-slate-50/50 p-5">
                <label class="block text-sm font-bold text-slate-700 mb-2">মেসের নিজস্ব লোগো (Mess Logo)</label>
                
                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-5">
                    <!-- Preview Box -->
                    <div class="flex flex-col items-center gap-1.5">
                        <div class="w-20 h-20 rounded-2xl bg-white border-2 border-dashed border-slate-300 flex items-center justify-center overflow-hidden p-1.5 shadow-inner">
                            @if ($mess?->logo)
                                <img id="mess-logo-preview" src="{{ asset('storage/' . $mess->logo) }}" alt="{{ $mess->name }}" class="w-full h-full object-contain">
                            @else
                                <div id="mess-logo-placeholder" class="text-center">
                                    <span class="text-2xl">🏢</span>
                                    <span class="block text-[9px] text-slate-400 font-bold mt-0.5">No Logo</span>
                                </div>
                                <img id="mess-logo-preview" src="" alt="Preview" class="w-full h-full object-contain hidden">
                            @endif
                        </div>
                        <span class="text-[10px] font-semibold text-slate-500">Preview</span>
                    </div>

                    <!-- Upload Controls -->
                    <div class="flex-1 w-full space-y-3">
                        <div>
                            <input type="file" id="mess_logo_file" name="logo" accept="image/jpeg,image/png,image/webp"
                                class="w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 file:cursor-pointer cursor-pointer border border-slate-300 rounded-xl bg-white p-1">
                            <p class="mt-1 text-xs text-slate-500">লোগো ছবি আপলোড করুন (JPG, PNG, WebP — max 2MB)</p>
                        </div>

                        @if ($mess?->logo)
                            <div>
                                <label class="inline-flex items-center gap-2 text-xs font-bold text-red-600 cursor-pointer">
                                    <input type="checkbox" name="remove_logo" value="1" class="rounded border-slate-300 text-red-600 focus:ring-red-400">
                                    <span>বর্তমান লোগো মুছে ফেলুন (Remove Mess Logo)</span>
                                </label>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                    class="rounded-2xl bg-emerald-600 px-8 py-3.5 text-sm font-bold text-white shadow-lg shadow-emerald-600/30 hover:bg-emerald-500 transition-all hover:-translate-y-0.5 cursor-pointer">
                    💾 সংরক্ষণ করুন (Save Badge)
                </button>
                <a href="{{ route('dashboard') }}"
                    class="rounded-2xl border border-slate-300 bg-white px-6 py-3.5 text-sm font-bold text-slate-700 hover:bg-slate-50 transition shadow-sm">
                    বাতিল (Cancel)
                </a>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const logoInput = document.getElementById('mess_logo_file');
            const logoPreview = document.getElementById('mess-logo-preview');
            const placeholder = document.getElementById('mess-logo-placeholder');

            if (logoInput) {
                logoInput.addEventListener('change', function (e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function (event) {
                            if (logoPreview) {
                                logoPreview.src = event.target.result;
                                logoPreview.classList.remove('hidden');
                            }
                            if (placeholder) {
                                placeholder.classList.add('hidden');
                            }
                        };
                        reader.readAsDataURL(file);
                    }
                });
            }
        });
    </script>
</body>

</html>
