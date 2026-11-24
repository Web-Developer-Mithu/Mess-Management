<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>মেস নোটিশ বোর্ড | Mess Manager</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 font-sans text-slate-800 antialiased" x-data="{ addNoticeModal: false }">
    <x-toast />

    <div class="mx-auto max-w-6xl px-4 py-8">
        <!-- HEADER -->
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-emerald-600">
                    <span>মেস নোটিফিকেশন</span>
                    <span>•</span>
                    <span>নিয়মাবলী ও ঘোষণা</span>
                </div>
                <h1 class="mt-1 text-2xl sm:text-3xl font-black text-slate-900 flex items-center gap-2">
                    <span>📢 মেস নোটিশ বোর্ড</span>
                </h1>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('dashboard') }}"
                    class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                    ← ড্যাশবোর্ড
                </a>
                <button @click="addNoticeModal = true"
                    class="rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white shadow-lg shadow-emerald-600/30 transition hover:bg-emerald-700">
                    + নতুন নোটিশ প্রকাশ
                </button>
            </div>
        </div>

        <!-- NOTICES LIST -->
        <div class="space-y-4">
            @forelse ($notices as $notice)
                <div class="overflow-hidden rounded-2xl border {{ $notice->priority === 'urgent' ? 'border-red-300 bg-red-50/20' : 'border-slate-200 bg-white' }} p-5 shadow-sm transition hover:shadow">
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                        <div class="space-y-2">
                            <div class="flex items-center gap-2 flex-wrap">
                                @if ($notice->priority === 'urgent')
                                    <span class="inline-flex items-center rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-black text-red-700 border border-red-200">
                                        🚨 জরুরি ঘোষণা
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-bold text-blue-700">
                                        📌 সাধারণ নোটিশ
                                    </span>
                                @endif

                                @if ($notice->is_active)
                                    <span class="inline-flex items-center rounded-full bg-emerald-100 px-2 py-0.5 text-[11px] font-bold text-emerald-700">
                                        সক্রিয় (ড্যাশবোর্ডে দৃশ্যমান)
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-slate-200 px-2 py-0.5 text-[11px] font-semibold text-slate-600">
                                        লুকানো (Hidden)
                                    </span>
                                @endif

                                <span class="text-xs text-slate-400">
                                    {{ \Carbon\Carbon::parse($notice->date ?? $notice->created_at)->format('d M, Y') }}
                                </span>
                            </div>

                            <h2 class="text-lg font-black text-slate-900">{{ $notice->title }}</h2>
                            <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $notice->content }}</p>
                        </div>

                        <!-- ACTIONS -->
                        <div class="flex items-center gap-2 self-end sm:self-start">
                            <form method="POST" action="{{ route('notices.toggle', $notice) }}">
                                @csrf
                                <button type="submit" class="rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100 shadow-sm">
                                    {{ $notice->is_active ? 'লুকান' : 'প্রকাশ করুন' }}
                                </button>
                            </form>
                            <form method="POST" action="{{ route('notices.destroy', $notice) }}" onsubmit="return confirm('এই নোটিশটি মুছে ফেলতে চান?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-xl border border-red-200 bg-white px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50">
                                    মুছে ফেলুন
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center text-slate-400">
                    <p class="text-base font-semibold">কোনো নোটিশ নেই</p>
                    <p class="text-xs text-slate-400 mt-1">মেসের সদস্যদের জন্য প্রয়োজনীয় নিয়ম বা জরুরি ঘোষণা এখানে পোস্ট করুন।</p>
                </div>
            @endforelse

            @if ($notices->hasPages())
                <div class="pt-4">
                    {{ $notices->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- MODAL: ADD NOTICE -->
    <div x-show="addNoticeModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4 backdrop-blur-sm">
        <div @click.away="addNoticeModal = false" class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                <h3 class="text-lg font-black text-slate-900">নতুন নোটিশ বা ঘোষণা তৈরি</h3>
                <button @click="addNoticeModal = false" class="text-slate-400 hover:text-slate-600 text-xl">&times;</button>
            </div>
            <form method="POST" action="{{ route('notices.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">নোটিশের শিরোনাম <span class="text-red-500">*</span></label>
                    <input type="text" name="title" required placeholder="যেমন: আগামীকালের মিল অফ করার সময়সীমা"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">নোটিশের বিষয়বস্তু / বিবরণ <span class="text-red-500">*</span></label>
                    <textarea name="content" rows="4" required placeholder="বিস্তারিত লিখুন..."
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">গুরুত্ব / প্রায়োরিটি</label>
                        <select name="priority" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none">
                            <option value="normal">📌 সাধারণ নোটিশ</option>
                            <option value="urgent">🚨 অতি জরুরি ঘোষণা</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">তারিখ</label>
                        <input type="date" name="date" value="{{ now()->toDateString() }}"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none">
                    </div>
                </div>
                <div class="pt-3 flex items-center justify-end gap-2">
                    <button type="button" @click="addNoticeModal = false" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-100">
                        বাতিল
                    </button>
                    <button type="submit" class="rounded-xl bg-emerald-600 px-5 py-2 text-sm font-bold text-white hover:bg-emerald-700 shadow">
                        নোটিশ প্রকাশ করুন
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
