<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Site Branding Settings — Super Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 text-slate-800 antialiased">
    <x-toast />
    <div class="mx-auto max-w-4xl px-4 py-10">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <p class="text-sm font-bold uppercase tracking-[0.25em] text-indigo-600">Super Admin</p>
                <h1 class="mt-1 text-3xl font-black text-slate-900">Site Branding Settings</h1>
                <p class="text-sm text-slate-500 mt-1">অ্যাপের ব্র্যান্ড নাম, লোগো এবং ডেভেলপার তথ্য পরিবর্তন করুন</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('superadmin.hidden.items') }}"
                    class="rounded-xl border border-purple-200 bg-purple-50 px-3.5 py-2 text-xs font-bold text-purple-700 hover:bg-purple-100 transition shadow-2xs">
                    🙈 হিডেন আইটেমস
                </a>
                <a href="{{ route('superadmin.dashboard') }}"
                    class="rounded-xl bg-slate-900 px-4 py-2 text-xs font-bold text-white hover:bg-slate-800 transition">← ড্যাশবোর্ডে ফিরুন</a>
            </div>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-red-700 shadow-sm">
                <div class="font-bold mb-1">কিছু তথ্য সংশোধন করা প্রয়োজন:</div>
                <ul class="list-disc list-inside text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('superadmin.site.settings.update') }}" enctype="multipart/form-data"
            class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Brand Identity Section -->
            <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-sm border border-slate-200/80">
                <div class="flex items-center gap-3 border-b border-slate-100 pb-4 mb-6">
                    <div class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-lg">
                        🏷️
                    </div>
                    <div>
                        <h2 class="text-lg font-black text-slate-900">Brand Identity</h2>
                        <p class="text-xs text-slate-500">অ্যাপ্লিকেশনের নাম এবং প্রধান ব্র্যান্ড লোগো</p>
                    </div>
                </div>

                <div class="grid gap-6 md:grid-cols-2">
                    <div class="md:col-span-2">
                        <label class="mb-1.5 block text-sm font-bold text-slate-700">Brand Name / App Name</label>
                        <input type="text" name="brand_name" value="{{ old('brand_name', $settings->brand_name) }}"
                            placeholder="e.g. Mess Manager"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 font-semibold text-slate-800 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">
                        <p class="mt-1 text-xs text-slate-400">লগইন পেজ, সাইডবার ও টাইটেলে এই নামটি প্রদর্শিত হবে।</p>
                    </div>

                    <!-- Current Brand Logo Preview & Upload -->
                    <div class="md:col-span-2 rounded-2xl border border-slate-200 bg-slate-50/50 p-5">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Brand Logo</label>
                        
                        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-5">
                            <!-- Preview Box -->
                            <div class="flex flex-col items-center gap-2">
                                <div id="brand-logo-preview-box" class="w-24 h-24 rounded-2xl bg-white border-2 border-dashed border-slate-300 flex items-center justify-center overflow-hidden p-2 shadow-inner">
                                    @if ($settings->brand_logo_src)
                                        <img id="brand-logo-preview-img" src="{{ $settings->brand_logo_src }}" alt="Brand Logo Preview" class="w-full h-full object-contain">
                                    @else
                                        <div id="brand-logo-preview-placeholder" class="text-center">
                                            <span class="text-3xl">🖼️</span>
                                            <span class="block text-[10px] text-slate-400 font-bold mt-1">No Logo</span>
                                        </div>
                                        <img id="brand-logo-preview-img" src="" alt="Brand Logo Preview" class="w-full h-full object-contain hidden">
                                    @endif
                                </div>
                                <span class="text-[11px] font-semibold text-slate-500">Preview</span>
                            </div>

                            <!-- Upload & URL Controls -->
                            <div class="flex-1 w-full space-y-3">
                                <div>
                                    <label class="block text-xs font-bold text-slate-600 mb-1">লোগো ফাইল আপলোড করুন (JPG, PNG, WebP — max 2MB)</label>
                                    <input type="file" id="brand_logo_file" name="brand_logo" accept="image/jpeg,image/png,image/webp"
                                        class="w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 file:cursor-pointer cursor-pointer border border-slate-300 rounded-xl bg-white p-1">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-600 mb-1">অথবা সরাসরি Logo Image URL দিন</label>
                                    <input type="url" id="brand_logo_url_input" name="brand_logo_url" value="{{ old('brand_logo_url', $settings->brand_logo_url) }}"
                                        placeholder="https://example.com/logo.png"
                                        class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">
                                </div>

                                @if ($settings->brand_logo_src)
                                    <div class="pt-1">
                                        <label class="inline-flex items-center gap-2 text-xs font-bold text-red-600 cursor-pointer">
                                            <input type="checkbox" name="remove_brand_logo" value="1" class="rounded border-slate-300 text-red-600 focus:ring-red-400">
                                            <span>বর্তমান লোগো মুছে ফেলুন (Remove Current Logo)</span>
                                        </label>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Developer / Sponsor Identity Section -->
            <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-sm border border-slate-200/80">
                <div class="flex items-center gap-3 border-b border-slate-100 pb-4 mb-6">
                    <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center font-bold text-lg">
                        👨‍💻
                    </div>
                    <div>
                        <h2 class="text-lg font-black text-slate-900">Developer & Sponsorship Badge</h2>
                        <p class="text-xs text-slate-500">ফুটার ও ব্যাজে প্রদর্শিত ডেভেলপার ও স্পন্সর তথ্য</p>
                    </div>
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-bold text-slate-700">Developer / Sponsor Badge Title</label>
                        <input type="text" name="developer_title"
                            value="{{ old('developer_title', $settings->developer_title) }}"
                            placeholder="e.g. Sponsored & Developed By"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-semibold text-slate-800 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-bold text-slate-700">Developer / Company Name</label>
                        <input type="text" name="developer_name"
                            value="{{ old('developer_name', $settings->developer_name) }}"
                            placeholder="e.g. Md. Mithu Rahman"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-semibold text-slate-800 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-bold text-slate-700">Tagline / Organization</label>
                        <input type="text" name="developer_tagline"
                            value="{{ old('developer_tagline', $settings->developer_tagline) }}"
                            placeholder="e.g. Smart Soft X InterX · Mess Manager"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-semibold text-slate-800 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-bold text-slate-700">Contact Phone / Mobile</label>
                        <input type="text" name="phone" value="{{ old('phone', $settings->phone) }}"
                            placeholder="e.g. 01875960149"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-semibold text-slate-800 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">
                    </div>

                    <!-- Developer Avatar -->
                    <div class="md:col-span-2 rounded-2xl border border-slate-200 bg-slate-50/50 p-5">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Developer Photo / Avatar</label>
                        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-5">
                            <div class="flex flex-col items-center gap-2">
                                <div class="w-20 h-20 rounded-full bg-white border-2 border-dashed border-slate-300 flex items-center justify-center overflow-hidden p-1 shadow-inner">
                                    <img id="avatar-preview-img" src="{{ $settings->avatar_src }}" alt="Avatar Preview" class="w-full h-full rounded-full object-cover">
                                </div>
                                <span class="text-[11px] font-semibold text-slate-500">Avatar</span>
                            </div>

                            <div class="flex-1 w-full space-y-3">
                                <div>
                                    <label class="block text-xs font-bold text-slate-600 mb-1">প্রোফাইল ছবি আপলোড (JPG, PNG, WebP — max 2MB)</label>
                                    <input type="file" id="avatar_file" name="avatar" accept="image/jpeg,image/png,image/webp"
                                        class="w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 file:cursor-pointer cursor-pointer border border-slate-300 rounded-xl bg-white p-1">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-600 mb-1">অথবা Avatar Image URL দিন</label>
                                    <input type="url" id="avatar_url_input" name="avatar_url" value="{{ old('avatar_url', $settings->avatar_url) }}"
                                        placeholder="https://images.unsplash.com/..."
                                        class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">
                                </div>

                                @if ($settings->avatar_path)
                                    <div class="pt-1">
                                        <label class="inline-flex items-center gap-2 text-xs font-bold text-red-600 cursor-pointer">
                                            <input type="checkbox" name="remove_avatar" value="1" class="rounded border-slate-300 text-red-600 focus:ring-red-400">
                                            <span>আপলোড করা ছবি মুছে ফেলুন (Remove Custom Photo)</span>
                                        </label>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="md:col-span-2">
                        <label class="mb-1.5 block text-sm font-bold text-slate-700">WhatsApp Link / URL</label>
                        <input type="url" name="whatsapp_url" value="{{ old('whatsapp_url', $settings->whatsapp_url) }}"
                            placeholder="https://wa.me/8801875960149"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-800 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">
                    </div>

                    <div class="md:col-span-2">
                        <label class="mb-1.5 block text-sm font-bold text-slate-700">Facebook Profile / Page URL</label>
                        <input type="url" name="facebook_url"
                            value="{{ old('facebook_url', $settings->facebook_url) }}"
                            placeholder="https://www.facebook.com/..."
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-800 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-4 pt-2">
                <button type="submit"
                    class="rounded-2xl bg-indigo-600 px-8 py-3.5 text-base font-bold text-white shadow-lg shadow-indigo-600/30 hover:bg-indigo-500 hover:shadow-indigo-600/50 transition-all hover:-translate-y-0.5 cursor-pointer">
                    💾 Save Settings
                </button>
                <a href="{{ route('superadmin.dashboard') }}"
                    class="rounded-2xl border border-slate-300 bg-white px-6 py-3.5 text-base font-bold text-slate-700 hover:bg-slate-50 transition shadow-sm">
                    Cancel
                </a>
            </div>
        </form>
    </div>

    <!-- Live Preview Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const logoFileInput = document.getElementById('brand_logo_file');
            const logoUrlInput = document.getElementById('brand_logo_url_input');
            const logoPreviewImg = document.getElementById('brand-logo-preview-img');
            const logoPlaceholder = document.getElementById('brand-logo-preview-placeholder');

            if (logoFileInput) {
                logoFileInput.addEventListener('change', function (e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function (event) {
                            if (logoPreviewImg) {
                                logoPreviewImg.src = event.target.result;
                                logoPreviewImg.classList.remove('hidden');
                            }
                            if (logoPlaceholder) {
                                logoPlaceholder.classList.add('hidden');
                            }
                        };
                        reader.readAsDataURL(file);
                    }
                });
            }

            if (logoUrlInput) {
                logoUrlInput.addEventListener('input', function (e) {
                    const url = e.target.value.trim();
                    if (url && (!logoFileInput || !logoFileInput.files.length)) {
                        if (logoPreviewImg) {
                            logoPreviewImg.src = url;
                            logoPreviewImg.classList.remove('hidden');
                        }
                        if (logoPlaceholder) {
                            logoPlaceholder.classList.add('hidden');
                        }
                    }
                });
            }

            const avatarFileInput = document.getElementById('avatar_file');
            const avatarUrlInput = document.getElementById('avatar_url_input');
            const avatarPreviewImg = document.getElementById('avatar-preview-img');

            if (avatarFileInput && avatarPreviewImg) {
                avatarFileInput.addEventListener('change', function (e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function (event) {
                            avatarPreviewImg.src = event.target.result;
                        };
                        reader.readAsDataURL(file);
                    }
                });
            }

            if (avatarUrlInput && avatarPreviewImg) {
                avatarUrlInput.addEventListener('input', function (e) {
                    const url = e.target.value.trim();
                    if (url && (!avatarFileInput || !avatarFileInput.files.length)) {
                        avatarPreviewImg.src = url;
                    }
                });
            }
        });
    </script>
</body>

</html>
