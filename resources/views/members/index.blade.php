<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>সকল মেম্বার তালিকা ও বাল্ক এডিট | Mess Manager</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50 font-sans text-slate-800 antialiased min-h-screen">
    <x-toast />

    <div class="mx-auto max-w-7xl px-4 py-8">
        <!-- HEADER -->
        <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="rounded-lg bg-emerald-500/10 px-2.5 py-1 text-xs font-black uppercase tracking-wider text-emerald-600 border border-emerald-500/20">
                        মেম্বার ডিরেক্টরি
                    </span>
                    <span class="text-xs font-bold text-slate-400">মেস: {{ auth()->user()->mess?->name ?? 'মেস' }}</span>
                </div>
                <h1 class="mt-1.5 text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">সকল মেম্বারের তালিকা</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">সব মেম্বারের প্রোফাইল, পদবী, রক্তের গ্রুপ ও বাল্ক এডিট করুন</p>
            </div>

            <div class="flex items-center gap-2.5 flex-wrap">
                <button type="button" id="toggle-bulk-mode"
                    class="inline-flex items-center gap-2 rounded-xl border border-indigo-200 bg-indigo-50 px-4 py-2.5 text-xs sm:text-sm font-bold text-indigo-700 shadow-sm hover:bg-indigo-100 transition">
                    <svg class="h-4 w-4 shrink-0 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    <span id="bulk-btn-text">বাল্ক এডিট মোড (Bulk Edit)</span>
                </button>
                <button type="button" onclick="openRoleModal()"
                    class="inline-flex items-center gap-2 rounded-xl border border-indigo-200 bg-indigo-50 px-4 py-2.5 text-xs sm:text-sm font-bold text-indigo-700 shadow-sm hover:bg-indigo-100 transition">
                    <svg class="h-4 w-4 shrink-0 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span>পদবী ক্রিয়েট করুন</span>
                </button>
                <a href="{{ route('members.create') }}"
                    class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-xs sm:text-sm font-bold text-white shadow-lg shadow-emerald-600/30 hover:bg-emerald-500 transition">
                    <svg class="h-4 w-4 shrink-0 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                    </svg>
                    <span>নতুন মেম্বার</span>
                </a>
                <a href="{{ route('members.trash') }}"
                    class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-xs sm:text-sm font-bold text-slate-600 shadow-sm hover:bg-slate-50 transition">
                    <svg class="h-4 w-4 shrink-0 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    <span>ট্র্যাশ</span>
                </a>
                <a href="{{ route('dashboard') }}"
                    class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-xs sm:text-sm font-bold text-slate-700 shadow-sm hover:bg-slate-50 transition">
                    <svg class="h-4 w-4 shrink-0 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>ড্যাশবোর্ড</span>
                </a>
            </div>
        </div>

        <!-- STATS TILES -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3.5 mb-6">
            <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs">
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">মোট মেম্বার</p>
                <p class="text-2xl font-black text-slate-900 mt-1">{{ $totalCount }} <span class="text-xs font-normal text-slate-500">জন</span></p>
            </div>
            <div class="rounded-2xl border border-emerald-200/70 bg-emerald-50/40 p-4 shadow-xs">
                <p class="text-[11px] font-bold text-emerald-600 uppercase tracking-wider">সক্রিয় মেম্বার</p>
                <p class="text-2xl font-black text-emerald-700 mt-1">{{ $activeCount }} <span class="text-xs font-normal text-emerald-600">জন</span></p>
            </div>
            <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs">
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">নিষ্ক্রিয় মেম্বার</p>
                <p class="text-2xl font-black text-slate-500 mt-1">{{ $inactiveCount }} <span class="text-xs font-normal text-slate-400">জন</span></p>
            </div>
            <div class="rounded-2xl border border-indigo-200/70 bg-indigo-50/40 p-4 shadow-xs">
                <p class="text-[11px] font-bold text-indigo-600 uppercase tracking-wider">মেস রুম সংখ্যা</p>
                <p class="text-2xl font-black text-indigo-700 mt-1">{{ $members->pluck('room_no')->filter()->unique()->count() }} <span class="text-xs font-normal text-indigo-600">টি রুম</span></p>
            </div>
        </div>

        <!-- FILTERS AND SEARCH -->
        <div class="rounded-2xl border border-slate-200 bg-white p-4 mb-6 shadow-xs">
            <form method="GET" action="{{ route('members.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                <div class="sm:col-span-4 relative">
                    <input type="text" name="search" value="{{ $search }}"
                        placeholder="নাম, ফোন, রুম নম্বর, পদবী বা রক্তের গ্রুপ দিয়ে খুঁজুন..."
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/50 pl-10 pr-4 py-2.5 text-sm font-medium focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <div class="sm:col-span-3">
                    <select name="role" onchange="this.form.submit()"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3 py-2.5 text-sm font-medium text-slate-700 focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                        <option value="">সকল পদবী / ভূমিকা</option>
                        @foreach ($availableRoles as $roleOption)
                            <option value="{{ $roleOption }}" {{ $role == $roleOption ? 'selected' : '' }}>{{ $roleOption }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <select name="gender" onchange="this.form.submit()"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3 py-2.5 text-sm font-medium text-slate-700 focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                        <option value="">সকল জেন্ডার</option>
                        <option value="male" {{ ($gender ?? '') === 'male' ? 'selected' : '' }}>পুরুষ</option>
                        <option value="female" {{ ($gender ?? '') === 'female' ? 'selected' : '' }}>মহিলা</option>
                        <option value="other" {{ ($gender ?? '') === 'other' ? 'selected' : '' }}>অন্যান্য</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <select name="status" onchange="this.form.submit()"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3 py-2.5 text-sm font-medium text-slate-700 focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                        <option value="">সকল স্ট্যাটাস</option>
                        <option value="active" {{ $status == 'active' ? 'selected' : '' }}>Active (সক্রিয়)</option>
                        <option value="inactive" {{ $status == 'inactive' ? 'selected' : '' }}>Inactive (নিষ্ক্রিয়)</option>
                    </select>
                </div>
                <div class="sm:col-span-1">
                    <button type="submit"
                        class="w-full rounded-xl bg-slate-900 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-slate-800 transition">
                        ফিল্টার
                    </button>
                </div>
            </form>
        </div>

        <!-- 1. REGULAR VIEW TABLE -->
        <div id="regular-table-wrapper" class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full border-collapse text-left text-sm">
                    <thead class="border-b border-slate-200/80 bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-4">মেম্বার ও পদবী</th>
                            <th class="px-5 py-4">মেসের দায়িত্ব</th>
                            <th class="px-5 py-4">রুম ও সিট</th>
                            <th class="px-5 py-4">যোগাযোগ</th>
                            <th class="px-5 py-4 text-center">রক্তের গ্রুপ</th>
                            <th class="px-5 py-4 text-center">স্ট্যাটাস</th>
                            <th class="px-5 py-4 text-right">অ্যাকশন</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($members as $member)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="relative shrink-0">
                                            <img src="{{ $member->avatar_url }}"
                                                alt="{{ $member->name }}"
                                                class="h-11 w-11 rounded-full object-cover border-2 {{ $member->gender === 'female' ? 'border-pink-500/30' : 'border-emerald-500/20' }} shadow-xs ring-1 ring-slate-100"
                                                onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($member->name) }}&background=0f172a&color=38bdf8&size=128&bold=true'">
                                            <span class="absolute -bottom-1 -right-1 flex h-4.5 w-4.5 items-center justify-center rounded-full bg-white text-[10px] shadow-xs ring-1 ring-slate-200"
                                                title="{{ $member->gender_label }}">
                                                {{ $member->gender_icon }}
                                            </span>
                                        </div>
                                        <div class="min-w-0">
                                            <a href="{{ route('members.edit', $member) }}" class="block font-bold text-slate-800 hover:text-emerald-600 transition">
                                                {{ $member->name }}
                                            </a>
                                            <div class="flex items-center gap-1.5 text-xs text-slate-400">
                                                @if($member->designation)
                                                    <span class="font-semibold text-indigo-600">{{ $member->designation }}</span>
                                                @else
                                                    <span>মেম্বার</span>
                                                @endif
                                                @if($member->home_district)
                                                    <span>• {{ $member->home_district }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-bold {{ $member->mess_role === 'ম্যানেজার' ? 'bg-amber-100 text-amber-800 border border-amber-200' : ($member->mess_role === 'সহকারী ম্যানেজার' || $member->mess_role === 'মিল ম্যানেজার' ? 'bg-indigo-100 text-indigo-800 border border-indigo-200' : 'bg-slate-100 text-slate-700') }}">
                                        {{ $member->mess_role ?: 'সাধারণ মেম্বার' }}
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="text-xs">
                                        <span class="font-bold text-slate-700">{{ $member->room_no ?: 'রুম নেই' }}</span>
                                        @if($member->seat_no)
                                            <span class="text-slate-400 block font-medium">সিট: {{ $member->seat_no }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="text-xs">
                                        @if($member->phone)
                                            <span class="font-bold text-slate-700 block">{{ $member->phone }}</span>
                                        @else
                                            <span class="text-slate-400 block">—</span>
                                        @endif
                                        @if($member->email)
                                            <span class="text-[11px] text-slate-400 truncate max-w-[150px] block">{{ $member->email }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-center">
                                    @if($member->blood_group)
                                        <span class="inline-flex items-center gap-1 rounded-md bg-rose-50 border border-rose-200/80 px-2 py-0.5 text-xs font-black text-rose-600 shadow-xs">
                                            <svg class="h-3 w-3 fill-current text-rose-500 shrink-0" viewBox="0 0 24 24">
                                                <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/>
                                            </svg>
                                            {{ $member->blood_group }}
                                        </span>
                                    @else
                                        <span class="text-slate-300">—</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-center">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-extrabold {{ $member->status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                                        {{ $member->status === 'active' ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <div class="flex items-center justify-end gap-1.5 flex-wrap">
                                        @if(!empty($member->phone))
                                            @php
                                                $pClean = preg_replace('/[^0-9]/', '', $member->phone);
                                                if (str_starts_with($pClean, '0')) { $pClean = '88' . $pClean; }
                                                elseif (!str_starts_with($pClean, '88')) { $pClean = '88' . $pClean; }
                                                $wa = "https://wa.me/{$pClean}";
                                            @endphp
                                            <a href="{{ $wa }}" target="_blank" rel="noopener noreferrer"
                                                class="inline-flex items-center justify-center h-8 w-8 rounded-lg border border-emerald-300 bg-emerald-50 text-emerald-700 hover:bg-emerald-600 hover:text-white hover:border-emerald-600 transition shadow-2xs"
                                                title="WhatsApp মেসেজ পাঠান">
                                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.699c.971.53 1.77.813 2.796.814 3.183 0 5.769-2.587 5.77-5.767 0-3.182-2.587-5.769-5.77-5.769zm3.376 8.21c-.14.393-.706.728-1.029.774-.323.045-.694.072-2.142-.529-1.848-.769-3.037-2.656-3.129-2.779-.093-.122-.746-.992-.746-1.892 0-.9.467-1.343.633-1.527.165-.184.36-.23.48-.23.12 0 .24.002.345.007.11.005.258-.042.404.307.147.35.501 1.222.545 1.312.044.09.073.195.014.312-.059.117-.089.19-.176.292-.087.102-.183.228-.261.306-.088.087-.18.182-.078.358.102.176.453.747.973 1.209.668.594 1.23.778 1.405.865.176.088.278.073.382-.044.103-.117.442-.513.56-.689.117-.176.234-.146.393-.088.16.059 1.01.476 1.183.563.173.088.288.131.332.204.043.073.043.424-.097.817z"/>
                                                </svg>
                                            </a>
                                        @endif
                                        <button type="button" onclick="openCredentialsModal({{ $member->id }}, '{{ addslashes($member->name) }}', '{{ addslashes($member->phone ?? '') }}', '{{ addslashes($member->email ?? '') }}')"
                                            class="inline-flex items-center justify-center h-8 w-8 rounded-lg border border-amber-300 bg-amber-50 text-amber-700 hover:bg-amber-600 hover:text-white hover:border-amber-600 transition shadow-2xs cursor-pointer"
                                            title="মেম্বার লগইন পাসওয়ার্ড সেট/রিসেট করুন">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                            </svg>
                                        </button>
                                        <a href="{{ route('members.statement', $member) }}"
                                            class="inline-flex items-center gap-1.5 rounded-lg border border-emerald-200 bg-emerald-50 px-2.5 py-1.5 text-xs font-bold text-emerald-700 hover:bg-emerald-600 hover:text-white hover:border-emerald-600 transition shadow-2xs"
                                            title="মেম্বার মাসিক হিসাব স্লিপ">
                                            <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                            <span>স্লিপ</span>
                                        </a>
                                        <a href="{{ route('members.edit', $member) }}"
                                            class="inline-flex items-center justify-center h-8 w-8 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-indigo-600 hover:text-white hover:border-indigo-600 transition shadow-2xs"
                                            title="মেম্বার তথ্য এডিট করুন">
                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                            </svg>
                                        </a>
                                        <form method="POST" action="{{ route('members.destroy', $member) }}"
                                            onsubmit="return confirm('আপনি কি এই মেম্বারকে ট্র্যাশে সরাতে নিশ্চিত?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="inline-flex items-center justify-center h-8 w-8 rounded-lg border border-rose-200 bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white hover:border-rose-600 transition shadow-2xs"
                                                title="ট্র্যাশে সরান">
                                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-12 text-center text-slate-400">
                                    কোনো মেম্বার পাওয়া যায়নি। নতুন মেম্বার যুক্ত করতে উপরের "নতুন মেম্বার" বাটনে ক্লিক করুন।
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 2. BULK EDIT MODE FORM -->
        <div id="bulk-table-wrapper" class="hidden">
            <form method="POST" action="{{ route('members.bulk.update') }}">
                @csrf
                <div class="mb-4 flex items-center justify-between bg-indigo-50 border border-indigo-200 rounded-2xl p-4">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-sm">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-black text-indigo-950 text-sm sm:text-base">বাল্ক এডিট মোড চালু আছে</h3>
                            <p class="text-xs text-indigo-700 font-medium">নিচের টেবিলে যেকোনো মেম্বারের পদবী, ভূমিকা, রুম, সিট, ফোন বা রক্তের গ্রুপ এক সাথে পরিবর্তন করে সংরক্ষণ করুন</p>
                        </div>
                    </div>
                    <button type="submit"
                        class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-2.5 text-xs sm:text-sm font-bold text-white shadow-lg shadow-indigo-600/30 hover:bg-indigo-500 transition shrink-0">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                        </svg>
                        <span>সব পরিবর্তন সংরক্ষণ করুন</span>
                    </button>
                </div>

                <div class="overflow-hidden rounded-3xl border border-indigo-200 bg-white shadow-sm">
                    <div class="overflow-x-auto">
                        <table class="min-w-full border-collapse text-left text-sm">
                            <thead class="border-b border-indigo-100 bg-indigo-50/70 text-xs font-bold uppercase tracking-wider text-indigo-900">
                                <tr>
                                    <th class="px-4 py-3.5">মেম্বারের নাম</th>
                                    <th class="px-4 py-3.5">জেন্ডার</th>
                                    <th class="px-4 py-3.5">মেসের পদবী / দায়িত্ব</th>
                                    <th class="px-4 py-3.5">পেশা / পদবী</th>
                                    <th class="px-4 py-3.5">রুম নম্বর</th>
                                    <th class="px-4 py-3.5">সিট নম্বর</th>
                                    <th class="px-4 py-3.5">ফোন নম্বর</th>
                                    <th class="px-4 py-3.5">রক্তের গ্রুপ</th>
                                    <th class="px-4 py-3.5">স্ট্যাটাস</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($members as $member)
                                    <tr class="hover:bg-slate-50 transition-colors">
                                        <td class="px-4 py-2.5">
                                            <div class="flex items-center gap-2">
                                                <img src="{{ $member->avatar_url }}"
                                                    alt="{{ $member->name }}"
                                                    class="h-8 w-8 rounded-full object-cover shrink-0"
                                                    onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($member->name) }}&background=0f172a&color=38bdf8&size=64&bold=true'">
                                                <input type="text" name="members[{{ $member->id }}][name]"
                                                    value="{{ $member->name }}" required
                                                    class="w-40 sm:w-48 rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs font-bold text-slate-800 focus:border-indigo-500 focus:outline-none">
                                            </div>
                                        </td>
                                        <td class="px-4 py-2.5">
                                            <select name="members[{{ $member->id }}][gender]"
                                                class="rounded-lg border border-slate-200 px-2 py-1.5 text-xs font-semibold focus:border-indigo-500 focus:outline-none">
                                                <option value="male" {{ ($member->gender ?? 'male') === 'male' ? 'selected' : '' }}>পুরুষ</option>
                                                <option value="female" {{ ($member->gender ?? 'male') === 'female' ? 'selected' : '' }}>মহিলা</option>
                                                <option value="other" {{ ($member->gender ?? 'male') === 'other' ? 'selected' : '' }}>অন্যান্য</option>
                                            </select>
                                        </td>
                                        <td class="px-4 py-2.5">
                                            <select name="members[{{ $member->id }}][mess_role]"
                                                class="rounded-lg border border-slate-200 px-2 py-1.5 text-xs font-semibold focus:border-indigo-500 focus:outline-none">
                                                @foreach($availableRoles as $roleOption)
                                                    <option value="{{ $roleOption }}" {{ $member->mess_role === $roleOption ? 'selected' : '' }}>
                                                        {{ $roleOption }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td class="px-4 py-2.5">
                                            <input type="text" name="members[{{ $member->id }}][designation]"
                                                value="{{ $member->designation }}" placeholder="পেশা / পদবী"
                                                class="w-28 sm:w-36 rounded-lg border border-slate-200 px-2 py-1.5 text-xs focus:border-indigo-500 focus:outline-none">
                                        </td>
                                        <td class="px-4 py-2.5">
                                            <input type="text" name="members[{{ $member->id }}][room_no]"
                                                value="{{ $member->room_no }}" placeholder="রুম"
                                                class="w-20 rounded-lg border border-slate-200 px-2 py-1.5 text-xs font-semibold focus:border-indigo-500 focus:outline-none">
                                        </td>
                                        <td class="px-4 py-2.5">
                                            <input type="text" name="members[{{ $member->id }}][seat_no]"
                                                value="{{ $member->seat_no }}" placeholder="সিট"
                                                class="w-20 rounded-lg border border-slate-200 px-2 py-1.5 text-xs focus:border-indigo-500 focus:outline-none">
                                        </td>
                                        <td class="px-4 py-2.5">
                                            <input type="text" name="members[{{ $member->id }}][phone]"
                                                value="{{ $member->phone }}" placeholder="মোবাইল"
                                                class="w-28 rounded-lg border border-slate-200 px-2 py-1.5 text-xs focus:border-indigo-500 focus:outline-none">
                                        </td>
                                        <td class="px-4 py-2.5">
                                            <select name="members[{{ $member->id }}][blood_group]"
                                                class="rounded-lg border border-slate-200 px-2 py-1.5 text-xs font-bold text-rose-600 focus:border-indigo-500 focus:outline-none">
                                                <option value="">--</option>
                                                @foreach(['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $bg)
                                                    <option value="{{ $bg }}" {{ $member->blood_group === $bg ? 'selected' : '' }}>{{ $bg }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td class="px-4 py-2.5">
                                            <select name="members[{{ $member->id }}][status]"
                                                class="rounded-lg border border-slate-200 px-2 py-1.5 text-xs font-bold {{ $member->status === 'active' ? 'text-emerald-700' : 'text-slate-500' }} focus:border-indigo-500 focus:outline-none">
                                                <option value="active" {{ $member->status === 'active' ? 'selected' : '' }}>Active</option>
                                                <option value="inactive" {{ $member->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                            </select>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="border-t border-slate-100 bg-slate-50 p-4 flex items-center justify-between">
                        <span class="text-xs text-slate-500 font-medium">{{ $members->count() }} জন মেম্বারের তথ্য বাল্ক আপডেট ফর্মে প্রদর্শিত হচ্ছে</span>
                        <button type="submit"
                            class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-6 py-2.5 text-sm font-bold text-white shadow-lg shadow-indigo-600/30 hover:bg-indigo-500 transition">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                            </svg>
                            <span>পরিবর্তনসমূহ সংরক্ষণ করুন</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- CREATE DESIGNATION / ROLE MODAL (পদবী ক্রিয়েট করার অপশন) -->
    <div id="role-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4 hidden">
        <div class="relative w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl border border-slate-100">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                <div class="flex items-center gap-2">
                    <div class="h-8 w-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <h3 class="text-base font-black text-slate-800">নতুন পদবী ক্রিয়েট করুন</h3>
                </div>
                <button type="button" onclick="closeRoleModal()" class="rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form action="{{ route('members.roles.store') }}" method="POST" id="role-create-form" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">পদবীর নাম (Designation Name)</label>
                    <input type="text" name="role_name" id="new-role-input" required maxlength="100"
                        placeholder="যেমন: ক্যাশিয়ার, সহ-সভাপতি, রুম লিডার, উপদেষ্টা..."
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-semibold focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                </div>

                <!-- Currently Available Roles in this Mess -->
                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-2">মেসের বর্তমান পদবীসমূহ:</label>
                    <div class="flex flex-wrap gap-1.5 max-h-36 overflow-y-auto custom-scrollbar p-2 bg-slate-50 rounded-xl border border-slate-100">
                        @foreach ($availableRoles as $existingRole)
                            <span class="inline-flex items-center gap-1 rounded-lg bg-white px-2.5 py-1 text-xs font-bold text-slate-700 border border-slate-200 shadow-2xs">
                                <span class="h-1.5 w-1.5 rounded-full bg-indigo-500"></span>
                                <span>{{ $existingRole }}</span>
                            </span>
                        @endforeach
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" onclick="closeRoleModal()"
                        class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-50 transition">
                        বাতিল
                    </button>
                    <button type="submit"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-600 px-5 py-2 text-xs font-bold text-white shadow-md shadow-indigo-600/30 hover:bg-indigo-500 transition">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        <span>পদবী সেভ করুন</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- CREDENTIALS / PASSWORD MODAL -->
    <div id="credentials-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4 backdrop-blur-xs hidden">
        <div onclick="event.stopPropagation()" class="w-full max-w-md rounded-3xl bg-white p-6 shadow-2xl border border-slate-200">
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2">
                    <span class="text-xl">🔐</span>
                    <h3 class="text-base font-bold text-slate-900">মেম্বার লগইন পাসওয়ার্ড সেট ও শেয়ার</h3>
                </div>
                <button type="button" onclick="closeCredentialsModal()" class="text-slate-400 hover:text-slate-600 font-bold text-lg p-1 cursor-pointer">✕</button>
            </div>

            <form id="credentials-form" method="POST" class="space-y-4">
                @csrf
                <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200/80 space-y-2 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500 font-medium">সদস্যের নাম:</span>
                        <span class="font-bold text-slate-900" id="cred-member-name"></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500 font-medium">লগইন আইডি (ফোন/ইউজার):</span>
                        <span class="font-black text-indigo-600" id="cred-login-id"></span>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5 flex items-center justify-between">
                        <span>পাসওয়ার্ড লিখুন বা জেনারেট করুন *</span>
                        <button type="button" onclick="generateRandomPassword()"
                            class="text-[11px] font-bold text-emerald-600 hover:text-emerald-700 underline cursor-pointer">
                            ⚡ র‍্যান্ডম ৬-সংখ্যার পিন
                        </button>
                    </label>
                    <div class="relative">
                        <input type="text" name="password" id="cred-password-input" required placeholder="যেমন: 789456"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-black text-slate-900 tracking-wider focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none">
                    </div>
                    <p class="text-[11px] text-slate-400 mt-1">মেম্বার এই পাসওয়ার্ড দিয়ে লগইন করে নিজের মিল অন/অফ করতে পারবে।</p>
                </div>

                <div class="pt-2 flex flex-col gap-2">
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="copyCredentialsMessage()" id="copy-btn"
                            class="flex-1 rounded-xl border border-indigo-200 bg-indigo-50 py-2.5 px-3 text-xs font-bold text-indigo-700 hover:bg-indigo-100 transition text-center cursor-pointer flex items-center justify-center gap-1.5">
                            <span>📋 লগইন তথ্য কপি করুন</span>
                        </button>
                        <button type="submit"
                            class="flex-1 rounded-xl bg-amber-600 py-2.5 px-4 text-xs font-bold text-white hover:bg-amber-700 transition shadow-md shadow-amber-600/30 text-center cursor-pointer">
                            💾 পাসওয়ার্ড সংরক্ষণ
                        </button>
                    </div>
                    <button type="button" onclick="closeCredentialsModal()"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 transition cursor-pointer">
                        বাতিল
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let currentMemberData = {};

        function openCredentialsModal(memberId, name, phone, email) {
            currentMemberData = { id: memberId, name: name, phone: phone, email: email };
            const loginId = phone || email || ('member_' + memberId + '@mess.local');

            document.getElementById('cred-member-name').innerText = name;
            document.getElementById('cred-login-id').innerText = loginId;
            document.getElementById('credentials-form').action = "{{ url('/members') }}/" + memberId + "/credentials";

            // Default random 6 digits
            generateRandomPassword();

            const modal = document.getElementById('credentials-modal');
            modal.classList.remove('hidden');
        }

        function closeCredentialsModal() {
            document.getElementById('credentials-modal')?.classList.add('hidden');
        }

        function generateRandomPassword() {
            const randomPin = Math.floor(100000 + Math.random() * 900000).toString();
            document.getElementById('cred-password-input').value = randomPin;
        }

        function copyCredentialsMessage() {
            const loginId = document.getElementById('cred-login-id').innerText;
            const password = document.getElementById('cred-password-input').value;
            const loginUrl = window.location.origin + '/login';

            const message = `🟢 *মেস মিল পোর্টাল লগইন তথ্য*\nনাম: ${currentMemberData.name}\nলগইন আইডি / ফোন: ${loginId}\nপাসওয়ার্ড: ${password}\nলগইন লিংক: ${loginUrl}`;

            navigator.clipboard.writeText(message).then(() => {
                const btn = document.getElementById('copy-btn');
                const originalHtml = btn.innerHTML;
                btn.innerHTML = '<span>✓ কপি হয়েছে!</span>';
                btn.classList.replace('bg-indigo-50', 'bg-emerald-50');
                btn.classList.replace('text-indigo-700', 'text-emerald-700');
                setTimeout(() => {
                    btn.innerHTML = originalHtml;
                    btn.classList.replace('bg-emerald-50', 'bg-indigo-50');
                    btn.classList.replace('text-emerald-700', 'text-indigo-700');
                }, 2000);
            });
        }

        document.getElementById('credentials-modal')?.addEventListener('click', function(e) {
            if (e.target === this) closeCredentialsModal();
        });

        function openRoleModal() {
            const modal = document.getElementById('role-modal');
            modal.classList.remove('hidden');
            setTimeout(() => document.getElementById('new-role-input')?.focus(), 50);
        }

        function closeRoleModal() {
            document.getElementById('role-modal')?.classList.add('hidden');
        }

        const toggleBtn = document.getElementById('toggle-bulk-mode');
        const regularTable = document.getElementById('regular-table-wrapper');
        const bulkTable = document.getElementById('bulk-table-wrapper');
        const btnText = document.getElementById('bulk-btn-text');

        let isBulkMode = false;

        toggleBtn?.addEventListener('click', () => {
            isBulkMode = !isBulkMode;
            if (isBulkMode) {
                regularTable.classList.add('hidden');
                bulkTable.classList.remove('hidden');
                btnText.textContent = 'নরমাল ভিউ মোড (Normal View)';
                toggleBtn.classList.replace('bg-indigo-50', 'bg-slate-900');
                toggleBtn.classList.replace('text-indigo-700', 'text-white');
            } else {
                bulkTable.classList.add('hidden');
                regularTable.classList.remove('hidden');
                btnText.textContent = 'বাল্ক এডিট মোড (Bulk Edit)';
                toggleBtn.classList.replace('bg-slate-900', 'bg-indigo-50');
                toggleBtn.classList.replace('text-white', 'text-indigo-700');
            }
        });
    </script>
</body>

</html>
