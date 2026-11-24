<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>জমা এন্ট্রি সংশোধন | Mess Manager</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 text-slate-800 antialiased">
    <x-toast />
    <div class="mx-auto max-w-2xl px-4 py-10">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-emerald-600">পেমেন্ট ম্যানেজমেন্ট</p>
                <h1 class="mt-1 text-2xl font-black text-slate-900">জমা এন্ট্রি এডিট করুন</h1>
            </div>
            <a href="{{ route('payments.index') }}"
                class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                ← পেমেন্ট তালিকা
            </a>
        </div>

        <form method="POST" action="{{ route('payments.update', $payment) }}" class="space-y-5 rounded-2xl bg-white p-6 shadow-sm border border-slate-200">
            @csrf
            @method('PUT')

            <div>
                <label class="mb-1 block text-sm font-semibold text-slate-700">মেম্বার</label>
                <select name="member_id" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                    @foreach ($members as $member)
                        <option value="{{ $member->id }}" {{ $payment->member_id == $member->id ? 'selected' : '' }}>
                            {{ $member->name }} @if($member->room_no) (রুম: {{ $member->room_no }}) @endif
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-1 block text-sm font-semibold text-slate-700">তারিখ</label>
                <input type="date" name="date" required value="{{ $payment->date }}"
                    class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
            </div>

            <div>
                <label class="mb-1 block text-sm font-semibold text-slate-700">টাকার পরিমাণ (৳)</label>
                <input type="number" step="0.01" name="amount" required value="{{ $payment->amount }}"
                    class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
            </div>

            <div>
                <label class="mb-1 block text-sm font-semibold text-slate-700">পেমেন্ট মাধ্যম</label>
                <select name="payment_type" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                    <option value="cash" {{ $payment->payment_type == 'cash' ? 'selected' : '' }}>Cash</option>
                    <option value="bkash" {{ $payment->payment_type == 'bkash' ? 'selected' : '' }}>bKash</option>
                    <option value="bank" {{ $payment->payment_type == 'bank' ? 'selected' : '' }}>Bank</option>
                    <option value="other" {{ $payment->payment_type == 'other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>

            <div>
                <label class="mb-1 block text-sm font-semibold text-slate-700">নোট / বিবরণ</label>
                <textarea name="note" rows="3" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">{{ $payment->note }}</textarea>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="rounded-xl bg-emerald-600 px-5 py-2.5 font-bold text-white shadow hover:bg-emerald-700 transition">
                    আপডেট করুন
                </button>
                <a href="{{ route('payments.index') }}" class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-100">
                    বাতিল
                </a>
            </div>
        </form>
    </div>
</body>

</html>
