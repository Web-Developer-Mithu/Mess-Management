<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>মিল শিডিউল ও কাট-অফ টাইম কনফিগারেশন | Mess Manager</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .modal-backdrop {
            display: none;
        }
        .modal-backdrop.active {
            display: flex;
        }
    </style>
</head>

<body class="bg-slate-100 font-sans text-slate-800 antialiased">
    <x-toast />

    <div class="mx-auto max-w-6xl px-3 py-6 sm:px-6 lg:px-8">

        <!-- HEADER -->
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-emerald-600">
                    <span>{{ $mess->name }}</span>
                    <span>•</span>
                    <span>মিল সেটিংস ও অটোমেশন</span>
                </div>
                <h1 class="mt-1 text-2xl sm:text-3xl font-black text-slate-900 tracking-tight flex items-center gap-2">
                    <span>⏰ মিল শিডিউল ও কাট-অফ টাইম কনফিগারেশন</span>
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 font-medium mt-1">
                    দৈনিক মিলের সময়সূচী, পরিবর্তনের শেষ সময় (Cut-off Time) এবং ডিফল্ট মিল পলিসি নির্ধারণ করুন
                </p>
            </div>

            <div class="flex items-center gap-2 flex-wrap">
                <a href="{{ route('dashboard') }}"
                    class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs sm:text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50 transition">
                    ← ড্যাশবোর্ড
                </a>
                <a href="{{ route('meals.daily.board') }}"
                    class="rounded-xl border border-indigo-200 bg-indigo-50 px-4 py-2.5 text-xs sm:text-sm font-bold text-indigo-700 shadow-sm hover:bg-indigo-100 transition">
                    📋 ডেইলি মিল বোর্ড
                </a>
                <button type="button" onclick="openAddModal()"
                    class="rounded-xl bg-emerald-600 px-4 py-2.5 text-xs sm:text-sm font-bold text-white shadow-lg shadow-emerald-600/30 hover:bg-emerald-700 transition cursor-pointer">
                    + নতুন শিডিউল স্লট
                </button>
            </div>
        </div>

        <!-- POLICY SELECTION CARD -->
        <div class="mb-8 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                <div class="max-w-xl">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold {{ ($mess->default_meal_status ?? 'on') === 'on' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }} mb-2">
                        <span class="w-2 h-2 rounded-full {{ ($mess->default_meal_status ?? 'on') === 'on' ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                        বর্তমান পলিসি: {{ ($mess->default_meal_status ?? 'on') === 'on' ? 'Default ON (অটো মিল চালু)' : 'Default OFF (অটো মিল বন্ধ)' }}
                    </div>
                    <h2 class="text-lg font-bold text-slate-900">গ্লোবাল মিল ডিফল্ট পলিসি (Default Meal Policy)</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">
                        @if(($mess->default_meal_status ?? 'on') === 'on')
                            <strong class="text-emerald-700">Default ON মোড:</strong> প্রতিদিন সবার মিল স্বয়ংক্রিয়ভাবে <span class="underline">চালু</span> থাকবে। কোনো সদস্য না খেতে চাইলে তাকে নির্দিষ্ট কাট-অফ টাইমের আগেই অফ করতে হবে। কাট-অফ পার হলে মিল নিশ্চিত গণ্য হবে এবং টাকা দিতে হবে।
                        @else
                            <strong class="text-amber-700">Default OFF মোড:</strong> প্রতিদিন সবার মিল স্বয়ংক্রিয়ভাবে <span class="underline">বন্ধ</span> থাকবে। সদস্য খেতে চাইলে কাট-অফ টাইমের আগেই অন করতে হবে। কাট-অফ পার হলে আর রিকুয়েস্ট দেওয়া যাবে না।
                        @endif
                    </p>
                </div>

                <form action="{{ route('meals.schedules.policy') }}" method="POST" class="flex items-center gap-3 bg-slate-50 p-3 rounded-2xl border border-slate-200">
                    @csrf
                    <div class="flex flex-col gap-1">
                        <label class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">পলিসি পরিবর্তন করুন</label>
                        <select name="default_meal_status" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-bold text-slate-800 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none">
                            <option value="on" {{ ($mess->default_meal_status ?? 'on') === 'on' ? 'selected' : '' }}>🟢 Default ON (স্বয়ংক্রিয় চালু)</option>
                            <option value="off" {{ ($mess->default_meal_status ?? 'on') === 'off' ? 'selected' : '' }}>🟡 Default OFF (স্বয়ংক্রিয় বন্ধ)</option>
                        </select>
                    </div>
                    <button type="submit" class="mt-4 rounded-xl bg-slate-900 px-4 py-2 text-xs font-bold text-white hover:bg-slate-800 transition cursor-pointer">
                        পলিসি সেভ করুন
                    </button>
                </form>
            </div>
        </div>

        <!-- SCHEDULES LIST -->
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                    <span>📋 সক্রিয় মিল শিডিউলসমূহ ({{ $schedules->count() }} টি)</span>
                </h3>
                <span class="text-xs text-slate-400">প্রতিটি শিডিউলের কাট-অফ টাইমে স্বয়ংক্রিয়ভাবে লক হয়ে যাবে</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse($schedules as $schedule)
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm hover:shadow-md transition relative flex flex-col justify-between {{ ! $schedule->is_active ? 'opacity-60 bg-slate-50' : '' }}">
                        <div>
                            <div class="flex items-start justify-between gap-2 mb-3">
                                <div>
                                    <span class="text-[10px] font-extrabold uppercase tracking-wider px-2 py-0.5 rounded-full {{ $schedule->meal_type === 'breakfast' ? 'bg-amber-100 text-amber-800' : ($schedule->meal_type === 'lunch' ? 'bg-emerald-100 text-emerald-800' : ($schedule->meal_type === 'dinner' ? 'bg-indigo-100 text-indigo-800' : 'bg-slate-100 text-slate-800')) }}">
                                        {{ ucfirst($schedule->meal_type) }}
                                    </span>
                                    <h4 class="text-base font-bold text-slate-900 mt-1">{{ $schedule->displayName }}</h4>
                                </div>
                                <span class="text-xl">
                                    {{ $schedule->meal_type === 'breakfast' ? '☕' : ($schedule->meal_type === 'lunch' ? '🍛' : ($schedule->meal_type === 'dinner' ? '🍲' : '🍽️')) }}
                                </span>
                            </div>

                            <div class="space-y-2 text-xs text-slate-600 bg-slate-50 p-3 rounded-xl border border-slate-100 mb-4">
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-400">খাবারের সম্ভাব্য সময়:</span>
                                    <span class="font-bold text-slate-800">
                                        {{ $schedule->meal_time ? \Carbon\Carbon::parse($schedule->meal_time)->format('h:i A') : 'নির্ধারিত নেই' }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-400">কাট-অফ ডেডলাইন:</span>
                                    <span class="font-black text-rose-600 bg-rose-50 px-2 py-0.5 rounded-lg border border-rose-200">
                                        {{ $schedule->cutoff_day === 'previous_day' ? 'আগের দিন ' : 'একই দিন ' }}
                                        {{ $schedule->cutoff_time ? \Carbon\Carbon::parse($schedule->cutoff_time)->format('h:i A') : '১০:০০ AM' }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-400">ডিফল্ট মিল কাউন্ট:</span>
                                    <span class="font-bold text-slate-800">{{ number_format($schedule->default_meal_count, 2) }} মিল</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-400">স্ট্যাটাস:</span>
                                    <span class="font-bold {{ $schedule->is_active ? 'text-emerald-600' : 'text-slate-400' }}">
                                        {{ $schedule->is_active ? 'সক্রিয় (Active)' : 'নিষ্ক্রিয় (Inactive)' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-2 pt-3 border-t border-slate-100">
                            <button type="button" onclick="openEditModal({{ json_encode($schedule) }})"
                                class="flex-1 rounded-xl border border-slate-200 bg-slate-50 py-2 text-xs font-bold text-slate-700 hover:bg-slate-100 transition text-center cursor-pointer">
                                ✏️ এডিট
                            </button>
                            <form action="{{ route('meals.schedules.destroy', $schedule) }}" method="POST" onsubmit="return confirm('আপনি কি এই শিডিউলটি মুছে ফেলতে চান?');" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-xs font-bold text-red-600 hover:bg-red-100 transition cursor-pointer">
                                    🗑️ ডিলিট
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full rounded-2xl border-2 border-dashed border-slate-300 p-8 text-center bg-white">
                        <p class="text-slate-400 font-bold">কোনো মিল শিডিউল পাওয়া যায়নি।</p>
                        <button type="button" onclick="openAddModal()" class="mt-3 rounded-xl bg-emerald-600 px-4 py-2 text-xs font-bold text-white hover:bg-emerald-700 cursor-pointer">
                            + নতুন শিডিউল যোগ করুন
                        </button>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- ADD MODAL -->
        <div id="addScheduleModal" class="modal-backdrop fixed inset-0 z-50 items-center justify-center bg-slate-900/60 p-4 backdrop-blur-xs">
            <div onclick="event.stopPropagation()" class="w-full max-w-lg rounded-3xl bg-white p-6 shadow-2xl border border-slate-200">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                    <h3 class="text-lg font-bold text-slate-900">➕ নতুন মিল শিডিউল তৈরি</h3>
                    <button type="button" onclick="closeAddModal()" class="text-slate-400 hover:text-slate-600 font-bold text-lg p-1 cursor-pointer">✕</button>
                </div>

                <form action="{{ route('meals.schedules.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">শিডিউলের নাম *</label>
                        <input type="text" name="name" required placeholder="যেমন: দুপুরের খাবার (Lunch)"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-semibold focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">মিলের ধরন (Type) *</label>
                            <select name="meal_type" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-semibold focus:border-emerald-500 outline-none">
                                <option value="breakfast">☕ সকালের নাস্তা (Breakfast)</option>
                                <option value="lunch" selected>🍛 দুপুরের খাবার (Lunch)</option>
                                <option value="dinner">🍲 রাতের খাবার (Dinner)</option>
                                <option value="custom">🍽️ কাস্টম মিল</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">খাবার সময় (Time)</label>
                            <input type="time" name="meal_time" value="13:30"
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-semibold focus:border-emerald-500 outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 bg-rose-50/60 p-3.5 rounded-2xl border border-rose-200">
                        <div>
                            <label class="block text-xs font-bold text-rose-800 mb-1">কাট-অফ টাইম (শেষ সময়) *</label>
                            <input type="time" name="cutoff_time" value="10:00" required
                                class="w-full rounded-xl border border-rose-300 bg-white px-3 py-2 text-sm font-bold text-rose-900 focus:border-rose-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-rose-800 mb-1">কাট-অফ ডেডলাইন দিন *</label>
                            <select name="cutoff_day" class="w-full rounded-xl border border-rose-300 bg-white px-3 py-2 text-sm font-bold text-rose-900 focus:border-rose-500 outline-none">
                                <option value="same_day" selected>একই দিন (Same Day)</option>
                                <option value="previous_day">আগের দিন (Previous Day)</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">ডিফল্ট মিল কাউন্ট *</label>
                            <input type="number" step="0.25" min="0" max="10" name="default_meal_count" value="1.0" required
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-semibold focus:border-emerald-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">সর্টিং ক্রম</label>
                            <input type="number" name="sort_order" value="1"
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-semibold focus:border-emerald-500 outline-none">
                        </div>
                    </div>

                    <div class="flex items-center gap-2 pt-2">
                        <label class="inline-flex items-center gap-2 text-sm font-bold text-slate-700 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-400">
                            <span>শিডিউলটি সক্রিয় রাখুন (Active)</span>
                        </label>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                        <button type="button" onclick="closeAddModal()" class="rounded-xl border border-slate-300 px-4 py-2.5 text-xs font-bold text-slate-600 hover:bg-slate-50 cursor-pointer">বাতিল</button>
                        <button type="submit" class="rounded-xl bg-emerald-600 px-6 py-2.5 text-xs font-bold text-white hover:bg-emerald-700 shadow-md cursor-pointer">সংরক্ষণ করুন</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- EDIT MODAL -->
        <div id="editScheduleModal" class="modal-backdrop fixed inset-0 z-50 items-center justify-center bg-slate-900/60 p-4 backdrop-blur-xs">
            <div onclick="event.stopPropagation()" class="w-full max-w-lg rounded-3xl bg-white p-6 shadow-2xl border border-slate-200">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                    <h3 class="text-lg font-bold text-slate-900">✏️ মিল শিডিউল সম্পাদন</h3>
                    <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600 font-bold text-lg p-1 cursor-pointer">✕</button>
                </div>

                <form id="editScheduleForm" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">শিডিউলের নাম *</label>
                        <input type="text" name="name" id="edit_name" required
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-semibold focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">মিলের ধরন *</label>
                            <select name="meal_type" id="edit_meal_type" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-semibold focus:border-emerald-500 outline-none">
                                <option value="breakfast">☕ সকালের নাস্তা (Breakfast)</option>
                                <option value="lunch">🍛 দুপুরের খাবার (Lunch)</option>
                                <option value="dinner">🍲 রাতের খাবার (Dinner)</option>
                                <option value="custom">🍽️ কাস্টম মিল</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">খাবার সময়</label>
                            <input type="time" name="meal_time" id="edit_meal_time"
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-semibold focus:border-emerald-500 outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 bg-rose-50/60 p-3.5 rounded-2xl border border-rose-200">
                        <div>
                            <label class="block text-xs font-bold text-rose-800 mb-1">কাট-অফ টাইম *</label>
                            <input type="time" name="cutoff_time" id="edit_cutoff_time" required
                                class="w-full rounded-xl border border-rose-300 bg-white px-3 py-2 text-sm font-bold text-rose-900 focus:border-rose-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-rose-800 mb-1">কাট-অফ ডেডলাইন দিন *</label>
                            <select name="cutoff_day" id="edit_cutoff_day" class="w-full rounded-xl border border-rose-300 bg-white px-3 py-2 text-sm font-bold text-rose-900 focus:border-rose-500 outline-none">
                                <option value="same_day">একই দিন (Same Day)</option>
                                <option value="previous_day">আগের দিন (Previous Day)</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">ডিফল্ট মিল কাউন্ট *</label>
                            <input type="number" step="0.25" min="0" max="10" name="default_meal_count" id="edit_default_meal_count" required
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-semibold focus:border-emerald-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">সর্টিং ক্রম</label>
                            <input type="number" name="sort_order" id="edit_sort_order"
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-semibold focus:border-emerald-500 outline-none">
                        </div>
                    </div>

                    <div class="flex items-center gap-2 pt-2">
                        <label class="inline-flex items-center gap-2 text-sm font-bold text-slate-700 cursor-pointer">
                            <input type="checkbox" name="is_active" id="edit_is_active" value="1" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-400">
                            <span>শিডিউলটি সক্রিয় রাখুন (Active)</span>
                        </label>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                        <button type="button" onclick="closeEditModal()" class="rounded-xl border border-slate-300 px-4 py-2.5 text-xs font-bold text-slate-600 hover:bg-slate-50 cursor-pointer">বাতিল</button>
                        <button type="submit" class="rounded-xl bg-emerald-600 px-6 py-2.5 text-xs font-bold text-white hover:bg-emerald-700 shadow-md cursor-pointer">আপডেট করুন</button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <!-- PURE JAVASCRIPT MODAL HANDLERS -->
    <script>
        function openAddModal() {
            document.getElementById('addScheduleModal').classList.add('active');
        }

        function closeAddModal() {
            document.getElementById('addScheduleModal').classList.remove('active');
        }

        function openEditModal(schedule) {
            document.getElementById('editScheduleForm').action = "{{ url('meals/schedules') }}/" + schedule.id;
            document.getElementById('edit_name').value = schedule.name || '';
            document.getElementById('edit_meal_type').value = schedule.meal_type || 'lunch';
            document.getElementById('edit_meal_time').value = schedule.meal_time || '';
            document.getElementById('edit_cutoff_time').value = schedule.cutoff_time || '';
            document.getElementById('edit_cutoff_day').value = schedule.cutoff_day || 'same_day';
            document.getElementById('edit_default_meal_count').value = schedule.default_meal_count || 1.0;
            document.getElementById('edit_sort_order').value = schedule.sort_order || 1;
            document.getElementById('edit_is_active').checked = schedule.is_active ? true : false;

            document.getElementById('editScheduleModal').classList.add('active');
        }

        function closeEditModal() {
            document.getElementById('editScheduleModal').classList.remove('active');
        }

        // Close on backdrop click
        document.getElementById('addScheduleModal').addEventListener('click', function(e) {
            if (e.target === this) closeAddModal();
        });
        document.getElementById('editScheduleModal').addEventListener('click', function(e) {
            if (e.target === this) closeEditModal();
        });

        // Close on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeAddModal();
                closeEditModal();
            }
        });
    </script>
</body>
</html>
