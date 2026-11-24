<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>নতুন মেম্বার যুক্ত করুন | Mess Manager</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50 font-sans text-slate-800 antialiased min-h-screen py-8">
    <x-toast />
    <div class="mx-auto max-w-3xl px-4">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-emerald-600">মেম্বার ম্যানেজমেন্ট</p>
                <h1 class="mt-1 text-2xl sm:text-3xl font-black text-slate-900">নতুন মেম্বার যুক্ত করুন</h1>
                <p class="text-xs text-slate-500 mt-0.5">মেম্বারের ছবি, পদবী ও প্রয়োজনীয় সকল প্রাথমিক তথ্য যুক্ত করুন</p>
            </div>
            <a href="{{ route('dashboard') }}"
                class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 shadow-sm hover:bg-slate-50 transition">
                ← ড্যাশবোর্ড
            </a>
        </div>

        <form method="POST" action="{{ route('members.store') }}" enctype="multipart/form-data"
            class="space-y-6 rounded-3xl bg-white p-6 sm:p-8 shadow-sm border border-slate-200/80">
            @csrf

            <!-- 1. Profile Picture Section -->
            <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/50 p-5">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">মেম্বার প্রোফাইল ছবি (Profile Photo)</label>
                <div class="flex flex-col sm:flex-row items-center gap-5">
                    <div class="relative shrink-0">
                        <img id="avatar-preview"
                            src="https://ui-avatars.com/api/?name=Member&background=0f172a&color=38bdf8&size=128&bold=true"
                            alt="Avatar Preview"
                            class="h-24 w-24 rounded-full object-cover border-4 border-white shadow-md ring-2 ring-emerald-500/20">
                    </div>
                    <div class="space-y-1.5 text-center sm:text-left">
                        <input type="file" name="avatar" id="avatar-input" accept="image/*" class="hidden">
                        <label for="avatar-input"
                            class="inline-flex items-center gap-2 cursor-pointer rounded-xl bg-slate-900 px-4 py-2 text-xs font-bold text-white shadow-sm hover:bg-slate-800 transition">
                            📷 ছবি আপলোড করুন
                        </label>
                        <p class="text-[11px] text-slate-400">JPG, PNG অথবা WEBP (সর্বোচ্চ ৩ মেগাবাইট)। ছবি না দিলে স্বয়ংক্রিয় অবতার তৈরি হবে।</p>
                    </div>
                </div>
            </div>

            <!-- 2. Personal Information -->
            <div class="space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100 pb-2">ব্যক্তিগত ও পরিচিতি তথ্য</h3>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="mb-1 block text-sm font-bold text-slate-700">মেম্বারের নাম <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" id="member-name" required placeholder="যেমন: মো: আরিফুল ইসলাম"
                            value="{{ old('name') }}"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-medium focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-bold text-slate-700">জেন্ডার / লিঙ্গ (Gender) <span class="text-rose-500">*</span></label>
                        <div class="grid grid-cols-3 gap-2">
                            <label class="flex cursor-pointer items-center justify-center gap-1 rounded-xl border border-slate-200 p-2.5 text-xs font-bold text-slate-700 hover:bg-slate-50 has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-50 has-[:checked]:text-indigo-800 transition">
                                <input type="radio" name="gender" value="male" class="sr-only" {{ old('gender', 'male') === 'male' ? 'checked' : '' }}>
                                <span>👨 পুরুষ</span>
                            </label>
                            <label class="flex cursor-pointer items-center justify-center gap-1 rounded-xl border border-slate-200 p-2.5 text-xs font-bold text-slate-700 hover:bg-slate-50 has-[:checked]:border-pink-500 has-[:checked]:bg-pink-50 has-[:checked]:text-pink-800 transition">
                                <input type="radio" name="gender" value="female" class="sr-only" {{ old('gender') === 'female' ? 'checked' : '' }}>
                                <span>👩 মহিলা</span>
                            </label>
                            <label class="flex cursor-pointer items-center justify-center gap-1 rounded-xl border border-slate-200 p-2.5 text-xs font-bold text-slate-700 hover:bg-slate-50 has-[:checked]:border-purple-500 has-[:checked]:bg-purple-50 has-[:checked]:text-purple-800 transition">
                                <input type="radio" name="gender" value="other" class="sr-only" {{ old('gender') === 'other' ? 'checked' : '' }}>
                                <span>🧑 অন্যান্য</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="mb-1 block text-sm font-bold text-slate-700">পদবী / পেশা (Designation)</label>
                        <input type="text" name="designation" placeholder="যেমন: শিক্ষার্থী, সফটওয়্যার ইঞ্জিনিয়ার, ব্যাংকার"
                            value="{{ old('designation') }}"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-medium focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                    </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="block text-sm font-bold text-slate-700">মেসের পদবী / ভূমিকা</label>
                            <button type="button" onclick="showCustomRoleInput()" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 transition">
                                + নতুন পদবী ক্রিয়েট করুন
                            </button>
                        </div>
                        <select name="mess_role" id="mess_role_select" onchange="handleRoleSelect(this.value)"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-medium focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                            @foreach ($availableRoles ?? ['সাধারণ মেম্বার', 'ম্যানেজার', 'সহকারী ম্যানেজার', 'মিল ম্যানেজার', 'বাজার মনিটর', 'সভাপতি'] as $roleOption)
                                <option value="{{ $roleOption }}" {{ old('mess_role') == $roleOption ? 'selected' : '' }}>{{ $roleOption }}</option>
                            @endforeach
                            <option value="__custom__" {{ old('mess_role') == '__custom__' ? 'selected' : '' }}>+ নতুন পদবী ক্রিয়েট করুন...</option>
                        </select>
                        <div id="custom_role_wrapper" class="mt-2 {{ old('mess_role') == '__custom__' ? '' : 'hidden' }}">
                            <input type="text" name="custom_mess_role" id="custom_mess_role_input"
                                placeholder="নতুন পদবীর নাম লিখুন (যেমন: ক্যাশিয়ার, রুম লিডার, ইত্যাদি)..."
                                value="{{ old('custom_mess_role') }}"
                                class="w-full rounded-xl border border-indigo-300 bg-indigo-50/40 px-3.5 py-2 text-sm font-semibold text-indigo-950 focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                        </div>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-bold text-slate-700">রক্তের গ্রুপ (Blood Group)</label>
                        <select name="blood_group"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-medium focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                            <option value="">নির্বাচন করুন...</option>
                            <option value="A+" {{ old('blood_group') == 'A+' ? 'selected' : '' }}>A+</option>
                            <option value="A-" {{ old('blood_group') == 'A-' ? 'selected' : '' }}>A-</option>
                            <option value="B+" {{ old('blood_group') == 'B+' ? 'selected' : '' }}>B+</option>
                            <option value="B-" {{ old('blood_group') == 'B-' ? 'selected' : '' }}>B-</option>
                            <option value="O+" {{ old('blood_group') == 'O+' ? 'selected' : '' }}>O+</option>
                            <option value="O-" {{ old('blood_group') == 'O-' ? 'selected' : '' }}>O-</option>
                            <option value="AB+" {{ old('blood_group') == 'AB+' ? 'selected' : '' }}>AB+</option>
                            <option value="AB-" {{ old('blood_group') == 'AB-' ? 'selected' : '' }}>AB-</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- 3. Contact & Identity -->
            <div class="space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100 pb-2">যোগাযোগ ও পরিচয়</h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="mb-1 block text-sm font-bold text-slate-700">মোবাইল নম্বর</label>
                        <input type="text" name="phone" placeholder="017XXXXXXXX" value="{{ old('phone') }}"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-medium focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-bold text-slate-700">ইমেইল (Email)</label>
                        <input type="email" name="email" placeholder="member@gmail.com" value="{{ old('email') }}"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-medium focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="mb-1 block text-sm font-bold text-slate-700">অভিভাবকের নাম / জরুরি যোগাযোগকারী</label>
                        <input type="text" name="guardian_name" placeholder="যেমন: পিতার নাম বা বড় ভাইয়ের নাম" value="{{ old('guardian_name') }}"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-medium focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-bold text-slate-700">জরুরি ফোন নম্বর (Emergency Contact)</label>
                        <input type="text" name="emergency_contact" placeholder="পিতার বা অভিভাবকের ফোন" value="{{ old('emergency_contact') }}"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-medium focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="mb-1 block text-sm font-bold text-slate-700">জাতীয় পরিচয়পত্র / স্টুডেন্ট আইডি (NID/ID)</label>
                        <input type="text" name="nid_or_id" placeholder="NID বা প্রাতিষ্ঠানিক আইডি নম্বর" value="{{ old('nid_or_id') }}"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-medium focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-bold text-slate-700">নিজ জেলা (Home District)</label>
                        <input type="text" name="home_district" placeholder="যেমন: বগুড়া, ঢাকা, রাজশাহী" value="{{ old('home_district') }}"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-medium focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                    </div>
                </div>
            </div>

            <!-- 4. Room & Mess Details -->
            <div class="space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100 pb-2">মেস আবাসন ও প্রাথমিক ব্যালেন্স</h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="mb-1 block text-sm font-bold text-slate-700">রুম নম্বর</label>
                        <input type="text" name="room_no" placeholder="যেমন: 201, 3B, ৫ম তলা" value="{{ old('room_no') }}"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-medium focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-bold text-slate-700">সিট / বেড নম্বর</label>
                        <input type="text" name="seat_no" placeholder="যেমন: Bed-1, Window side" value="{{ old('seat_no') }}"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-medium focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="mb-1 block text-sm font-bold text-slate-700">মেম্বারশিপ স্ট্যাটাস</label>
                        <select name="status" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-medium focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                            <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active (সক্রিয়)</option>
                            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive (নিষ্ক্রিয়)</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-bold text-slate-700">যুক্ত হওয়ার তারিখ</label>
                        <input type="date" name="join_date" value="{{ old('join_date', now()->toDateString()) }}"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-medium focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-bold text-slate-700">ওপেনিং ব্যালেন্স (৳)</label>
                        <input type="number" step="0.01" name="opening_balance" value="{{ old('opening_balance', '0.00') }}"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-medium focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                    </div>
                </div>
            </div>

            <div class="pt-4 flex items-center gap-3 border-t border-slate-100">
                <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-6 py-3 font-bold text-white shadow-lg shadow-emerald-600/30 hover:bg-emerald-500 transition">
                    ✓ মেম্বার সংরক্ষণ করুন
                </button>
                <a href="{{ route('dashboard') }}" class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-bold text-slate-600 hover:bg-slate-100 transition">
                    বাতিল
                </a>
            </div>
        </form>
    </div>

    <script>
        const avatarInput = document.getElementById('avatar-input');
        const avatarPreview = document.getElementById('avatar-preview');
        const memberNameInput = document.getElementById('member-name');

        if (avatarInput && avatarPreview) {
            avatarInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(evt) {
                        avatarPreview.src = evt.target.result;
                    }
                    reader.readAsDataURL(file);
                }
            });
        }

        if (memberNameInput && avatarPreview) {
            memberNameInput.addEventListener('input', function(e) {
                if (!avatarInput.files || avatarInput.files.length === 0) {
                    const name = encodeURIComponent(e.target.value || 'Member');
                    avatarPreview.src = `https://ui-avatars.com/api/?name=${name}&background=0f172a&color=38bdf8&size=128&bold=true`;
                }
            });
        }

        function handleRoleSelect(val) {
            const wrap = document.getElementById('custom_role_wrapper');
            const input = document.getElementById('custom_mess_role_input');
            if (val === '__custom__') {
                wrap?.classList.remove('hidden');
                setTimeout(() => input?.focus(), 50);
            } else {
                wrap?.classList.add('hidden');
            }
        }

        function showCustomRoleInput() {
            const select = document.getElementById('mess_role_select');
            if (select) {
                select.value = '__custom__';
                handleRoleSelect('__custom__');
            }
        }
    </script>
</body>

</html>
