<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>আমার মিল পোর্টাল | {{ $mess->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .modal-backdrop { display: none; }
        .modal-backdrop.active { display: flex; }
    </style>
</head>

<body class="bg-slate-100 font-sans text-slate-800 antialiased min-h-screen pb-12">
    <x-toast />

    <!-- TOP NAVBAR -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30 shadow-xs">
        <div class="mx-auto max-w-4xl px-4 py-3 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img src="{{ $member->avatar_url }}" alt="{{ $member->name }}" class="w-10 h-10 rounded-full object-cover border-2 border-emerald-500 shadow-xs">
                <div>
                    <h2 class="text-sm font-black text-slate-900 leading-tight">{{ $member->name }}</h2>
                    <p class="text-[11px] text-slate-500 font-medium">
                        {{ $mess->name }} {{ $member->room_no ? '• রুম: ' . $member->room_no : '' }}
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('members.statement', $member) }}"
                    class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-bold text-slate-700 hover:bg-slate-100 transition shadow-2xs">
                    📜 হিসাব
                </a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit"
                        class="rounded-xl border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-bold text-red-600 hover:bg-red-100 transition cursor-pointer">
                        লগআউট
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-4xl px-3 py-5 sm:px-6">

        <!-- WELCOME & STATS BANNER -->
        <div class="mb-6 rounded-3xl bg-linear-to-r from-slate-900 via-slate-800 to-emerald-950 p-6 text-white shadow-xl">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/20 px-3 py-1 text-xs font-bold text-emerald-300 border border-emerald-500/30">
                        <span>👋 স্বাগতম, {{ $member->name }}</span>
                    </span>
                    <h1 class="mt-2 text-xl sm:text-2xl font-black tracking-tight">আপনার ব্যক্তিগত মিল ম্যানেজমেন্ট</h1>
                    <p class="mt-1 text-xs text-slate-300">
                        কাট-অফ টাইমের আগেই আপনার আজকের ও আগামীকালের মিল অন/অফ নিশ্চিত করুন
                    </p>
                </div>

                <div class="flex items-center gap-3 bg-white/10 backdrop-blur-md p-3 rounded-2xl border border-white/10 shrink-0">
                    <div class="text-center px-2">
                        <span class="block text-[10px] uppercase font-bold text-slate-300">এই মাসে মোট মিল</span>
                        <span class="text-xl font-black text-emerald-400">{{ number_format($monthlyMeals, 2) }} টি</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- DATE SELECTOR -->
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white p-3.5 rounded-2xl border border-slate-200 shadow-xs">
            @php
                $todayStr = \Carbon\Carbon::today()->format('Y-m-d');
                $tomorrowStr = \Carbon\Carbon::tomorrow()->format('Y-m-d');
                $yesterdayStr = \Carbon\Carbon::yesterday()->format('Y-m-d');
            @endphp

            <div class="flex items-center gap-2 flex-wrap">
                <a href="{{ route('member.my_meals', ['date' => $yesterdayStr]) }}"
                    class="rounded-xl px-3.5 py-2 text-xs font-bold transition {{ $targetDate === $yesterdayStr ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    গতকাল ({{ \Carbon\Carbon::parse($yesterdayStr)->format('d M') }})
                </a>
                <a href="{{ route('member.my_meals', ['date' => $todayStr]) }}"
                    class="rounded-xl px-4 py-2 text-xs font-bold transition {{ $targetDate === $todayStr ? 'bg-emerald-600 text-white shadow-md shadow-emerald-600/30' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    📍 আজ ({{ \Carbon\Carbon::parse($todayStr)->format('d M') }})
                </a>
                <a href="{{ route('member.my_meals', ['date' => $tomorrowStr]) }}"
                    class="rounded-xl px-3.5 py-2 text-xs font-bold transition {{ $targetDate === $tomorrowStr ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/30' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    আগামীকাল ({{ \Carbon\Carbon::parse($tomorrowStr)->format('d M') }})
                </a>
            </div>

            <form action="{{ route('member.my_meals') }}" method="GET" class="inline-flex items-center gap-2">
                <input type="date" name="date" value="{{ $targetDate }}" onchange="this.form.submit()"
                    class="rounded-xl border border-slate-300 px-3 py-1.5 text-xs font-bold text-slate-700 focus:border-emerald-500 outline-none">
            </form>
        </div>

        <!-- DAILY MEAL CARDS (FOR LOGGED IN MEMBER) -->
        <div class="space-y-4 mb-6">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                    <span>🍽️ {{ \Carbon\Carbon::parse($targetDate)->translatedFormat('l, d F Y') }}-এর মিলসমূহ</span>
                </h3>
                <span class="text-xs font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-lg border border-emerald-200">
                    আজকের মোট মিল: {{ number_format($totalDailyMeals + $totalDailyGuests, 2) }} টি
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @forelse($slots as $slot)
                    @php
                        $schedule = $slot['schedule'];
                        $isOn = $slot['status'] === 'on';
                        $isCutoff = $slot['is_cutoff_passed'];
                    @endphp

                    <div class="rounded-3xl border {{ $isOn ? 'border-emerald-300 bg-white ring-2 ring-emerald-400/20 shadow-md' : 'border-slate-200 bg-white shadow-sm' }} p-5 flex flex-col justify-between transition">
                        <div>
                            <!-- Title & Icon -->
                            <div class="flex items-start justify-between gap-2 mb-3">
                                <div>
                                    <span class="text-[10px] font-black uppercase tracking-wider px-2 py-0.5 rounded-full {{ $schedule->meal_type === 'breakfast' ? 'bg-amber-100 text-amber-800' : ($schedule->meal_type === 'lunch' ? 'bg-emerald-100 text-emerald-800' : ($schedule->meal_type === 'dinner' ? 'bg-indigo-100 text-indigo-800' : 'bg-slate-100 text-slate-800')) }}">
                                        {{ ucfirst($schedule->meal_type) }}
                                    </span>
                                    <h4 class="text-base font-bold text-slate-900 mt-1.5">{{ $schedule->displayName }}</h4>
                                </div>
                                <span class="text-2xl">
                                    {{ $schedule->meal_type === 'breakfast' ? '☕' : ($schedule->meal_type === 'lunch' ? '🍛' : ($schedule->meal_type === 'dinner' ? '🍲' : '🍽️')) }}
                                </span>
                            </div>

                            <!-- Timing & Cutoff Info -->
                            <div class="bg-slate-50 p-3 rounded-2xl border border-slate-100 text-xs space-y-1.5 mb-4">
                                <div class="flex items-center justify-between text-slate-500">
                                    <span>খাবারের সময়:</span>
                                    <span class="font-bold text-slate-800">
                                        {{ $schedule->meal_time ? \Carbon\Carbon::parse($schedule->meal_time)->format('h:i A') : '—' }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-500">কাট-অফ শেষ সময়:</span>
                                    <span class="font-black text-rose-600">
                                        {{ $schedule->cutoff_day === 'previous_day' ? 'আগের দিন ' : '' }}{{ $schedule->cutoff_time ? \Carbon\Carbon::parse($schedule->cutoff_time)->format('h:i A') : '' }}
                                    </span>
                                </div>
                                <div class="pt-1 border-t border-slate-200/60 flex items-center justify-between">
                                    <span class="text-slate-500">স্ট্যাটাস:</span>
                                    @if($isCutoff)
                                        <span class="text-[11px] font-bold text-slate-500 bg-slate-200 px-2 py-0.5 rounded-full">
                                            🔒 {{ $slot['cutoff_text'] }}
                                        </span>
                                    @else
                                        <span class="text-[11px] font-bold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded-full animate-pulse">
                                            🟢 {{ $slot['cutoff_text'] }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Action Toggle Button -->
                        <div class="space-y-2 pt-2 border-t border-slate-100">
                            @if(!$isCutoff)
                                <form action="{{ route('member.my_meals.toggle') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="schedule_id" value="{{ $schedule->id }}">
                                    <input type="hidden" name="date" value="{{ $targetDate }}">
                                    <input type="hidden" name="status" value="{{ $isOn ? 'off' : 'on' }}">

                                    <button type="submit"
                                        class="w-full py-3 px-4 rounded-2xl font-black text-sm transition-all shadow-md flex items-center justify-center gap-2 cursor-pointer {{ $isOn ? 'bg-emerald-600 hover:bg-emerald-500 text-white shadow-emerald-600/30' : 'bg-rose-50 hover:bg-rose-100 text-rose-700 border-2 border-rose-200' }}">
                                        @if($isOn)
                                            <span>✓ মিল চালু আছে (খাব)</span>
                                        @else
                                            <span>✕ মিল বন্ধ আছে (খাব না)</span>
                                        @endif
                                    </button>
                                </form>

                                <button type="button" onclick="openMemberGuestModal({{ $schedule->id }}, '{{ addslashes($schedule->displayName) }}', {{ $slot['guest_meal_count'] }})"
                                    class="w-full py-2 px-3 rounded-xl border border-amber-200 bg-amber-50 text-amber-800 text-xs font-bold hover:bg-amber-100 transition text-center cursor-pointer">
                                    {{ $slot['guest_meal_count'] > 0 ? '👥 ' . $slot['guest_meal_count'] . ' মেহমান মিল যোগ করা আছে' : '+ মেহমান মিল যোগ করুন' }}
                                </button>
                            @else
                                <!-- Locked State -->
                                <div class="w-full py-3 px-4 rounded-2xl font-black text-sm text-center border {{ $isOn ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-slate-100 border-slate-200 text-slate-500' }}">
                                    <span>{{ $isOn ? '✓ মিল নিশ্চিত (খাবেন)' : '✕ মিল বন্ধ ছিল' }}</span>
                                    <span class="block text-[10px] font-semibold text-slate-400 mt-0.5">🔒 কাট-অফ সময় শেষ (লকড)</span>
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full rounded-2xl border-2 border-dashed border-slate-300 p-8 text-center bg-white">
                        <p class="text-slate-400 font-bold">কোনো সক্রিয় মিল শিডিউল পাওয়া যায়নি।</p>
                    </div>
                @endforelse
            </div>
        </div>

    </main>

    <!-- GUEST MEAL MODAL -->
    <div id="memberGuestModal" class="modal-backdrop fixed inset-0 z-50 items-center justify-center bg-slate-900/60 p-4 backdrop-blur-xs">
        <div onclick="event.stopPropagation()" class="w-full max-w-sm rounded-3xl bg-white p-6 shadow-2xl border border-slate-200">
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900">👥 মেহমান মিল যোগ</h3>
                <button type="button" onclick="closeMemberGuestModal()" class="text-slate-400 hover:text-slate-600 font-bold text-lg p-1 cursor-pointer">✕</button>
            </div>

            <form action="{{ route('member.my_meals.toggle') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="schedule_id" id="guest_modal_schedule_id" value="">
                <input type="hidden" name="date" value="{{ $targetDate }}">

                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1">শিডিউল</label>
                    <p class="font-bold text-slate-900 text-sm" id="guest_modal_schedule_name"></p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">মেহমান মিল সংখ্যা *</label>
                    <input type="number" step="0.5" min="0" max="20" name="guest_meal_count" id="guest_modal_count" value="0" required
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-bold text-slate-900 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none">
                    <p class="text-[11px] text-slate-400 mt-1">০ বসালে মেহমান মিল বাদ পড়বে</p>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" onclick="closeMemberGuestModal()" class="rounded-xl border border-slate-300 px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-50 cursor-pointer">বাতিল</button>
                    <button type="submit" class="rounded-xl bg-amber-600 px-5 py-2 text-xs font-bold text-white hover:bg-amber-700 shadow-md cursor-pointer">সেভ করুন</button>
                </div>
            </form>
        </div>
    </div>

    <!-- PURE JAVASCRIPT CONTROLLER -->
    <script>
        function openMemberGuestModal(scheduleId, scheduleName, currentCount) {
            document.getElementById('guest_modal_schedule_id').value = scheduleId;
            document.getElementById('guest_modal_schedule_name').innerText = scheduleName;
            document.getElementById('guest_modal_count').value = currentCount || 0;

            document.getElementById('memberGuestModal').classList.add('active');
        }

        function closeMemberGuestModal() {
            document.getElementById('memberGuestModal').classList.remove('active');
        }

        document.getElementById('memberGuestModal').addEventListener('click', function(e) {
            if (e.target === this) closeMemberGuestModal();
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeMemberGuestModal();
        });
    </script>
</body>
</html>
