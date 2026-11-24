@php
    $siteBrand = \App\Models\SiteSetting::getCurrent();
    $brandName = $siteBrand->brand_name ?: 'Mess Manager';
@endphp
<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>মেম্বার মাসিক হিসাব স্লিপ - {{ $member->name }} | {{ $selectedMonth }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: white !important;
                padding: 0 !important;
            }
            .statement-card {
                border: 1px solid #cbd5e1 !important;
                box-shadow: none !important;
                max-width: 100% !important;
            }
        }
    </style>
</head>

<body class="bg-slate-100 font-sans text-slate-800 antialiased p-3 sm:p-8">

    <div class="mx-auto max-w-4xl">
        <!-- TOP ACTIONS BAR -->
        <div class="no-print mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-center gap-2">
                <a href="{{ route('dashboard', ['month' => $selectedMonth]) }}"
                    class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                    ← ড্যাশবোর্ড
                </a>
                <form method="GET" action="{{ route('members.statement', $member) }}" class="flex items-center gap-2">
                    <input type="month" name="month" value="{{ $selectedMonth }}" onchange="this.form.submit()"
                        class="rounded-xl border border-slate-300 bg-white px-3 py-1.5 text-sm font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </form>
            </div>
            <div class="flex items-center gap-2 flex-wrap">
                @if (!empty($member->phone))
                    @php
                        $phoneClean = preg_replace('/[^0-9]/', '', $member->phone);
                        if (str_starts_with($phoneClean, '0')) {
                            $phoneClean = '88' . $phoneClean;
                        } elseif (!str_starts_with($phoneClean, '88')) {
                            $phoneClean = '88' . $phoneClean;
                        }
                        $monthNameBn = \Carbon\Carbon::createFromFormat('Y-m', $selectedMonth)->translatedFormat('F Y');
                        $statusText = $netBalance >= 0 ? "মেম্বার পাবে (অগ্রিম): ৳" . number_format($netBalance, 2) : "বকেয়া (পরিশোধযোগ্য): ৳" . number_format(abs($netBalance), 2);
                        $shareSlipMsg = "আসসালামু আলাইকুম {$member->name},\n{$monthNameBn}-এ আপনার মেস হিসাব বিবরণী:\n• মোট মিল: {$memberTotalMeals} টি (মিল রেট: ৳{$mealRate})\n• মিল খরচ: ৳" . number_format($memberMealCost, 2) . "\n• স্থায়ী/ইউটিলিটি খরচ: ৳" . number_format($memberSharedCost, 2) . "\n• মোট খরচ: ৳" . number_format($totalCost, 2) . "\n• আপনার মোট জমা: ৳" . number_format($memberTotalPayment, 2) . "\n• বর্তমান স্থিতি: {$statusText}\nধন্যবাদ,\n" . ($mess->name ?? 'মেস ম্যানেজার');
                        $waShareUrl = "https://wa.me/{$phoneClean}?text=" . urlencode($shareSlipMsg);
                    @endphp
                    <a href="{{ $waShareUrl }}" target="_blank" rel="noopener noreferrer"
                        class="rounded-xl border border-emerald-400 bg-emerald-50 px-3.5 py-2 text-sm font-bold text-emerald-700 hover:bg-emerald-100 flex items-center gap-1.5 shadow-sm transition">
                        💬 হোয়াটসঅ্যাপে পাঠান
                    </a>
                @endif
                <button onclick="window.print()"
                    class="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-bold text-white shadow-lg shadow-emerald-600/30 hover:bg-emerald-700 flex items-center gap-1.5">
                    🖨️ হিসাব স্লিপ প্রিন্ট করুন
                </button>
            </div>
        </div>

        <!-- MAIN STATEMENT VOUCHER -->
        <div class="statement-card overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-xl">
            
            <!-- DUAL-BRAND HEADER (Mess Logo & System Brand Logo) -->
            <div class="border-b-2 border-emerald-500 bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 p-6 text-white">
                <div class="flex items-center justify-between gap-3 border-b border-white/10 pb-3 mb-4">
                    <div class="flex items-center gap-2">
                        @if ($siteBrand->brand_logo_src)
                            <img src="{{ $siteBrand->brand_logo_src }}" alt="{{ $brandName }}" class="h-6 w-6 rounded-md object-contain bg-white/10 p-0.5 border border-white/20">
                        @else
                            <span class="text-sm">⚡</span>
                        @endif
                        <span class="text-[11px] font-black uppercase tracking-widest text-emerald-400">{{ $brandName }}</span>
                    </div>

                    <span class="inline-block rounded-full bg-emerald-500/20 px-3 py-0.5 text-[10px] font-extrabold uppercase tracking-widest text-emerald-300 border border-emerald-500/30">
                        ব্যক্তিগত মেম্বার হিসাব বিবরণী (Member Statement)
                    </span>
                </div>

                <div class="flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3.5">
                        @if ($mess?->logo)
                            <img src="{{ asset('storage/' . $mess->logo) }}" alt="{{ $mess->name }}"
                                class="h-14 w-14 rounded-2xl object-cover bg-white/10 p-1 border-2 border-emerald-400/50 shadow-md shrink-0">
                        @else
                            <div class="h-14 w-14 rounded-2xl bg-gradient-to-br from-emerald-500/30 to-slate-700/50 border-2 border-emerald-400/40 flex items-center justify-center text-2xl shrink-0 shadow-inner">
                                🏢
                            </div>
                        @endif
                        <div>
                            <h1 class="text-xl sm:text-3xl font-black text-white tracking-tight leading-tight">{{ $mess->name ?? 'মেস হিসাব' }}</h1>
                            <p class="text-xs text-slate-300 mt-0.5">
                                হিসাব মাস: <strong class="text-emerald-400 text-sm font-bold">{{ \Carbon\Carbon::createFromFormat('Y-m', $selectedMonth)->translatedFormat('F Y') ?: \Carbon\Carbon::createFromFormat('Y-m', $selectedMonth)->format('F Y') }}</strong>
                            </p>
                        </div>
                    </div>

                    <div class="hidden sm:flex flex-col items-center justify-center px-3 py-1.5 rounded-2xl bg-white/5 border border-white/10 text-center shrink-0">
                        @if ($siteBrand->brand_logo_src)
                            <img src="{{ $siteBrand->brand_logo_src }}" alt="{{ $brandName }}" class="h-7 w-7 object-contain mb-0.5">
                        @else
                            <span class="text-lg">🛡️</span>
                        @endif
                        <span class="text-[8.5px] font-bold text-emerald-300 uppercase tracking-wider">Statement Slip</span>
                    </div>
                </div>
            </div>

            <!-- MEMBER PROFILE INFO -->
            <div class="border-b border-slate-100 bg-slate-50/70 p-4 sm:p-6">
                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                    <img src="{{ $member->avatar_url }}"
                        alt="{{ $member->name }}"
                        class="h-16 w-16 rounded-full object-cover border-2 border-emerald-500 shadow-sm shrink-0"
                        onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($member->name) }}&background=0f172a&color=38bdf8&size=128&bold=true'">
                    <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3 w-full">
                        <div>
                            <p class="text-[10px] text-slate-400 font-bold uppercase">মেম্বারের নাম</p>
                            <div class="flex items-center gap-1.5 flex-wrap">
                                <span class="text-base font-black text-slate-900">{{ $member->name }}</span>
                                @if($member->mess_role)
                                    <span class="rounded-full bg-slate-900 px-2 py-0.5 text-[9px] font-black text-emerald-400">
                                        {{ $member->mess_role }}
                                    </span>
                                @endif
                            </div>
                            @if($member->designation)
                                <p class="text-xs font-semibold text-indigo-600">{{ $member->designation }}</p>
                            @endif
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-400 font-bold uppercase">রুম ও সিট</p>
                            <p class="text-xs font-bold text-slate-700 mt-0.5">
                                {{ $member->room_no ? 'রুম: '.$member->room_no : 'রুম নির্ধারণ নেই' }}
                                @if($member->seat_no) • সিট: {{ $member->seat_no }} @endif
                            </p>
                            @if($member->blood_group)
                                <p class="text-xs font-bold text-rose-600 mt-0.5">🩸 রক্তের গ্রুপ: {{ $member->blood_group }}</p>
                            @endif
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-400 font-bold uppercase">মোবাইল ও ইমেইল</p>
                            <p class="text-xs font-semibold text-slate-700 mt-0.5">{{ $member->phone ?: 'প্রযোজ্য নয়' }}</p>
                            @if($member->email)
                                <p class="text-[11px] text-slate-500 truncate">{{ $member->email }}</p>
                            @endif
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-400 font-bold uppercase">জরুরি যোগাযোগ ও জেলা</p>
                            <p class="text-xs font-semibold text-slate-700 mt-0.5">
                                {{ $member->emergency_contact ?: ($member->guardian_name ?: 'প্রযোজ্য নয়') }}
                            </p>
                            @if($member->home_district)
                                <p class="text-[11px] text-slate-500">জেলা: {{ $member->home_district }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- FINANCIAL SUMMARY TILES -->
            <div class="p-4 sm:p-6">
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">আর্থিক সারাংশ (Financial Summary)</h2>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-3 text-center">
                        <p class="text-[11px] font-bold text-slate-500 uppercase">মোট মিল</p>
                        <p class="text-xl font-black text-slate-800 mt-1">{{ number_format($memberTotalMeals, 1) }}</p>
                        <p class="text-[10px] text-slate-400">রেট: ৳{{ number_format($mealRate, 2) }} @if($memberGuestMeals > 0) (মেহমান: {{ $memberGuestMeals }}) @endif</p>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-3 text-center">
                        <p class="text-[11px] font-bold text-slate-500 uppercase">মিল খরচ</p>
                        <p class="text-xl font-black text-orange-600 mt-1">৳{{ number_format($memberMealCost, 2) }}</p>
                        <p class="text-[10px] text-slate-400">{{ $memberTotalMeals }} × {{ $mealRate }}</p>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-3 text-center">
                        <p class="text-[11px] font-bold text-slate-500 uppercase">স্থায়ী/শেয়ার্ড খরচ</p>
                        <p class="text-xl font-black text-purple-600 mt-1">৳{{ number_format($memberSharedCost, 2) }}</p>
                        <p class="text-[10px] text-slate-400">ভাড়া ও বিলের অংশ</p>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-3 text-center">
                        <p class="text-[11px] font-bold text-slate-500 uppercase">মোট খরচ</p>
                        <p class="text-xl font-black text-red-600 mt-1">৳{{ number_format($totalCost, 2) }}</p>
                        <p class="text-[10px] text-slate-400">মিল + শেয়ার্ড</p>
                    </div>
                </div>

                <!-- FINAL SETTLEMENT BOX -->
                <div class="mt-4 rounded-2xl border-2 {{ $netBalance >= 0 ? 'border-emerald-500 bg-emerald-50/60' : 'border-rose-500 bg-rose-50/60' }} p-5">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex items-center gap-3 text-sm">
                                <span class="text-slate-600">মোট জমা: <strong>৳{{ number_format($memberTotalPayment, 2) }}</strong></span>
                                <span class="text-slate-300">•</span>
                                <span class="text-slate-600">পূর্বের জের: <strong>৳{{ number_format($openingBalance, 2) }}</strong></span>
                            </div>
                            <p class="text-xs text-slate-500">
                                সূত্র: (পূর্বের জের + মোট জমা) - মোট খরচ
                            </p>
                        </div>
                        <div class="text-left sm:text-right">
                            <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-black uppercase tracking-wider {{ $netBalance >= 0 ? 'bg-emerald-600 text-white' : 'bg-rose-600 text-white' }}">
                                {{ $netBalance >= 0 ? 'মেম্বার পাবে (অগ্রিম)' : 'মেম্বারের বকেয়া (দেওয়া লাগবে)' }}
                            </span>
                            <div class="mt-1 text-2xl sm:text-3xl font-black {{ $netBalance >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                                ৳{{ number_format(abs($netBalance), 2) }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- DETAILS TABLES -->
            <div class="border-t border-slate-200 p-4 sm:p-6 space-y-6">
                
                <!-- 1. DAILY MEAL LOG -->
                <div>
                    <h3 class="font-bold text-slate-800 text-sm flex items-center gap-1.5 mb-2.5">
                        <span>🍛 দৈনিক মিল তালিকা</span>
                        <span class="text-xs font-normal text-slate-400">({{ $meals->count() }} দিনের রেকর্ড)</span>
                    </h3>
                    <div class="overflow-x-auto rounded-xl border border-slate-200">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50 text-slate-500 uppercase font-bold border-b border-slate-200">
                                <tr>
                                    <th class="px-3 py-2">তারিখ</th>
                                    <th class="px-3 py-2">বার</th>
                                    <th class="px-3 py-2 text-right">নিজস্ব</th>
                                    <th class="px-3 py-2 text-right">মেহমান</th>
                                    <th class="px-3 py-2 text-right">মোট মিল</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                                @forelse ($meals as $m)
                                    <tr class="hover:bg-slate-50/60">
                                        <td class="px-3 py-1.5">{{ \Carbon\Carbon::parse($m->date)->format('d M, Y') }}</td>
                                        <td class="px-3 py-1.5 text-slate-400">{{ \Carbon\Carbon::parse($m->date)->format('l') }}</td>
                                        <td class="px-3 py-1.5 text-right font-medium text-slate-700">{{ number_format($m->meal_count, 1) }}</td>
                                        <td class="px-3 py-1.5 text-right font-medium text-teal-600">{{ $m->guest_meal_count > 0 ? number_format($m->guest_meal_count, 1) : '-' }}</td>
                                        <td class="px-3 py-1.5 text-right font-bold text-slate-900">{{ number_format((float)$m->meal_count + (float)($m->guest_meal_count ?? 0), 1) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-3 py-4 text-center text-slate-400">এই মাসে কোনো মিল কাউন্ট পাওয়া যায়নি।</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- 2. SHARED EXPENSES SHARE -->
                @if (count($fixedExpensesList) > 0)
                    <div>
                        <h3 class="font-bold text-slate-800 text-sm flex items-center gap-1.5 mb-2.5">
                            <span>🏠 স্থায়ী ও ইউটিলিটি খরচ বন্টন</span>
                        </h3>
                        <div class="overflow-x-auto rounded-xl border border-slate-200">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-slate-50 text-slate-500 uppercase font-bold border-b border-slate-200">
                                    <tr>
                                        <th class="px-3 py-2">খাত / বিবরণ</th>
                                        <th class="px-3 py-2">তারিখ</th>
                                        <th class="px-3 py-2 text-right">মেসের মোট খরচ</th>
                                        <th class="px-3 py-2 text-right">মেম্বারের অংশ</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                                    @foreach ($fixedExpensesList as $fe)
                                        <tr class="hover:bg-slate-50/60">
                                            <td class="px-3 py-1.5 font-semibold text-slate-900">{{ $fe['title'] }}</td>
                                            <td class="px-3 py-1.5 text-slate-400">{{ \Carbon\Carbon::parse($fe['date'])->format('d M, Y') }}</td>
                                            <td class="px-3 py-1.5 text-right text-slate-500">৳{{ number_format($fe['total_amount'], 2) }}</td>
                                            <td class="px-3 py-1.5 text-right font-bold text-purple-700">৳{{ number_format($fe['member_share'], 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif

                <!-- 3. PAYMENTS DEPOSITED -->
                <div>
                    <h3 class="font-bold text-slate-800 text-sm flex items-center gap-1.5 mb-2.5">
                        <span>💵 জমাকৃত টাকার বিবরণ</span>
                    </h3>
                    <div class="overflow-x-auto rounded-xl border border-slate-200">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50 text-slate-500 uppercase font-bold border-b border-slate-200">
                                <tr>
                                    <th class="px-3 py-2">তারিখ</th>
                                    <th class="px-3 py-2">মাধ্যম</th>
                                    <th class="px-3 py-2">নোট</th>
                                    <th class="px-3 py-2 text-right">পরিমাণ</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                                @forelse ($payments as $p)
                                    <tr class="hover:bg-slate-50/60">
                                        <td class="px-3 py-1.5">{{ \Carbon\Carbon::parse($p->date)->format('d M, Y') }}</td>
                                        <td class="px-3 py-1.5 uppercase font-semibold text-slate-600">{{ $p->payment_type }}</td>
                                        <td class="px-3 py-1.5 text-slate-400">{{ $p->note ?: '-' }}</td>
                                        <td class="px-3 py-1.5 text-right font-bold text-emerald-700">৳{{ number_format($p->amount, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-3 py-4 text-center text-slate-400">এই মাসে কোনো টাকা জমা পাওয়া যায়নি।</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- SIGNATURES -->
                <div class="pt-8 grid grid-cols-2 gap-4 text-center text-xs text-slate-500">
                    <div>
                        <div class="mx-auto w-36 border-b border-slate-300 pb-1 mb-1"></div>
                        <p class="font-semibold">{{ $member->name }} এর স্বাক্ষর</p>
                    </div>
                    <div>
                        <div class="mx-auto w-36 border-b border-slate-300 pb-1 mb-1"></div>
                        <p class="font-semibold">ম্যানেজারের স্বাক্ষর</p>
                    </div>
                </div>
            </div>

            <!-- FOOTER NOTE WITH DUAL BRANDING -->
            <div class="bg-slate-50 border-t border-slate-100 px-6 py-3.5 flex flex-col sm:flex-row items-center justify-between gap-2 text-[10.5px] text-slate-500">
                <div class="flex items-center gap-2">
                    @if ($siteBrand->brand_logo_src)
                        <img src="{{ $siteBrand->brand_logo_src }}" alt="{{ $brandName }}" class="h-4 w-4 object-contain">
                    @endif
                    <span>Powered by <strong>{{ $brandName }}</strong></span>
                </div>
                <div>
                    {{ $mess->name ?? 'মেস' }} • জেনারেট তারিখ: {{ now()->format('d M, Y h:i A') }}
                </div>
            </div>
        </div>
    </div>

</body>

</html>
