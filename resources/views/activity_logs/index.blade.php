<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>অ্যাক্টিভিটি ও অডিট লগ | Activity Log</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .custom-scrollbar::-webkit-scrollbar {
            height: 6px;
            width: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>

<body class="bg-slate-100/70 text-slate-800 min-h-screen antialiased p-3 sm:p-6 font-sans">
    <x-toast />
    
    <div class="mx-auto max-w-[1600px] space-y-4">

        <!-- TOP BAR (HEADER & ACTIONS) -->
        <div class="rounded-3xl bg-white border border-slate-200 p-4 sm:p-5 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div class="flex items-center gap-3.5">
                <div class="h-11 w-11 rounded-2xl bg-gradient-to-tr from-indigo-600 to-violet-600 flex items-center justify-center text-xl text-white shadow-md shadow-indigo-600/20 shrink-0">
                    ⚡
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h1 class="text-lg sm:text-xl font-black tracking-tight text-slate-900">অ্যাক্টিভিটি ও অডিট লগ</h1>
                        <span class="rounded-full bg-indigo-50 px-2.5 py-0.5 text-[10.5px] font-black text-indigo-700 border border-indigo-200">সুপার এডমিন অডিট</span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">মেস, ইউজার ও মেম্বারদের যাবতীয় কার্যক্রম ও পরিবর্তন ট্র্যাকিং সিস্টেম</p>
                </div>
            </div>

            <div class="flex items-center gap-2 flex-wrap">
                <!-- Hidden Items Navigation Pill -->
                <a href="{{ route('superadmin.hidden.items') }}"
                    class="relative inline-flex items-center gap-1.5 rounded-xl border border-purple-200 bg-purple-50/80 px-3.5 py-2 text-xs font-bold text-purple-700 hover:bg-purple-100 hover:border-purple-300 transition shadow-2xs">
                    <span>🙈 হাইড আইটেমস</span>
                    @if ($hiddenCount > 0)
                        <span class="rounded-full bg-purple-600 px-2 py-0.5 text-[10px] text-white font-black">{{ $hiddenCount }}</span>
                    @endif
                </a>

                <!-- Trash Navigation Pill -->
                <a href="{{ route('superadmin.activity.logs.trash') }}"
                    class="relative inline-flex items-center gap-1.5 rounded-xl border border-rose-200 bg-rose-50/80 px-3.5 py-2 text-xs font-bold text-rose-700 hover:bg-rose-100 hover:border-rose-300 transition shadow-2xs">
                    <span>🗑️ ট্র্যাশ বিন (Trash)</span>
                    @if ($trashCount > 0)
                        <span class="rounded-full bg-rose-600 px-2 py-0.5 text-[10px] text-white font-black animate-pulse">{{ $trashCount }}</span>
                    @endif
                </a>

                <!-- Back to Dashboard -->
                <a href="{{ route('superadmin.dashboard') }}"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-slate-900 px-4 py-2 text-xs font-bold text-white hover:bg-slate-800 transition shadow-sm">
                    ← ড্যাশবোর্ডে ফিরুন
                </a>
            </div>
        </div>

        <!-- VIBRANT KPI METRIC TILES (LIGHT THEME) -->
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
            <!-- Total Logs -->
            <div class="rounded-2xl border border-indigo-200/80 bg-white p-3.5 flex items-center gap-3 shadow-xs hover:border-indigo-400 transition">
                <div class="h-10 w-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-lg shrink-0 border border-indigo-100">
                    📋
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">মোট লগ রেকর্ড</p>
                    <p class="text-lg font-black text-indigo-950">{{ number_format($totalCount) }}</p>
                </div>
            </div>

            <!-- Created -->
            <div class="rounded-2xl border border-emerald-200/80 bg-white p-3.5 flex items-center gap-3 shadow-xs hover:border-emerald-400 transition">
                <div class="h-10 w-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg shrink-0 border border-emerald-100">
                    ✨
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-black uppercase tracking-wider text-emerald-600">নতুন তৈরি (Created)</p>
                    <p class="text-lg font-black text-emerald-700">{{ number_format($createdCount) }}</p>
                </div>
            </div>

            <!-- Updated -->
            <div class="rounded-2xl border border-sky-200/80 bg-white p-3.5 flex items-center gap-3 shadow-xs hover:border-sky-400 transition">
                <div class="h-10 w-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-lg shrink-0 border border-sky-100">
                    ✏️
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-black uppercase tracking-wider text-sky-600">সম্পাদনা (Updated)</p>
                    <p class="text-lg font-black text-sky-700">{{ number_format($updatedCount) }}</p>
                </div>
            </div>

            <!-- Deleted -->
            <div class="rounded-2xl border border-rose-200/80 bg-white p-3.5 flex items-center gap-3 shadow-xs hover:border-rose-400 transition">
                <div class="h-10 w-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-lg shrink-0 border border-rose-100">
                    🗑️
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-black uppercase tracking-wider text-rose-600">মুছে ফেলা (Deleted)</p>
                    <p class="text-lg font-black text-rose-700">{{ number_format($deletedCount) }}</p>
                </div>
            </div>

            <!-- Trashed -->
            <a href="{{ route('superadmin.activity.logs.trash') }}" class="rounded-2xl border border-amber-200/80 bg-white p-3.5 flex items-center gap-3 shadow-xs hover:border-amber-400 transition group col-span-2 sm:col-span-1">
                <div class="h-10 w-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg shrink-0 border border-amber-100 group-hover:scale-105 transition">
                    ♻️
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-black uppercase tracking-wider text-amber-600">রিসাইকেল বিন</p>
                    <p class="text-lg font-black text-amber-700">{{ number_format($trashCount) }} টি</p>
                </div>
            </a>
        </div>

        <!-- COMPACT AUDIT FILTER BAR (LIGHT THEME) -->
        <form method="GET" class="rounded-2xl bg-white border border-slate-200 p-4 shadow-sm space-y-2.5">
            <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-2">
                <div class="flex items-center gap-2">
                    <span class="text-xs font-black uppercase tracking-wider text-indigo-700 flex items-center gap-1">
                        <span>🔍</span> ফিল্টার ও অনুসন্ধান
                    </span>
                    <span class="text-[11px] text-slate-400">| মেস, ইউজার বা ডেট দিয়ে দ্রুত খুঁজুন</span>
                </div>
                @if (request()->hasAny(['mess_id', 'user_id', 'action', 'model', 'from', 'to', 'search']))
                    <a href="{{ route('superadmin.activity.logs') }}"
                        class="rounded-lg bg-rose-50 border border-rose-200 px-2.5 py-0.5 text-[11px] font-bold text-rose-600 hover:bg-rose-100 transition">
                        ✕ ফিল্টার রিসেট
                    </a>
                @endif
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-7 gap-2.5">
                <!-- Mess select -->
                <div>
                    <select name="mess_id" class="w-full rounded-xl bg-slate-50 border border-slate-300 px-2.5 py-1.5 text-xs font-semibold text-slate-700 focus:border-indigo-500 focus:bg-white focus:outline-none">
                        <option value="">🏢 সকল মেস</option>
                        @foreach ($messes as $mess)
                            <option value="{{ $mess->id }}" @selected(request('mess_id') == $mess->id)>{{ $mess->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- User select -->
                <div>
                    <select name="user_id" class="w-full rounded-xl bg-slate-50 border border-slate-300 px-2.5 py-1.5 text-xs font-semibold text-slate-700 focus:border-indigo-500 focus:bg-white focus:outline-none">
                        <option value="">👤 সকল ইউজার</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @selected(request('user_id') == $user->id)>{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Action select -->
                <div>
                    <select name="action" class="w-full rounded-xl bg-slate-50 border border-slate-300 px-2.5 py-1.5 text-xs font-semibold text-slate-700 focus:border-indigo-500 focus:bg-white focus:outline-none">
                        <option value="">⚡ সকল অ্যাকশন</option>
                        @foreach ($actions as $action)
                            <option value="{{ $action }}" @selected(request('action') === $action)>{{ ucfirst($action) }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Model input -->
                <div>
                    <input type="text" name="model" value="{{ request('model') }}" placeholder="মডেল (Member, Expense..)"
                        class="w-full rounded-xl bg-slate-50 border border-slate-300 px-2.5 py-1.5 text-xs font-semibold text-slate-700 placeholder-slate-400 focus:border-indigo-500 focus:bg-white focus:outline-none">
                </div>

                <!-- Date from -->
                <div>
                    <input type="date" name="from" value="{{ request('from') }}" title="শুরুর তারিখ"
                        class="w-full rounded-xl bg-slate-50 border border-slate-300 px-2.5 py-1.5 text-xs font-semibold text-slate-700 focus:border-indigo-500 focus:bg-white focus:outline-none">
                </div>

                <!-- Date to -->
                <div>
                    <input type="date" name="to" value="{{ request('to') }}" title="শেষ তারিখ"
                        class="w-full rounded-xl bg-slate-50 border border-slate-300 px-2.5 py-1.5 text-xs font-semibold text-slate-700 focus:border-indigo-500 focus:bg-white focus:outline-none">
                </div>

                <!-- Search & Button -->
                <div class="col-span-2 sm:col-span-3 md:col-span-4 lg:col-span-1 flex gap-1.5">
                    <input type="search" name="search" value="{{ request('search') }}" placeholder="আইপি / বিবরণ..."
                        class="w-full rounded-xl bg-slate-50 border border-slate-300 px-2.5 py-1.5 text-xs font-semibold text-slate-700 placeholder-slate-400 focus:border-indigo-500 focus:bg-white focus:outline-none">
                    <button type="submit"
                        class="rounded-xl bg-indigo-600 px-3.5 py-1.5 text-xs font-bold text-white hover:bg-indigo-700 transition shrink-0 cursor-pointer shadow-sm">
                        খুঁজুন
                    </button>
                </div>
            </div>
        </form>

        <!-- BULK ACTIONS & STATUS HEADER -->
        <form id="bulk-delete-form" method="POST" action="{{ route('superadmin.activity.logs.bulk.destroy') }}">
            @csrf
            
            <div class="mb-2 flex flex-wrap items-center justify-between gap-2 px-1 text-xs text-slate-600">
                <div class="flex items-center gap-2">
                    <label class="flex items-center gap-1.5 cursor-pointer font-bold text-slate-700 select-none bg-white border border-slate-300 px-2.5 py-1 rounded-lg hover:bg-slate-50 shadow-2xs">
                        <input type="checkbox" id="select-all" class="h-3.5 w-3.5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        <span>সব সিলেক্ট</span>
                    </label>
                    <button type="submit" id="btn-bulk-delete" disabled
                        onclick="return confirm('আপনি কি নিশ্চিত যে নির্বাচিত লগগুলো ট্র্যাশে পাঠাতে চান?')"
                        class="rounded-lg bg-rose-600 px-3 py-1 font-bold text-white disabled:opacity-30 disabled:cursor-not-allowed hover:bg-rose-700 transition shadow-2xs">
                        🗑️ ট্র্যাশে পাঠান
                    </button>
                </div>

                <div class="text-[11.5px] font-semibold text-slate-500">
                    বর্তমান পৃষ্ঠায়: <strong class="text-slate-800">{{ $logs->count() }}</strong> টি • মোট রেকর্ড: <strong class="text-indigo-600">{{ $logs->total() }}</strong> টি
                </div>
            </div>

            <!-- COMPACT & VIBRANT LOGS TABLE (LIGHT THEME) -->
            <div class="overflow-hidden rounded-2xl bg-white border border-slate-200 shadow-sm">
                <div class="overflow-x-auto custom-scrollbar">
                    <table class="min-w-[1300px] w-full text-left text-xs">
                        <!-- Table Head -->
                        <thead class="bg-slate-50 text-slate-600 border-b border-slate-200 uppercase font-black tracking-wider text-[10.5px]">
                            <tr>
                                <th class="w-8 px-3.5 py-3 text-center">#</th>
                                <th class="px-3.5 py-3">অ্যাকশন</th>
                                <th class="px-3.5 py-3">সময় ও তারিখ</th>
                                <th class="px-3.5 py-3">ইউজার ও মেস</th>
                                <th class="px-3.5 py-3">মডেল</th>
                                <th class="px-3.5 py-3">বিবরণ (Details)</th>
                                <th class="px-3.5 py-3">পরিবর্তন (Old / New)</th>
                                <th class="px-3.5 py-3">আইপি ও অবস্থান</th>
                                <th class="px-3.5 py-3">ডিভাইস ও ব্রাউজার</th>
                                <th class="w-16 px-3.5 py-3 text-right">অপশন</th>
                            </tr>
                        </thead>

                        <!-- Table Body -->
                        <tbody class="divide-y divide-slate-100 font-normal">
                            @forelse ($logs as $log)
                                @php
                                    $modelName = class_basename($log->model_type);
                                    $actionColor = match($log->action) {
                                        'created' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'updated' => 'bg-sky-50 text-sky-700 border-sky-200',
                                        'deleted' => 'bg-rose-50 text-rose-700 border-rose-200',
                                        'restored' => 'bg-purple-50 text-purple-700 border-purple-200',
                                        'deactivated' => 'bg-amber-50 text-amber-700 border-amber-200',
                                        'activated' => 'bg-teal-50 text-teal-700 border-teal-200',
                                        default => 'bg-slate-100 text-slate-700 border-slate-200',
                                    };
                                    $actionIcon = match($log->action) {
                                        'created' => '✨',
                                        'updated' => '✏️',
                                        'deleted' => '🗑️',
                                        'restored' => '♻️',
                                        'deactivated' => '⏸️',
                                        'activated' => '▶️',
                                        default => '⚡',
                                    };
                                    $modelBadgeColor = match($modelName) {
                                        'Member' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                        'Expense' => 'bg-amber-50 text-amber-800 border-amber-200',
                                        'Meal' => 'bg-blue-50 text-blue-800 border-blue-200',
                                        'Payment' => 'bg-teal-50 text-teal-800 border-teal-200',
                                        'User' => 'bg-purple-50 text-purple-800 border-purple-200',
                                        'Mess' => 'bg-indigo-50 text-indigo-800 border-indigo-200',
                                        default => 'bg-slate-100 text-slate-700 border-slate-200',
                                    };
                                    $hasDiff = !empty($log->old_values) || !empty($log->new_values);
                                @endphp

                                <tr class="hover:bg-slate-50/90 transition group">
                                    <!-- Checkbox -->
                                    <td class="px-3.5 py-2.5 text-center">
                                        <input type="checkbox" name="log_ids[]" value="{{ $log->id }}"
                                            class="log-checkbox h-3.5 w-3.5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                    </td>

                                    <!-- Action Badge -->
                                    <td class="px-3.5 py-2.5 whitespace-nowrap">
                                        <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-[11px] font-black border {{ $actionColor }}">
                                            <span>{{ $actionIcon }}</span>
                                            <span>{{ ucfirst($log->action) }}</span>
                                        </span>
                                    </td>

                                    <!-- Time -->
                                    <td class="px-3.5 py-2.5 whitespace-nowrap">
                                        <div class="font-bold text-slate-800 text-[11.5px]">{{ $log->created_at->timezone('Asia/Dhaka')->format('d M, Y') }}</div>
                                        <div class="text-[10.5px] text-slate-400 font-mono">{{ $log->created_at->timezone('Asia/Dhaka')->format('h:i:s A') }}</div>
                                    </td>

                                    <!-- User & Mess -->
                                    <td class="px-3.5 py-2.5 whitespace-nowrap">
                                        <div class="flex items-center gap-1.5">
                                            <span class="font-black text-slate-900 text-[12px]">{{ $log->user?->name ?? 'System' }}</span>
                                            @if($log->user?->role === 'super_admin')
                                                <span class="rounded bg-indigo-100 text-indigo-800 text-[9px] font-black px-1 border border-indigo-200">SA</span>
                                            @endif
                                        </div>
                                        <div class="text-[10.5px] font-bold text-indigo-600 flex items-center gap-1">
                                            <span>🏢</span>
                                            <span>{{ $log->user?->mess?->name ?? 'Global Platform' }}</span>
                                        </div>
                                    </td>

                                    <!-- Model -->
                                    <td class="px-3.5 py-2.5 whitespace-nowrap">
                                        <span class="rounded-lg border px-2 py-0.5 text-[10.5px] font-black {{ $modelBadgeColor }}">
                                            {{ $modelName }}
                                        </span>
                                    </td>

                                    <!-- Details -->
                                    <td class="px-3.5 py-2.5 text-slate-700 max-w-xs font-semibold">
                                        <span class="truncate block" title="{{ $log->details }}">{{ $log->details }}</span>
                                    </td>

                                    <!-- Compact Diff Viewer -->
                                    <td class="px-3.5 py-2.5 whitespace-nowrap">
                                        @if ($hasDiff)
                                            <button type="button" onclick="showDiffModal({{ $log->id }})"
                                                class="rounded-lg border border-indigo-200 bg-indigo-50 px-2 py-1 text-[11px] font-bold text-indigo-700 hover:bg-indigo-100 hover:border-indigo-300 transition flex items-center gap-1 cursor-pointer">
                                                <span>🔍 চেঞ্জ হিস্ট্রি</span>
                                            </button>

                                            <!-- Hidden JSON data for modal -->
                                            <div id="diff-data-{{ $log->id }}" class="hidden"
                                                data-old="{{ json_encode($log->old_values, JSON_UNESCAPED_UNICODE) }}"
                                                data-new="{{ json_encode($log->new_values, JSON_UNESCAPED_UNICODE) }}"
                                                data-details="{{ $log->details }}"
                                                data-action="{{ $log->action }}">
                                            </div>
                                        @else
                                            <span class="text-slate-400 text-[11px]">—</span>
                                        @endif
                                    </td>

                                    <!-- IP & Location -->
                                    <td class="px-3.5 py-2.5 whitespace-nowrap">
                                        <div class="font-mono text-[11px] text-slate-700 font-bold">{{ $log->ip_address ?? '—' }}</div>
                                        <div class="text-[10px] text-slate-400 flex items-center gap-0.5">
                                            <span>📍</span>
                                            <span>{{ $log->location ?? 'Unknown' }}</span>
                                        </div>
                                    </td>

                                    <!-- Device & Browser -->
                                    <td class="px-3.5 py-2.5 whitespace-nowrap">
                                        <div class="text-[11px] text-slate-700 font-semibold">
                                            {{ $log->device_type === 'Mobile' ? '📱' : ($log->device_type === 'Tablet' ? '📲' : '💻') }}
                                            {{ $log->browser ?? 'Browser' }}
                                        </div>
                                        <div class="text-[10px] text-slate-400 font-mono">{{ $log->platform ?? 'OS' }}</div>
                                    </td>

                                    <!-- Options / Delete -->
                                    <td class="px-3.5 py-2.5 text-right whitespace-nowrap">
                                        <div class="flex items-center justify-end gap-1.5">
                                            @if ($log->model_type === \App\Models\Expense::class && $log->action === 'deleted')
                                                <button type="button"
                                                    onclick="document.getElementById('restore-expense-{{ $log->id }}').submit()"
                                                    title="Expense রিস্টোর"
                                                    class="rounded-lg border border-emerald-300 bg-emerald-50 px-2 py-1 text-[10.5px] font-bold text-emerald-700 hover:bg-emerald-100 transition">
                                                    ♻️ রিস্টোর
                                                </button>
                                            @endif

                                            <!-- Move to trash button -->
                                            <button type="button"
                                                onclick="deleteSingleLog({{ $log->id }})"
                                                title="ট্র্যাশে সরান"
                                                class="rounded-lg border border-rose-200 bg-rose-50 px-2 py-1 text-[11px] font-bold text-rose-600 hover:bg-rose-100 hover:border-rose-300 transition cursor-pointer">
                                                🗑️
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="px-4 py-12 text-center text-slate-400" colspan="10">
                                        <div class="text-3xl mb-2">📋</div>
                                        <p class="font-bold text-slate-600">কোনো অ্যাক্টিভিটি লগ পাওয়া যায়নি।</p>
                                        <p class="text-[11px] text-slate-400 mt-1">ফিল্টার রিসেট করে পুনরায় দেখুন।</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </form>

        <!-- PAGINATION -->
        <div class="mt-3">
            {{ $logs->links() }}
        </div>
    </div>

    <!-- COMPACT DIFF INSPECTOR MODAL (LIGHT THEME) -->
    <div id="diff-modal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="w-full max-w-2xl rounded-3xl bg-white border border-slate-200 shadow-2xl p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-sm font-black text-slate-900 flex items-center gap-2">
                    <span>🔍 ডাটা পরিবর্তন হিস্ট্রি (Data Changes Inspector)</span>
                </h3>
                <button type="button" onclick="closeDiffModal()"
                    class="rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 hover:text-slate-900 px-3 py-1 text-xs font-bold transition">
                    ✕ বন্ধ করুন
                </button>
            </div>

            <p id="modal-details" class="text-xs font-bold text-indigo-900 bg-indigo-50 border border-indigo-100 p-3 rounded-xl"></p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                <!-- Old Values -->
                <div class="rounded-2xl border border-rose-200 bg-rose-50/50 p-3.5 space-y-1.5">
                    <p class="font-bold text-rose-700 uppercase text-[10px] flex items-center gap-1">
                        <span>🔴 পূর্ববর্তী ডাটা (Before)</span>
                    </p>
                    <pre id="modal-old-values" class="max-h-60 overflow-auto font-mono text-[11px] text-rose-950 whitespace-pre-wrap p-2.5 rounded-xl bg-white border border-rose-100 custom-scrollbar"></pre>
                </div>

                <!-- New Values -->
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50/50 p-3.5 space-y-1.5">
                    <p class="font-bold text-emerald-700 uppercase text-[10px] flex items-center gap-1">
                        <span>🟢 বর্তমান ডাটা (After)</span>
                    </p>
                    <pre id="modal-new-values" class="max-h-60 overflow-auto font-mono text-[11px] text-emerald-950 whitespace-pre-wrap p-2.5 rounded-xl bg-white border border-emerald-100 custom-scrollbar"></pre>
                </div>
            </div>
        </div>
    </div>

    <!-- HIDDEN FORMS FOR INDIVIDUAL ACTIONS -->
    <form id="single-delete-form" method="POST" action="" class="hidden">
        @csrf
        @method('DELETE')
    </form>

    @foreach ($logs as $log)
        @if ($log->model_type === \App\Models\Expense::class && $log->action === 'deleted')
            <form id="restore-expense-{{ $log->id }}" method="POST" action="{{ route('superadmin.activity.logs.restore', $log) }}" class="hidden">
                @csrf
            </form>
        @endif
    @endforeach

    <script>
        const selectAll = document.getElementById('select-all');
        const checkboxes = document.querySelectorAll('.log-checkbox');
        const btnBulkDelete = document.getElementById('btn-bulk-delete');
        const singleDeleteForm = document.getElementById('single-delete-form');
        const diffModal = document.getElementById('diff-modal');
        const modalDetails = document.getElementById('modal-details');
        const modalOldValues = document.getElementById('modal-old-values');
        const modalNewValues = document.getElementById('modal-new-values');

        function updateBulkButton() {
            const checkedCount = [...checkboxes].filter(cb => cb.checked).length;
            btnBulkDelete.disabled = checkedCount === 0;
            if (checkedCount > 0) {
                btnBulkDelete.textContent = `🗑️ নির্বাচিত (${checkedCount}) লগ ট্র্যাশে পাঠান`;
            } else {
                btnBulkDelete.textContent = `🗑️ ট্র্যাশে পাঠান`;
            }
        }

        if (selectAll) {
            selectAll.addEventListener('change', () => {
                checkboxes.forEach(cb => cb.checked = selectAll.checked);
                updateBulkButton();
            });
        }

        checkboxes.forEach(cb => {
            cb.addEventListener('change', () => {
                updateBulkButton();
                if (!cb.checked && selectAll) selectAll.checked = false;
            });
        });

        function deleteSingleLog(id) {
            if (confirm('আপনি কি এই অ্যাক্টিভিটি লগটি ট্র্যাশে (Trash) পাঠাতে চান?')) {
                singleDeleteForm.action = `/superadmin/activity-logs/${id}`;
                singleDeleteForm.submit();
            }
        }

        function showDiffModal(id) {
            const el = document.getElementById(`diff-data-${id}`);
            if (!el) return;

            const oldData = el.dataset.old ? JSON.parse(el.dataset.old) : null;
            const newData = el.dataset.new ? JSON.parse(el.dataset.new) : null;
            const details = el.dataset.details || '';
            const action = el.dataset.action || '';

            modalDetails.textContent = `অ্যাকশন: ${action.toUpperCase()} • ${details}`;
            modalOldValues.textContent = oldData ? JSON.stringify(oldData, null, 2) : 'কোনো পূর্ববর্তী ডাটা নেই (নতুন রেকর্ড)';
            modalNewValues.textContent = newData ? JSON.stringify(newData, null, 2) : 'ডাটা মুছে ফেলা হয়েছে (রেকর্ড রিমুভ)';

            diffModal.classList.remove('hidden');
        }

        function closeDiffModal() {
            diffModal.classList.add('hidden');
        }

        // Close modal on escape
        window.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeDiffModal();
        });
    </script>
</body>

</html>
