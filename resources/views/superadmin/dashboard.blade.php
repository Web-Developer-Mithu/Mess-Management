@php
    $siteBrand = \App\Models\SiteSetting::getCurrent();
    $brandName = $siteBrand->brand_name ?: 'Mess Manager';
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin Dashboard — {{ $brandName }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Sans+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Inter', 'Nikosh', 'NikoshBAN', 'SolaimanLipi', 'Noto Sans Bengali', system-ui, -apple-system, sans-serif;
        }

        .dashboard-mess-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(100%, 420px), 1fr));
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 antialiased selection:bg-indigo-500 selection:text-white">
    <div class="flex h-screen overflow-hidden bg-slate-50">
        <!-- Mobile Drawer Backdrop -->
        <div id="mobileSidebarBackdrop" onclick="toggleMobileSidebar(false)"
            class="fixed inset-0 z-30 bg-slate-900/60 backdrop-blur-xs hidden lg:hidden"></div>

        <!-- Sidebar -->
        <aside id="superAdminSidebar"
            class="fixed inset-y-0 left-0 z-40 flex w-64 shrink-0 -translate-x-full flex-col bg-slate-950 text-slate-200 shadow-2xl transition-transform duration-300 lg:static lg:z-20 lg:translate-x-0">
            <div
                class="absolute inset-0 bg-gradient-to-b from-slate-900 via-slate-900 to-indigo-950/20 pointer-events-none">
            </div>

            <div class="relative z-10 flex flex-col h-full">
                <div class="flex items-center gap-3 border-b border-white/10 px-5 py-5">
                    <div class="relative h-10 w-10 shrink-0 overflow-hidden rounded-xl border border-white/10 bg-indigo-600 shadow-lg shadow-indigo-950/40">
                        <div class="flex h-full w-full items-center justify-center">
                            <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4M9 9v.01M9 12v.01M9 15v.01M9 18v.01" />
                            </svg>
                        </div>
                        @if ($siteBrand->brand_logo_src)
                            <img src="{{ $siteBrand->brand_logo_src }}" alt="{{ $brandName }}" onerror="this.remove()"
                                class="absolute inset-0 h-full w-full rounded-xl bg-slate-900 object-contain p-1">
                        @endif
                    </div>
                    <div class="min-w-0">
                        <div class="text-[10px] font-bold uppercase tracking-[0.18em] text-indigo-300">Super Admin</div>
                        <div class="truncate text-base font-bold tracking-tight text-white">{{ $brandName }}</div>
                    </div>
                </div>

                <nav aria-label="Super Admin navigation" class="flex-1 space-y-1 overflow-y-auto px-3 py-4">
                    <p class="px-3 pb-2 pt-1 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-500">Overview</p>
                    <a href="{{ route('superadmin.dashboard') }}"
                        aria-current="{{ request()->routeIs('superadmin.dashboard') ? 'page' : 'false' }}"
                        class="group flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('superadmin.dashboard') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        <span>সকল Mess</span>
                    </a>

                    <a href="{{ route('superadmin.activity.logs') }}"
                        aria-current="{{ request()->routeIs('superadmin.activity.logs') ? 'page' : 'false' }}"
                        class="group flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('superadmin.activity.logs') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Activity Log</span>
                    </a>

                    <p class="px-3 pb-2 pt-5 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-500">System</p>
                    <a href="{{ route('superadmin.hidden.items') }}"
                        aria-current="{{ request()->routeIs('superadmin.hidden.items') ? 'page' : 'false' }}"
                        class="group flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('superadmin.hidden.items') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Zm6.5 0a3 3 0 1 0 6 0 3 3 0 0 0-6 0Z" />
                        </svg>
                        <span>Hidden Items</span>
                    </a>

                    <a href="{{ route('superadmin.warnings') }}"
                        aria-current="{{ request()->routeIs('superadmin.warnings') ? 'page' : 'false' }}"
                        class="group flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('superadmin.warnings') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01M5.07 19h13.86a2 2 0 001.73-3L13.73 4a2 2 0 00-3.46 0L3.34 16a2 2 0 001.73 3z" />
                        </svg>
                        <span>Warning</span>
                    </a>

                    <p class="px-3 pb-2 pt-5 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-500">Management</p>
                    <a href="{{ route('superadmin.other-transactions.index') }}"
                        aria-current="{{ request()->routeIs('superadmin.other-transactions.*') ? 'page' : 'false' }}"
                        class="group flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('superadmin.other-transactions.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <span class="min-w-0 truncate">Transaction With Others</span>
                    </a>

                    <a href="{{ route('superadmin.writer-access.index') }}"
                        aria-current="{{ request()->routeIs('superadmin.writer-access.*') ? 'page' : 'false' }}"
                        class="group flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('superadmin.writer-access.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="m16 4 4 4M4 20l4-.8L19 8a2.8 2.8 0 0 0-4-4L4 15zM13.5 5.5l5 5" />
                        </svg>
                        <span>Writer Access</span>
                    </a>

                    <a href="{{ route('superadmin.bkash-agents.index') }}"
                        aria-current="{{ request()->routeIs('superadmin.bkash-agents.*') ? 'page' : 'false' }}"
                        class="group flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('superadmin.bkash-agents.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M3 7h18v13H3zM3 11h18M7 16h3M7 4h10" />
                        </svg>
                        <span>বিকাশ এজেন্ট হিসাব</span>
                    </a>

                    <p class="px-3 pb-2 pt-5 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-500">Configuration</p>
                    <a href="{{ route('superadmin.site.settings') }}"
                        aria-current="{{ request()->routeIs('superadmin.site.settings') ? 'page' : 'false' }}"
                        class="group flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('superadmin.site.settings') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Site Settings</span>
                    </a>
                </nav>

                <div class="border-t border-white/10 p-3">
                    <div class="rounded-xl border border-white/10 bg-white/[0.04] p-3">
                        <div class="flex items-center gap-3">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-indigo-500 text-sm font-bold text-white">
                                {{ mb_substr(auth()->user()->name, 0, 1) }}
                            </div>
                            <div class="min-w-0">
                                <div class="truncate text-sm font-semibold text-white">{{ auth()->user()->name }}</div>
                                <div class="truncate text-xs text-slate-400">{{ auth()->user()->email }}</div>
                            </div>
                        </div>
                        <div class="mt-3 flex items-center gap-2">
                            <a href="{{ route('account.password.edit') }}"
                                class="flex-1 rounded-lg px-2 py-2 text-center text-xs font-semibold text-slate-300 transition hover:bg-white/5 hover:text-white">
                                Password
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="rounded-lg border border-rose-400/20 bg-rose-400/10 px-3 py-2 text-xs font-semibold text-rose-300 transition hover:bg-rose-400/20">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="relative flex min-w-0 flex-1 flex-col overflow-hidden bg-slate-50 pb-16 lg:pb-0">
            <!-- Mobile App Top Bar -->
            <header class="sticky top-0 z-20 flex items-center justify-between border-b border-slate-200 bg-white px-4 py-3 shadow-sm lg:hidden">
                <button type="button" onclick="toggleMobileSidebar(true)"
                    class="inline-flex items-center justify-center rounded-lg p-2 text-slate-600 transition hover:bg-slate-100 hover:text-slate-900"
                    aria-label="Open Menu">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <div class="truncate px-2 text-sm font-bold text-slate-900">{{ $brandName }}</div>
                <a href="{{ route('superadmin.other-transactions.index') }}"
                    class="inline-flex items-center gap-1 rounded-lg bg-indigo-50 px-3 py-2 text-xs font-semibold text-indigo-700">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M3 7h18v13H3zM3 11h18M7 16h3M7 4h10" />
                    </svg>
                    হিসাব
                </a>
            </header>
            <header
                class="sticky top-0 z-10 hidden h-16 shrink-0 items-center justify-between border-b border-slate-200 bg-white px-6 shadow-sm lg:flex xl:px-8">
                <div>
                    <p class="text-xs font-medium text-slate-500">Super Admin <span class="px-1 text-slate-300">/</span> Overview</p>
                    <h2 class="text-sm font-bold text-slate-900">System Dashboard</h2>
                </div>
                <div class="flex items-center gap-3">
                    <span class="rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">Administrator</span>
                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-indigo-100 text-sm font-bold text-indigo-700">
                        {{ mb_substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div class="text-sm font-semibold text-slate-700">{{ auth()->user()->name }}</div>
                </div>
            </header>

            <div class="border-b border-slate-200 bg-white px-4 py-3 sm:px-6 lg:px-8">
                <div class="mx-auto flex max-w-7xl items-center gap-2 text-xs text-slate-600 sm:text-sm">
                    <span class="rounded-full bg-indigo-50 px-2.5 py-1 font-semibold text-indigo-700">Super Admin</span>
                    <span class="min-w-0 truncate">
                        {{ $siteBrand->developer_name ?: 'Md. Mithu Rahman' }} ·
                        {{ $siteBrand->developer_tagline ?: 'Smart Soft X InterX' }}
                    </span>
                </div>
            </div>

            <main class="flex-1 overflow-y-auto px-4 py-5 sm:px-6 lg:px-8 lg:py-7">
                <div class="mx-auto w-full max-w-7xl">
                <x-toast />

                <!-- Header Section -->
                <div class="mb-6 flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-6">
                    <div>
                        <p class="mb-1 text-xs font-bold uppercase tracking-[0.16em] text-indigo-600">Management</p>
                        <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Active Messes</h1>
                        <p class="mt-1 text-sm text-slate-500">মোট {{ $messes->count() }}টি mess পরিচালনা করুন</p>
                    </div>
                    <a href="{{ route('superadmin.messes.create') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4v16m8-8H4" />
                        </svg>
                        নতুন Mess তৈরি করুন
                    </a>
                </div>

                <!-- Stats Bar -->
                @php
                    $managerCount = $messes->filter(fn ($mess) => $mess->users->isNotEmpty())->count();
                @endphp
                <div class="mb-6 grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">
                    <div class="flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4" />
                            </svg>
                        </div>
                        <div>
                            <div class="text-2xl font-bold text-slate-900">{{ $messes->count() }}</div>
                            <div class="text-xs font-medium text-slate-500">মোট Mess</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M16 19h5v-1a4 4 0 0 0-5.3-3.8M16 19H8m8 0v-1a4 4 0 0 0-8 0v1m8-10a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm5 3a3 3 0 1 0-3-3" />
                            </svg>
                        </div>
                        <div>
                            <div class="text-2xl font-bold text-slate-900">{{ $messes->sum('members_count') }}</div>
                            <div class="text-xs font-medium text-slate-500">মোট সদস্য</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M16 20v-1.5a4.5 4.5 0 0 0-9 0V20m4.5-9a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm6-7.5a3.5 3.5 0 0 1 0 6.8M20 20v-1.5a4.5 4.5 0 0 0-3-4.25" />
                            </svg>
                        </div>
                        <div>
                            <div class="text-2xl font-bold text-slate-900">{{ $managerCount }}</div>
                            <div class="text-xs font-medium text-slate-500">Manager Accounts</div>
                        </div>
                    </div>
                </div>

                <!-- Mess Cards -->
                <div class="dashboard-mess-grid gap-4">
                    @forelse($messes as $mess)
                        @php $manager = $mess->users->first(); @endphp
                        <article class="flex flex-col rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-indigo-200 hover:shadow-md">

                            <!-- Mess Info -->
                            <div class="flex items-start justify-between gap-4">
                                <div class="flex min-w-0 items-start gap-3">
                                    <div class="relative flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-indigo-50 text-indigo-600">
                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4" />
                                        </svg>
                                        @if ($mess->logo)
                                            <img src="{{ asset('storage/' . $mess->logo) }}" alt="{{ $mess->name }} logo"
                                                onerror="this.remove()"
                                                class="absolute inset-0 h-full w-full object-cover">
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h3 class="truncate text-base font-bold text-slate-900">{{ $mess->name }}</h3>
                                            <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-700">Active</span>
                                        </div>
                                        <p class="mt-1 truncate text-sm text-slate-500">
                                        <svg class="w-3.5 h-3.5 inline mr-1 -mt-0.5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        {{ $mess->address ?? 'ঠিকানা দেওয়া হয়নি' }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Stats -->
                            <div class="mt-4 flex flex-wrap items-center gap-2">
                                <span class="inline-flex items-center gap-1.5 rounded-lg bg-slate-100 px-2.5 py-1.5 text-xs font-semibold text-slate-600">
                                    {{ $mess->members_count }} সদস্য
                                </span>
                                @if ($manager)
                                    <span class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-50 px-2.5 py-1.5 text-xs font-semibold text-emerald-700">
                                        Manager আছে
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-lg bg-amber-50 px-2.5 py-1.5 text-xs font-semibold text-amber-700">
                                        Manager নেই
                                    </span>
                                @endif
                            </div>

                            <!-- Manager Info -->
                            @if ($manager)
                                <div class="mt-3 flex items-center gap-3 rounded-xl border border-slate-100 bg-slate-50 p-3">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-xs font-bold text-indigo-700">
                                        {{ mb_substr($manager->name, 0, 1) }}
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                        Manager Account</div>
                                        <div class="truncate text-sm font-semibold text-slate-800">{{ $manager->name }}</div>
                                        <div class="truncate text-xs text-slate-500">{{ $manager->email }}</div>
                                    </div>
                                    <a href="{{ route('superadmin.users.password.edit', $manager) }}"
                                        class="shrink-0 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-indigo-200 hover:text-indigo-700">Password</a>
                                </div>
                            @endif

                            <!-- Actions -->
                            <div class="mt-4 flex flex-wrap gap-2 border-t border-slate-100 pt-4">
                                <a href="{{ route('superadmin.messes.edit', $mess) }}"
                                    class="inline-flex min-w-[145px] flex-1 items-center justify-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-xs font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.5-8.5a2.121 2.121 0 113 3L12 15l-4 1 1-4 7.5-7.5z" />
                                    </svg>
                                    নাম ও Logo Edit করুন
                                </a>
                                @if ($manager)
                                    <form class="min-w-[180px] flex-1" action="{{ route('superadmin.impersonate', $mess->id) }}" method="POST">
                                        @csrf
                                        <button id="login-mess-{{ $mess->id }}" type="submit"
                                            class="flex w-full items-center justify-center gap-2 rounded-lg bg-indigo-600 px-3 py-2.5 text-xs font-semibold text-white transition hover:bg-indigo-700">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                                            </svg>
                                            ১ ক্লিকে Mess-এ প্রবেশ করুন
                                        </button>
                                    </form>
                                @endif

                                <form class="min-w-[160px] flex-1" action="{{ route('superadmin.messes.deactivate', $mess) }}" method="POST"
                                    onsubmit="return confirm('{{ $mess->name }} inactive করবেন? সব data সংরক্ষিত থাকবে।')">
                                    @csrf
                                    <button id="deactivate-mess-{{ $mess->id }}" type="submit"
                                        class="flex w-full items-center justify-center gap-2 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2.5 text-xs font-semibold text-rose-700 transition hover:bg-rose-100">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                        Mess Inactive করুন
                                    </button>
                                </form>
                            </article>
                    @empty
                        <div
                            class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center sm:p-14">
                            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600">
                                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-700">কোনো Mess পাওয়া যায়নি</h3>
                            <p class="text-slate-500 mt-2 mb-6">নতুন একটি Mess তৈরি করে শুরু করুন</p>
                            <a href="{{ route('superadmin.messes.create') }}"
                                class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-6 py-3 text-sm font-bold text-white">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4" />
                                </svg>
                                নতুন Mess তৈরি করুন
                            </a>
                        </div>
                    @endforelse
                </div>

                @if ($inactiveMesses->isNotEmpty())
                    <section class="mt-8 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h2 class="text-lg font-bold text-slate-900">Inactive Messes</h2>
                                <p class="mt-1 text-sm text-slate-500">Inactive করলে কোনো member, meal, expense বা
                                    payment data মুছে যায় না।</p>
                            </div>
                            <span
                                class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">{{ $inactiveMesses->count() }}
                                Inactive</span>
                        </div>
                        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                            @foreach ($inactiveMesses as $inactiveMess)
                                <div
                                    class="flex items-center justify-between gap-3 rounded-2xl border border-red-200 bg-red-50 p-4">
                                    <div class="min-w-0">
                                        <p class="truncate font-black text-red-900">{{ $inactiveMess->name }}</p>
                                        <p class="mt-1 text-xs text-red-700">{{ $inactiveMess->members_count }}
                                            members · Inactive</p>
                                    </div>
                                    <form action="{{ route('superadmin.messes.activate', $inactiveMess) }}"
                                        method="POST">
                                        @csrf
                                        <button type="submit"
                                            class="whitespace-nowrap rounded-lg bg-emerald-600 px-3 py-2 text-xs font-bold text-white hover:bg-emerald-500">Activate</button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif

                <x-developer-card />
                </div>
            </main>
        </div>
    </div>

    <!-- Mobile App Bottom Navigation -->
    <nav class="lg:hidden fixed bottom-0 inset-x-0 z-30 bg-white border-t border-slate-200 px-2 py-1.5 flex items-center justify-around shadow-lg">
        <a href="{{ route('superadmin.dashboard') }}"
            class="flex flex-col items-center gap-0.5 px-3 py-1 rounded-xl text-indigo-600 font-semibold text-[11px]">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            <span>Messes</span>
        </a>
        <a href="{{ route('superadmin.other-transactions.index') }}"
            class="flex flex-col items-center gap-0.5 px-3 py-1 rounded-xl text-slate-600 hover:text-indigo-600 font-semibold text-[11px]">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            <span>Transactions</span>
        </a>
        <a href="{{ route('superadmin.activity.logs') }}"
            class="flex flex-col items-center gap-0.5 px-3 py-1 rounded-xl text-slate-600 hover:text-indigo-600 font-semibold text-[11px]">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>Activity</span>
        </a>
        <button type="button" onclick="toggleMobileSidebar(true)"
            class="flex flex-col items-center gap-0.5 px-3 py-1 rounded-xl text-slate-600 hover:text-indigo-600 font-semibold text-[11px]">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <span>Menu</span>
        </button>
    </nav>

    <script>
        function toggleMobileSidebar(open) {
            const sidebar = document.getElementById('superAdminSidebar');
            const backdrop = document.getElementById('mobileSidebarBackdrop');
            if (open) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }
        }
    </script>
</body>

</html>
