<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>মেস খরচ রিপোর্ট (Expense Report) - Mess Manager</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: white !important;
                padding: 0 !important;
                font-size: 11px !important;
            }
            .report-container {
                max-width: 100% !important;
                padding: 0 !important;
            }
            .report-card {
                border: 1px solid #cbd5e1 !important;
                box-shadow: none !important;
            }
        }
    </style>
</head>

<body class="bg-slate-100 font-sans text-slate-800 antialiased">
    <x-toast />

    <div class="report-container mx-auto max-w-7xl px-3 py-6 sm:px-6 lg:px-8">
        
        <!-- TOP HEADER -->
        <div class="no-print mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-orange-600">
                    <span>মেস অডিট ও খাতা</span>
                    <span>•</span>
                    <span class="capitalize">{{ $type }} Expense Report</span>
                </div>
                <h1 class="mt-1 text-2xl sm:text-3xl font-black text-slate-900 tracking-tight flex items-center gap-2">
                    <span>💸 বিস্তারিত খরচ রিপোর্ট</span>
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 font-medium mt-1">
                    সময়কাল: <strong class="text-slate-800">{{ \Carbon\Carbon::parse($from)->format('d M, Y') }}</strong> থেকে <strong class="text-slate-800">{{ \Carbon\Carbon::parse($to)->format('d M, Y') }}</strong>
                </p>
            </div>

            <div class="flex items-center gap-2 flex-wrap">
                <button onclick="window.print()"
                    class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs sm:text-sm font-bold text-slate-700 shadow-sm hover:bg-slate-50 transition flex items-center gap-1.5">
                    🖨️ প্রিন্ট করুন
                </button>
                <a href="{{ route('expenses.create') }}"
                    class="rounded-xl bg-orange-600 px-4 py-2.5 text-xs sm:text-sm font-bold text-white shadow-md shadow-orange-600/30 hover:bg-orange-700 transition">
                    + নতুন খরচ যোগ
                </a>
                <a href="{{ route('reports.index', request()->all()) }}"
                    class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs sm:text-sm font-bold text-slate-700 shadow-sm hover:bg-slate-50 transition">
                    📊 মিল রিপোর্ট
                </a>
                <a href="{{ route('dashboard') }}"
                    class="rounded-xl bg-slate-900 px-4 py-2.5 text-xs sm:text-sm font-bold text-white shadow-md hover:bg-slate-800 transition">
                    ← ড্যাশবোর্ড
                </a>
            </div>
        </div>

        <!-- FILTER FORM -->
        <div class="no-print mb-6 rounded-2xl border border-slate-200/80 bg-white p-4 sm:p-5 shadow-sm">
            <form method="GET" class="grid gap-3 grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 lg:items-end">
                <div>
                    <label class="mb-1 block text-xs font-bold text-slate-600">রিপোর্ট ধরন</label>
                    <select name="type" id="expense-report-type"
                        class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs sm:text-sm focus:border-orange-500 focus:outline-none">
                        <option value="daily" {{ $type === 'daily' ? 'selected' : '' }}>📅 নির্দিষ্ট দিন (Daily)</option>
                        <option value="weekly" {{ $type === 'weekly' ? 'selected' : '' }}>📆 সাপ্তাহিক (Weekly)</option>
                        <option value="monthly" {{ $type === 'monthly' ? 'selected' : '' }}>🗓️ মাসিক (Monthly)</option>
                    </select>
                </div>

                <div data-filter="daily" class="{{ $type === 'daily' ? '' : 'hidden' }}">
                    <label class="mb-1 block text-xs font-bold text-slate-600">তারিখ</label>
                    <input type="date" name="date" value="{{ request('date', $from) }}"
                        class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs sm:text-sm focus:border-orange-500 focus:outline-none">
                </div>

                <div data-filter="weekly" class="{{ $type === 'weekly' ? '' : 'hidden' }}">
                    <label class="mb-1 block text-xs font-bold text-slate-600">সপ্তাহ শুরুর তারিখ</label>
                    <input type="date" name="week_start" value="{{ request('week_start', $from) }}"
                        class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs sm:text-sm focus:border-orange-500 focus:outline-none">
                </div>

                <div data-filter="monthly" class="{{ $type === 'monthly' ? '' : 'hidden' }}">
                    <label class="mb-1 block text-xs font-bold text-slate-600">মাস</label>
                    <input type="month" name="month" value="{{ request('month', substr($from, 0, 7)) }}"
                        class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs sm:text-sm focus:border-orange-500 focus:outline-none">
                </div>

                <div>
                    <label class="mb-1 block text-xs font-bold text-slate-600">খরচের ধরন</label>
                    <select name="expense_type" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs sm:text-sm focus:border-orange-500 focus:outline-none">
                        <option value="all" {{ $expenseType === 'all' ? 'selected' : '' }}>সকল খরচ (All)</option>
                        <option value="meal" {{ $expenseType === 'meal' ? 'selected' : '' }}>🛒 খাবার/মিল খরচ</option>
                        <option value="fixed" {{ $expenseType === 'fixed' ? 'selected' : '' }}>🏠 স্থায়ী/শেয়ার্ড খরচ</option>
                    </select>
                </div>

                <div>
                    <label class="mb-1 block text-xs font-bold text-slate-600">মেম্বার ফিল্টার</label>
                    <select name="member_id" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs sm:text-sm focus:border-orange-500 focus:outline-none">
                        <option value="">সকল মেম্বার</option>
                        @foreach ($memberOptions as $memberOption)
                            <option value="{{ $memberOption->id }}"
                                {{ (string) $memberId === (string) $memberOption->id ? 'selected' : '' }}>
                                {{ $memberOption->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit"
                        class="flex-1 rounded-xl bg-orange-600 px-4 py-2.5 text-xs sm:text-sm font-bold text-white shadow-md shadow-orange-600/30 hover:bg-orange-700 transition">
                        ফিল্টার করুন
                    </button>
                    <a href="{{ route('reports.expenses') }}"
                        class="rounded-xl border border-slate-300 bg-slate-100 px-3 py-2.5 text-xs sm:text-sm font-semibold text-slate-600 hover:bg-slate-200 transition">
                        রিসেট
                    </a>
                </div>
            </form>
        </div>

        <!-- STATS TILES -->
        <div class="mb-6 grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">মোট খরচ (Total Expense)</p>
                    <span class="rounded-lg bg-orange-50 p-1.5 text-orange-600 text-sm">💰</span>
                </div>
                <p class="mt-2 text-2xl font-black text-slate-900">৳{{ number_format($totalAmount, 2) }}</p>
                <p class="mt-0.5 text-xs text-slate-400">ফিল্টার অনুযায়ী সর্বমোট</p>
            </div>

            <div class="rounded-2xl border border-orange-100 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">মিল খরচ (Meal Cost)</p>
                    <span class="rounded-lg bg-orange-50 p-1.5 text-orange-600 text-sm">🛒</span>
                </div>
                <p class="mt-2 text-2xl font-black text-orange-600">৳{{ number_format($mealAmount, 2) }}</p>
                <p class="mt-0.5 text-xs text-slate-400">খাবার ও বাজার খরচ</p>
            </div>

            <div class="rounded-2xl border border-purple-100 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">স্থায়ী/শেয়ার্ড খরচ (Fixed Cost)</p>
                    <span class="rounded-lg bg-purple-50 p-1.5 text-purple-600 text-sm">🏠</span>
                </div>
                <p class="mt-2 text-2xl font-black text-purple-600">৳{{ number_format($sharedAmount, 2) }}</p>
                <p class="mt-0.5 text-xs text-slate-400">ভাড়া, বিল ও ইউটিলিটি</p>
            </div>
        </div>

        <!-- EXPENSE ENTRIES TABLE -->
        <div class="report-card overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm mb-6">
            <div class="border-b border-slate-200 bg-slate-900 px-4 py-3.5 text-white flex items-center justify-between">
                <div>
                    <h2 class="text-base sm:text-lg font-black text-white flex items-center gap-2">
                        <span>📋 খরচের এন্ট্রি তালিকা ({{ $expenses->count() }} টি)</span>
                    </h2>
                    <p class="text-xs text-slate-300 mt-0.5">প্রতিটি খরচের তথ্য এখান থেকে দেখা ও সংশোধন করা যাবে</p>
                </div>
            </div>

            <div class="overflow-x-auto" style="-webkit-overflow-scrolling: touch;">
                <table class="min-w-full border-collapse text-left text-xs sm:text-sm">
                    <thead class="bg-slate-50 text-slate-600 border-b border-slate-200 font-bold uppercase tracking-wider text-[11px]">
                        <tr>
                            <th class="px-4 py-3 whitespace-nowrap">তারিখ</th>
                            <th class="px-4 py-3">খাত / ক্যাটাগরি</th>
                            <th class="px-4 py-3 whitespace-nowrap">ধরন</th>
                            <th class="px-4 py-3">দোকান / ভেন্ডর</th>
                            <th class="px-4 py-3">সংশ্লিষ্ট মেম্বার</th>
                            <th class="px-4 py-3">নোট</th>
                            <th class="px-4 py-3 text-right whitespace-nowrap">পরিমাণ</th>
                            <th class="no-print px-4 py-3 text-right whitespace-nowrap">একশন</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @forelse ($expenses as $expense)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-4 py-3 whitespace-nowrap text-slate-700">
                                    {{ \Carbon\Carbon::parse($expense->date)->format('d M, Y') }}
                                </td>
                                <td class="px-4 py-3 font-bold text-slate-900">
                                    {{ $expense->category }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-lg px-2.5 py-0.5 text-[10px] font-extrabold uppercase {{ $expense->type === 'fixed' ? 'bg-purple-100 text-purple-700 border border-purple-200' : 'bg-orange-100 text-orange-700 border border-orange-200' }}">
                                        {{ $expense->type === 'fixed' ? 'স্থায়ী খরচ' : 'মিল খরচ' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-slate-600">
                                    {{ $expense->vendor ?: '-' }}
                                </td>
                                <td class="px-4 py-3 text-slate-600 text-xs max-w-xs truncate">
                                    {{ collect($expense->member_ids ?? [])->map(fn($id) => $memberOptions->firstWhere('id', (int) $id)?->name ?? 'Member #' . $id)->implode(', ') ?: 'সকল মেম্বার' }}
                                </td>
                                <td class="px-4 py-3 text-slate-500 text-xs max-w-xs truncate">
                                    {{ $expense->note ?: '-' }}
                                </td>
                                <td class="px-4 py-3 text-right font-black text-slate-900 whitespace-nowrap text-sm">
                                    ৳{{ number_format((float) $expense->amount, 2) }}
                                </td>
                                <td class="no-print px-4 py-3 text-right whitespace-nowrap space-x-1">
                                    <a href="{{ route('expenses.edit', ['expense' => $expense, 'return_to' => $returnUrl]) }}"
                                        class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs font-semibold text-indigo-600 hover:bg-indigo-50 shadow-sm transition">
                                        ✏️ Edit
                                    </a>
                                    <form action="{{ route('expenses.destroy', $expense) }}" method="POST" class="inline"
                                        onsubmit="return confirm('এই খরচের রেকর্ডটি মুছে ফেলতে চান?');">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="return_to" value="{{ $returnUrl }}">
                                        <button type="submit"
                                            class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs font-semibold text-rose-600 hover:bg-rose-50 shadow-sm transition">
                                            🗑️ Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-12 text-center text-slate-400">
                                    এই সময়ে কোনো খরচের তথ্য পাওয়া যায়নি।
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="bg-slate-900 text-white font-bold">
                            <td colspan="6" class="px-4 py-3 text-right uppercase tracking-wider text-xs">
                                মোট খরচ (Total Expense):
                            </td>
                            <td class="px-4 py-3 text-right text-emerald-400 font-black text-base whitespace-nowrap">
                                ৳{{ number_format($totalAmount, 2) }}
                            </td>
                            <td class="no-print"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

    </div>

    <script>
        const reportType = document.getElementById('expense-report-type');
        const filters = document.querySelectorAll('[data-filter]');
        if (reportType) {
            reportType.addEventListener('change', () => {
                filters.forEach(filter => {
                    filter.classList.toggle('hidden', filter.dataset.filter !== reportType.value);
                });
            });
        }
    </script>
</body>

</html>
