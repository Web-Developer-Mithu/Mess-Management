<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0f172a">
    <meta name="application-name" content="{{ $agentSettings->organization_name }}">
    <meta name="mobile-web-app-capable" content="yes">
    <title>প্রতিষ্ঠানের সেটিংস · {{ $agentSettings->organization_name }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Noto+Serif+Bengali:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body{font-family:'Noto Serif Bengali','Inter',system-ui,sans-serif}
    </style>
</head>
<body class="min-h-screen bg-slate-100 pb-24 text-slate-800 antialiased md:pb-8">
    <main class="mx-auto max-w-5xl px-3 py-4 sm:px-5 sm:py-7 md:mx-0 md:ml-64 md:max-w-none md:px-8">
        @include('bkash-agent.partials.header')
        @include('bkash-agent.partials.navigation', ['current' => 'settings'])

        @if(session('success'))
            <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
        @endif

        <section class="mb-5 overflow-hidden rounded-2xl bg-gradient-to-br from-slate-950 via-indigo-950 to-indigo-800 p-5 text-white shadow-lg sm:p-7">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-indigo-200">প্রতিষ্ঠানের পরিচিতি</p>
            <h1 class="mt-1 text-2xl font-black sm:text-3xl">পোর্টাল সেটিংস</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-indigo-100">আপনার প্রতিষ্ঠানের নাম, যোগাযোগের তথ্য ও লোগো এখানে আপডেট করুন। এগুলো আপনার পোর্টাল এবং প্রিন্ট/PDF রিপোর্টে দেখানো হবে।</p>
        </section>

        <form method="POST" action="{{ route('bkash-agent.settings.update') }}" enctype="multipart/form-data" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-7">
            @csrf @method('PUT')
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="organization_name" class="mb-1.5 block text-sm font-bold text-slate-700">প্রতিষ্ঠানের নাম *</label>
                    <input id="organization_name" name="organization_name" value="{{ old('organization_name', $agentSettings->organization_name) }}" required maxlength="255" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                </div>
                <div>
                    <label for="phone" class="mb-1.5 block text-sm font-bold text-slate-700">ফোন নম্বর</label>
                    <input id="phone" name="phone" value="{{ old('phone', $agentSettings->phone) }}" maxlength="32" inputmode="tel" placeholder="01XXXXXXXXX" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                </div>
                <div>
                    <label for="email" class="mb-1.5 block text-sm font-bold text-slate-700">ইমেইল</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $agentSettings->email) }}" maxlength="255" inputmode="email" placeholder="info@example.com" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                </div>
                <div class="sm:col-span-2">
                    <label for="address" class="mb-1.5 block text-sm font-bold text-slate-700">প্রতিষ্ঠানের ঠিকানা</label>
                    <textarea id="address" name="address" rows="3" maxlength="1000" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">{{ old('address', $agentSettings->address) }}</textarea>
                </div>
            </div>

            <div class="mt-5 rounded-2xl border border-slate-200 bg-slate-50 p-4 sm:p-5">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                    <div class="grid h-20 w-20 shrink-0 place-items-center overflow-hidden rounded-2xl border border-slate-200 bg-white p-2">
                        @if($agentSettings->logo_url)
                            <img id="agent-logo-preview" src="{{ $agentSettings->logo_url }}" alt="প্রতিষ্ঠানের লোগো" class="h-full w-full object-contain">
                        @else
                            <img id="agent-logo-preview" src="" alt="লোগো প্রিভিউ" class="hidden h-full w-full object-contain">
                            <span id="agent-logo-placeholder" class="text-3xl text-slate-300">▣</span>
                        @endif
                    </div>
                    <div class="min-w-0 flex-1">
                        <label for="logo" class="mb-1.5 block text-sm font-bold text-slate-700">প্রতিষ্ঠানের লোগো</label>
                        <input id="logo" type="file" name="logo" accept="image/jpeg,image/png,image/webp" class="w-full rounded-xl border border-slate-300 bg-white p-2 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:text-xs file:font-bold file:text-indigo-700">
                        <p class="mt-1.5 text-xs text-slate-500">JPG, PNG বা WebP · সর্বোচ্চ ২ MB</p>
                        @if($agentSettings->logo_path)
                            <label class="mt-3 inline-flex cursor-pointer items-center gap-2 text-xs font-semibold text-rose-700">
                                <input type="checkbox" name="remove_logo" value="1" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                                লোগো মুছে ফেলুন
                            </label>
                        @endif
                    </div>
                </div>
            </div>

            <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <a href="{{ route('bkash-agent.dashboard') }}" class="rounded-xl border border-slate-300 px-5 py-3 text-center text-sm font-bold text-slate-700 hover:bg-slate-50">ড্যাশবোর্ড</a>
                <button class="rounded-xl bg-indigo-600 px-6 py-3 text-sm font-bold text-white shadow-sm hover:bg-indigo-700">সেটিংস সংরক্ষণ</button>
            </div>
        </form>

        @if($canManageApiToken)
            <section class="mt-5 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-7">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-indigo-600">External software</p>
                        <h2 class="mt-1 text-xl font-black text-slate-900">Read-only API</h2>
                        <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">অন্য সফটওয়্যারে আপনার বিকাশ এজেন্টের সারাংশ, খাত, পাওনা-দেনা ও ভাউচার দেখাতে API token তৈরি করুন। API দিয়ে কোনো তথ্য পরিবর্তন করা যাবে না।</p>
                    </div>
                    @if($hasApiToken)
                        <div class="flex flex-col gap-2 sm:flex-row">
                            <form method="POST" action="{{ route('bkash-agent.settings.api-token.create') }}" onsubmit="return confirm('নতুন token তৈরি করলে বর্তমান token বাতিল হবে। চালিয়ে যাবেন?')">
                                @csrf
                                <button class="w-full rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-indigo-700 sm:w-auto">নতুন token তৈরি</button>
                            </form>
                            <form method="POST" action="{{ route('bkash-agent.settings.api-token.revoke') }}" onsubmit="return confirm('API token বাতিল করবেন? সংযুক্ত সফটওয়্যারের API বন্ধ হয়ে যাবে।')">
                                @csrf @method('DELETE')
                                <button class="w-full rounded-xl border border-rose-200 px-4 py-2.5 text-sm font-bold text-rose-700 hover:bg-rose-50 sm:w-auto">Token বাতিল</button>
                            </form>
                        </div>
                    @else
                        <form method="POST" action="{{ route('bkash-agent.settings.api-token.create') }}">
                            @csrf
                            <button class="rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-indigo-700">API token তৈরি</button>
                        </form>
                    @endif
                </div>

                @if(session('generatedApiToken'))
                    <div class="mt-5 rounded-xl border border-amber-300 bg-amber-50 p-4">
                        <p class="text-sm font-black text-amber-900">Token এখনই কপি করে নিরাপদে রাখুন</p>
                        <p class="mt-1 text-xs text-amber-800">এই token আর দেখানো হবে না। কাউকে প্রকাশ করবেন না। নতুন token তৈরি করলে আগেরটি বাতিল হবে।</p>
                        <input readonly value="{{ session('generatedApiToken') }}" aria-label="নতুন API token" class="mt-3 w-full select-all rounded-lg border border-amber-300 bg-white px-3 py-2 font-mono text-xs text-slate-800">
                    </div>
                @elseif($hasApiToken)
                    <p class="mt-4 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">একটি API token সক্রিয় আছে। নিরাপত্তার জন্য এটি আর দেখানো হবে না।</p>
                @endif

                <div class="mt-5 grid gap-3 sm:grid-cols-2">
                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs font-bold text-slate-500">Base URL</p>
                        <code class="mt-1 block break-all text-xs text-slate-800">{{ url('/api/v1/bkash-agent') }}</code>
                        <p class="mt-3 text-xs font-bold text-slate-500">Request header</p>
                        <code class="mt-1 block break-all text-xs text-slate-800">Authorization: Bearer YOUR_API_TOKEN</code>
                    </div>
                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs font-bold text-slate-500">Read-only endpoints</p>
                        <ul class="mt-2 space-y-1 text-xs text-slate-700">
                            <li><code>GET /summary?date=YYYY-MM-DD</code></li>
                            <li><code>GET /accounts?date=YYYY-MM-DD</code></li>
                            <li><code>GET /parties?date=YYYY-MM-DD</code></li>
                            <li><code>GET /vouchers?from=YYYY-MM-DD&amp;to=YYYY-MM-DD</code></li>
                        </ul>
                    </div>
                </div>
                <div class="mt-4 rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-xs font-bold text-slate-500">উদাহরণ request</p>
                    <code class="mt-2 block break-all text-xs text-slate-800">curl -H "Authorization: Bearer YOUR_API_TOKEN" "{{ url('/api/v1/bkash-agent/summary') }}"</code>
                </div>
                @unless(request()->isSecure())
                    <p class="mt-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-800">এই পেজটি HTTPS-এ খোলা হয়নি। নিরাপত্তার জন্য production-এ HTTPS/SSL ছাড়া API token তৈরি বা API ব্যবহার করা যাবে না।</p>
                @endunless
                <p class="mt-4 text-xs leading-5 text-slate-500">Production-এ HTTPS ব্যবহার করুন। Token হারালে বা প্রকাশ পেলে বাতিল করে নতুন token তৈরি করুন। প্রতি মিনিটে সর্বোচ্চ ৬০টি request গ্রহণ করা হবে।</p>
            </section>
        @endif

        <p class="mt-4 text-center text-xs text-slate-500">এই প্রতিষ্ঠানের তথ্য শুধু আপনার এজেন্ট পোর্টাল ও রিপোর্টে ব্যবহৃত হবে।</p>
    </main>

    <script>
        document.getElementById('logo').addEventListener('change', function (event) {
            const file = event.target.files[0];
            if (!file) return;
            const removeLogo = document.querySelector('input[name="remove_logo"]');
            if (removeLogo) removeLogo.checked = false;
            const preview = document.getElementById('agent-logo-preview');
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('hidden');
            const placeholder = document.getElementById('agent-logo-placeholder');
            if (placeholder) placeholder.classList.add('hidden');
        });
    </script>
</body>
</html>
