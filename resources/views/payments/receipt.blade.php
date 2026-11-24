@php
    $siteBrand = \App\Models\SiteSetting::getCurrent();
    $brandName = $siteBrand->brand_name ?: 'Mess Manager';
@endphp
<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>মানি রিসিট #{{ str_pad($payment->id, 5, '0', STR_PAD_LEFT) }} | {{ $mess->name ?? 'মেস রসিদ' }}</title>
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
            .receipt-card {
                border: 1px solid #cbd5e1 !important;
                box-shadow: none !important;
                max-width: 100% !important;
                margin: 0 auto !important;
            }
        }
    </style>
</head>

<body class="bg-slate-100 font-sans text-slate-800 antialiased p-4 sm:p-8">

    <div class="mx-auto max-w-xl">
        <!-- TOP ACTION BAR -->
        <div class="no-print mb-6 flex items-center justify-between">
            <a href="{{ route('payments.index') }}"
                class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                ← পেমেন্ট তালিকা
            </a>
            <div class="flex items-center gap-2">
                <button onclick="window.print()"
                    class="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-bold text-white shadow-lg shadow-emerald-600/30 hover:bg-emerald-700 flex items-center gap-1.5 cursor-pointer">
                    🖨️ রসিদ প্রিন্ট করুন
                </button>
            </div>
        </div>

        <!-- RECEIPT SLIP -->
        <div class="receipt-card overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-xl">
            <!-- DUAL-BRAND HEADER (Mess Logo & System Brand Logo) -->
            <div class="border-b-2 border-emerald-500 bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 p-6 text-white relative">
                
                <!-- Top Brand Tag & Official Badge -->
                <div class="flex items-center justify-between gap-3 border-b border-white/10 pb-3 mb-4">
                    <!-- Brand Platform Logo & Title -->
                    <div class="flex items-center gap-2">
                        @if ($siteBrand->brand_logo_src)
                            <img src="{{ $siteBrand->brand_logo_src }}" alt="{{ $brandName }}" class="h-6 w-6 rounded-md object-contain bg-white/10 p-0.5 border border-white/20">
                        @else
                            <span class="text-sm">⚡</span>
                        @endif
                        <span class="text-[11px] font-black uppercase tracking-widest text-emerald-400">{{ $brandName }}</span>
                    </div>

                    <div class="inline-block rounded-full bg-emerald-500/20 px-3 py-0.5 text-[10px] font-extrabold uppercase tracking-widest text-emerald-300 border border-emerald-500/30">
                        অফিসিয়াল মানি রিসিট (Money Receipt)
                    </div>
                </div>

                <!-- Mess Info with Mess's Own Logo -->
                <div class="flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3.5">
                        <!-- Mess Logo -->
                        @if ($mess?->logo)
                            <img src="{{ asset('storage/' . $mess->logo) }}" alt="{{ $mess->name }}"
                                class="h-14 w-14 rounded-2xl object-cover bg-white/10 p-1 border-2 border-emerald-400/50 shadow-md shrink-0">
                        @else
                            <div class="h-14 w-14 rounded-2xl bg-gradient-to-br from-emerald-500/30 to-slate-700/50 border-2 border-emerald-400/40 flex items-center justify-center text-2xl shrink-0 shadow-inner">
                                🏢
                            </div>
                        @endif

                        <!-- Mess Name & Address -->
                        <div>
                            <h1 class="text-xl sm:text-2xl font-black tracking-tight text-white leading-tight">{{ $mess->name ?? 'মেস হিসাব' }}</h1>
                            @if ($mess?->address)
                                <p class="text-xs text-slate-300 mt-0.5 flex items-center gap-1">
                                    <svg class="h-3.5 w-3.5 inline text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span>{{ $mess->address }}</span>
                                </p>
                            @else
                                <p class="text-xs text-slate-300 mt-0.5">হোস্টেল ও মেস হিসাব ব্যবস্থাপনা</p>
                            @endif
                        </div>
                    </div>

                    <!-- Verified Stamp with System Brand Logo -->
                    <div class="hidden sm:flex flex-col items-center justify-center px-3 py-1.5 rounded-2xl bg-white/5 border border-white/10 text-center shrink-0">
                        @if ($siteBrand->brand_logo_src)
                            <img src="{{ $siteBrand->brand_logo_src }}" alt="{{ $brandName }}" class="h-7 w-7 object-contain mb-0.5">
                        @else
                            <span class="text-lg">🛡️</span>
                        @endif
                        <span class="text-[8.5px] font-bold text-emerald-300 uppercase tracking-wider">Verified</span>
                    </div>
                </div>

                <!-- Receipt Number & Date -->
                <div class="mt-4 flex items-center justify-between text-xs text-slate-300 border-t border-slate-700/60 pt-3">
                    <span>রসিদ নং: <strong class="text-emerald-400 font-mono text-sm">#{{ str_pad($payment->id, 5, '0', STR_PAD_LEFT) }}</strong></span>
                    <span>তারিখ: <strong class="text-white">{{ \Carbon\Carbon::parse($payment->date)->format('d F, Y') }}</strong></span>
                </div>
            </div>

            <!-- BODY CONTENT -->
            <div class="p-6 space-y-5">
                <!-- Member details box -->
                <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">টাকা প্রদানকারীর বিবরণ</p>
                    <div class="mt-2 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                        <div>
                            <h2 class="text-lg font-black text-slate-900">{{ $payment->member?->name ?? 'অজ্ঞাত মেম্বার' }}</h2>
                            @if ($payment->member?->phone)
                                <p class="text-xs text-slate-600 font-medium">মোবাইল: {{ $payment->member->phone }}</p>
                            @endif
                        </div>
                        <div class="text-left sm:text-right">
                            @if ($payment->member?->room_no)
                                <span class="inline-block rounded-xl bg-white border border-slate-200 px-3 py-1 text-xs font-bold text-slate-700 shadow-2xs">
                                    রুম: {{ $payment->member->room_no }}
                                    @if ($payment->member?->seat_no) • সিট: {{ $payment->member->seat_no }} @endif
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Payment Details Table -->
                <table class="w-full text-sm">
                    <tbody class="divide-y divide-slate-100">
                        <tr>
                            <td class="py-2.5 text-slate-500 font-medium">জমার বিবরণ / খাত</td>
                            <td class="py-2.5 font-bold text-slate-800 text-right">মেস মিল ও ইউটিলিটি জমা</td>
                        </tr>
                        <tr>
                            <td class="py-2.5 text-slate-500 font-medium">পেমেন্ট মাধ্যম</td>
                            <td class="py-2.5 font-bold text-slate-800 text-right uppercase">
                                <span class="rounded-lg bg-emerald-50 text-emerald-800 border border-emerald-200 px-2.5 py-0.5 text-xs font-black">{{ $payment->payment_type }}</span>
                            </td>
                        </tr>
                        @if ($payment->note)
                            <tr>
                                <td class="py-2.5 text-slate-500 font-medium">মন্তব্য / নোট</td>
                                <td class="py-2.5 text-slate-700 text-right italic">{{ $payment->note }}</td>
                            </tr>
                        @endif
                        <tr class="border-t-2 border-slate-200">
                            <td class="py-3 text-base font-black text-slate-900">মোট প্রাপ্ত টাকা</td>
                            <td class="py-3 text-right">
                                <span class="text-2xl font-black text-emerald-600">৳{{ number_format($payment->amount, 2) }}</span>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <!-- Status Banner -->
                <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-3 text-center">
                    <p class="text-xs font-bold text-emerald-800 flex items-center justify-center gap-1.5">
                        <svg class="h-4 w-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>টাকাটি মেসে সফলভাবে গৃহীত ও সিস্টেমে অন্তর্ভুক্ত হয়েছে।</span>
                    </p>
                </div>

                <!-- SIGNATURES -->
                <div class="pt-8 grid grid-cols-2 gap-4 text-center text-xs text-slate-500">
                    <div>
                        <div class="mx-auto w-32 border-b border-slate-300 pb-1 mb-1"></div>
                        <p class="font-bold text-slate-700">মেম্বারের স্বাক্ষর</p>
                    </div>
                    <div>
                        <div class="mx-auto w-32 border-b border-slate-300 pb-1 mb-1"></div>
                        <p class="font-bold text-slate-700">ম্যানেজারের স্বাক্ষর</p>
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
                    {{ $mess->name ?? 'মেস' }} • হিসাব সিস্টেম দ্বারা স্বয়ংক্রিয়ভাবে তৈরি
                </div>
            </div>
        </div>
    </div>

</body>

</html>
