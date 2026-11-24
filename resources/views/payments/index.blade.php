<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>পেমেন্ট ও জমা খাতা | Mess Manager</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 font-sans text-slate-800 antialiased">
    <x-toast />

    <div class="mx-auto max-w-7xl px-4 py-8">
        <!-- HEADER -->
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-emerald-600">
                    <span>মেস ক্যাশ লেজার</span>
                    <span>•</span>
                    <span>জমা ব্যবস্থাপনা</span>
                </div>
                <h1 class="mt-1 text-2xl sm:text-3xl font-black text-slate-900 flex items-center gap-2">
                    <span>💳 পেমেন্ট ও জমা খাতা</span>
                </h1>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('dashboard') }}"
                    class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                    ← ড্যাশবোর্ড
                </a>
                <a href="{{ route('payments.create') }}"
                    class="rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white shadow-lg shadow-emerald-600/30 transition hover:bg-emerald-700">
                    + নতুন টাকা জমা
                </a>
            </div>
        </div>

        <!-- STATS ROW -->
        <div class="mb-6 grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
            <div class="rounded-2xl border border-emerald-100 bg-white p-4 shadow-sm">
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wide">মোট কালেকশন</p>
                <p class="mt-1.5 text-xl sm:text-2xl font-black text-emerald-600">৳{{ number_format($totalAmount, 2) }}</p>
                <p class="text-[11px] text-slate-400 mt-0.5">ফিল্টার অনুযায়ী মোট</p>
            </div>
            <div class="rounded-2xl border border-blue-100 bg-white p-4 shadow-sm">
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wide">ক্যাশ জমা</p>
                <p class="mt-1.5 text-xl sm:text-2xl font-black text-blue-600">৳{{ number_format($cashTotal, 2) }}</p>
                <p class="text-[11px] text-slate-400 mt-0.5">নগদ গ্রহণ</p>
            </div>
            <div class="rounded-2xl border border-pink-100 bg-white p-4 shadow-sm">
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wide">বিকাশ / অনলাইন</p>
                <p class="mt-1.5 text-xl sm:text-2xl font-black text-pink-600">৳{{ number_format($bkashTotal, 2) }}</p>
                <p class="text-[11px] text-slate-400 mt-0.5">bKash পেমেন্ট</p>
            </div>
            <div class="rounded-2xl border border-indigo-100 bg-white p-4 shadow-sm">
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wide">ব্যাংক ও অন্যান্য</p>
                <p class="mt-1.5 text-xl sm:text-2xl font-black text-indigo-600">৳{{ number_format($bankTotal + $otherTotal, 2) }}</p>
                <p class="text-[11px] text-slate-400 mt-0.5">ব্যাংক ও আদার্স</p>
            </div>
        </div>

        <!-- FILTERS -->
        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <form method="GET" action="{{ route('payments.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">মাস নির্বাচন</label>
                    <input type="month" name="month" value="{{ $selectedMonth === 'all' ? '' : $selectedMonth }}"
                        class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">মেম্বার</label>
                    <select name="member_id" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                        <option value="">সকল মেম্বার</option>
                        @foreach ($members as $mem)
                            <option value="{{ $mem->id }}" {{ $selectedMember == $mem->id ? 'selected' : '' }}>
                                {{ $mem->name }} @if($mem->room_no) (রুম: {{ $mem->room_no }}) @endif
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">পেমেন্ট মাধ্যম</label>
                    <select name="payment_type" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                        <option value="">সকল মাধ্যম</option>
                        <option value="cash" {{ $paymentType === 'cash' ? 'selected' : '' }}>Cash</option>
                        <option value="bkash" {{ $paymentType === 'bkash' ? 'selected' : '' }}>bKash</option>
                        <option value="bank" {{ $paymentType === 'bank' ? 'selected' : '' }}>Bank</option>
                        <option value="other" {{ $paymentType === 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="flex-1 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-slate-800">
                        ফিল্টার করুন
                    </button>
                    <a href="{{ route('payments.index') }}" class="rounded-xl border border-slate-300 bg-slate-100 px-3 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-200">
                        রিসেট
                    </a>
                </div>
            </form>
        </div>

        <!-- PAYMENTS TABLE -->
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                <h2 class="font-bold text-slate-800">জমার তালিকা ({{ $payments->total() }} টি এন্ট্রি)</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3.5">তারিখ</th>
                            <th class="px-4 py-3.5">মেম্বারের নাম</th>
                            <th class="px-4 py-3.5">পরিমাণ</th>
                            <th class="px-4 py-3.5">মাধ্যম</th>
                            <th class="px-4 py-3.5">নোট</th>
                            <th class="px-4 py-3.5 text-right">একশন</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @forelse ($payments as $payment)
                            <tr class="hover:bg-slate-50/75 transition">
                                <td class="px-4 py-3 whitespace-nowrap text-slate-700">
                                    {{ \Carbon\Carbon::parse($payment->date)->format('d M, Y') }}
                                </td>
                                <td class="px-4 py-3 font-semibold text-slate-900">
                                    {{ $payment->member?->name ?? 'অজ্ঞাত মেম্বার' }}
                                    @if ($payment->member?->room_no)
                                        <span class="ml-1 text-[11px] font-normal text-slate-400">
                                            (রুম: {{ $payment->member->room_no }})
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-lg bg-emerald-50 px-2.5 py-1 text-xs font-extrabold text-emerald-700 border border-emerald-200">
                                        ৳{{ number_format($payment->amount, 2) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="rounded-md px-2 py-0.5 text-xs font-semibold
                                        @if($payment->payment_type === 'bkash') bg-pink-100 text-pink-700
                                        @elseif($payment->payment_type === 'cash') bg-blue-100 text-blue-700
                                        @elseif($payment->payment_type === 'bank') bg-purple-100 text-purple-700
                                        @else bg-slate-100 text-slate-700 @endif">
                                        {{ strtoupper($payment->payment_type) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-slate-500 max-w-xs truncate">
                                    {{ $payment->note ?: '-' }}
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                                    <a href="{{ route('payments.receipt', $payment) }}" target="_blank"
                                        title="মানি রিসিট প্রিন্ট করুন"
                                        class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100 shadow-sm">
                                        🖨️ রসিদ
                                    </a>
                                    <a href="{{ route('payments.edit', $payment) }}"
                                        title="এডিট"
                                        class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-blue-600 hover:bg-blue-50">
                                        ✏️
                                    </a>
                                    <form method="POST" action="{{ route('payments.destroy', $payment) }}" class="inline" onsubmit="return confirm('আপনি কি নিশ্চিত এই জমার এন্ট্রি মুছে ফেলতে চান?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="ডিলিট" class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50">
                                            🗑️
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-12 text-center text-slate-400">
                                    কোনো জমা বা পেমেন্ট পাওয়া যায়নি।
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($payments->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $payments->links() }}
                </div>
            @endif
        </div>
    </div>
</body>

</html>
