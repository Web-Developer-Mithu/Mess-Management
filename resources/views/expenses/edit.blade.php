<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>খরচ সম্পাদনা | Edit Expense</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 text-slate-800 antialiased">
    <x-toast />

    <div class="mx-auto max-w-4xl px-4 py-8 sm:py-10">
        <!-- HEADER BAR -->
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs font-black uppercase tracking-widest text-emerald-600">খরচ সম্পাদনা (Edit Expense)</p>
                <h1 class="mt-1 text-2xl sm:text-3xl font-black text-slate-900">{{ $expense->category }}</h1>
            </div>
            <a href="{{ request('return_to', route('expenses.index')) }}"
                class="inline-flex items-center gap-1.5 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-slate-800 transition">
                ← খরচ তালিকায় ফিরে যান
            </a>
        </div>

        <!-- EXPENSE FORM -->
        <form method="POST" action="{{ route('expenses.update', $expense) }}" id="expense-form"
            class="space-y-6 rounded-3xl bg-white p-6 sm:p-8 shadow-xl border border-slate-200">
            @csrf
            @method('PUT')
            @if (request('return_to'))
                <input type="hidden" name="return_to" value="{{ request('return_to') }}">
            @endif

            <!-- BASIC DETAILS -->
            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-sm font-bold text-slate-700">তারিখ (Date) <span class="text-rose-500">*</span></label>
                    <input type="date" name="date" value="{{ old('date', $expense->date) }}" required
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 font-semibold text-slate-800 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-bold text-slate-700">খরচের ধরণ (Expense Type) <span class="text-rose-500">*</span></label>
                    <select name="type" id="expense-type" required
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 font-bold text-slate-800 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 bg-slate-50 cursor-pointer">
                        <option value="meal" {{ old('type', $expense->type) === 'meal' ? 'selected' : '' }}>
                            🍲 মিল খরচ (Meal Cost - মিল রেটের সাথে যুক্ত হবে)
                        </option>
                        <option value="fixed" {{ old('type', $expense->type) === 'fixed' ? 'selected' : '' }}>
                            🏠 শেয়ার / নির্দিষ্ট খরচ (Shared Cost - মেম্বারদের ব্যালেন্স থেকে কাটা হবে)
                        </option>
                    </select>
                </div>
            </div>

            <!-- TYPE EXPLANATION HINT -->
            <div id="meal-hint-banner" class="rounded-2xl border border-emerald-200 bg-emerald-50/80 p-3.5 text-xs text-emerald-900 flex items-start gap-2.5">
                <span class="text-base leading-none">🍲</span>
                <div>
                    <strong class="font-bold">মিল খরচ (Meal Cost):</strong> এটি মেসের বাজার ও নিত্যদিনের খাবারের খরচ। এই খরচটি স্বয়ংক্রিয়ভাবে মাসের মোট মিল খরচে যোগ হয়ে মিল রেট নির্ধারণ করবে। এখানে কোনো নির্দিষ্ট মেম্বার সিলেক্ট করার প্রয়োজন নেই।
                </div>
            </div>

            <div id="fixed-hint-banner" class="hidden rounded-2xl border border-purple-200 bg-purple-50/80 p-3.5 text-xs text-purple-900 flex items-start gap-2.5">
                <span class="text-base leading-none">🏠</span>
                <div>
                    <strong class="font-bold">শেয়ার খরচ (Shared Cost):</strong> এটি বাসা ভাড়া, ওয়াইফাই, বুয়া বিল, কারেন্ট বিল ইত্যাদির মতো খরচ। নিচের তালিকা থেকে মেম্বারদের সিলেক্ট করুন এবং তাদের ভাগের পরিমাণ বণ্টন করে দিন।
                </div>
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-sm font-bold text-slate-700">খরচের খাত / বিবরণ (Category) <span class="text-rose-500">*</span></label>
                    <input type="text" name="category" value="{{ old('category', $expense->category) }}" required
                        placeholder="যেমন: চাল, ডাল, মাছ, বাজার খরচ, বাসা ভাড়া, ওয়াইফাই..."
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 font-semibold text-slate-800 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-bold text-slate-700">মোট টাকার পরিমাণ (Total Amount ৳) <span class="text-rose-500">*</span></label>
                    <input type="number" step="0.01" min="0.01" name="amount" id="amount"
                        value="{{ old('amount', $expense->amount) }}" required
                        placeholder="0.00"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 font-black text-slate-900 text-lg focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                </div>
            </div>

            <!-- SHARED COST SECTION (ONLY VISIBLE WHEN TYPE IS 'fixed') -->
            <div id="shared-cost-section" class="hidden rounded-2xl border-2 border-purple-200 bg-purple-50/30 p-5 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-purple-100 pb-3">
                    <div>
                        <h2 class="text-base font-black text-purple-900 flex items-center gap-2">
                            <span>👥 শেয়ার খরচ বণ্টন তালিকা (Member Distribution)</span>
                        </h2>
                        <p class="text-xs text-purple-700 mt-0.5">যেসব মেম্বার এই খরচে অংশগ্রহণ করবেন তাদের টিক দিন এবং টাকার অংশ দিন।</p>
                    </div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <button type="button" id="btn-select-all"
                            class="rounded-lg bg-white border border-purple-300 px-2.5 py-1 text-xs font-bold text-purple-700 hover:bg-purple-100 shadow-2xs">
                            ✓ সবাইকে টিক দিন
                        </button>
                        <button type="button" id="btn-deselect-all"
                            class="rounded-lg bg-white border border-purple-300 px-2.5 py-1 text-xs font-bold text-slate-600 hover:bg-purple-100 shadow-2xs">
                            ✕ টিক বাতিল
                        </button>
                        <button type="button" id="btn-split-evenly"
                            class="rounded-lg bg-purple-600 px-2.5 py-1 text-xs font-bold text-white hover:bg-purple-700 shadow-2xs">
                            ⚡ সমান ভাগ করুন
                        </button>
                    </div>
                </div>

                <!-- MEMBERS GRID -->
                <div class="grid gap-3 md:grid-cols-2" id="member-share-list">
                    @foreach ($members as $member)
                        @php
                            $isChecked = is_array(old('member_ids'))
                                ? in_array($member->id, old('member_ids'))
                                : in_array($member->id, $expense->member_ids ?? []);
                            $shareVal = old('member_shares.' . $member->id, $expense->member_shares[$member->id] ?? ($isChecked ? '' : '0.00'));
                        @endphp
                        <div class="member-card flex items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white p-3 shadow-2xs hover:border-purple-300 transition">
                            <label class="flex items-center gap-3 min-w-0 flex-1 cursor-pointer select-none">
                                <input type="checkbox" name="member_ids[]" value="{{ $member->id }}"
                                    {{ $isChecked ? 'checked' : '' }}
                                    data-member-checkbox
                                    class="member-checkbox h-4 w-4 rounded border-slate-300 text-purple-600 focus:ring-purple-500">
                                <div class="min-w-0">
                                    <p class="truncate font-bold text-slate-800 text-sm">{{ $member->name }}</p>
                                    @if ($member->room_no)
                                        <p class="text-[11px] text-slate-400">রুম: {{ $member->room_no }}</p>
                                    @endif
                                </div>
                            </label>
                            <div class="flex items-center gap-1.5 shrink-0">
                                <span class="text-xs font-bold text-slate-400">৳</span>
                                <input type="number" name="member_shares[{{ $member->id }}]" min="0" step="0.01"
                                    value="{{ $shareVal }}" data-member-share
                                    placeholder="0.00"
                                    class="member-share-input w-24 rounded-lg border border-slate-300 px-2 py-1.5 text-right text-sm font-bold text-slate-800 focus:border-purple-500 focus:ring-2 focus:ring-purple-500/20">
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- ALLOCATION SUMMARY BAR -->
                <div class="rounded-xl bg-white border border-purple-200 p-4 shadow-2xs">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-sm font-bold">
                        <span class="text-slate-700">বণ্টনকৃত মোট টাকা / খরচের পরিমাণ:</span>
                        <span id="allocated-total" class="font-mono text-base font-black text-purple-900">৳0.00 / ৳0.00</span>
                    </div>
                    <div id="allocation-status" class="mt-2 flex items-center gap-2 text-xs font-bold text-slate-500">
                        <span id="allocation-icon">ℹ️</span>
                        <span id="allocation-message">মোট টাকার পরিমাণ লিখলে নির্বাচিত মেম্বারদের মাঝে ভাগ করে দেওয়া হবে।</span>
                    </div>
                </div>
            </div>

            <!-- OPTIONAL VENDOR & NOTE -->
            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-sm font-bold text-slate-700">দোকান / বিক্রেতার নাম (Vendor / Shop)</label>
                    <input type="text" name="vendor" value="{{ old('vendor', $expense->vendor) }}" placeholder="যেমন: রহিম স্টোর, সোনালী মার্কেট"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 font-semibold text-slate-800 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-bold text-slate-700">অতিরিক্ত নোট বা মন্তব্য (Note)</label>
                    <input type="text" name="note" value="{{ old('note', $expense->note) }}" placeholder="খরচ সংক্রান্ত কোনো বিশেষ তথ্য..."
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 font-semibold text-slate-800 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                </div>
            </div>

            <!-- SUBMIT BUTTON -->
            <div class="pt-3">
                <button type="submit"
                    class="w-full rounded-2xl bg-emerald-600 px-6 py-3.5 text-base font-black text-white shadow-lg shadow-emerald-600/30 hover:bg-emerald-700 transition cursor-pointer flex items-center justify-center gap-2">
                    <span>💾 পরিবর্তন সংরক্ষণ করুন (Update Expense)</span>
                </button>
            </div>
        </form>
    </div>

    <script>
        const form = document.getElementById('expense-form');
        const amountInput = document.getElementById('amount');
        const expenseType = document.getElementById('expense-type');
        const sharedCostSection = document.getElementById('shared-cost-section');
        const mealHintBanner = document.getElementById('meal-hint-banner');
        const fixedHintBanner = document.getElementById('fixed-hint-banner');
        const allocatedTotal = document.getElementById('allocated-total');
        const allocationMessage = document.getElementById('allocation-message');
        const allocationIcon = document.getElementById('allocation-icon');
        const allocationStatus = document.getElementById('allocation-status');
        const memberCheckboxes = document.querySelectorAll('.member-checkbox');
        const memberShares = document.querySelectorAll('[data-member-share]');
        const btnSelectAll = document.getElementById('btn-select-all');
        const btnDeselectAll = document.getElementById('btn-deselect-all');
        const btnSplitEvenly = document.getElementById('btn-split-evenly');

        function toggleExpenseType() {
            const isShared = expenseType.value === 'fixed';
            
            if (isShared) {
                sharedCostSection.classList.remove('hidden');
                sharedCostSection.style.display = 'block';
                mealHintBanner.classList.add('hidden');
                fixedHintBanner.classList.remove('hidden');
                
                // Enable inputs inside shared section
                memberCheckboxes.forEach(cb => cb.disabled = false);
                memberShares.forEach(input => {
                    const cb = input.closest('.member-card').querySelector('[data-member-checkbox]');
                    input.disabled = !cb.checked;
                });
                
                updateAllocation();
            } else {
                sharedCostSection.classList.add('hidden');
                sharedCostSection.style.display = 'none';
                mealHintBanner.classList.remove('hidden');
                fixedHintBanner.classList.add('hidden');
                
                // Disable inputs inside shared section so they are not submitted
                memberCheckboxes.forEach(cb => cb.disabled = true);
                memberShares.forEach(input => input.disabled = true);
            }
        }

        function distributeAmount() {
            if (expenseType.value !== 'fixed') return;
            const amount = parseFloat(amountInput.value || 0);
            const selectedShares = [...memberShares].filter(input => {
                const cb = input.closest('.member-card').querySelector('[data-member-checkbox]');
                return cb && cb.checked;
            });

            if (selectedShares.length > 0 && amount > 0) {
                const share = (amount / selectedShares.length).toFixed(2);
                let runningTotal = 0;

                selectedShares.forEach((input, index) => {
                    if (index === selectedShares.length - 1) {
                        // Adjust rounding difference on the last member
                        const lastShare = (amount - runningTotal).toFixed(2);
                        input.value = parseFloat(lastShare) >= 0 ? lastShare : '0.00';
                    } else {
                        input.value = share;
                        runningTotal += parseFloat(share);
                    }
                });
            }

            memberShares.forEach(input => {
                const cb = input.closest('.member-card').querySelector('[data-member-checkbox]');
                if (cb && !cb.checked) {
                    input.value = '0.00';
                    input.disabled = true;
                } else {
                    input.disabled = false;
                }
            });

            updateAllocation();
        }

        function updateAllocation() {
            if (expenseType.value !== 'fixed') return;

            let total = 0;
            memberShares.forEach(input => {
                const cb = input.closest('.member-card').querySelector('[data-member-checkbox]');
                if (cb && cb.checked && !input.disabled) {
                    total += parseFloat(input.value || 0);
                }
            });

            const amount = parseFloat(amountInput.value || 0);
            allocatedTotal.textContent = `৳${total.toFixed(2)} / ৳${amount.toFixed(2)}`;

            const matches = Math.abs(total - amount) <= 0.01 && amount > 0;
            const hasZeroAmount = amount <= 0;

            if (hasZeroAmount) {
                allocationStatus.className = 'mt-2 flex items-center gap-2 text-xs font-bold text-slate-500';
                allocationIcon.textContent = 'ℹ️';
                allocationMessage.textContent = 'মেসের মোট টাকার পরিমাণ লিখুন।';
            } else if (matches) {
                allocationStatus.className = 'mt-2 flex items-center gap-2 text-xs font-bold text-emerald-700 bg-emerald-50 px-3 py-1.5 rounded-lg border border-emerald-200';
                allocationIcon.textContent = '✓';
                allocationMessage.textContent = 'টাকা বণ্টন সম্পন্ন হয়েছে এবং মোট খরচের সাথে সম্পূর্ণ মিলেছে।';
            } else {
                const diff = (amount - total).toFixed(2);
                allocationStatus.className = 'mt-2 flex items-center gap-2 text-xs font-bold text-rose-700 bg-rose-50 px-3 py-1.5 rounded-lg border border-rose-200';
                allocationIcon.textContent = '⚠️';
                allocationMessage.textContent = `মোট টাকার সাথে অমিল রয়েছে (পার্থক্য: ৳${diff})। সমান ভাগ করতে "সমান ভাগ করুন" বাটনে চাপ দিন।`;
            }
        }

        // Event listeners
        expenseType.addEventListener('change', () => {
            toggleExpenseType();
            if (expenseType.value === 'fixed') {
                const checkedBoxes = [...memberCheckboxes].filter(cb => cb.checked);
                if (checkedBoxes.length === 0) {
                    memberCheckboxes.forEach(cb => cb.checked = true);
                }
                distributeAmount();
            }
        });

        amountInput.addEventListener('input', () => {
            if (expenseType.value === 'fixed') {
                distributeAmount();
            }
        });

        memberCheckboxes.forEach(cb => {
            cb.addEventListener('change', () => {
                const card = cb.closest('.member-card');
                const input = card.querySelector('[data-member-share]');
                input.disabled = !cb.checked;
                if (!cb.checked) {
                    input.value = '0.00';
                }
                distributeAmount();
            });
        });

        memberShares.forEach(input => {
            input.addEventListener('input', updateAllocation);
        });

        if (btnSelectAll) {
            btnSelectAll.addEventListener('click', () => {
                memberCheckboxes.forEach(cb => {
                    cb.checked = true;
                    const input = cb.closest('.member-card').querySelector('[data-member-share]');
                    if (input) input.disabled = false;
                });
                distributeAmount();
            });
        }

        if (btnDeselectAll) {
            btnDeselectAll.addEventListener('click', () => {
                memberCheckboxes.forEach(cb => {
                    cb.checked = false;
                    const input = cb.closest('.member-card').querySelector('[data-member-share]');
                    if (input) {
                        input.value = '0.00';
                        input.disabled = true;
                    }
                });
                updateAllocation();
            });
        }

        if (btnSplitEvenly) {
            btnSplitEvenly.addEventListener('click', distributeAmount);
        }

        form.addEventListener('submit', (e) => {
            if (expenseType.value === 'fixed') {
                const checkedBoxes = [...memberCheckboxes].filter(cb => cb.checked);
                if (checkedBoxes.length === 0) {
                    e.preventDefault();
                    if (window.toast) window.toast.error('শেয়ার খরচের জন্য অন্তত একজন মেম্বার সিলেক্ট করুন।', 'মেম্বার নির্বাচন করুন');
                    else alert('শেয়ার খরচের জন্য অন্তত একজন মেম্বার সিলেক্ট করুন।');
                    return;
                }

                let total = 0;
                memberShares.forEach(input => {
                    const cb = input.closest('.member-card').querySelector('[data-member-checkbox]');
                    if (cb && cb.checked && !input.disabled) {
                        total += parseFloat(input.value || 0);
                    }
                });
                const amount = parseFloat(amountInput.value || 0);

                if (Math.abs(total - amount) > 0.01) {
                    e.preventDefault();
                    updateAllocation();
                    if (window.toast) window.toast.error('সব মেম্বারের অংশের মোট যোগফল অবশ্যই মোট খরচের সমান হতে হবে।', 'টাকার হিসাব মেলেনি');
                    else alert('সব মেম্বারের অংশের মোট যোগফল অবশ্যই মোট খরচের সমান হতে হবে।');
                }
            }
        });

        // Initialize state on load
        toggleExpenseType();
    </script>
</body>

</html>
