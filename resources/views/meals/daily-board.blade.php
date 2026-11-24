<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ডেইলি মিল বোর্ড ও কাট-অফ স্ট্যাটাস | Mess Manager</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>

<body class="bg-slate-100 font-sans text-slate-800 antialiased" x-data="{ guestModal: false, selectedEntry: null, adminOverride: false }">
    <x-toast />

    <div class="mx-auto max-w-7xl px-3 py-6 sm:px-6 lg:px-8">

        <!-- HEADER -->
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-emerald-600">
                    <span>{{ $mess->name }}</span>
                    <span>•</span>
                    <span>লাইভ ডেইলি মিল ট্র্যাকার</span>
                </div>
                <h1 class="mt-1 text-2xl sm:text-3xl font-black text-slate-900 tracking-tight flex items-center gap-2">
                    <span>🍽️ ডেইলি মিল বোর্ড ও কাট-অফ ট্র্যাকার</span>
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 font-medium mt-1">
                    কাট-অফ টাইমের মধ্যে মিল অন/অফ করুন ও লাইভ কাউন্ট দেখুন
                </p>
            </div>

            <div class="flex items-center gap-2 flex-wrap">
                <a href="{{ route('dashboard') }}"
                    class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs sm:text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50 transition">
                    ← ড্যাশবোর্ড
                </a>
                <a href="{{ route('meals.schedules.index') }}"
                    class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-xs sm:text-sm font-bold text-emerald-700 shadow-sm hover:bg-emerald-100 transition">
                    ⚙️ শিডিউল ও কাট-অফ সেটিংস
                </a>
            </div>
        </div>

        <!-- DATE SELECTOR & OVERRIDE CONTROLS -->
        <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-white p-4 rounded-3xl border border-slate-200 shadow-sm">
            <!-- Date Buttons -->
            <div class="flex items-center gap-2 flex-wrap">
                @php
                    $todayStr = \Carbon\Carbon::today()->format('Y-m-d');
                    $tomorrowStr = \Carbon\Carbon::tomorrow()->format('Y-m-d');
                    $yesterdayStr = \Carbon\Carbon::yesterday()->format('Y-m-d');
                @endphp

                <a href="{{ route('meals.daily.board', ['date' => $yesterdayStr]) }}"
                    class="rounded-xl px-3.5 py-2 text-xs font-bold transition {{ $date === $yesterdayStr ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    গতকাল ({{ \Carbon\Carbon::parse($yesterdayStr)->format('d M') }})
                </a>
                <a href="{{ route('meals.daily.board', ['date' => $todayStr]) }}"
                    class="rounded-xl px-4 py-2 text-xs font-bold transition {{ $date === $todayStr ? 'bg-emerald-600 text-white shadow-md shadow-emerald-600/30' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    📍 আজ ({{ \Carbon\Carbon::parse($todayStr)->format('d M') }})
                </a>
                <a href="{{ route('meals.daily.board', ['date' => $tomorrowStr]) }}"
                    class="rounded-xl px-3.5 py-2 text-xs font-bold transition {{ $date === $tomorrowStr ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/30' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    আগামীকাল ({{ \Carbon\Carbon::parse($tomorrowStr)->format('d M') }})
                </a>

                <!-- Custom Date Picker -->
                <form action="{{ route('meals.daily.board') }}" method="GET" class="inline-flex items-center gap-1.5 ml-2">
                    <input type="date" name="date" value="{{ $date }}" onchange="this.form.submit()"
                        class="rounded-xl border border-slate-300 px-3 py-1.5 text-xs font-bold text-slate-700 focus:border-emerald-500 outline-none">
                </form>
            </div>

            <!-- Admin Override Switch (if admin) -->
            @if($isAdmin)
                <div class="flex items-center gap-3 bg-amber-50 border border-amber-200 px-3.5 py-2 rounded-2xl">
                    <label class="inline-flex items-center gap-2 text-xs font-bold text-amber-900 cursor-pointer select-none">
                        <input type="checkbox" id="admin_override_checkbox" x-model="adminOverride" class="rounded border-amber-300 text-amber-600 focus:ring-amber-400">
                        <span>⚡ এডমিন ওভাররাইড মোড (লকড স্লটেও পরিবর্তন করার অনুমতি)</span>
                    </label>
                </div>
            @endif
        </div>

        <!-- SCHEDULE CUT-OFF TIMELINE CARDS -->
        <div class="mb-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($schedules as $schedule)
                @php
                    $isCutoff = $schedule->isCutoffPassed($date);
                    $cutoffText = $schedule->getTimeRemainingText($date);
                @endphp
                <div class="rounded-2xl border {{ $isCutoff ? 'border-slate-200 bg-slate-50' : 'border-emerald-200 bg-emerald-50/50' }} p-4 shadow-sm flex items-center justify-between">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-base">
                                {{ $schedule->meal_type === 'breakfast' ? '☕' : ($schedule->meal_type === 'lunch' ? '🍛' : ($schedule->meal_type === 'dinner' ? '🍲' : '🍽️')) }}
                            </span>
                            <h3 class="text-sm font-bold text-slate-900">{{ $schedule->displayName }}</h3>
                        </div>
                        <p class="text-[11px] text-slate-500 mt-1">
                            কাট-অফ: {{ $schedule->cutoff_day === 'previous_day' ? 'আগের দিন ' : '' }}{{ $schedule->cutoff_time ? \Carbon\Carbon::parse($schedule->cutoff_time)->format('h:i A') : '' }}
                        </p>
                    </div>

                    <div class="text-right">
                        @if($isCutoff)
                            <span class="inline-flex items-center gap-1 rounded-full bg-slate-200 px-2.5 py-1 text-[11px] font-black text-slate-700">
                                🔒 {{ $cutoffText }}
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2.5 py-1 text-[11px] font-black text-emerald-800 animate-pulse">
                                🟢 {{ $cutoffText }}
                            </span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <!-- MATRIX TABLE -->
        <div class="rounded-3xl border border-slate-200 bg-white shadow-sm overflow-hidden mb-8">
            <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-slate-50/50">
                <div>
                    <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                        <span>📋 সদস্য মিল শিডিউল গ্রিড</span>
                        <span class="text-xs font-semibold text-slate-500">({{ \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y') }})</span>
                    </h2>
                    <p class="text-xs text-slate-400 mt-0.5">
                        ডিফল্ট পলিসি: <span class="font-bold text-slate-700">{{ $default_policy === 'on' ? 'Default ON (অটো চালু)' : 'Default OFF (অটো বন্ধ)' }}</span>
                    </p>
                </div>
                <div class="text-xs font-bold text-slate-500">
                    মোট সক্রিয় মেম্বার: <span class="text-slate-900 font-extrabold">{{ count($matrix) }} জন</span>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-100/70 text-[11px] font-extrabold uppercase tracking-wider text-slate-600">
                            <th class="py-3.5 px-4">সদস্যের নাম</th>
                            @foreach($schedules as $schedule)
                                <th class="py-3.5 px-4 text-center">
                                    {{ $schedule->displayName }}
                                    <span class="block text-[9px] font-normal text-slate-400">
                                        ({{ number_format($schedule->default_meal_count, 2) }} মিল)
                                    </span>
                                </th>
                            @endforeach
                            <th class="py-3.5 px-4 text-center bg-slate-200/50">মোট মিল</th>
                            <th class="py-3.5 px-4 text-center">মেহমান মিল</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
                        @forelse($matrix as $row)
                            @php $member = $row['member']; @endphp
                            <tr class="hover:bg-slate-50/80 transition">
                                <!-- Member Info -->
                                <td class="py-3 px-4">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $member->avatar_url }}" alt="{{ $member->name }}" class="w-8 h-8 rounded-full object-cover border border-slate-200">
                                        <div>
                                            <p class="font-bold text-slate-900">{{ $member->name }}</p>
                                            <p class="text-[10px] text-slate-400">{{ $member->mess_role ?? 'সদস্য' }} {{ $member->room_no ? '• রুম: ' . $member->room_no : '' }}</p>
                                        </div>
                                    </div>
                                </td>

                                <!-- Slot Columns -->
                                @foreach($schedules as $schedule)
                                    @php
                                        $slot = $row['slots'][$schedule->id] ?? null;
                                        $isOn = ($slot['status'] ?? 'off') === 'on';
                                        $isCutoff = $slot['is_cutoff_passed'] ?? true;
                                    @endphp
                                    <td class="py-3 px-4 text-center">
                                        <div class="inline-flex flex-col items-center gap-1">
                                            @if(!$isCutoff || $isAdmin)
                                                <!-- Action Form / Button -->
                                                <form action="{{ route('meals.daily.toggle') }}" method="POST" class="inline">
                                                    @csrf
                                                    <input type="hidden" name="member_id" value="{{ $member->id }}">
                                                    <input type="hidden" name="schedule_id" value="{{ $schedule->id }}">
                                                    <input type="hidden" name="date" value="{{ $date }}">
                                                    <input type="hidden" name="status" value="{{ $isOn ? 'off' : 'on' }}">
                                                    <input type="hidden" name="admin_override" :value="adminOverride ? '1' : '0'">

                                                    <button type="submit"
                                                        class="rounded-xl px-3 py-1.5 text-xs font-black transition shadow-xs cursor-pointer flex items-center gap-1 {{ $isOn ? 'bg-emerald-600 text-white hover:bg-emerald-500 shadow-emerald-600/20' : 'bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-100' }}">
                                                        <span>{{ $isOn ? '✓ চালু (ON)' : '✕ বন্ধ (OFF)' }}</span>
                                                    </button>
                                                </form>
                                            @else
                                                <!-- Locked Display -->
                                                <span class="rounded-xl px-3 py-1.5 text-xs font-black flex items-center gap-1 {{ $isOn ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-400' }}" title="কাট-অফ সময় শেষ। পরিবর্তন লক করা হয়েছে।">
                                                    <span>{{ $isOn ? '✓ ON' : '✕ OFF' }}</span>
                                                    <span class="text-[10px]">🔒</span>
                                                </span>
                                            @endif

                                            @if(($slot['guest_meal_count'] ?? 0) > 0)
                                                <span class="text-[9px] font-bold text-amber-700 bg-amber-50 px-1.5 py-0.5 rounded border border-amber-200">
                                                    +{{ $slot['guest_meal_count'] }} মেহমান
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                @endforeach

                                <!-- Total Meals -->
                                <td class="py-3 px-4 text-center font-black text-sm bg-slate-50/80 text-emerald-700">
                                    {{ number_format($row['total_meal_count'], 2) }}
                                </td>

                                <!-- Guest Meals Control -->
                                <td class="py-3 px-4 text-center">
                                    <div class="inline-flex items-center gap-1">
                                        <button type="button" onclick="openGuestModal({{ $member->id }}, '{{ addslashes($member->name) }}', {{ $row['total_guest_count'] }})"
                                            class="rounded-lg bg-amber-50 border border-amber-200 px-2 py-1 text-xs font-bold text-amber-800 hover:bg-amber-100 transition cursor-pointer">
                                            {{ $row['total_guest_count'] > 0 ? $row['total_guest_count'] . ' টি 🍽️' : '+ মেহমান' }}
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ count($schedules) + 3 }}" class="py-8 text-center text-slate-400">
                                    কোনো সক্রিয় সদস্য পাওয়া যায়নি।
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- GUEST MEAL MODAL -->
        <div id="guestMealModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4 backdrop-blur-xs">
            <div onclick="event.stopPropagation()" class="w-full max-w-sm rounded-3xl bg-white p-6 shadow-2xl border border-slate-200">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900">👥 মেহমান মিল এন্ট্রি</h3>
                    <button type="button" onclick="closeGuestModal()" class="text-slate-400 hover:text-slate-600 font-bold text-lg p-1 cursor-pointer">✕</button>
                </div>

                <form action="{{ route('meals.daily.toggle') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="member_id" id="modal_member_id" value="">
                    <input type="hidden" name="schedule_id" value="{{ $schedules->first()?->id }}">
                    <input type="hidden" name="date" value="{{ $date }}">
                    <input type="hidden" name="admin_override" id="modal_admin_override" value="0">

                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-1">সদস্যের নাম</label>
                        <p class="font-bold text-slate-900 text-sm" id="modal_member_name"></p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">মেহমান মিল সংখ্যা *</label>
                        <input type="number" step="0.5" min="0" max="50" name="guest_meal_count" id="modal_guest_count" value="0" required
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-bold text-slate-900 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none">
                        <p class="text-[11px] text-slate-400 mt-1">০ বসালে মেহমান মিল বাদ পড়বে</p>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                        <button type="button" onclick="closeGuestModal()" class="rounded-xl border border-slate-300 px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-50 cursor-pointer">বাতিল</button>
                        <button type="submit" class="rounded-xl bg-amber-600 px-5 py-2 text-xs font-bold text-white hover:bg-amber-700 shadow-md cursor-pointer">সেভ করুন</button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <!-- PURE JS MODAL CONTROLLER -->
    <script>
        function openGuestModal(memberId, memberName, currentGuest) {
            document.getElementById('modal_member_id').value = memberId;
            document.getElementById('modal_member_name').innerText = memberName;
            document.getElementById('modal_guest_count').value = currentGuest || 0;
            
            const overrideCheckbox = document.getElementById('admin_override_checkbox');
            document.getElementById('modal_admin_override').value = (overrideCheckbox && overrideCheckbox.checked) ? '1' : '0';

            const modal = document.getElementById('guestMealModal');
            modal.style.display = 'flex';
        }

        function closeGuestModal() {
            const modal = document.getElementById('guestMealModal');
            modal.style.display = 'none';
        }

        // Close on backdrop click
        document.getElementById('guestMealModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeGuestModal();
            }
        });

        // Close on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeGuestModal();
            }
        });
    </script>
</body>
</html>
