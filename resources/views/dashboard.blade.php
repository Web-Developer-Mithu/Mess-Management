@php
    $siteBrand = \App\Models\SiteSetting::getCurrent();
    $brandName = $siteBrand->brand_name ?: 'Mess Manager';
    $brandLogo = $siteBrand->brand_logo_src ?: asset('icons/mess-manager.svg');
@endphp
<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0f766e">
    <meta name="application-name" content="{{ $brandName }}">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="{{ $brandName }}">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <link rel="manifest" href="{{ route('pwa.webmanifest') }}?v={{ optional($siteBrand->updated_at)->timestamp ?? time() }}">
    <link rel="icon" href="{{ $brandLogo }}?v={{ optional($siteBrand->updated_at)->timestamp ?? time() }}">
    <link rel="apple-touch-icon" href="{{ $brandLogo }}?v={{ optional($siteBrand->updated_at)->timestamp ?? time() }}">
    <title>{{ $mess->name ?? 'মেস ড্যাশবোর্ড' }} | {{ $brandName }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .mess-live-scene {
            position: relative;
            min-height: 190px;
            overflow: hidden;
            isolation: isolate;
            background: linear-gradient(160deg, #fff7ed, #ffedd5 55%, #fed7aa);
        }

        .mess-live-scene::after {
            content: '';
            position: absolute;
            inset: auto 0 0;
            height: 34%;
            background: repeating-linear-gradient(90deg, rgba(120, 53, 15, .08) 0 2px, transparent 2px 42px);
            transform: skewY(-2deg);
            z-index: -1;
        }

        .scene-table {
            position: absolute;
            left: 28%;
            right: 8%;
            bottom: 28px;
            height: 18px;
            border-radius: 999px;
            background: #92400e;
            box-shadow: 0 18px 0 -5px #78350f;
        }

        .scene-diner {
            position: absolute;
            bottom: 47px;
            font-size: 42px;
            filter: drop-shadow(0 7px 3px rgba(120, 53, 15, .22));
            animation: diner-breathe 2.6s ease-in-out infinite;
        }

        .scene-diner.one {
            left: 42%;
        }

        .scene-diner.two {
            left: 62%;
            animation-delay: .7s;
        }

        .scene-diner.three {
            right: 8%;
            animation-delay: 1.3s;
        }

        .scene-bowl {
            position: absolute;
            left: 53%;
            bottom: 45px;
            width: 35px;
            height: 15px;
            border-radius: 0 0 20px 20px;
            background: #f8fafc;
            border: 2px solid #cbd5e1;
        }

        .scene-cook {
            position: absolute;
            left: 8%;
            bottom: 34px;
            font-size: 58px;
            filter: drop-shadow(0 8px 3px rgba(120, 53, 15, .25));
            animation: cook-breathe 2.8s ease-in-out infinite;
        }

        .scene-pot {
            position: absolute;
            left: 18%;
            bottom: 43px;
            width: 76px;
            height: 34px;
            border-radius: 0 0 30px 30px;
            background: linear-gradient(#64748b, #1e293b);
            border: 2px solid #94a3b8;
        }

        .scene-pot::before {
            content: '';
            position: absolute;
            left: -7px;
            right: -7px;
            top: -8px;
            height: 12px;
            border-radius: 50%;
            background: #334155;
            border: 2px solid #94a3b8;
        }

        .scene-fire {
            position: absolute;
            left: 24%;
            bottom: 22px;
            width: 38px;
            height: 34px;
            border-radius: 50% 50% 45% 45%;
            background: radial-gradient(circle at 50% 80%, #fef08a 0 15%, #fb923c 35%, #ef4444 65%, transparent 70%);
            animation: fire-flicker .55s infinite alternate;
        }

        .scene-steam {
            position: absolute;
            left: 24%;
            bottom: 83px;
            width: 18px;
            height: 55px;
            border-left: 4px solid rgba(255, 255, 255, .65);
            border-radius: 50%;
            filter: blur(2px);
            animation: scene-steam 2.8s infinite ease-out;
        }

        .scene-spoon {
            position: absolute;
            left: 23%;
            bottom: 72px;
            width: 5px;
            height: 52px;
            border-radius: 5px;
            background: #e2e8f0;
            transform-origin: bottom;
            animation: spoon-stir 1.8s infinite ease-in-out;
        }

        /* REALISTIC LIVE MESS ANIMATION SYSTEM */
        .mess-live-scene-container {
            position: relative;
            height: 156px;
            min-height: 156px;
            max-height: 156px;
            overflow: hidden;
            border-radius: 1rem;
            background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 45%, #fed7aa 100%);
            border: 1px solid rgba(245, 158, 11, 0.25);
            box-shadow: 0 4px 15px -3px rgba(245, 158, 11, 0.08), inset 0 1px 0 rgba(255, 255, 255, 0.7);
        }

        .scene-pane {
            display: none;
            position: absolute;
            inset: 0;
            opacity: 0;
            transition: opacity 0.35s ease;
        }

        .scene-pane.active {
            display: flex;
            opacity: 1;
        }

        /* Kitchen Stove & Flame */
        .flame-particle {
            transform-origin: bottom center;
            animation: flame-pulse 0.45s infinite alternate ease-in-out;
        }
        .flame-particle.delay-1 { animation-delay: 0.15s; }
        .flame-particle.delay-2 { animation-delay: 0.3s; }

        @keyframes flame-pulse {
            0% { transform: scale(0.88, 0.9) skewX(-2deg); filter: drop-shadow(0 0 3px #f97316); }
            100% { transform: scale(1.12, 1.25) skewX(3deg); filter: drop-shadow(0 0 7px #ef4444); }
        }

        /* Chef Stirring Motion */
        .chef-arm-stirring {
            transform-origin: 56px 60px;
            animation: chef-stir-loop 1.8s infinite ease-in-out;
        }
        @keyframes chef-stir-loop {
            0% { transform: rotate(0deg); }
            25% { transform: rotate(4deg) translate(1px, -1px); }
            50% { transform: rotate(-3deg) translate(-2px, 1px); }
            75% { transform: rotate(5deg) translate(1px, -2px); }
            100% { transform: rotate(0deg); }
        }

        .chef-body-breath {
            transform-origin: bottom center;
            animation: chef-breath 3.2s infinite ease-in-out;
        }
        @keyframes chef-breath {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-2px); }
        }

        /* Multi-layered Realistic Steam */
        .steam-puff-1 { animation: steam-rise-1 2.4s infinite ease-out; }
        .steam-puff-2 { animation: steam-rise-2 2.7s infinite ease-out 0.8s; }
        .steam-puff-3 { animation: steam-rise-3 3.1s infinite ease-out 1.5s; }

        @keyframes steam-rise-1 {
            0% { opacity: 0; transform: translateY(0) scale(0.6); }
            30% { opacity: 0.75; }
            100% { opacity: 0; transform: translateY(-38px) translateX(6px) scale(1.4); }
        }
        @keyframes steam-rise-2 {
            0% { opacity: 0; transform: translateY(0) scale(0.5); }
            30% { opacity: 0.7; }
            100% { opacity: 0; transform: translateY(-42px) translateX(-7px) scale(1.5); }
        }
        @keyframes steam-rise-3 {
            0% { opacity: 0; transform: translateY(0) scale(0.7); }
            40% { opacity: 0.8; }
            100% { opacity: 0; transform: translateY(-44px) translateX(5px) scale(1.6); }
        }

        /* Human Diner Eating & Chewing Animations */
        .diner-eating-motion {
            transform-origin: bottom center;
            animation: diner-eating-cycle 2.4s infinite ease-in-out;
        }

        @keyframes diner-eating-cycle {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            28% { transform: translateY(1.5px) rotate(1deg); } /* lean down towards food */
            55% { transform: translateY(-2px) rotate(-1deg); } /* lift head to chew */
            80% { transform: translateY(0px) rotate(0.5deg); }
        }

        .arm-eating-spoon {
            transform-origin: 46px 14px;
            animation: spoon-to-mouth-motion 2.4s infinite ease-in-out;
        }

        @keyframes spoon-to-mouth-motion {
            0%, 100% { transform: rotate(0deg) translate(0, 0); } /* resting at bowl */
            28% { transform: rotate(-8deg) translate(-1px, 2px); } /* scooping food */
            55% { transform: rotate(28deg) translate(2px, -8px); } /* lifting spoon to mouth */
            75% { transform: rotate(22deg) translate(2px, -6px); } /* eating bite */
        }

        /* Mini Steam Rising from Member Food Plates */
        .steam-mini-1 { animation: steam-mini-rise 2.1s infinite ease-out; }
        .steam-mini-2 { animation: steam-mini-rise 2.4s infinite ease-out 0.8s; }

        @keyframes steam-mini-rise {
            0% { opacity: 0; transform: translateY(0) scale(0.5); }
            35% { opacity: 0.8; }
            100% { opacity: 0; transform: translateY(-14px) translateX(3px) scale(1.3); }
        }

        .warning-pulse {
            animation: warning-pulse 1.8s ease-in-out infinite;
        }

        @keyframes warning-pulse {

            0%,
            100% {
                box-shadow: 0 0 0 0 rgba(239, 68, 68, .22);
            }

            50% {
                box-shadow: 0 0 0 8px rgba(239, 68, 68, 0);
            }
        }

        @media (max-width: 640px) {
            .scene-cook {
                left: 3%;
                font-size: 44px;
            }

            .scene-pot {
                left: 13%;
            }

            .scene-table {
                left: 24%;
            }

            .scene-diner {
                font-size: 32px;
            }

            .scene-diner.one {
                left: 38%;
            }

            .scene-diner.two {
                left: 58%;
            }

            .scene-cook-mini { left: 4%; font-size: 26px; bottom: 6px; }
            .scene-pot-mini { left: 18%; width: 34px; height: 14px; bottom: 12px; }
            .scene-fire-mini { left: 21%; width: 16px; height: 12px; bottom: 2px; }
            .scene-steam-mini { left: 21%; bottom: 24px; height: 18px; }
            .scene-spoon-mini { left: 20%; bottom: 18px; height: 16px; }
            .scene-table-mini { left: 34%; right: 2%; bottom: 8px; }
            .scene-diner-mini.one { left: 40%; font-size: 20px; bottom: 12px; }
            .scene-diner-mini.two { left: 58%; font-size: 20px; bottom: 12px; }
            .scene-diner-mini.three { left: 76%; font-size: 20px; bottom: 12px; }
            .scene-diner-mini.four { display: none; }
            .scene-bowl-mini { left: 49%; width: 14px; height: 7px; bottom: 12px; }
            .scene-bowl-mini.two { display: none; }
        }

        @media (prefers-reduced-motion: reduce) {
            .mess-live-scene *,
            .mess-live-scene-top * {
                animation: none;
            }
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 antialiased selection:bg-emerald-500 selection:text-white">

    <x-toast />

    @php
        $activePopup = session('login_popup') ?? session('impersonation_popup');
    @endphp

    @if ($activePopup)
        <style>
            @keyframes loginPopupFade {
                from {
                    opacity: 0;
                }

                to {
                    opacity: 1;
                }
            }

            @keyframes loginPopupSlide {
                from {
                    opacity: 0;
                    transform: translateY(-28px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            @keyframes loginPopupZoom {
                from {
                    opacity: 0;
                    transform: scale(.82);
                }

                to {
                    opacity: 1;
                    transform: scale(1);
                }
            }

            @keyframes loginPopupBounce {
                0% {
                    opacity: 0;
                    transform: scale(.72);
                }

                65% {
                    opacity: 1;
                    transform: scale(1.04);
                }

                100% {
                    transform: scale(1);
                }
            }

            .login-popup-fade {
                animation: loginPopupFade .45s ease-out both;
            }

            .login-popup-slide {
                animation: loginPopupSlide .5s cubic-bezier(.16, 1, .3, 1) both;
            }

            .login-popup-zoom {
                animation: loginPopupZoom .45s cubic-bezier(.16, 1, .3, 1) both;
            }

            .login-popup-bounce {
                animation: loginPopupBounce .7s cubic-bezier(.16, 1, .3, 1) both;
            }

            @media (prefers-reduced-motion: reduce) {

                .login-popup-fade,
                .login-popup-slide,
                .login-popup-zoom,
                .login-popup-bounce {
                    animation: none;
                }
            }
        </style>
        <div id="impersonation-popup"
            class="fixed inset-0 z-[99990] flex items-center justify-center bg-slate-950/55 p-4 backdrop-blur-sm">
            <div
                class="login-popup-{{ $activePopup['animation'] ?? 'zoom' }} relative w-full max-w-md overflow-hidden rounded-3xl bg-white shadow-2xl ring-1 ring-white/60">
                <div class="bg-gradient-to-br from-amber-500 via-orange-500 to-rose-500 px-6 pb-8 pt-7 text-white">
                    <button type="button" id="close-impersonation-popup" aria-label="Close popup"
                        class="absolute right-4 top-4 rounded-lg p-2 text-white/80 transition hover:bg-white/20 hover:text-white">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white/20 text-3xl shadow-lg">
                        👁</div>
                    <p class="mt-5 text-xs font-black uppercase tracking-[0.22em] text-white/75">
                        {{ session('login_popup') ? 'Login Message' : 'Super Admin View Mode' }}
                    </p>
                    <h2 class="mt-1 text-2xl font-black">
                        {{ session('login_popup') ? 'স্বাগতম' : 'Mess-এ প্রবেশ করেছেন' }}</h2>
                </div>
                <div class="space-y-3 px-6 py-6 text-slate-700">
                    <p class="whitespace-pre-line text-sm leading-6">{{ $activePopup['message'] ?? '' }}</p>
                    <p class="text-xs text-slate-500">আপনি এখন
                        <strong>{{ $activePopup['mess_name'] ?? 'Mess' }}</strong> mess-এর dashboard দেখছেন।
                    </p>
                    <div class="rounded-2xl bg-orange-50 px-4 py-3 text-sm text-orange-900">
                        <strong>Manager:</strong> {{ $activePopup['manager_name'] ?? auth()->user()->name }}
                    </div>
                    @if (session('impersonation_popup'))
                        <p class="text-xs text-slate-500">কাজ শেষে উপরের “Return to Super Admin” button ব্যবহার করে ফিরে
                            আসুন।</p>
                    @endif
                    <button type="button" id="continue-impersonation"
                        class="w-full rounded-xl bg-slate-900 px-4 py-3 text-sm font-bold text-white transition hover:bg-orange-600">Continue
                        to Dashboard</button>
                </div>
                <!-- Duration Progress Bar -->
                <div class="h-1.5 w-full bg-slate-100">
                    <div id="popup-progress" class="h-full bg-emerald-500 transition-all ease-linear" style="width: 100%;"></div>
                </div>
            </div>
        </div>
        <script>
            (() => {
                const popup = document.getElementById('impersonation-popup');
                const content = popup?.querySelector('div.relative');
                
                const close = () => {
                    if (!popup) return;
                    if (content) {
                        content.classList.add('scale-95', 'opacity-0', 'transition-all', 'duration-300');
                    }
                    popup.classList.add('opacity-0', 'transition-opacity', 'duration-300');
                    setTimeout(() => popup.remove(), 300);
                };

                document.getElementById('close-impersonation-popup')?.addEventListener('click', close);
                document.getElementById('continue-impersonation')?.addEventListener('click', close);
                popup?.addEventListener('click', event => {
                    if (event.target === popup) close();
                });
                
                const durationSeconds = Number(@json($activePopup['duration'] ?? 6));
                const durationMs = (durationSeconds > 0 ? durationSeconds : 6) * 1000;
                
                const progressBar = document.getElementById('popup-progress');
                if (progressBar) {
                    requestAnimationFrame(() => {
                        requestAnimationFrame(() => {
                            progressBar.style.transitionDuration = `${durationMs}ms`;
                            progressBar.style.width = '0%';
                        });
                    });
                }
                
                window.setTimeout(close, durationMs);
            })();
        </script>
    @endif


    {{-- Impersonation Banner --}}
    @if (session('impersonate_by'))
        <div
            class="fixed top-0 left-0 right-0 z-50 bg-gradient-to-r from-amber-500 to-orange-500 text-white px-6 py-2.5 flex items-center justify-between shadow-lg shadow-amber-500/30">
            <div class="flex items-center gap-3 text-sm font-semibold">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                <span>Super Admin view mode</span>
            </div>
            <form method="POST" action="{{ route('stop.impersonating') }}">
                @csrf
                <button type="submit"
                    class="flex items-center gap-2 bg-white/20 hover:bg-white/30 text-white text-xs font-bold px-4 py-1.5 rounded-full transition-all border border-white/30 hover:border-white/50">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 17l-5-5m0 0l5-5m-5 5h12" />
                    </svg>
                    Return to Super Admin
                </button>
            </form>
        </div>
    @endif

    <div
        class="flex overflow-hidden bg-slate-50 {{ session('impersonate_by') ? 'h-[calc(100vh-44px)] mt-[44px]' : 'h-screen' }}">
        <!-- Sidebar -->
        <aside
            class="w-72 shrink-0 bg-slate-900 text-slate-200 flex flex-col transition-all duration-300 relative z-20 shadow-2xl">
            <!-- decorative gradient -->
            <div
                class="absolute inset-0 bg-gradient-to-b from-slate-900 via-slate-900 to-emerald-950/20 pointer-events-none">
            </div>

            @php
                $siteBrand = \App\Models\SiteSetting::getCurrent();
                $systemBrandName = $siteBrand->brand_name ?: 'Mess Manager';
            @endphp
            <div class="relative z-10 flex flex-col h-full">
                <div class="border-b border-white/10 p-6 flex items-center gap-3">
                    @if ($siteBrand->brand_logo_src)
                        <img src="{{ $siteBrand->brand_logo_src }}" alt="{{ $systemBrandName }}"
                            class="w-10 h-10 rounded-xl object-contain bg-white/10 p-1 shadow-lg shadow-emerald-500/30 border border-white/10 shrink-0">
                    @else
                        <div
                            class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center shadow-lg shadow-emerald-500/30 shrink-0">
                            <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                    @endif
                    <div class="min-w-0">
                        <div class="text-[10px] font-bold uppercase tracking-[0.2em] text-emerald-400">Admin Panel</div>
                        <div class="text-xl font-black text-white tracking-tight truncate">{{ $systemBrandName }}</div>
                    </div>
                </div>

                @php
                    $todayDate = now()->toDateString();
                    $weekStart = now()->startOfWeek()->toDateString();
                    $currentMonth = now()->format('Y-m');
                @endphp
                <nav class="flex-1 space-y-1.5 p-4 overflow-y-auto custom-scrollbar">
                    <a href="{{ route('dashboard') }}"
                        class="group flex items-center gap-3 rounded-xl bg-emerald-500/10 border border-emerald-500/20 px-4 py-3.5 font-semibold text-emerald-400 shadow-inner transition-all hover:bg-emerald-500/20">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('mess.settings') }}"
                        class="group flex items-center gap-3 rounded-xl px-4 py-3.5 text-slate-400 transition-all hover:bg-white/5 hover:text-white">
                        <svg class="w-5 h-5 text-slate-500 group-hover:text-emerald-400 transition-colors"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 7a2 2 0 012-2h12a2 2 0 012 2v10a2 2 0 01-2 2H6a2 2 0 01-2-2V7zm4 4h8m-8 4h5" />
                        </svg>
                        <span>Badge Setup</span>
                    </a>
                    <a href="{{ route('menus.weekly') }}"
                        class="group flex items-center gap-3 rounded-xl px-4 py-3.5 text-slate-400 transition-all hover:bg-white/5 hover:text-white">
                        <svg class="w-5 h-5 text-slate-500 group-hover:text-emerald-400 transition-colors"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3M5 11h14M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z" />
                        </svg>
                        <span>Weekly Menu</span>
                    </a>
                    <a href="{{ route('members.index') }}"
                        class="group flex items-center gap-3 rounded-xl px-4 py-3.5 text-slate-400 transition-all hover:bg-white/5 hover:text-white">
                        <svg class="w-5 h-5 text-slate-500 group-hover:text-emerald-400 transition-colors"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <span>Members</span>
                    </a>
                    <a href="{{ route('meals.daily.board') }}"
                        class="group flex items-center gap-3 rounded-xl px-4 py-3.5 text-slate-400 transition-all hover:bg-white/5 hover:text-white">
                        <span class="text-lg">🍽️</span>
                        <span>ডেইলি মিল বোর্ড</span>
                    </a>
                    <a href="{{ route('meals.schedules.index') }}"
                        class="group flex items-center gap-3 rounded-xl px-4 py-3.5 text-slate-400 transition-all hover:bg-white/5 hover:text-white">
                        <span class="text-lg">⏰</span>
                        <span>মিল শিডিউল ও কাট-অফ</span>
                    </a>
                    <a href="{{ route('meals.create') }}"
                        class="group flex items-center gap-3 rounded-xl px-4 py-3.5 text-slate-400 transition-all hover:bg-white/5 hover:text-white">
                        <svg class="w-5 h-5 text-slate-500 group-hover:text-emerald-400 transition-colors"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                        </svg>
                        <span>মিল এন্ট্রি</span>
                    </a>
                    <a href="{{ route('expenses.create') }}"
                        class="group flex items-center gap-3 rounded-xl px-4 py-3.5 text-slate-400 transition-all hover:bg-white/5 hover:text-white">
                        <svg class="w-5 h-5 text-slate-500 group-hover:text-emerald-400 transition-colors"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                        <span>Expenses</span>
                    </a>
                    <a href="{{ route('payments.index') }}"
                        class="group flex items-center justify-between rounded-xl px-4 py-3.5 text-slate-400 transition-all hover:bg-white/5 hover:text-white">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-slate-500 group-hover:text-emerald-400 transition-colors"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                            </svg>
                            <span>পেমেন্ট খাতা</span>
                        </div>
                        <span class="text-[10px] bg-emerald-500/20 text-emerald-400 font-bold px-1.5 py-0.5 rounded">Ledger</span>
                    </a>

                    <a href="{{ route('bazar.index') }}"
                        class="group flex items-center justify-between rounded-xl px-4 py-3.5 text-slate-400 transition-all hover:bg-white/5 hover:text-white">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-slate-500 group-hover:text-amber-400 transition-colors"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <span>বাজারের ফর্দ</span>
                        </div>
                        @if (isset($pendingBazarCount) && $pendingBazarCount > 0)
                            <span class="text-[10px] bg-amber-500/20 text-amber-400 font-bold px-1.5 py-0.5 rounded">{{ $pendingBazarCount }} বাকি</span>
                        @endif
                    </a>

                    <a href="{{ route('notices.index') }}"
                        class="group flex items-center justify-between rounded-xl px-4 py-3.5 text-slate-400 transition-all hover:bg-white/5 hover:text-white">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-slate-500 group-hover:text-rose-400 transition-colors"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            <span>নোটিশ বোর্ড</span>
                        </div>
                    </a>

                    <a href="{{ route('inventory.index') }}"
                        class="group flex items-center justify-between rounded-xl px-4 py-3.5 text-slate-400 transition-all hover:bg-white/5 hover:text-white">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-slate-500 group-hover:text-cyan-400 transition-colors"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                            <span>স্টক খাতা</span>
                        </div>
                        @if (isset($lowStockCount) && $lowStockCount > 0)
                            <span class="text-[10px] bg-rose-500/20 text-rose-400 font-bold px-1.5 py-0.5 rounded">{{ $lowStockCount }} শেষ</span>
                        @endif
                    </a>

                    <!-- Premium Report Center (Sidebar) -->
                    <div x-data="{ expanded: false }" class="rounded-2xl border border-slate-700/50 bg-gradient-to-b from-slate-800/80 to-slate-900/80 p-1 shadow-lg backdrop-blur-xl">
                        <button @click="expanded = !expanded" type="button" class="flex w-full items-center justify-between rounded-xl px-3 py-3 text-left transition-all hover:bg-slate-700/50">
                            <div class="flex items-center gap-3">
                                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-500/20 text-indigo-400">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <div>
                                    <span class="block text-sm font-bold text-slate-200">Report Center</span>
                                    <span class="block text-[10px] text-slate-400 uppercase tracking-widest">All Analytics</span>
                                </div>
                            </div>
                            <svg class="h-5 w-5 text-slate-400 transition-transform duration-300" :class="expanded ? 'rotate-180 text-indigo-400' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        
                        <div x-show="expanded" x-collapse.duration.300ms class="px-2 pb-2 pt-1">
                            <div class="space-y-1 rounded-xl bg-slate-900/50 p-2 border border-slate-800/50">
                                <a href="{{ route('reports.index', ['type' => 'daily', 'date' => $todayDate]) }}"
                                    class="group flex items-center justify-between rounded-lg px-3 py-2 text-sm font-medium text-slate-300 transition-all hover:bg-sky-500/10 hover:text-sky-300">
                                    <div class="flex items-center gap-2">
                                        <div class="h-1.5 w-1.5 rounded-full bg-sky-500"></div>
                                        <span>Daily Report</span>
                                    </div>
                                    <span class="opacity-0 group-hover:opacity-100 transition-opacity text-[10px] bg-sky-500/20 text-sky-300 px-1.5 py-0.5 rounded">View</span>
                                </a>
                                
                                <a href="{{ route('reports.index', ['type' => 'weekly', 'week_start' => $weekStart]) }}"
                                    class="group flex items-center justify-between rounded-lg px-3 py-2 text-sm font-medium text-slate-300 transition-all hover:bg-violet-500/10 hover:text-violet-300">
                                    <div class="flex items-center gap-2">
                                        <div class="h-1.5 w-1.5 rounded-full bg-violet-500"></div>
                                        <span>Weekly Report</span>
                                    </div>
                                    <span class="opacity-0 group-hover:opacity-100 transition-opacity text-[10px] bg-violet-500/20 text-violet-300 px-1.5 py-0.5 rounded">View</span>
                                </a>
                                
                                <a href="{{ route('reports.index', ['type' => 'monthly', 'month' => $currentMonth]) }}"
                                    class="group flex items-center justify-between rounded-lg px-3 py-2 text-sm font-medium text-slate-300 transition-all hover:bg-emerald-500/10 hover:text-emerald-300">
                                    <div class="flex items-center gap-2">
                                        <div class="h-1.5 w-1.5 rounded-full bg-emerald-500"></div>
                                        <span>Monthly Report</span>
                                    </div>
                                    <span class="opacity-0 group-hover:opacity-100 transition-opacity text-[10px] bg-emerald-500/20 text-emerald-300 px-1.5 py-0.5 rounded">View</span>
                                </a>

                                <div class="my-1 border-t border-slate-700/50"></div>

                                <a href="{{ route('reports.expenses', ['type' => 'monthly', 'month' => $currentMonth]) }}"
                                    class="group flex items-center justify-between rounded-lg bg-orange-500/5 px-3 py-2 text-sm font-medium text-orange-200 transition-all hover:bg-orange-500/20 hover:text-white">
                                    <div class="flex items-center gap-2">
                                        <svg class="h-3.5 w-3.5 text-orange-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span>Expense Details</span>
                                    </div>
                                    <span class="opacity-100 text-[10px] bg-orange-500/20 text-orange-300 px-1.5 py-0.5 rounded">PDF/Edit</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </nav>

                <div class="p-4 border-t border-white/10">
                    <div class="rounded-2xl border border-white/10 bg-black/20 p-4 backdrop-blur-sm">
                        <div class="text-[10px] uppercase tracking-[0.25em] text-slate-400">Current Month
                        </div>
                        <div class="mt-1 text-lg font-bold text-white">
                            {{ date('F Y', strtotime($selectedMonth)) }}
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden bg-slate-100 relative">

            <!-- Top Navigation -->
            <header
                class="h-20 flex-shrink-0 bg-white/80 backdrop-blur-xl border-b border-slate-200/60 px-8 flex items-center justify-between sticky top-0 z-10 shadow-sm shadow-slate-200/50">
                <div class="flex items-center gap-4">
                    <h2 class="text-xl font-bold text-slate-800">Overview</h2>
                </div>

                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-3 pl-4 border-l border-slate-200">
                        <div
                            class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold shadow-inner">
                            {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                        </div>
                        <div class="hidden md:block">
                            <div class="text-sm font-bold text-slate-700">
                                {{ auth()->user()->name ?? 'Admin' }}</div>
                            <div class="text-xs text-slate-500">
                                {{ auth()->user()->email ?? 'admin@mess.com' }}</div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" class="ml-2">
                            @csrf
                            <button type="submit"
                                class="p-2 text-slate-400 hover:text-red-500 transition-colors rounded-lg hover:bg-red-50"
                                title="Logout">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                            </button>
                        </form>
                        <a href="{{ route('account.password.edit') }}"
                            class="rounded-lg p-2 text-slate-400 hover:bg-indigo-50 hover:text-indigo-600"
                            title="Change password">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </a>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto p-3 lg:p-4 custom-scrollbar">

                <!-- 1. LIVE MESS ANIMATION BANNER WITH REALISTIC SCENES & TIME TABLE -->
                <section class="mb-2.5 rounded-2xl bg-white p-2.5 shadow-sm border border-slate-200/80">
                    <!-- Top control strip of animation -->
                    <div class="mb-2 flex flex-wrap items-center justify-between gap-2 px-1">
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-emerald-600 to-teal-600 px-2.5 py-0.5 text-[10px] font-black uppercase tracking-wider text-white shadow-xs">
                                <span class="h-1.5 w-1.5 rounded-full bg-white animate-ping"></span>
                                <span>লাইভ মেস দৃশ্য</span>
                            </span>
                            <span id="anim-live-status-badge" class="rounded-lg bg-slate-100 px-2.5 py-0.5 text-xs font-bold text-slate-700 border border-slate-200/80 flex items-center gap-1.5">
                                <span id="anim-status-indicator" class="h-2 w-2 rounded-full {{ $animationState['status'] === 'cooking' ? 'bg-amber-500 animate-pulse' : ($animationState['status'] === 'dining' ? 'bg-emerald-500 animate-pulse' : 'bg-slate-400') }}"></span>
                                <span id="anim-status-text">{{ $animationState['message'] }}</span>
                            </span>
                        </div>

                        <div class="flex items-center gap-1.5 flex-wrap">
                            <!-- Quick Preview Toggles -->
                            <div class="flex items-center rounded-lg bg-slate-100 p-0.5 text-[11px] font-bold text-slate-600">
                                <button type="button" onclick="switchAnimationScene('auto')" id="btn-scene-auto"
                                    class="rounded-md px-2 py-0.5 transition {{ ($animationState['preview_mode'] ?? 'auto') === 'auto' ? 'bg-white text-slate-900 shadow-2xs font-black' : 'hover:text-slate-900' }}">
                                    অটো
                                </button>
                                <button type="button" onclick="switchAnimationScene('cooking')" id="btn-scene-cooking"
                                    class="rounded-md px-2 py-0.5 transition {{ ($animationState['preview_mode'] ?? 'auto') === 'cook' ? 'bg-white text-amber-800 shadow-2xs font-black' : 'hover:text-amber-800' }}">
                                    রান্না
                                </button>
                                <button type="button" onclick="switchAnimationScene('dining')" id="btn-scene-dining"
                                    class="rounded-md px-2 py-0.5 transition {{ ($animationState['preview_mode'] ?? 'auto') === 'dine' ? 'bg-white text-emerald-800 shadow-2xs font-black' : 'hover:text-emerald-800' }}">
                                    ডাইনিং টেবিল
                                </button>
                                <button type="button" onclick="switchAnimationScene('idle')" id="btn-scene-idle"
                                    class="rounded-md px-2 py-0.5 transition {{ ($animationState['preview_mode'] ?? 'auto') === 'idle' ? 'bg-white text-slate-900 shadow-2xs font-black' : 'hover:text-slate-900' }}">
                                    অবসর
                                </button>
                            </div>

                            <!-- Open Time Table Modal Button -->
                            <button type="button" onclick="openTimetableModal()"
                                class="inline-flex items-center gap-1.5 rounded-lg border border-indigo-200 bg-indigo-50/80 px-2.5 py-1 text-xs font-bold text-indigo-700 shadow-2xs hover:bg-indigo-100 hover:border-indigo-300 transition">
                                <svg class="h-3.5 w-3.5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>এনিমেশন টাইম টেবিল</span>
                            </button>
                        </div>
                    </div>

                    <!-- Animation Viewport Screen -->
                    <div class="mess-live-scene-container relative">

                        <!-- SCENE 1: REALISTIC CHEF COOKING SCENE -->
                        <div id="scene-pane-cooking" class="scene-pane {{ $animationState['status'] === 'cooking' ? 'active' : '' }} items-center justify-between px-4 sm:px-10">
                            <!-- Background Kitchen Elements -->
                            <div class="absolute inset-0 bg-[radial-gradient(#f97316_1px,transparent_1px)] [background-size:16px_16px] opacity-10 pointer-events-none"></div>

                            <!-- Left: Chef Cooking Area -->
                            <div class="relative z-10 flex items-center gap-3 sm:gap-6">
                                <!-- Realistic Vector Chef SVG -->
                                <div class="relative w-24 sm:w-28 h-28 shrink-0 chef-body-breath">
                                    <svg viewBox="0 0 120 120" class="w-full h-full drop-shadow-md">
                                        <!-- Chef Shadow -->
                                        <ellipse cx="60" cy="114" rx="30" ry="5" fill="#000000" opacity="0.15" />
                                        
                                        <!-- Chef Coat / Body -->
                                        <path d="M40 70 L40 112 L80 112 L80 70 C75 64 45 64 40 70 Z" fill="#ffffff" stroke="#cbd5e1" stroke-width="1.5" />
                                        <!-- Red Neckerchief / Scarf -->
                                        <path d="M52 64 L60 74 L68 64 C64 61 56 61 52 64 Z" fill="#ef4444" />
                                        <circle cx="60" cy="74" r="2.5" fill="#dc2626" />

                                        <!-- Coat Double-breasted Buttons -->
                                        <circle cx="53" cy="80" r="1.8" fill="#1e293b" />
                                        <circle cx="67" cy="80" r="1.8" fill="#1e293b" />
                                        <circle cx="53" cy="90" r="1.8" fill="#1e293b" />
                                        <circle cx="67" cy="90" r="1.8" fill="#1e293b" />
                                        <circle cx="53" cy="100" r="1.8" fill="#1e293b" />
                                        <circle cx="67" cy="100" r="1.8" fill="#1e293b" />

                                        <!-- Apron Strings -->
                                        <line x1="42" y1="88" x2="78" y2="88" stroke="#e2e8f0" stroke-width="1" />

                                        <!-- Chef Head & Face -->
                                        <circle cx="60" cy="48" r="14" fill="#fed7aa" />
                                        <!-- Ears -->
                                        <circle cx="46" cy="48" r="3" fill="#fdba74" />
                                        <circle cx="74" cy="48" r="3" fill="#fdba74" />
                                        <!-- Eyes -->
                                        <circle cx="55" cy="46" r="1.6" fill="#1e293b" />
                                        <circle cx="65" cy="46" r="1.6" fill="#1e293b" />
                                        <path d="M53 43 Q55 42 57 43" stroke="#475569" stroke-width="1" fill="none" />
                                        <path d="M63 43 Q65 42 67 43" stroke="#475569" stroke-width="1" fill="none" />
                                        <!-- Nose -->
                                        <path d="M60 46 L60 50 L58 50" stroke="#fb923c" stroke-width="1.2" fill="none" />
                                        <!-- Friendly Mustache & Smile -->
                                        <path d="M53 53 Q57 56 60 53 Q63 56 67 53" fill="#475569" />
                                        <path d="M56 55 Q60 58 64 55" stroke="#ef4444" stroke-width="1" fill="none" />

                                        <!-- Chef Toque Blanche (Hat) -->
                                        <!-- Hat base band -->
                                        <path d="M48 38 L72 38 L71 33 L49 33 Z" fill="#f8fafc" stroke="#94a3b8" stroke-width="1.2" />
                                        <!-- Hat Puffs -->
                                        <path d="M49 33 C42 26 44 14 53 14 C56 10 64 10 67 14 C76 14 78 26 71 33 Z" fill="#ffffff" stroke="#94a3b8" stroke-width="1.2" />
                                        <!-- Hat pleat shadow lines -->
                                        <path d="M54 18 Q55 26 55 33" stroke="#e2e8f0" stroke-width="1" />
                                        <path d="M60 14 Q60 25 60 33" stroke="#e2e8f0" stroke-width="1" />
                                        <path d="M66 18 Q65 26 65 33" stroke="#e2e8f0" stroke-width="1" />

                                        <!-- Left Arm (Holding table/counter) -->
                                        <path d="M40 73 Q32 85 36 98" stroke="#ffffff" stroke-width="6" stroke-linecap="round" fill="none" />
                                        <circle cx="36" cy="98" r="3.5" fill="#fed7aa" />

                                        <!-- Right Arm (Stirring spoon) -->
                                        <g class="chef-arm-stirring">
                                            <path d="M80 73 Q92 84 96 90" stroke="#ffffff" stroke-width="6" stroke-linecap="round" fill="none" />
                                            <circle cx="96" cy="90" r="3.5" fill="#fed7aa" />
                                            <!-- Wooden Ladle/Spoon -->
                                            <path d="M96 90 L110 99" stroke="#b45309" stroke-width="3" stroke-linecap="round" />
                                            <ellipse cx="112" cy="100" rx="4" ry="2.5" fill="#92400e" transform="rotate(25 112 100)" />
                                        </g>
                                    </svg>
                                </div>

                                <!-- Gas Stove, Steaming Pot & Flame Station -->
                                <div class="relative w-28 sm:w-36 h-28 flex flex-col items-center justify-end pb-2">
                                    <!-- Steam Particles rising from pot -->
                                    <div class="absolute -top-1 left-1/2 -translate-x-1/2 w-16 h-16 pointer-events-none">
                                        <!-- Steam Layer 1 -->
                                        <div class="steam-puff-1 absolute left-4 top-6 w-3.5 h-10 rounded-full border-l-2 border-white/80 blur-xs"></div>
                                        <!-- Steam Layer 2 -->
                                        <div class="steam-puff-2 absolute left-7 top-4 w-4 h-12 rounded-full border-l-2 border-white/75 blur-xs"></div>
                                        <!-- Steam Layer 3 -->
                                        <div class="steam-puff-3 absolute left-10 top-7 w-3 h-9 rounded-full border-l-2 border-white/70 blur-xs"></div>
                                    </div>

                                    <!-- Cooking Stockpot SVG -->
                                    <div class="relative z-10 w-24 sm:w-28 h-14">
                                        <svg viewBox="0 0 100 50" class="w-full h-full drop-shadow-sm">
                                            <!-- Pot Handles -->
                                            <path d="M12 16 C6 16 6 26 12 26" stroke="#475569" stroke-width="3.5" fill="none" stroke-linecap="round" />
                                            <path d="M88 16 C94 16 94 26 88 26" stroke="#475569" stroke-width="3.5" fill="none" stroke-linecap="round" />
                                            <!-- Pot Body -->
                                            <path d="M14 12 L86 12 L82 44 C82 47 78 49 70 49 L30 49 C22 49 18 47 18 44 Z" fill="url(#potGrad)" stroke="#334155" stroke-width="1.5" />
                                            <!-- Pot Rim / Soup inside -->
                                            <ellipse cx="50" cy="12" rx="36" ry="6" fill="#ca8a04" stroke="#475569" stroke-width="1.5" />
                                            <ellipse cx="50" cy="12" rx="32" ry="4" fill="#eab308" />
                                            <!-- Stew bubbling details -->
                                            <circle cx="42" cy="12" r="1.5" fill="#fef08a" />
                                            <circle cx="56" cy="13" r="1.8" fill="#fef08a" />
                                            <circle cx="62" cy="11" r="1.2" fill="#fef08a" />
                                            <!-- Pot Metallic Highlight -->
                                            <path d="M25 18 L25 44" stroke="#ffffff" stroke-width="2" opacity="0.3" stroke-linecap="round" />
                                            <defs>
                                                <linearGradient id="potGrad" x1="0" y1="0" x2="1" y2="0">
                                                    <stop offset="0%" stop-color="#475569" />
                                                    <stop offset="35%" stop-color="#94a3b8" />
                                                    <stop offset="65%" stop-color="#64748b" />
                                                    <stop offset="100%" stop-color="#334155" />
                                                </linearGradient>
                                            </defs>
                                        </svg>
                                    </div>

                                    <!-- Gas Stove Cooktop & Animated Flames -->
                                    <div class="relative w-full flex flex-col items-center">
                                        <!-- Animated Gas Flame -->
                                        <div class="flex items-end justify-center gap-1.5 h-4 mb-0.5">
                                            <div class="flame-particle w-2.5 h-3.5 rounded-full bg-gradient-to-t from-blue-600 via-amber-400 to-red-500"></div>
                                            <div class="flame-particle delay-1 w-3.5 h-4.5 rounded-full bg-gradient-to-t from-blue-500 via-amber-300 to-orange-500"></div>
                                            <div class="flame-particle delay-2 w-2.5 h-3.5 rounded-full bg-gradient-to-t from-blue-600 via-amber-400 to-red-500"></div>
                                        </div>

                                        <!-- Stove Counter Base -->
                                        <div class="w-full h-3 rounded-md bg-gradient-to-r from-slate-700 via-slate-600 to-slate-800 border border-slate-900/60 shadow-xs flex items-center justify-around px-3">
                                            <div class="w-2 h-2 rounded-full bg-red-500 shadow-2xs"></div>
                                            <div class="w-1.5 h-1.5 rounded-full bg-slate-400"></div>
                                            <div class="w-1.5 h-1.5 rounded-full bg-slate-400"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Right: Chef Kitchen Prep Counter & Menu Info -->
                            <div class="relative z-10 flex flex-col items-end text-right">
                                <div class="rounded-xl bg-white/90 backdrop-blur-xs px-3 py-1.5 border border-amber-200/80 shadow-xs max-w-[200px] sm:max-w-xs">
                                    <div class="flex items-center justify-end gap-1.5 text-xs font-black text-amber-900">
                                        <svg class="h-4 w-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343a7.975 7.975 0 012.344 5.657c0 2.122-.843 4.14-2.343 5.657z" />
                                        </svg>
                                        <span>{{ $animationState['meal'] ?: 'রান্নার পর্ব' }} চলছে</span>
                                    </div>
                                    <p class="text-[11px] text-slate-600 font-medium truncate mt-0.5">
                                        {{ auth()->user()->mess?->dining_scene_message ?: 'গরম গরম খাবার তৈরি হচ্ছে, কিছুক্ষণের মধ্যেই খাবার প্রস্তুত হবে!' }}
                                    </p>
                                </div>
                                <div class="mt-1.5 flex items-center gap-1 text-[10px] font-bold text-amber-800/80">
                                    <span class="inline-block h-1.5 w-1.5 rounded-full bg-amber-500 animate-ping"></span>
                                    <span>শেফ নিয়মিত রান্নায় ব্যস্ত</span>
                                </div>
                            </div>
                        </div>

                        <!-- SCENE 2: DYNAMIC DINING TABLE WITH REALISTIC HUMAN MEMBERS -->
                        <div id="scene-pane-dining" class="scene-pane {{ $animationState['status'] === 'dining' ? 'active' : '' }} flex-col justify-between p-2">
                            <!-- Dining Scene Header Text -->
                            <div class="flex items-center justify-between px-2 text-[11px]">
                                <div class="flex items-center gap-1.5">
                                    <span class="flex h-4 w-4 items-center justify-center rounded-full bg-emerald-600 text-white font-black text-[9px]">🍽️</span>
                                    <strong class="font-black text-slate-800">{{ $animationState['meal'] ?: 'খাবারের সময়' }}</strong>
                                    <span class="text-slate-500 font-medium hidden sm:inline">• মেম্বাররা ডাইনিং টেবিলে খাবার গ্রহণ করছেন</span>
                                </div>
                                <span class="rounded-full bg-emerald-100 text-emerald-800 font-extrabold px-2 py-0.5 text-[10px] border border-emerald-200 shadow-2xs">
                                    মোট {{ count($rows) }} জন মেম্বার টেবিলে উপস্থিত
                                </span>
                            </div>

                            <!-- Dining Table Environment with Realistic Diners -->
                            <div class="relative w-full flex-1 flex items-end overflow-x-auto custom-scrollbar px-2 pb-0.5">
                                <div class="min-w-full flex items-end justify-center gap-3 sm:gap-5">
                                    @php
                                        $shirtColors = [
                                            ['shirt' => '#2563eb', 'collar' => '#1d4ed8'], // Blue
                                            ['shirt' => '#059669', 'collar' => '#047857'], // Emerald
                                            ['shirt' => '#d97706', 'collar' => '#b45309'], // Amber
                                            ['shirt' => '#7c3aed', 'collar' => '#6d28d9'], // Purple
                                            ['shirt' => '#e11d48', 'collar' => '#be123c'], // Rose
                                            ['shirt' => '#0891b2', 'collar' => '#0e7490'], // Cyan
                                            ['shirt' => '#475569', 'collar' => '#334155'], // Slate
                                        ];
                                    @endphp

                                    @forelse ($rows as $memberRow)
                                        @php
                                            $shirt = $shirtColors[$loop->index % count($shirtColors)];
                                            $shortName = \Illuminate\Support\Str::limit(explode(' ', $memberRow['name'])[0], 8, '');
                                            $delay = ($loop->index % 5) * 0.45;
                                        @endphp
                                        <div class="human-diner-seat flex flex-col items-center shrink-0 relative"
                                            title="{{ $memberRow['name'] }} — {{ $memberRow['mess_role'] ?? 'মেম্বার' }} ({{ $memberRow['meals'] }} মিল)">
                                            
                                            <!-- Human Diner Body (Avatar Head + Animated Torso + Eating Arm) -->
                                            <div class="diner-eating-motion relative flex flex-col items-center" style="animation-delay: {{ $delay }}s;">
                                                
                                                <!-- Chair Back behind member -->
                                                <div class="absolute -top-1 w-10 h-10 rounded-t-xl bg-amber-900/40 border border-amber-950/30 -z-10 shadow-2xs"></div>

                                                <!-- Profile Avatar Head -->
                                                <div class="relative w-9 h-9 rounded-full ring-2 ring-white shadow-md overflow-hidden bg-slate-200 z-10">
                                                    <img src="{{ $memberRow['avatar_url'] }}" alt="{{ $memberRow['name'] }}"
                                                        class="w-full h-full object-cover"
                                                        onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($memberRow['name']) }}&background=0f172a&color=38bdf8&bold=true';">
                                                    <!-- Subtle highlight ring -->
                                                    <div class="absolute inset-0 rounded-full border border-black/10 pointer-events-none"></div>
                                                </div>

                                                <!-- Vector Body & Eating Arms SVG -->
                                                <div class="relative w-12 h-8 -mt-1 z-10">
                                                    <svg viewBox="0 0 60 40" class="w-full h-full drop-shadow-sm">
                                                        <!-- Neck -->
                                                        <rect x="25" y="0" width="10" height="5" fill="#fbcfe8" />
                                                        
                                                        <!-- Torso / Shoulders -->
                                                        <path d="M12 8 Q30 4 48 8 L46 38 L14 38 Z" fill="{{ $shirt['shirt'] }}" />
                                                        <!-- Collar -->
                                                        <path d="M22 6 L30 15 L38 6 L33 5 L30 9 L27 5 Z" fill="{{ $shirt['collar'] }}" />
                                                        <circle cx="30" cy="20" r="1.5" fill="#ffffff" opacity="0.8" />
                                                        <circle cx="30" cy="28" r="1.5" fill="#ffffff" opacity="0.8" />

                                                        <!-- Left Arm (Resting on table) -->
                                                        <path d="M14 10 Q6 22 10 32" stroke="{{ $shirt['shirt'] }}" stroke-width="4.5" stroke-linecap="round" fill="none" />
                                                        <circle cx="10" cy="32" r="3" fill="#fed7aa" />

                                                        <!-- Right Arm & Spoon (Animated eating motion) -->
                                                        <g class="arm-eating-spoon" style="animation-delay: {{ $delay }}s;">
                                                            <path d="M46 10 Q54 20 48 30" stroke="{{ $shirt['shirt'] }}" stroke-width="4.5" stroke-linecap="round" fill="none" />
                                                            <circle cx="48" cy="30" r="3" fill="#fed7aa" />
                                                            <!-- Spoon -->
                                                            <path d="M48 30 L40 33" stroke="#94a3b8" stroke-width="2" stroke-linecap="round" />
                                                            <ellipse cx="38" cy="33.5" rx="3" ry="2" fill="#cbd5e1" />
                                                        </g>
                                                    </svg>
                                                </div>
                                            </div>

                                            <!-- Member Tableware (Plate with Steaming Food & Glass) positioned right at table edge -->
                                            <div class="relative z-20 flex items-center justify-center gap-1 -mt-2">
                                                <!-- Steaming Plate of Food -->
                                                <div class="relative flex items-center justify-center">
                                                    <!-- Mini steam rising from plate -->
                                                    <div class="absolute -top-3.5 left-1/2 -translate-x-1/2 w-4 h-4 pointer-events-none">
                                                        <div class="steam-mini-1 absolute left-1 top-1 w-1 h-3 rounded-full border-l border-white/80 blur-2xs" style="animation-delay: {{ $delay }}s;"></div>
                                                        <div class="steam-mini-2 absolute left-2.5 top-0.5 w-1 h-3.5 rounded-full border-l border-white/70 blur-2xs" style="animation-delay: {{ $delay + 0.5 }}s;"></div>
                                                    </div>

                                                    <!-- Plate & Rice/Curry Dish -->
                                                    <div class="w-7 h-4 rounded-full bg-white border border-amber-900/30 shadow-xs flex items-center justify-center p-0.5">
                                                        <div class="w-5 h-2.5 rounded-full bg-gradient-to-r from-amber-200 via-yellow-100 to-amber-300 border border-amber-400/50 flex items-center justify-center">
                                                            <span class="text-[7px] leading-none">🍚</span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Water Glass -->
                                                <div class="w-2.5 h-3 rounded-xs bg-sky-200/80 border border-sky-400/60 shadow-2xs flex items-end p-0.5">
                                                    <div class="w-full h-1.5 bg-sky-400/80 rounded-2xs"></div>
                                                </div>
                                            </div>

                                            <!-- Diner Name Badge -->
                                            <span class="mt-1 max-w-[58px] truncate rounded-full bg-white/95 px-1.5 py-0.5 text-[9px] font-black text-slate-800 border border-slate-200 shadow-2xs text-center z-20">
                                                {{ $shortName }}
                                            </span>
                                        </div>
                                    @empty
                                        <div class="text-xs text-slate-500 font-bold py-6">টেবিলে কোনো মেম্বার পাওয়া যায়নি।</div>
                                    @endforelse
                                </div>
                            </div>

                            <!-- Polished Wooden Communal Table Surface -->
                            <div class="w-full h-3.5 rounded-lg bg-gradient-to-r from-amber-900 via-amber-800 to-amber-950 border-t-2 border-amber-700/60 shadow-md flex items-center justify-around px-4 relative z-30">
                                <div class="h-0.5 w-1/3 bg-amber-600/30 rounded-full"></div>
                                <div class="flex items-center gap-2">
                                    <span class="text-[9px] text-amber-300/80 font-bold tracking-widest uppercase">DINING TABLE</span>
                                </div>
                                <div class="h-0.5 w-1/3 bg-amber-600/30 rounded-full"></div>
                            </div>
                        </div>

                        <!-- SCENE 3: MESS LOUNGE / IDLE SCENE -->
                        <div id="scene-pane-idle" class="scene-pane {{ $animationState['status'] === 'idle' ? 'active' : '' }} items-center justify-between px-6 sm:px-12 bg-gradient-to-r from-slate-50 via-amber-50/40 to-slate-100">
                            <div class="flex items-center gap-4">
                                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-100 text-amber-800 text-xl font-bold shadow-xs border border-amber-200">
                                    ☕
                                </div>
                                <div>
                                    <h4 class="text-sm font-black text-slate-800">মেস অবসর সময় (Lounge Hours)</h4>
                                    <p class="text-xs text-slate-500 font-medium">রান্নাঘর এই মুহূর্তে পরিষ্কার ও প্রস্তুত। পরবর্তী মিলের সময়সূচী নির্ধারিত রয়েছে।</p>
                                </div>
                            </div>

                            <div class="rounded-xl border border-slate-200 bg-white/90 px-3 py-2 text-right shadow-2xs">
                                <span class="text-[10px] font-bold text-slate-400 block uppercase">বর্তমান সময়</span>
                                <span id="dhaka-live-clock" class="text-sm font-black text-slate-900 font-mono">{{ $animationState['currentTime'] }}</span>
                            </div>
                        </div>

                    </div>
                </section>

                <!-- 2. COMPACT TOP COMMAND BAR: Mess Info, Month Picker & Ultra-Slim KPI Cards -->
                <div class="mb-2.5 rounded-2xl bg-white px-3.5 py-2.5 shadow-sm border border-slate-200/80">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5">
                        <div class="flex items-center gap-3">
                            @if ($currentMess = auth()->user()->mess)
                                @if ($currentMess->logo)
                                    <img src="{{ asset('storage/' . $currentMess->logo) }}" alt="{{ $currentMess->name }}"
                                        class="h-9 w-9 rounded-xl object-cover bg-slate-100 p-0.5 ring-1 ring-slate-200 shadow-xs shrink-0">
                                @else
                                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-900 text-emerald-400 font-black text-sm shadow-xs shrink-0">
                                        🏢
                                    </div>
                                @endif
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h1 class="text-base sm:text-lg font-black text-slate-900 tracking-tight leading-none">
                                            {{ $currentMess->name }}
                                        </h1>
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 animate-pulse"></span> লাইভ
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-2 mt-0.5 text-xs text-slate-500">
                                        <span>ম্যানেজার: <strong class="text-slate-700">{{ auth()->user()->name }}</strong></span>
                                        <a href="{{ route('mess.settings') }}" class="text-emerald-600 hover:text-emerald-700 hover:underline text-[11px] font-bold flex items-center gap-0.5">
                                            ⚙️ লোগো ও নাম পরিবর্তন
                                        </a>
                                    </div>
                                </div>
                            @else
                                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-900 text-emerald-400 font-black text-sm shadow-xs shrink-0">
                                    🏢
                                </div>
                                <h1 class="text-base sm:text-lg font-black text-slate-900 tracking-tight leading-none">
                                    Mess Dashboard
                                </h1>
                            @endif
                        </div>

                        <!-- Month Selector & Closing Controls -->
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <form method="GET" class="flex items-center gap-1 bg-slate-50 border border-slate-200 rounded-lg p-0.5">
                                <input type="month" name="month" value="{{ $selectedMonth }}"
                                    class="rounded border-0 bg-transparent px-2 py-0.5 text-xs font-bold text-slate-800 outline-none">
                                <button type="submit"
                                    class="rounded bg-slate-900 px-2 py-0.5 text-xs font-bold text-white hover:bg-emerald-600 transition">
                                    Apply
                                </button>
                            </form>

                            @if ($isMonthClosed)
                                <div class="flex items-center gap-1">
                                    <span class="rounded-lg bg-amber-100 border border-amber-300 px-2 py-0.5 text-xs font-black text-amber-900 flex items-center gap-1 shadow-2xs">
                                        <svg class="h-3.5 w-3.5 text-amber-800" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                        </svg>
                                        <span>ক্লোজড</span>
                                    </span>
                                    <form method="POST" action="{{ route('mess.reopen.month') }}" class="inline" onsubmit="return confirm('এই মাসের হিসাব পুনরায় আনলক করতে চান?');">
                                        @csrf
                                        <input type="hidden" name="month" value="{{ $selectedMonth }}">
                                        <button type="submit" class="rounded-lg border border-slate-200 bg-white p-1 text-slate-600 hover:bg-slate-50 shadow-2xs" title="আনলক করুন">
                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            @else
                                <form method="POST" action="{{ route('mess.close.month') }}" class="inline" onsubmit="return confirm('আপনি কি নিশ্চিত এই মাসের হিসাব চূড়ান্ত ক্লোজিং করতে চান?');">
                                    @csrf
                                    <input type="hidden" name="month" value="{{ $selectedMonth }}">
                                    <button type="submit" class="rounded-lg border border-slate-200 bg-slate-100 hover:bg-slate-200 px-2.5 py-1 text-xs font-bold text-slate-700 transition flex items-center gap-1 shadow-2xs">
                                        <svg class="h-3.5 w-3.5 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                        </svg>
                                        <span>মাস ক্লোজিং</span>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <!-- 4 ULTRA-SLIM COMPACT STAT METRIC CHIPS (ছোট ও স্লিম করা হয়েছে) -->
                    <div class="mt-2 grid grid-cols-2 lg:grid-cols-4 gap-2 border-t border-slate-100/90 pt-2">
                        <!-- মোট মিল -->
                        <div class="flex items-center justify-between gap-1.5 rounded-xl bg-slate-50/90 border border-slate-200/80 px-2.5 py-1 hover:bg-white hover:border-slate-300 transition shadow-2xs">
                            <div class="flex items-center gap-1.5 min-w-0">
                                <span class="flex h-5 w-5 items-center justify-center rounded bg-sky-100 text-sky-700 shrink-0">
                                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </span>
                                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-tight truncate">মোট মিল (Total Meals)</span>
                            </div>
                            <div class="flex items-baseline gap-1 shrink-0">
                                <span class="text-xs sm:text-sm font-black text-slate-900 leading-none">{{ number_format($totalMeals, 1) }}</span>
                                @if($mealComparison['hasPrevData'] && $mealComparison['totalMealsDiff'] != 0)
                                    <span class="text-[9px] font-bold {{ $mealComparison['totalMealsDiff'] > 0 ? 'text-sky-600' : 'text-slate-400' }}">
                                        {{ $mealComparison['totalMealsDiff'] > 0 ? '+' : '' }}{{ number_format($mealComparison['totalMealsDiff'], 1) }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- মোট খরচ -->
                        <div class="flex items-center justify-between gap-1.5 rounded-xl bg-slate-50/90 border border-slate-200/80 px-2.5 py-1 hover:bg-white hover:border-slate-300 transition shadow-2xs">
                            <div class="flex items-center gap-1.5 min-w-0">
                                <span class="flex h-5 w-5 items-center justify-center rounded bg-amber-100 text-amber-700 shrink-0">
                                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                </span>
                                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-tight truncate">মোট খরচ</span>
                            </div>
                            <div class="flex items-baseline gap-1 shrink-0">
                                <span class="text-xs sm:text-sm font-black text-slate-900 leading-none">৳{{ number_format($totalExpenses, 0) }}</span>
                                <span class="text-[9px] text-slate-400 hidden xl:inline font-medium">({{ number_format($mealExpenses, 0) }})</span>
                            </div>
                        </div>

                        <!-- মোট জমা -->
                        <div class="flex items-center justify-between gap-1.5 rounded-xl bg-slate-50/90 border border-slate-200/80 px-2.5 py-1 hover:bg-white hover:border-slate-300 transition shadow-2xs">
                            <div class="flex items-center gap-1.5 min-w-0">
                                <span class="flex h-5 w-5 items-center justify-center rounded bg-emerald-100 text-emerald-700 shrink-0">
                                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                    </svg>
                                </span>
                                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-tight truncate">মোট জমা</span>
                            </div>
                            <div class="shrink-0">
                                <span class="text-xs sm:text-sm font-black text-emerald-700 leading-none">৳{{ number_format($totalPayments, 0) }}</span>
                            </div>
                        </div>

                        <!-- মিল রেট -->
                        <div class="flex items-center justify-between gap-1.5 rounded-xl bg-slate-50/90 border border-slate-200/80 px-2.5 py-1 hover:bg-white hover:border-slate-300 transition shadow-2xs">
                            <div class="flex items-center gap-1.5 min-w-0">
                                <span class="flex h-5 w-5 items-center justify-center rounded bg-indigo-100 text-indigo-700 shrink-0">
                                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                </span>
                                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-tight truncate">মিল রেট</span>
                            </div>
                            <div class="flex items-baseline gap-1 shrink-0">
                                <span class="text-xs sm:text-sm font-black text-indigo-700 leading-none">৳{{ number_format($mealRate, 2) }}</span>
                                @if($mealComparison['hasPrevData'])
                                    <span class="text-[9px] font-bold {{ $mealComparison['mealRateDiff'] <= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                        {{ $mealComparison['mealRateDiff'] <= 0 ? '↓' : '↑' }}{{ number_format(abs($mealComparison['mealRateDiff']), 2) }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ACTIVE NOTICES (Inline strip if any) -->
                @if (isset($activeNotices) && $activeNotices->isNotEmpty())
                    <div class="mb-3 space-y-1.5">
                        @foreach ($activeNotices as $notice)
                            <div class="flex items-center justify-between gap-2 rounded-xl border {{ $notice->priority === 'urgent' ? 'border-red-300 bg-red-50 text-red-950' : 'border-blue-200 bg-blue-50 text-blue-950' }} px-3 py-2 text-xs">
                                <div class="flex items-center gap-2 truncate">
                                    @if($notice->priority === 'urgent')
                                        <svg class="h-4 w-4 text-red-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>
                                    @else
                                        <svg class="h-4 w-4 text-blue-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                                        </svg>
                                    @endif
                                    <strong class="font-black truncate">{{ $notice->title }}</strong>
                                    <span class="text-slate-600 truncate hidden sm:inline">- {{ \Illuminate\Support\Str::limit($notice->content, 90) }}</span>
                                </div>
                                <a href="{{ route('notices.index') }}" class="shrink-0 font-bold text-indigo-600 hover:underline">
                                    নোটিশ →
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- BALANCE ALERT BANNER (If any member balance is under threshold) -->
                @if (isset($balanceAlertMembers) && $balanceAlertMembers->isNotEmpty())
                    <div class="mb-3 rounded-2xl border border-amber-300 bg-amber-50/95 p-3.5 shadow-sm">
                        <div class="flex items-start gap-3">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-amber-200 text-amber-900">
                                <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <h2 class="font-black text-amber-950 text-xs sm:text-sm">Balance Alert</h2>
                                <p class="mt-0.5 text-xs font-semibold text-amber-900">{{ $balanceAlertComment ?: 'Please settle your balance.' }}</p>
                                <p class="mt-1 text-[11px] text-amber-800">
                                    নিচের {{ $balanceAlertMembers->count() }} জন সদস্যের balance ৳{{ number_format((float) ($mess->balance_alert_threshold ?? 0), 2) }}-এর নিচে:
                                </p>
                                <div class="mt-2 flex flex-wrap gap-1.5">
                                    @foreach ($balanceAlertMembers as $alertMember)
                                        <span class="rounded-full bg-white px-2.5 py-0.5 text-xs font-bold text-amber-900 ring-1 ring-amber-200 shadow-2xs">
                                            {{ $alertMember['name'] }}: ৳{{ number_format($alertMember['balance'], 2) }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- 2. QUICK ACTION TOOLBAR (Horizontal single-row strip) -->
                <div class="mb-3 flex items-center gap-1.5 overflow-x-auto pb-1 custom-scrollbar text-xs">
                    <a href="{{ route('members.create') }}"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-slate-900 px-3 py-1.5 font-bold text-white shadow-xs hover:bg-slate-800 transition shrink-0">
                        <svg class="h-3.5 w-3.5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                        <span>মেম্বার</span>
                    </a>
                    <a href="{{ route('meals.daily.board') }}"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-600 px-3 py-1.5 font-bold text-white shadow-xs hover:bg-indigo-500 transition shrink-0">
                        <span>🍽️ ডেইলি বোর্ড</span>
                    </a>
                    <a href="{{ route('meals.schedules.index') }}"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-amber-600 px-3 py-1.5 font-bold text-white shadow-xs hover:bg-amber-500 transition shrink-0">
                        <span>⏰ কাট-অফ টাইম</span>
                    </a>
                    <a href="{{ route('meals.create') }}"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-3 py-1.5 font-bold text-white shadow-xs hover:bg-emerald-500 transition shrink-0">
                        <svg class="h-3.5 w-3.5 text-emerald-100" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        <span>মিল এন্ট্রি</span>
                    </a>
                    <a href="{{ route('meals.bulk.create') }}"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-teal-600 px-3 py-1.5 font-bold text-white shadow-xs hover:bg-teal-500 transition shrink-0">
                        <svg class="h-3.5 w-3.5 text-teal-100" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                        <span>সবার মিল</span>
                    </a>
                    <a href="{{ route('expenses.create') }}"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-orange-600 px-3 py-1.5 font-bold text-white shadow-xs hover:bg-orange-500 transition shrink-0">
                        <svg class="h-3.5 w-3.5 text-orange-100" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>খরচ</span>
                    </a>
                    <a href="{{ route('payments.create') }}"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-sky-600 px-3 py-1.5 font-bold text-white shadow-xs hover:bg-sky-500 transition shrink-0">
                        <svg class="h-3.5 w-3.5 text-sky-100" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        <span>জমা</span>
                    </a>
                    <a href="{{ route('bazar.index') }}"
                        class="inline-flex items-center gap-1.5 rounded-xl border border-amber-300 bg-amber-50 px-3 py-1.5 font-bold text-amber-800 hover:bg-amber-100 transition shrink-0">
                        <svg class="h-3.5 w-3.5 text-amber-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <span>বাজার</span>
                        @if(isset($pendingBazarCount) && $pendingBazarCount > 0)<span class="rounded bg-amber-500 text-white px-1 py-0.2 text-[9px]">{{ $pendingBazarCount }}</span>@endif
                    </a>
                    <a href="{{ route('payments.index') }}"
                        class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-1.5 font-bold text-slate-700 hover:bg-slate-50 transition shrink-0">
                        <svg class="h-3.5 w-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>জমা খাতা</span>
                    </a>
                    <a href="{{ route('inventory.index') }}"
                        class="inline-flex items-center gap-1.5 rounded-xl border border-cyan-300 bg-cyan-50 px-3 py-1.5 font-bold text-cyan-800 hover:bg-cyan-100 transition shrink-0">
                        <svg class="h-3.5 w-3.5 text-cyan-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        <span>স্টক</span>
                        @if(isset($lowStockCount) && $lowStockCount > 0)<span class="rounded bg-rose-500 text-white px-1 py-0.2 text-[9px]">{{ $lowStockCount }}</span>@endif
                    </a>
                    <a href="{{ route('reports.index') }}"
                        class="inline-flex items-center gap-1.5 rounded-xl border border-indigo-200 bg-indigo-50 px-3 py-1.5 font-bold text-indigo-700 hover:bg-indigo-100 transition shrink-0">
                        <svg class="h-3.5 w-3.5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        <span>রিপোর্ট</span>
                    </a>
                    <a href="{{ route('members.index') }}"
                        class="inline-flex items-center gap-1.5 rounded-xl border border-purple-200 bg-purple-50 px-3 py-1.5 font-bold text-purple-700 hover:bg-purple-100 transition shrink-0">
                        <svg class="h-3.5 w-3.5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <span>মেম্বার ডিরেক্টরি</span>
                    </a>
                </div>

                <!-- 3. UNIFIED 2-COLUMN COCKPIT (Main Ledger + Side Intelligence Hub) -->
                <div class="grid grid-cols-1 xl:grid-cols-12 gap-3 items-start">
                    
                    <!-- LEFT / MAIN: MEMBER LEDGER TABLE (8 Cols on xl) -->
                    <div class="xl:col-span-8 overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                        <div class="border-b border-slate-100 bg-white px-4 py-3 flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <h2 class="text-sm sm:text-base font-black text-slate-900">Member Ledger (মেম্বার হিসাব খাতা)</h2>
                                <span class="px-2 py-0.5 bg-slate-100 text-slate-600 text-[11px] font-extrabold rounded-md">{{ count($rows) }} জন</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <input type="text" id="ledger-search-input" placeholder="মেম্বার খুঁজুন..."
                                    class="rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1 text-xs outline-none focus:border-emerald-500 focus:bg-white w-32 sm:w-44 transition">
                                <a href="{{ route('members.index') }}"
                                    class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-2.5 py-1 text-xs font-bold text-white shadow-xs hover:bg-indigo-500 transition">
                                    <svg class="h-3.5 w-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    <span>বাল্ক এডিট</span>
                                </a>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table id="ledger-table" class="min-w-full border-collapse text-left text-xs">
                                <thead class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                    <tr>
                                        <th class="px-3.5 py-2.5">মেম্বার</th>
                                        <th class="px-3 py-2.5 text-center">মিল</th>
                                        <th class="px-3 py-2.5 text-right">মিল খরচ</th>
                                        <th class="px-3 py-2.5 text-right">স্থায়ী খরচ</th>
                                        <th class="px-3 py-2.5 text-right">মোট জমা</th>
                                        <th class="px-3 py-2.5 text-right">ব্যালেন্স (স্থিতি)</th>
                                        <th class="px-3 py-2.5 text-center">অ্যাকশন</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach ($rows as $row)
                                        <tr class="hover:bg-slate-50/80 transition-colors ledger-row" data-name="{{ strtolower($row['name']) }} {{ strtolower($row['room_no'] ?? '') }}">
                                            <td class="px-3.5 py-2.5">
                                                <div class="flex items-center gap-2.5">
                                                    <div class="relative shrink-0">
                                                        <img src="{{ $row['avatar_url'] }}"
                                                            alt="{{ $row['name'] }}"
                                                            class="h-8 w-8 rounded-full object-cover border {{ ($row['gender'] ?? 'male') === 'female' ? 'border-pink-300 ring-1 ring-pink-200' : 'border-slate-200' }} shadow-2xs shrink-0"
                                                            onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($row['name']) }}&background=0f172a&color=38bdf8&size=64&bold=true'">
                                                        <span class="absolute -bottom-1 -right-1 text-[9px] leading-none" title="{{ ($row['gender'] ?? 'male') === 'female' ? 'মহিলা' : 'পুরুষ' }}">
                                                            {{ $row['gender_icon'] ?? '👨' }}
                                                        </span>
                                                    </div>
                                                    <div class="min-w-0">
                                                        <div class="flex items-center gap-1 flex-wrap">
                                                            <span class="font-bold text-slate-800">{{ $row['name'] }}</span>
                                                            @if(!empty($row['blood_group']))
                                                                <span class="text-[9px] font-extrabold text-rose-600 bg-rose-50 px-1 rounded border border-rose-200/50">
                                                                    🩸{{ $row['blood_group'] }}
                                                                </span>
                                                            @endif
                                                        </div>
                                                        <div class="flex items-center gap-1.5 text-[10px] text-slate-400">
                                                            <span class="text-indigo-600 font-semibold">{{ $row['mess_role'] ?: 'মেম্বার' }}</span>
                                                            @if(!empty($row['room_no']))
                                                                <span>• রুম: {{ $row['room_no'] }}@if(!empty($row['seat_no']))({{ $row['seat_no'] }})@endif</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-3 py-2.5 text-center">
                                                <span class="font-black text-slate-800">{{ number_format($row['meals'], 1) }}</span>
                                                @if(($row['guest_meals'] ?? 0) > 0)
                                                    <span class="block text-[9px] text-teal-600 font-bold">+{{ $row['guest_meals'] }}</span>
                                                @endif
                                            </td>
                                            <td class="px-3 py-2.5 text-right font-semibold text-slate-700">
                                                ৳{{ number_format($row['meal_cost'], 0) }}
                                            </td>
                                            <td class="px-3 py-2.5 text-right font-semibold text-orange-700">
                                                ৳{{ number_format($row['shared_cost'], 0) }}
                                            </td>
                                            <td class="px-3 py-2.5 text-right font-semibold text-slate-800">
                                                ৳{{ number_format($row['deposit_balance'], 0) }}
                                                @if(!empty($row['opening_balance']) && (float)$row['opening_balance'] != 0)
                                                    <span class="block text-[9px] text-slate-400 font-normal">পূর্বের ৳{{ number_format($row['opening_balance'], 2) }}</span>
                                                @endif
                                            </td>
                                            <td class="px-3 py-2.5 text-right">
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-black {{ $row['balance'] >= 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                                    {{ $row['balance'] >= 0 ? '+' : '' }}৳{{ number_format($row['balance'], 0) }}
                                                </span>
                                            </td>
                                            <td class="px-3 py-2.5 text-center">
                                                <div class="flex items-center justify-center gap-1.5">
                                                    @if($row['balance'] < 0 && !empty($row['phone']))
                                                        @php
                                                            $dueAmount = abs($row['balance']);
                                                            $pClean = preg_replace('/[^0-9]/', '', $row['phone']);
                                                            if (str_starts_with($pClean, '0')) { $pClean = '88' . $pClean; }
                                                            elseif (!str_starts_with($pClean, '88')) { $pClean = '88' . $pClean; }
                                                            $mBn = \Carbon\Carbon::createFromFormat('Y-m', $selectedMonth)->translatedFormat('F Y');
                                                            $msg = "আসসালামু আলাইকুম {$row['name']},\n{$mBn} মাসে আপনার বকেয়া ৳" . number_format($dueAmount, 2) . "। পরিশোধ করার জন্য অনুরোধ করা হলো।\n- " . (auth()->user()->mess?->name ?? 'মেস ম্যানেজার');
                                                            $waLink = "https://wa.me/{$pClean}?text=" . urlencode($msg);
                                                        @endphp
                                                        <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer"
                                                            class="inline-flex items-center justify-center h-7 w-7 rounded-lg border border-emerald-300 bg-emerald-50 text-emerald-700 hover:bg-emerald-600 hover:text-white hover:border-emerald-600 transition shadow-2xs"
                                                            title="WhatsApp তাগাদা পাঠান">
                                                            <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24">
                                                                <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.699c.971.53 1.77.813 2.796.814 3.183 0 5.769-2.587 5.77-5.767 0-3.182-2.587-5.769-5.77-5.769zm3.376 8.21c-.14.393-.706.728-1.029.774-.323.045-.694.072-2.142-.529-1.848-.769-3.037-2.656-3.129-2.779-.093-.122-.746-.992-.746-1.892 0-.9.467-1.343.633-1.527.165-.184.36-.23.48-.23.12 0 .24.002.345.007.11.005.258-.042.404.307.147.35.501 1.222.545 1.312.044.09.073.195.014.312-.059.117-.089.19-.176.292-.087.102-.183.228-.261.306-.088.087-.18.182-.078.358.102.176.453.747.973 1.209.668.594 1.23.778 1.405.865.176.088.278.073.382-.044.103-.117.442-.513.56-.689.117-.176.234-.146.393-.088.16.059 1.01.476 1.183.563.173.088.288.131.332.204.043.073.043.424-.097.817z"/>
                                                            </svg>
                                                        </a>
                                                    @endif
                                                    <a href="{{ route('members.statement', ['member' => $row['id'], 'month' => $selectedMonth]) }}"
                                                        class="inline-flex items-center justify-center h-7 w-7 rounded-lg border border-sky-200 bg-sky-50 text-sky-700 hover:bg-sky-600 hover:text-white hover:border-sky-600 transition shadow-2xs"
                                                        title="মেম্বার হিসাব স্লিপ">
                                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                        </svg>
                                                    </a>
                                                    <a href="{{ route('members.edit', $row['id']) }}"
                                                        class="inline-flex items-center justify-center h-7 w-7 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-indigo-600 hover:text-white hover:border-indigo-600 transition shadow-2xs"
                                                        title="এডিট করুন">
                                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                                        </svg>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-slate-50/90 border-t border-slate-200 font-black text-slate-800 text-xs">
                                    <tr>
                                        <td class="px-3.5 py-2.5">মোট (Total)</td>
                                        <td class="px-3 py-2.5 text-center">{{ number_format($totalMeals, 1) }}</td>
                                        <td class="px-3 py-2.5 text-right">৳{{ number_format($mealExpenses, 0) }}</td>
                                        <td class="px-3 py-2.5 text-right text-orange-700">৳{{ number_format($sharedExpenses, 0) }}</td>
                                        <td class="px-3 py-2.5 text-right">৳{{ number_format(collect($rows)->sum('deposit_balance'), 0) }}</td>
                                        <td class="px-3 py-2.5 text-right {{ collect($rows)->sum('balance') >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                                            ৳{{ number_format(collect($rows)->sum('balance'), 0) }}
                                        </td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        @if (isset($inactiveMembers) && $inactiveMembers->isNotEmpty())
                            <div class="mt-3 rounded-2xl border border-slate-200 bg-white p-3 shadow-xs">
                                <div class="flex items-center justify-between border-b border-slate-100 pb-2 mb-2">
                                    <div>
                                        <h3 class="text-xs font-black text-slate-800">Inactive Members</h3>
                                        <p class="text-[10px] text-slate-400">এরা চলতি হিসাবের বাইরে আছে। পুনরায় চালু করতে এডিট করুন।</p>
                                    </div>
                                    <span class="rounded-lg bg-slate-100 px-2 py-0.5 text-[10px] font-bold text-slate-600">
                                        {{ $inactiveMembers->count() }} জন
                                    </span>
                                </div>
                                <div class="divide-y divide-slate-100">
                                    @foreach ($inactiveMembers as $inactiveMember)
                                        <div class="flex items-center justify-between py-1.5 text-xs">
                                            <div>
                                                <span class="font-bold text-slate-700">{{ $inactiveMember->name }}</span>
                                                <span class="text-[10px] text-slate-400 ml-1">{{ $inactiveMember->phone ?: '' }}</span>
                                            </div>
                                            <a href="{{ route('members.edit', $inactiveMember) }}"
                                                class="rounded-lg border border-emerald-200 bg-emerald-50 px-2 py-1 text-[10px] font-bold text-emerald-700 hover:bg-emerald-100 transition">
                                                Active করতে Edit করুন
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- RIGHT: SIDE INTELLIGENCE & QUICK WIDGETS (4 Cols on xl) -->
                    <div class="xl:col-span-4 space-y-3">
                        
                        <!-- 1. TODAY & TOMORROW MENU MINI CARD -->
                        <div class="rounded-2xl border border-slate-200/80 bg-white p-3.5 shadow-sm">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-2 mb-2.5">
                                <div class="flex items-center gap-1.5">
                                    <span class="text-sm">🍽️</span>
                                    <h3 class="text-xs font-black uppercase tracking-wider text-slate-800">খাবারের মেনু ও বাজার</h3>
                                </div>
                                <a href="{{ route('menus.weekly') }}" class="text-[11px] font-bold text-emerald-600 hover:underline">
                                    মেনু আপডেট →
                                </a>
                            </div>

                            <div class="space-y-2">
                                <div class="rounded-xl bg-emerald-50/70 border border-emerald-100 p-2.5">
                                    <div class="flex items-center justify-between text-[11px]">
                                        <span class="font-extrabold text-emerald-800">আজ: {{ $menuTodayDate->translatedFormat('D, d M') }}</span>
                                        @if($menuToday?->market_person)
                                            <span class="text-[10px] bg-emerald-200/60 text-emerald-900 font-bold px-1.5 py-0.5 rounded">বাজার: {{ $menuToday->market_person }}</span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-slate-700 font-medium mt-1 leading-snug">{{ $menuToday?->menu ?: 'মেনু নির্ধারণ করা হয়নি' }}</p>
                                </div>

                                <div class="rounded-xl bg-slate-50 border border-slate-100 p-2.5">
                                    <div class="flex items-center justify-between text-[11px]">
                                        <span class="font-extrabold text-slate-700">আগামীকাল: {{ $menuTomorrowDate->translatedFormat('D, d M') }}</span>
                                        @if($menuTomorrow?->market_person)
                                            <span class="text-[10px] bg-slate-200 text-slate-800 font-bold px-1.5 py-0.5 rounded">বাজার: {{ $menuTomorrow->market_person }}</span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-slate-600 font-medium mt-1 leading-snug">{{ $menuTomorrow?->menu ?: 'মেনু নির্ধারণ করা হয়নি' }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- 2. MONTHLY COMPARISON MINI INSIGHT -->
                        <div class="rounded-2xl border border-slate-200/80 bg-white p-3.5 shadow-sm">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-2 mb-2.5">
                                <div class="flex items-center gap-1.5">
                                    <svg class="h-4 w-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                    </svg>
                                    <h3 class="text-xs font-black uppercase tracking-wider text-slate-800">মাসিক তুলনা ({{ $mealComparison['prevMonthName'] }})</h3>
                                </div>
                                <span class="text-[10px] font-bold text-slate-400">এনালাইসিস</span>
                            </div>

                            @if($mealComparison['hasPrevData'])
                                <div class="grid grid-cols-2 gap-2 text-center text-xs">
                                    <div class="rounded-xl bg-slate-50 p-2 border border-slate-100">
                                        <p class="text-[10px] font-bold text-slate-400">মিল খরচ পরিবর্তন</p>
                                        <p class="font-black mt-0.5 {{ $mealComparison['mealExpenseDiff'] <= 0 ? 'text-emerald-700' : 'text-rose-600' }}">
                                            {{ $mealComparison['mealExpenseDiff'] <= 0 ? 'সাশ্রয়' : 'বৃদ্ধি' }}: ৳{{ number_format(abs($mealComparison['mealExpenseDiff']), 0) }}
                                        </p>
                                    </div>
                                    <div class="rounded-xl bg-slate-50 p-2 border border-slate-100">
                                        <p class="text-[10px] font-bold text-slate-400">মিল রেট পার্থক্য</p>
                                        <p class="font-black mt-0.5 {{ $mealComparison['mealRateDiff'] <= 0 ? 'text-emerald-700' : 'text-rose-600' }}">
                                            {{ $mealComparison['mealRateDiff'] > 0 ? '+' : '' }}৳{{ number_format($mealComparison['mealRateDiff'], 2) }}
                                        </p>
                                    </div>
                                </div>
                            @else
                                <p class="text-xs text-slate-400 text-center py-2">পূর্ববর্তী মাসের ডেটা জমা হলে স্বয়ংক্রিয় তুলনা দেখাবে।</p>
                            @endif
                        </div>

                        <!-- TOTAL MESS BALANCE CARD -->
                        <div class="rounded-2xl border {{ $totalNetBalance >= 0 ? 'border-emerald-200 bg-emerald-50/50' : 'border-rose-200 bg-rose-50/50' }} p-3 shadow-sm">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold {{ $totalNetBalance >= 0 ? 'text-emerald-800' : 'text-rose-800' }}">মেসের নিট ফান্ড ব্যালেন্স</span>
                                <span class="text-base font-black {{ $totalNetBalance >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                                    ৳{{ number_format($totalNetBalance, 2) }}
                                </span>
                            </div>
                            @if ($totalBalanceWarningThreshold !== null && $totalBalanceWarningMessage && $totalNetBalance < (float) $totalBalanceWarningThreshold)
                                <p class="text-[11px] text-rose-700 font-bold mt-1 flex items-center gap-1">
                                    <svg class="h-3.5 w-3.5 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                    <span>{{ $totalBalanceWarningMessage }}</span>
                                </p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- ANIMATION TIME TABLE MODAL -->
                <div id="anim-timetable-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs transition-opacity">
                    <div class="relative w-full max-w-xl rounded-3xl bg-white shadow-2xl border border-slate-200 overflow-hidden transform transition-all">
                        <!-- Modal Header -->
                        <div class="border-b border-slate-100 bg-gradient-to-r from-amber-500/10 via-emerald-500/10 to-indigo-500/10 px-6 py-4 flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-500 text-white font-black shadow-xs">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-base font-black text-slate-900">এনিমেশন ও মিলের টাইম টেবিল</h3>
                                    <p class="text-xs text-slate-500 font-medium">রান্নার সময় শেফ এনিমেশন ও খাবারের সময় মেম্বারদের টেবিল দৃশ্য চলবে</p>
                                </div>
                            </div>
                            <button type="button" onclick="closeTimetableModal()" class="rounded-xl p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <!-- Modal Form -->
                        <form id="anim-timetable-form" onsubmit="saveTimetableSchedule(event)" class="p-6 space-y-4 max-h-[75vh] overflow-y-auto custom-scrollbar">
                            @csrf

                            <!-- Live Preview Mode Switcher in Modal -->
                            <div class="rounded-2xl border border-indigo-100 bg-indigo-50/50 p-3.5">
                                <label class="block text-xs font-black text-indigo-900 uppercase tracking-wider mb-2">লাইভ প্রিভিউ বা প্রদর্শন মোড</label>
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-xs font-bold">
                                    <label class="flex items-center gap-2 rounded-xl bg-white border border-slate-200 p-2 cursor-pointer hover:border-indigo-400 transition">
                                        <input type="radio" name="preview_mode" value="auto" {{ ($animationSchedule['preview_mode'] ?? 'auto') === 'auto' ? 'checked' : '' }} class="text-indigo-600 focus:ring-indigo-500">
                                        <span>অটো (বাস্তব ঘড়ি)</span>
                                    </label>
                                    <label class="flex items-center gap-2 rounded-xl bg-white border border-slate-200 p-2 cursor-pointer hover:border-indigo-400 transition">
                                        <input type="radio" name="preview_mode" value="cook" {{ ($animationSchedule['preview_mode'] ?? 'auto') === 'cook' ? 'checked' : '' }} class="text-indigo-600 focus:ring-indigo-500">
                                        <span>শেফের রান্না</span>
                                    </label>
                                    <label class="flex items-center gap-2 rounded-xl bg-white border border-slate-200 p-2 cursor-pointer hover:border-indigo-400 transition">
                                        <input type="radio" name="preview_mode" value="dine" {{ ($animationSchedule['preview_mode'] ?? 'auto') === 'dine' ? 'checked' : '' }} class="text-indigo-600 focus:ring-indigo-500">
                                        <span>ডাইনিং টেবিল</span>
                                    </label>
                                    <label class="flex items-center gap-2 rounded-xl bg-white border border-slate-200 p-2 cursor-pointer hover:border-indigo-400 transition">
                                        <input type="radio" name="preview_mode" value="idle" {{ ($animationSchedule['preview_mode'] ?? 'auto') === 'idle' ? 'checked' : '' }} class="text-indigo-600 focus:ring-indigo-500">
                                        <span>মেস অবসর</span>
                                    </label>
                                </div>
                            </div>

                            <!-- 1. Breakfast Section -->
                            <div class="rounded-2xl border border-slate-200/80 p-3.5 bg-slate-50/50">
                                <div class="flex items-center gap-2 mb-2.5">
                                    <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-amber-100 text-amber-800 text-xs font-bold">1</span>
                                    <h4 class="text-xs font-black text-slate-800">সকালের নাস্তা (Breakfast)</h4>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                                    <div>
                                        <label class="block font-bold text-slate-600 mb-1">রান্নার সময় (শুরু - শেষ)</label>
                                        <div class="flex items-center gap-1.5">
                                            <input type="time" name="breakfast_cook_start" value="{{ $animationSchedule['breakfast_cook_start'] ?? '06:30' }}" required
                                                class="w-full rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 font-mono text-slate-800 focus:border-indigo-500 focus:outline-none">
                                            <span class="text-slate-400 font-bold">থেকে</span>
                                            <input type="time" name="breakfast_cook_end" value="{{ $animationSchedule['breakfast_cook_end'] ?? '08:00' }}" required
                                                class="w-full rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 font-mono text-slate-800 focus:border-indigo-500 focus:outline-none">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-600 mb-1">খাবার খাওয়ার সময় (শুরু - শেষ)</label>
                                        <div class="flex items-center gap-1.5">
                                            <input type="time" name="breakfast_dine_start" value="{{ $animationSchedule['breakfast_dine_start'] ?? '08:00' }}" required
                                                class="w-full rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 font-mono text-slate-800 focus:border-indigo-500 focus:outline-none">
                                            <span class="text-slate-400 font-bold">থেকে</span>
                                            <input type="time" name="breakfast_dine_end" value="{{ $animationSchedule['breakfast_dine_end'] ?? '10:00' }}" required
                                                class="w-full rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 font-mono text-slate-800 focus:border-indigo-500 focus:outline-none">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 2. Lunch Section -->
                            <div class="rounded-2xl border border-slate-200/80 p-3.5 bg-slate-50/50">
                                <div class="flex items-center gap-2 mb-2.5">
                                    <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-emerald-100 text-emerald-800 text-xs font-bold">2</span>
                                    <h4 class="text-xs font-black text-slate-800">দুপুরের খাবার (Lunch)</h4>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                                    <div>
                                        <label class="block font-bold text-slate-600 mb-1">রান্নার সময় (শুরু - শেষ)</label>
                                        <div class="flex items-center gap-1.5">
                                            <input type="time" name="lunch_cook_start" value="{{ $animationSchedule['lunch_cook_start'] ?? '11:30' }}" required
                                                class="w-full rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 font-mono text-slate-800 focus:border-indigo-500 focus:outline-none">
                                            <span class="text-slate-400 font-bold">থেকে</span>
                                            <input type="time" name="lunch_cook_end" value="{{ $animationSchedule['lunch_cook_end'] ?? '13:30' }}" required
                                                class="w-full rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 font-mono text-slate-800 focus:border-indigo-500 focus:outline-none">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-600 mb-1">খাবার খাওয়ার সময় (শুরু - শেষ)</label>
                                        <div class="flex items-center gap-1.5">
                                            <input type="time" name="lunch_dine_start" value="{{ $animationSchedule['lunch_dine_start'] ?? '13:30' }}" required
                                                class="w-full rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 font-mono text-slate-800 focus:border-indigo-500 focus:outline-none">
                                            <span class="text-slate-400 font-bold">থেকে</span>
                                            <input type="time" name="lunch_dine_end" value="{{ $animationSchedule['lunch_dine_end'] ?? '15:30' }}" required
                                                class="w-full rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 font-mono text-slate-800 focus:border-indigo-500 focus:outline-none">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 3. Dinner Section -->
                            <div class="rounded-2xl border border-slate-200/80 p-3.5 bg-slate-50/50">
                                <div class="flex items-center gap-2 mb-2.5">
                                    <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-indigo-100 text-indigo-800 text-xs font-bold">3</span>
                                    <h4 class="text-xs font-black text-slate-800">রাতের খাবার (Dinner)</h4>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                                    <div>
                                        <label class="block font-bold text-slate-600 mb-1">রান্নার সময় (শুরু - শেষ)</label>
                                        <div class="flex items-center gap-1.5">
                                            <input type="time" name="dinner_cook_start" value="{{ $animationSchedule['dinner_cook_start'] ?? '19:30' }}" required
                                                class="w-full rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 font-mono text-slate-800 focus:border-indigo-500 focus:outline-none">
                                            <span class="text-slate-400 font-bold">থেকে</span>
                                            <input type="time" name="dinner_cook_end" value="{{ $animationSchedule['dinner_cook_end'] ?? '21:30' }}" required
                                                class="w-full rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 font-mono text-slate-800 focus:border-indigo-500 focus:outline-none">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-600 mb-1">খাবার খাওয়ার সময় (শুরু - শেষ)</label>
                                        <div class="flex items-center gap-1.5">
                                            <input type="time" name="dinner_dine_start" value="{{ $animationSchedule['dinner_dine_start'] ?? '21:30' }}" required
                                                class="w-full rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 font-mono text-slate-800 focus:border-indigo-500 focus:outline-none">
                                            <span class="text-slate-400 font-bold">থেকে</span>
                                            <input type="time" name="dinner_dine_end" value="{{ $animationSchedule['dinner_dine_end'] ?? '23:30' }}" required
                                                class="w-full rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 font-mono text-slate-800 focus:border-indigo-500 focus:outline-none">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100">
                                <button type="button" onclick="closeTimetableModal()"
                                    class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-50 transition">
                                    বাতিল
                                </button>
                                <button type="submit" id="save-timetable-btn"
                                    class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-5 py-2 text-xs font-bold text-white hover:bg-emerald-600 transition shadow-md">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>টাইম টেবিল সংরক্ষণ করুন</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <script>
                    // Real-time quick search in Member Ledger
                    const ledgerSearchInput = document.getElementById('ledger-search-input');
                    if (ledgerSearchInput) {
                        ledgerSearchInput.addEventListener('input', (e) => {
                            const term = e.target.value.toLowerCase().trim();
                            const rows = document.querySelectorAll('.ledger-row');
                            rows.forEach(r => {
                                const text = r.getAttribute('data-name') || '';
                                if (text.includes(term)) {
                                    r.style.display = '';
                                } else {
                                    r.style.display = 'none';
                                }
                            });
                        });
                    }

                    // Live Scene Animation Controller
                    let currentAnimationSchedule = @json($animationSchedule ?? []);
                    let currentAnimationState = @json($animationState ?? []);

                    function openTimetableModal() {
                        const modal = document.getElementById('anim-timetable-modal');
                        if (modal) {
                            modal.classList.remove('hidden');
                            modal.classList.add('flex');
                        }
                    }

                    function closeTimetableModal() {
                        const modal = document.getElementById('anim-timetable-modal');
                        if (modal) {
                            modal.classList.add('hidden');
                            modal.classList.remove('flex');
                        }
                    }

                    function switchAnimationScene(mode) {
                        const paneCook = document.getElementById('scene-pane-cooking');
                        const paneDine = document.getElementById('scene-pane-dining');
                        const paneIdle = document.getElementById('scene-pane-idle');
                        const statusText = document.getElementById('anim-status-text');
                        const indicator = document.getElementById('anim-status-indicator');

                        // Reset toggles style
                        ['auto', 'cooking', 'dining', 'idle'].forEach(m => {
                            const btn = document.getElementById('btn-scene-' + m);
                            if (btn) {
                                btn.className = 'rounded-md px-2 py-0.5 transition hover:text-slate-900';
                            }
                        });

                        const activeBtn = document.getElementById('btn-scene-' + mode);
                        if (activeBtn) {
                            activeBtn.className = 'rounded-md px-2 py-0.5 transition bg-white text-slate-900 shadow-2xs font-black';
                        }

                        [paneCook, paneDine, paneIdle].forEach(p => {
                            if (p) p.classList.remove('active');
                        });

                        if (mode === 'cooking' || (mode === 'auto' && currentAnimationState.status === 'cooking')) {
                            if (paneCook) paneCook.classList.add('active');
                            if (statusText) statusText.innerText = currentAnimationState.message || 'শেফ যত্নসহকারে সুস্বাদু খাবার রান্না করছেন!';
                            if (indicator) indicator.className = 'h-2 w-2 rounded-full bg-amber-500 animate-pulse';
                        } else if (mode === 'dining' || (mode === 'auto' && currentAnimationState.status === 'dining')) {
                            if (paneDine) paneDine.classList.add('active');
                            if (statusText) statusText.innerText = currentAnimationState.message || 'মেম্বাররা ডাইনিং টেবিলে খাবার গ্রহণ করছেন!';
                            if (indicator) indicator.className = 'h-2 w-2 rounded-full bg-emerald-500 animate-pulse';
                        } else {
                            if (paneIdle) paneIdle.classList.add('active');
                            if (statusText) statusText.innerText = 'মেস অবসর সময় (রান্নাঘর প্রস্তুত)';
                            if (indicator) indicator.className = 'h-2 w-2 rounded-full bg-slate-400';
                        }
                    }

                    async function saveTimetableSchedule(e) {
                        e.preventDefault();
                        const form = e.target;
                        const btn = document.getElementById('save-timetable-btn');
                        const originalText = btn.innerHTML;
                        btn.innerHTML = 'সংরক্ষণ হচ্ছে...';
                        btn.disabled = true;

                        const formData = new FormData(form);

                        try {
                            const response = await fetch("{{ route('mess.animation.schedule') }}", {
                                method: "POST",
                                headers: {
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'Accept': 'application/json',
                                },
                                body: formData,
                            });

                            const data = await response.json();
                            if (data.success) {
                                currentAnimationSchedule = data.settings;
                                const previewMode = data.settings.preview_mode || 'auto';
                                if (previewMode === 'cook') {
                                    switchAnimationScene('cooking');
                                } else if (previewMode === 'dine') {
                                    switchAnimationScene('dining');
                                } else if (previewMode === 'idle') {
                                    switchAnimationScene('idle');
                                } else {
                                    switchAnimationScene('auto');
                                }
                                closeTimetableModal();
                                alert(data.message || 'এনিমেশন টাইম টেবিল সফলভাবে সংরক্ষিত হয়েছে!');
                            }
                        } catch (err) {
                            console.error(err);
                            form.submit();
                        } finally {
                            btn.innerHTML = originalText;
                            btn.disabled = false;
                        }
                    }

                    // Update Live Clock Every Minute
                    setInterval(() => {
                        const now = new Date();
                        const clockEl = document.getElementById('dhaka-live-clock');
                        if (clockEl) {
                            let hours = now.getHours();
                            let minutes = now.getMinutes();
                            clockEl.innerText = (hours < 10 ? '0' : '') + hours + ':' + (minutes < 10 ? '0' : '') + minutes;
                        }
                    }, 30000);
                </script>

                <x-developer-card />
            </main>
        </div>
    </div>
</body>

</html>
