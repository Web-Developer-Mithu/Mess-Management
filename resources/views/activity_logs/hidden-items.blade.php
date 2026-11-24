<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>হিডেন আইটেমস | Hidden Items</title>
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
    </style>
</head>

<body class="bg-slate-100/70 text-slate-800 min-h-screen antialiased p-3 sm:p-6 font-sans">
    <x-toast />
    
    <div class="mx-auto max-w-[1600px] space-y-4">
        <!-- TOP BAR -->
        <div class="rounded-3xl bg-white border border-purple-200/80 p-4 sm:p-5 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div class="flex items-center gap-3.5">
                <div class="h-11 w-11 rounded-2xl bg-gradient-to-tr from-purple-600 to-indigo-600 flex items-center justify-center text-xl text-white shadow-md shadow-purple-600/20 shrink-0">
                    🙈
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h1 class="text-lg sm:text-xl font-black tracking-tight text-slate-900">হিডেন আইটেমস (Hidden Items Vault)</h1>
                        <span class="rounded-full bg-purple-50 px-2.5 py-0.5 text-[10.5px] font-black text-purple-700 border border-purple-200">Super Admin Vault</span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">ট্র্যাশ বা অডিট থেকে যেসকল আইটেম হাইড করা হয়েছে সেগুলো এখানে সুরক্ষিত আছে। চাইলে যেকোনো সময় আনহাইড (Unhide) করতে পারেন।</p>
                </div>
            </div>

            <div class="flex items-center gap-2 flex-wrap">
                <a href="{{ route('superadmin.activity.logs') }}"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 px-4 py-2 text-xs font-bold text-white transition shadow-sm">
                    <span>📋 সক্রিয় লগ তালিকায় ফিরুন</span>
                </a>
            </div>
        </div>

        <!-- TABS BAR -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white border border-slate-200 p-3 rounded-2xl shadow-xs">
            <div class="flex items-center gap-2 flex-wrap">
                <a href="{{ route('superadmin.activity.logs') }}"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-1.5 text-xs font-bold text-slate-600 hover:bg-slate-100 transition">
                    <span>📋 সক্রিয় লগ</span>
                    <span class="rounded-full bg-slate-200 px-1.5 py-0.2 text-[10px] text-slate-700 font-mono">{{ $activeCount }}</span>
                </a>
                <a href="{{ route('superadmin.activity.logs.trash') }}"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-1.5 text-xs font-bold text-slate-600 hover:bg-slate-100 transition">
                    <span>🗑️ ট্র্যাশ বিন</span>
                    <span class="rounded-full bg-rose-100 text-rose-700 px-1.5 py-0.2 text-[10px] font-mono font-bold">{{ $trashCount }}</span>
                </a>
                <a href="{{ route('superadmin.hidden.items') }}"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-purple-600 px-3.5 py-1.5 text-xs font-bold text-white shadow-2xs">
                    <span>🙈 হিডেন আইটেমস</span>
                    <span class="rounded-full bg-white/20 px-1.5 py-0.2 text-[10px] text-white font-mono">{{ $hiddenCount }}</span>
                </a>
            </div>
        </div>

        <!-- SEARCH BAR -->
        <form method="GET" class="rounded-2xl bg-white border border-slate-200 p-2.5 flex items-center gap-2 shadow-xs">
            <input type="search" name="search" value="{{ request('search') }}"
                placeholder="হিডেন আইটেমস থেকে খুঁজুন (আইপি, বিবরণ, অ্যাকশন)..."
                class="w-full rounded-xl bg-slate-50 border border-slate-300 px-3.5 py-1.5 text-xs font-semibold text-slate-700 placeholder-slate-400 focus:border-purple-500 focus:bg-white focus:outline-none">
            <button type="submit"
                class="rounded-xl bg-purple-700 hover:bg-purple-800 px-4 py-1.5 text-xs font-bold text-white transition shrink-0 cursor-pointer">
                খুঁজুন
            </button>
            @if (request('search'))
                <a href="{{ route('superadmin.hidden.items') }}"
                    class="rounded-xl bg-purple-50 border border-purple-200 px-2.5 py-1.5 text-xs font-bold text-purple-600 hover:bg-purple-100 transition shrink-0">
                    রিসেট
                </a>
            @endif
        </form>

        <!-- HIDDEN LOGS TABLE -->
        <div class="overflow-hidden rounded-2xl bg-white border border-slate-200 shadow-sm">
            <div class="overflow-x-auto custom-scrollbar">
                <table class="min-w-[1200px] w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-600 border-b border-slate-200 uppercase font-black tracking-wider text-[10.5px]">
                        <tr>
                            <th class="w-28 px-3.5 py-3">নিয়ন্ত্রণ</th>
                            <th class="px-3.5 py-3">হাইড করার সময়</th>
                            <th class="px-3.5 py-3">মূল লগের সময়</th>
                            <th class="px-3.5 py-3">ইউজার ও মেস</th>
                            <th class="px-3.5 py-3">অ্যাকশন</th>
                            <th class="px-3.5 py-3">মডেল</th>
                            <th class="px-3.5 py-3">বিবরণ (Details)</th>
                            <th class="px-3.5 py-3">আইপি অ্যাড্রেস</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-normal">
                        @forelse ($hiddenLogs as $log)
                            @php
                                $modelName = class_basename($log->model_type);
                            @endphp
                            <tr class="hover:bg-purple-50/40 transition group">
                                <!-- Unhide Action -->
                                <td class="px-3.5 py-2.5 whitespace-nowrap">
                                    <form method="POST" action="{{ route('superadmin.activity.logs.unhide', $log->id) }}">
                                        @csrf
                                        <button type="submit" title="আনহাইড করুন"
                                            class="rounded-lg border border-purple-300 bg-purple-50 px-2.5 py-1 text-[11px] font-black text-purple-700 hover:bg-purple-100 transition flex items-center gap-1 cursor-pointer">
                                            <span>👁️ আনহাইড (Unhide)</span>
                                        </button>
                                    </form>
                                </td>

                                <!-- Hidden At -->
                                <td class="px-3.5 py-2.5 text-purple-700 font-bold whitespace-nowrap text-[11.5px]">
                                    {{ $log->hidden_at?->timezone('Asia/Dhaka')->format('d M, Y h:i A') ?? '—' }}
                                </td>

                                <!-- Original Created At -->
                                <td class="px-3.5 py-2.5 text-slate-500 whitespace-nowrap text-[11px]">
                                    {{ $log->created_at->timezone('Asia/Dhaka')->format('d M, Y h:i A') }}
                                </td>

                                <!-- User & Mess -->
                                <td class="px-3.5 py-2.5 whitespace-nowrap">
                                    <div class="font-bold text-slate-800 text-[12px]">{{ $log->user?->name ?? 'System' }}</div>
                                    <div class="text-[10px] text-indigo-600 font-semibold">{{ $log->user?->mess?->name ?? 'Global Platform' }}</div>
                                </td>

                                <!-- Action -->
                                <td class="px-3.5 py-2.5 whitespace-nowrap">
                                    <span class="rounded-full bg-slate-100 border border-slate-200 px-2 py-0.5 text-[10.5px] font-bold text-slate-700">
                                        {{ ucfirst($log->action) }}
                                    </span>
                                </td>

                                <!-- Model -->
                                <td class="px-3.5 py-2.5 whitespace-nowrap">
                                    <span class="rounded-lg bg-slate-50 border border-slate-200 px-2 py-0.5 text-[10.5px] font-bold text-slate-700">
                                        {{ $modelName }}
                                    </span>
                                </td>

                                <!-- Details -->
                                <td class="px-3.5 py-2.5 text-slate-700 max-w-sm font-medium">
                                    <span class="truncate block" title="{{ $log->details }}">{{ $log->details }}</span>
                                </td>

                                <!-- IP -->
                                <td class="px-3.5 py-2.5 font-mono text-[11px] text-slate-500 whitespace-nowrap">
                                    {{ $log->ip_address ?? '—' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="px-4 py-12 text-center text-slate-400" colspan="8">
                                    <div class="text-3xl mb-2">🙈</div>
                                    <p class="font-bold text-slate-600">কোনো হিডেন আইটেম নেই।</p>
                                    <p class="text-[11px] text-slate-400 mt-0.5">ট্র্যাশ থেকে কোনো আইটেম হাইড করা হলে তা এখানে জমা হবে।</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- PAGINATION -->
        <div class="mt-3">
            {{ $hiddenLogs->links() }}
        </div>
    </div>
</body>

</html>
