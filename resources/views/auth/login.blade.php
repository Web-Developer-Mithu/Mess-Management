@php
    $siteBrand = \App\Models\SiteSetting::getCurrent();
    $brandName = 'Smart Management';
    $brandLogo = $siteBrand->brand_logo_src ?: asset('icons/smart-management.svg');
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
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="apple-touch-icon" href="/pwa-icon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Serif+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Nikosh', 'NikoshBAN', 'SolaimanLipi', 'Noto Serif Bengali', 'Inter', system-ui, -apple-system, sans-serif;
        }
    </style>
    <meta name="apple-mobile-web-app-title" content="{{ $brandName }}">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <link rel="manifest" href="{{ route('pwa.webmanifest') }}?v={{ optional($siteBrand->updated_at)->timestamp ?? time() }}">
    <link rel="icon" href="{{ $brandLogo }}?v={{ optional($siteBrand->updated_at)->timestamp ?? time() }}">
    <link rel="apple-touch-icon" href="{{ $brandLogo }}?v={{ optional($siteBrand->updated_at)->timestamp ?? time() }}">
    <title>লগইন — {{ $brandName }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @keyframes float-orb {
            0% {
                transform: translateY(0) scale(1);
                opacity: 0;
            }

            50% {
                opacity: 0.35;
            }

            100% {
                transform: translateY(-150px) scale(1.5);
                opacity: 0;
            }
        }

        .login-orb {
            position: absolute;
            background: radial-gradient(circle, rgba(129, 140, 248, 0.22) 0%, rgba(99, 102, 241, 0) 70%);
            border-radius: 50%;
            filter: blur(15px);
            animation: float-orb 6s infinite ease-in;
            z-index: 0;
            pointer-events: none;
        }

        .login-orb-1 {
            width: 100px;
            height: 100px;
            bottom: -20px;
            left: 20%;
            animation-delay: 0s;
            animation-duration: 7s;
        }

        .login-orb-2 {
            width: 150px;
            height: 150px;
            bottom: -50px;
            left: 50%;
            animation-delay: 2s;
            animation-duration: 8s;
        }

        .login-orb-3 {
            width: 120px;
            height: 120px;
            bottom: -30px;
            left: 70%;
            animation-delay: 4s;
            animation-duration: 6s;
        }

        .login-glow {
            box-shadow: 0 0 38px rgba(79, 70, 229, 0.24), inset 0 0 22px rgba(59, 130, 246, 0.08);
            border: 1px solid rgba(129, 140, 248, 0.24);
        }

        .input-glow:focus {
            box-shadow: 0 0 15px rgba(99, 102, 241, 0.3);
            border-color: rgba(129, 140, 248, 0.8);
        }

        .login-suite-scene {
            position: absolute;
            inset: auto 0 0;
            height: 230px;
            overflow: hidden;
            pointer-events: none;
            opacity: .68;
        }

        .suite-orbit {
            position: absolute;
            left: 50%;
            bottom: 2px;
            width: 290px;
            height: 150px;
            transform: translateX(-50%);
            border: 1px solid rgba(165, 180, 252, .26);
            border-radius: 50%;
            box-shadow: 0 0 45px rgba(99, 102, 241, .14), inset 0 0 35px rgba(99, 102, 241, .08);
            animation: orbit-pulse 5s ease-in-out infinite;
        }

        .suite-dashboard {
            position: absolute;
            left: 50%;
            bottom: 16px;
            width: 230px;
            height: 112px;
            padding: 14px;
            transform: translateX(-50%);
            border: 1px solid rgba(199, 210, 254, .35);
            border-radius: 18px 18px 0 0;
            background: linear-gradient(145deg, rgba(30, 41, 90, .92), rgba(15, 23, 42, .94));
            box-shadow: 0 0 35px rgba(79, 70, 229, .2);
        }

        .suite-dashboard::before {
            content: '';
            position: absolute;
            top: 14px;
            left: 14px;
            width: 52px;
            height: 6px;
            border-radius: 6px;
            background: #a5b4fc;
            box-shadow: 0 14px 0 rgba(148, 163, 184, .28), 0 28px 0 rgba(148, 163, 184, .18);
        }

        .suite-dashboard::after {
            content: '';
            position: absolute;
            top: 14px;
            right: 14px;
            width: 58px;
            height: 58px;
            border: 8px solid rgba(99, 102, 241, .45);
            border-right-color: #a5b4fc;
            border-top-color: #60a5fa;
            border-radius: 50%;
            animation: dashboard-spin 12s linear infinite;
        }

        .suite-card {
            position: absolute;
            display: flex;
            align-items: center;
            gap: 7px;
            padding: 8px 11px;
            border: 1px solid rgba(199, 210, 254, .28);
            border-radius: 12px;
            background: rgba(30, 41, 90, .88);
            color: #e0e7ff;
            font-size: 11px;
            font-weight: 700;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .22);
            animation: card-float 4s ease-in-out infinite;
        }

        .suite-card-meals {
            left: calc(50% - 145px);
            bottom: 94px;
        }

        .suite-card-market {
            right: calc(50% - 145px);
            bottom: 72px;
            animation-delay: .8s;
        }

        .suite-card-accounts {
            left: calc(50% - 132px);
            bottom: 28px;
            animation-delay: 1.6s;
        }

        .suite-card-payments {
            right: calc(50% - 132px);
            bottom: 18px;
            animation-delay: 2.4s;
        }

        .login-tagline {
            display: grid;
            min-height: 24px;
            place-items: center;
            color: #cbd5e1;
            font-size: .875rem;
        }

        .login-tagline span {
            grid-area: 1 / 1;
            opacity: 0;
            animation: tagline-cycle 12s ease-in-out infinite;
        }

        .login-tagline span:nth-child(2) {
            animation-delay: 3s;
        }

        .login-tagline span:nth-child(3) {
            animation-delay: 6s;
        }

        .login-tagline span:nth-child(4) {
            animation-delay: 9s;
        }

        @keyframes tagline-cycle {
            0%, 4% {
                opacity: 0;
                transform: translateY(7px);
            }
            7%, 27% {
                opacity: 1;
                transform: translateY(0);
            }
            31%, 100% {
                opacity: 0;
                transform: translateY(-7px);
            }
        }

        @keyframes card-float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        @keyframes orbit-pulse {
            0%, 100% { opacity: .55; transform: translateX(-50%) scale(.96); }
            50% { opacity: 1; transform: translateX(-50%) scale(1.04); }
        }

        @keyframes dashboard-spin {
            to { transform: rotate(360deg); }
        }

        @media (prefers-reduced-motion: reduce) {
            .login-suite-scene *,
            .login-orb,
            .login-tagline span {
                animation: none;
            }

            .login-tagline span { opacity: 0; }
            .login-tagline span:first-child { opacity: 1; }
        }
    </style>
</head>

<body
    class="min-h-screen bg-slate-950 text-neutral-200 antialiased relative overflow-hidden flex items-center justify-center selection:bg-indigo-500 selection:text-white">
    <x-toast />

    <!-- Animated all-in-one management dashboard -->
    <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
        <div class="absolute bottom-0 left-0 right-0 h-1/2 bg-gradient-to-t from-indigo-950/60 to-transparent"></div>
        <div class="login-orb login-orb-1"></div>
        <div class="login-orb login-orb-2"></div>
        <div class="login-orb login-orb-3"></div>
        <div class="login-suite-scene" aria-hidden="true">
            <div class="suite-orbit"></div>
            <div class="suite-dashboard"></div>
            <div class="suite-card suite-card-meals">🗓️ মিল ব্যবস্থাপনা</div>
            <div class="suite-card suite-card-market">🛒 বাজার</div>
            <div class="suite-card suite-card-accounts">📊 হিসাব</div>
            <div class="suite-card suite-card-payments">💳 পেমেন্ট</div>
        </div>
    </div>

    <div class="relative z-10 w-full max-w-md px-6">
        <div class="login-glow bg-neutral-900/80 backdrop-blur-xl rounded-3xl p-8 sm:p-10">

            <div class="text-center mb-8">
                @if ($siteBrand->brand_logo_src)
                    <div class="inline-flex items-center justify-center mb-4">
                        <img src="{{ $siteBrand->brand_logo_src }}" alt="{{ $brandName }}"
                            class="w-16 h-16 rounded-2xl object-contain shadow-[0_0_20px_rgba(99,102,241,0.35)] border border-indigo-400/30 p-1.5 bg-neutral-900/80">
                    </div>
                @else
                    <div
                        class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gradient-to-br from-indigo-500 to-blue-600 mb-4 shadow-[0_0_20px_rgba(99,102,241,0.5)]">
                        <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z" />
                        </svg>
                    </div>
                @endif
                <h1 class="text-3xl font-black text-white tracking-tight">{{ $brandName }}</h1>
                <p class="login-tagline" aria-label="এক প্ল্যাটফর্মে সব ব্যবস্থাপনা">
                    <span aria-hidden="true">এক প্ল্যাটফর্মে সব ব্যবস্থাপনা</span>
                    <span aria-hidden="true">মিল, বাজার ও মেনু—সব একসাথে</span>
                    <span aria-hidden="true">দৈনিক হিসাব থাকুক গুছানো</span>
                    <span aria-hidden="true">পেমেন্ট ও রিপোর্ট—এক জায়গায়</span>
                </p>
            </div>

            <form action="{{ route('login') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-bold text-neutral-300 mb-2">ইমেইল অ্যাড্রেস বা মোবাইল নম্বর</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-neutral-500" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                            </svg>
                        </div>
                        <input type="text" id="email" name="email" value="{{ old('email') }}" required
                            autofocus
                            class="input-glow w-full pl-11 pr-4 py-3 bg-neutral-950/50 border border-neutral-800 rounded-xl text-white placeholder-neutral-500 focus:outline-none transition-all duration-300"
                            placeholder="ইমেইল বা মোবাইল নম্বর লিখুন">
                    </div>
                    @error('email')
                        <p class="mt-2 text-sm text-red-500 font-medium flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-bold text-neutral-300 mb-2">পাসওয়ার্ড</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-neutral-500" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input type="password" id="password" name="password" required
                            class="input-glow w-full pl-11 pr-4 py-3 bg-neutral-950/50 border border-neutral-800 rounded-xl text-white placeholder-neutral-500 focus:outline-none transition-all duration-300"
                            placeholder="আপনার পাসওয়ার্ড লিখুন">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit"
                        class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-indigo-600 to-blue-500 hover:from-indigo-500 hover:to-blue-400 text-white font-bold py-3.5 px-6 rounded-xl shadow-[0_4px_15px_rgba(79,70,229,0.35)] hover:shadow-[0_6px_20px_rgba(79,70,229,0.5)] transition-all duration-300 transform hover:-translate-y-0.5">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                        </svg>
                        লগিন করুন
                    </button>
                </div>
            </form>

            <!-- PWA Install Button -->
            <div id="pwaInstallWrapper" class="mt-4 pt-4 border-t border-white/10 hidden">
                <button type="button" id="pwaInstallBtn"
                    class="w-full flex items-center justify-center gap-2 rounded-xl border border-indigo-400/40 bg-indigo-500/20 px-4 py-2.5 text-xs font-bold text-indigo-200 hover:bg-indigo-500 hover:text-white transition">
                    📱 ফোনে অ্যাপ ইন্সটল করুন (Install Web App)
                </button>
            </div>

            <!-- Direct APK Download Button (shown when mess-manager.apk exists) -->
            @if (file_exists(public_path('mess-manager.apk')))
                <div class="mt-3">
                    <a href="{{ asset('mess-manager.apk') }}" download="Mess-Manager.apk"
                        class="w-full flex items-center justify-center gap-2 rounded-xl border border-emerald-400/40 bg-emerald-500/20 px-4 py-2.5 text-xs font-bold text-emerald-200 hover:bg-emerald-500 hover:text-white transition">
                        📥 Android App ডাউনলোড করুন (.apk)
                    </a>
                </div>
            @endif
        </div>

        <p class="text-center text-xs text-neutral-600 mt-6 font-medium">
            &copy; {{ date('Y') }} {{ $brandName }}. All rights reserved.
        </p>
    </div>

    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').catch(() => {});
            });
        }

        let deferredPrompt = null;
        const installWrapper = document.getElementById('pwaInstallWrapper');
        const installBtn = document.getElementById('pwaInstallBtn');

        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            deferredPrompt = e;
            installWrapper.classList.remove('hidden');
        });

        if (installBtn) {
            installBtn.addEventListener('click', async () => {
                if (!deferredPrompt) return;
                deferredPrompt.prompt();
                await deferredPrompt.userChoice;
                deferredPrompt = null;
                installWrapper.classList.add('hidden');
            });
        }
    </script>
</body>

</html>
