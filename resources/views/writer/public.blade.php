<!DOCTYPE html>
<html lang="bn" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $profile->name }} — কবি ও লেখক</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Serif+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Nikosh', 'NikoshBAN', 'SolaimanLipi', 'Noto Serif Bengali', 'Inter', system-ui, sans-serif;
        }
    </style>
</head>

<body class="bg-[#FAF6EE] text-stone-800 antialiased selection:bg-amber-200 selection:text-stone-900">
    <!-- Navbar -->
    <header class="sticky top-0 z-40 bg-[#FAF6EE]/95 backdrop-blur-md border-b border-amber-200/60">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3.5 flex items-center justify-between">
            <a href="#home" class="flex items-center gap-3">
                <img src="{{ $profile->avatar_path ? asset('storage/' . $profile->avatar_path) : asset('images/writer/author.jpg') }}" alt="{{ $profile->name }}"
                    class="w-10 h-10 rounded-full object-cover border-2 border-amber-500 shadow-sm">
                <div>
                    <div class="text-base font-bold text-stone-900 leading-tight">{{ $profile->name }}</div>
                    <div class="text-[11px] text-amber-700 font-semibold">কবি ও লেখক</div>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-6 text-sm font-semibold text-stone-700">
                <a href="#home" class="hover:text-amber-700 transition">হোম</a>
                <a href="#about" class="hover:text-amber-700 transition">পরিচিতি</a>
                <a href="#books" class="hover:text-amber-700 transition">বইসমূহ</a>
                <a href="#writings" class="hover:text-amber-700 transition">কবিতা ও লেখা</a>
                <a href="#achievements" class="hover:text-amber-700 transition">পাঠক মতামত</a>
                <a href="#contact" class="hover:text-amber-700 transition">যোগাযোগ</a>
            </nav>

            <div class="flex items-center gap-2">
                <a href="{{ route('login') }}"
                    class="rounded-full bg-stone-900 px-4 py-2 text-xs font-semibold text-white hover:bg-amber-700 transition shadow-xs">
                    Writer Login
                </a>
                <button type="button" onclick="document.getElementById('mobileNav').classList.toggle('hidden')"
                    class="md:hidden rounded-xl bg-amber-100/80 p-2 text-stone-800">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
        <div id="mobileNav" class="hidden md:hidden border-t border-amber-200/60 bg-white px-4 py-3 space-y-2 text-sm font-semibold text-stone-700">
            <a href="#home" class="block py-1.5">হোম</a>
            <a href="#about" class="block py-1.5">পরিচিতি</a>
            <a href="#books" class="block py-1.5">বইসমূহ</a>
            <a href="#writings" class="block py-1.5">কবিতা ও লেখা</a>
            <a href="#achievements" class="block py-1.5">পাঠক মতামত</a>
            <a href="#contact" class="block py-1.5">যোগাযোগ</a>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="home" class="relative overflow-hidden py-14 sm:py-24 px-4 sm:px-6 bg-cover bg-center"
        style="background-image: url('{{ asset('images/writer/hero-bg.jpg') }}');">
        <div class="absolute inset-0" style="background: linear-gradient(to bottom, rgba(250, 246, 238, 0.62), rgba(250, 246, 238, 0.52), #FAF6EE);"></div>
        <div class="relative z-10 max-w-5xl mx-auto text-center">
            <div class="mb-6 flex justify-center">
                <img src="{{ $profile->avatar_path ? asset('storage/' . $profile->avatar_path) : asset('images/writer/author.jpg') }}" alt="{{ $profile->name }}"
                    class="w-32 h-32 sm:w-40 sm:h-40 rounded-full object-cover border-4 border-white shadow-xl ring-4 ring-amber-200/80">
            </div>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-amber-100 to-rose-100 border border-amber-200 px-4 py-1 text-xs font-semibold text-amber-900 mb-5 shadow-xs">
                ✨ বাংলাদেশের সৃজনশীল কলম • ২০২৬ প্রথম আলো ফিচার্ড
            </span>
            <h1 class="text-4xl sm:text-6xl font-bold text-stone-900 tracking-tight leading-tight"
                style="text-shadow: 0 2px 16px rgba(255, 255, 255, 0.95), 0 0 6px rgba(255, 255, 255, 0.8);">
                {{ $profile->name }}
            </h1>
            <p class="mt-4 text-base sm:text-lg font-medium text-stone-800 max-w-2xl mx-auto leading-relaxed"
                style="text-shadow: 0 1px 10px rgba(255, 255, 255, 0.95);">
                {{ $profile->tagline }}
            </p>
            @if ($profile->quote)
                <blockquote class="mt-6 inline-block rounded-2xl bg-white/80 border border-amber-200/80 px-6 py-3 text-base sm:text-xl font-semibold italic text-amber-900 shadow-xs">
                    "{{ $profile->quote }}"
                </blockquote>
            @endif

            <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                <a href="#books"
                    class="rounded-full bg-gradient-to-r from-amber-700 to-rose-700 px-7 py-3 text-sm font-semibold text-white shadow-md hover:opacity-95 transition">
                    📚 বইসমূহ দেখুন
                </a>
                <a href="#writings"
                    class="rounded-full border border-stone-300 bg-white px-7 py-3 text-sm font-semibold text-stone-800 hover:border-amber-600 hover:text-amber-800 transition shadow-xs">
                    ✍️ কবিতা পড়ুন →
                </a>
            </div>

            <!-- Stats -->
            <div class="mt-12 grid grid-cols-2 sm:grid-cols-4 gap-4 max-w-3xl mx-auto">
                <div class="rounded-2xl bg-gradient-to-br from-amber-50 to-orange-100/80 border border-amber-200 p-4 shadow-sm">
                    <div class="text-2xl font-bold text-amber-700">{{ $books->count() }}+</div>
                    <div class="text-xs font-medium text-amber-900/70 mt-1">প্রকাশিত বই</div>
                </div>
                <div class="rounded-2xl bg-gradient-to-br from-rose-50 to-pink-100/80 border border-rose-200 p-4 shadow-sm">
                    <div class="text-2xl font-bold text-rose-700">৭+</div>
                    <div class="text-xs font-medium text-rose-900/70 mt-1">বছরের যাত্রা</div>
                </div>
                <div class="rounded-2xl bg-gradient-to-br from-emerald-50 to-teal-100/80 border border-emerald-200 p-4 shadow-sm">
                    <div class="text-2xl font-bold text-emerald-700">হাজার+</div>
                    <div class="text-xs font-medium text-emerald-900/70 mt-1">পাঠকের ভালোবাসা</div>
                </div>
                <div class="rounded-2xl bg-gradient-to-br from-indigo-50 to-violet-100/80 border border-indigo-200 p-4 shadow-sm">
                    <div class="text-2xl font-bold text-indigo-700">২০২৬</div>
                    <div class="text-xs font-medium text-indigo-900/70 mt-1">প্রথম আলো ফিচার্ড</div>
                </div>
            </div>
        </div>
    </section>

    <!-- About & Journey -->
    <section id="about" class="py-16 px-4 sm:px-6 bg-white border-y border-stone-200/70">
        <div class="max-w-5xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-10 items-start">
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-amber-700 mb-2">লেখক পরিচিতি</div>
                <h2 class="text-3xl font-bold text-stone-900 mb-4">কলম হাতে নেওয়ার যাত্রা</h2>
                <div class="text-sm sm:text-base text-stone-600 leading-relaxed whitespace-pre-line">
                    {{ $profile->bio }}
                </div>
                <div class="mt-6 flex flex-wrap gap-2">
                    @foreach (['কবিতা', 'ছোট গল্প', 'প্রবন্ধ', 'সাহিত্য সমালোচনা', 'বাংলা সাহিত্য', 'দেশপ্রেম'] as $tag)
                        <span class="rounded-full bg-amber-50 border border-amber-200 px-3 py-1 text-xs font-medium text-amber-900">{{ $tag }}</span>
                    @endforeach
                </div>
            </div>

            <div class="rounded-2xl bg-gradient-to-br from-[#FAF6EE] to-amber-50/40 border border-amber-200/80 p-6 space-y-4 shadow-xs">
                <h3 class="text-lg font-bold text-stone-900">সাহিত্য যাত্রা (২০১৯ - ২০২৬)</h3>
                <div class="space-y-3 text-xs sm:text-sm">
                    <div class="border-l-2 border-amber-600 pl-3">
                        <div class="font-bold text-amber-800">২০১৯ — প্রথম লেখা প্রকাশ</div>
                        <p class="text-stone-600">স্থানীয় সাহিত্য পত্রিকায় প্রথম কবিতা প্রকাশিত হয়।</p>
                    </div>
                    <div class="border-l-2 border-amber-600 pl-3">
                        <div class="font-bold text-amber-800">২০২১ — অনলাইনে সক্রিয়তা</div>
                        <p class="text-stone-600">সামাজিক মাধ্যমে নিয়মিত কবিতা শেয়ার শুরু ও হাজারো পাঠকের ভালোবাসা।</p>
                    </div>
                    <div class="border-l-2 border-amber-600 pl-3">
                        <div class="font-bold text-amber-800">২০২৩ — প্রথম বই: পর জনম ও তোমার স্বপ্নে আমি</div>
                        <p class="text-stone-600">বইমেলায় প্রথম দুটি কাব্যগ্রন্থ প্রকাশিত হয়।</p>
                    </div>
                    <div class="border-l-2 border-amber-600 pl-3">
                        <div class="font-bold text-amber-800">২০২৪ — পানি লাগবো পানি?</div>
                        <p class="text-stone-600">তৃতীয় কাব্যগ্রন্থ প্রকাশিত, সর্বাধিক বিক্রিত বই হিসেবে স্বীকৃতি।</p>
                    </div>
                    <div class="border-l-2 border-amber-600 pl-3">
                        <div class="font-bold text-amber-800">২০২৬ — প্রথম আলোতে বিশেষ প্রতিবেদন</div>
                        <p class="text-stone-600">জাতীয় দৈনিক প্রথম আলোতে বিশেষ প্রতিবেদন প্রকাশিত হয়।</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Books -->
    <section id="books" class="py-16 px-4 sm:px-6 bg-gradient-to-b from-[#FAF6EE] via-rose-50/35 to-amber-50/40">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-10">
                <div class="text-xs font-bold uppercase tracking-wider text-amber-700">প্রকাশনা</div>
                <h2 class="text-3xl font-bold text-stone-900 mt-1">প্রকাশিত বইসমূহ</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($books as $book)
                    @php
                        $cover = $book->image_path
                            ? asset('storage/' . $book->image_path)
                            : match (true) {
                                str_contains($book->title, 'পানি') => asset('images/writer/book-pani.jpg'),
                                str_contains($book->title, 'পর জনম') => asset('images/writer/book-por.jpg'),
                                str_contains($book->title, 'তোমার স্বপ্নে') => asset('images/writer/book-toma.jpg'),
                                default => null,
                            };
                    @endphp
                    <div class="rounded-2xl bg-white border border-amber-200/70 overflow-hidden shadow-md hover:shadow-2xl hover:-translate-y-1.5 hover:border-amber-400 transition-all duration-300 flex flex-col justify-between group">
                        @if ($cover)
                            <div class="h-56 w-full overflow-hidden bg-stone-100">
                                <img src="{{ $cover }}" alt="{{ $book->title }}" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                            </div>
                        @endif
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between text-xs font-semibold text-amber-700 mb-3">
                                    <span class="rounded-full bg-amber-50 px-2.5 py-0.5 border border-amber-200">{{ $book->category ?: 'কাব্যগ্রন্থ' }}</span>
                                    <span>{{ $book->published_year }}</span>
                                </div>
                                <h3 class="text-xl font-bold text-stone-900 mb-2">{{ $book->title }}</h3>
                                <p class="text-sm text-stone-600 leading-relaxed">{{ $book->content }}</p>
                            </div>
                            <div class="mt-5 pt-4 border-t border-stone-100 flex items-center justify-between text-xs font-semibold text-stone-500">
                                <span>লেখক: {{ $profile->name }}</span>
                                <button type="button"
                                    onclick="openReaderModal({{ json_encode($book->title) }}, {{ json_encode($book->category ?: 'কাব্যগ্রন্থ') }}, {{ json_encode($book->content) }})"
                                    class="rounded-full bg-amber-50 border border-amber-200 px-3 py-1 text-amber-800 font-semibold hover:bg-amber-700 hover:text-white transition">
                                    বিস্তারিত →
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Poems & Writings -->
    <section id="writings" class="py-16 px-4 sm:px-6 bg-white border-y border-stone-200/70">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-10">
                <div class="text-xs font-bold uppercase tracking-wider text-amber-700">কবিতা ও সাহিত্য</div>
                <h2 class="text-3xl font-bold text-stone-900 mt-1">কবিতা ও লেখাসমগ্র</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($writings as $writing)
                    <article class="relative rounded-2xl bg-gradient-to-br from-white via-[#FAF6EE] to-amber-50/60 border border-amber-200/80 p-6 shadow-sm hover:shadow-xl hover:-translate-y-1.5 hover:border-amber-400 transition-all duration-300 flex flex-col justify-between">
                        <div>
                            @if ($writing->image_path)
                                <div class="h-44 w-full overflow-hidden rounded-xl mb-4 bg-stone-100 border border-amber-100">
                                    <img src="{{ asset('storage/' . $writing->image_path) }}" alt="{{ $writing->title }}"
                                        class="w-full h-full object-cover">
                                </div>
                            @endif
                            <div class="flex items-center justify-between mb-3">
                                <span class="inline-block rounded-full bg-amber-100/90 border border-amber-200 px-3 py-0.5 text-[11px] font-semibold text-amber-900">
                                    {{ $writing->category ?: ucfirst($writing->type) }}
                                </span>
                                <span class="text-amber-300 text-2xl font-serif leading-none select-none">❝</span>
                            </div>
                            <h3 class="text-xl font-bold text-stone-900 mb-3">{{ $writing->title }}</h3>
                            <div class="text-sm text-stone-700 leading-relaxed whitespace-pre-line line-clamp-6">
                                {{ $writing->content }}
                            </div>
                        </div>
                        <div class="mt-5 pt-3 border-t border-amber-200/60 flex justify-end">
                            <button type="button"
                                onclick="openReaderModal({{ json_encode($writing->title) }}, {{ json_encode($writing->category ?: ucfirst($writing->type)) }}, {{ json_encode($writing->content) }})"
                                class="rounded-full bg-stone-900 px-4 py-1.5 text-xs font-semibold text-white hover:bg-amber-700 transition shadow-xs">
                                সম্পূর্ণ পড়ুন →
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Photo Gallery -->
    <section id="gallery" class="py-16 px-4 sm:px-6">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-10">
                <div class="text-xs font-bold uppercase tracking-wider text-amber-700">ছবির গল্প</div>
                <h2 class="text-3xl font-bold text-stone-900 mt-1">আলোকচিত্র গ্যালারি</h2>
                <p class="text-sm text-stone-500 mt-1">স্মৃতির আলোয় ধরে রাখা মুহূর্তগুলো।</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                @foreach ([
                    ['img' => 'images/writer/slide-1.jpg', 'title' => 'সাহিত্য অনুষ্ঠান'],
                    ['img' => 'images/writer/slide-2.jpg', 'title' => 'বইমেলা'],
                    ['img' => 'images/writer/slide-3.jpg', 'title' => 'লেখকের মুহূর্ত'],
                ] as $item)
                    <div class="rounded-2xl overflow-hidden bg-white border border-stone-200 shadow-sm group">
                        <div class="h-60 overflow-hidden">
                            <img src="{{ asset($item['img']) }}" alt="{{ $item['title'] }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        </div>
                        <div class="p-4 text-center text-sm font-bold text-stone-800">{{ $item['title'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Achievements & Testimonials -->
    <section id="achievements" class="py-16 px-4 sm:px-6 bg-gradient-to-b from-[#FAF6EE] to-indigo-50/40">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-10">
                <div class="text-xs font-bold uppercase tracking-wider text-amber-700">অর্জন ও পাঠক মতামত</div>
                <h2 class="text-3xl font-bold text-stone-900 mt-1">পাঠকের ভালোবাসা ও স্বীকৃতি</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="rounded-2xl bg-white border border-amber-200 border-t-4 border-t-amber-500 p-6 shadow-sm">
                    <div class="text-amber-500 text-sm mb-2">★★★★★</div>
                    <p class="text-sm text-stone-700 italic">"পানি লাগবো পানি? পড়ে চোখে জল এসে গেল। এত সহজ শব্দে এত গভীর অনুভূতি — আসিফ আহমেদ সত্যিই অসাধারণ।"</p>
                    <div class="mt-4 text-xs font-bold text-amber-800">রাহেলা বেগম • ঢাকা</div>
                </div>
                <div class="rounded-2xl bg-white border border-rose-200 border-t-4 border-t-rose-500 p-6 shadow-sm">
                    <div class="text-amber-500 text-sm mb-2">★★★★★</div>
                    <p class="text-sm text-stone-700 italic">"পর জনম বইটি আমার জীবনের সাথে এতটাই মিলে গেছে যে মনে হলো এই কবিতাগুলো আমার কথা বলছে।"</p>
                    <div class="mt-4 text-xs font-bold text-rose-800">মোহাম্মদ তানভীর • চট্টগ্রাম</div>
                </div>
                <div class="rounded-2xl bg-white border border-emerald-200 border-t-4 border-t-emerald-500 p-6 shadow-sm">
                    <div class="text-amber-500 text-sm mb-2">★★★★★</div>
                    <p class="text-sm text-stone-700 italic">"তোমার স্বপ্নে আমি পড়ার পর রাতে ঘুম আসেনি। কবিতার প্রতিটি লাইন যেন মনের কথা বলছে।"</p>
                    <div class="mt-4 text-xs font-bold text-emerald-800">ফারহানা আক্তার • সিলেট</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact & Footer -->
    <footer id="contact" class="relative bg-stone-950 text-stone-300">
        <div class="h-1 w-full bg-gradient-to-r from-amber-500 via-rose-500 to-indigo-500"></div>
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 pb-10 border-b border-white/10">
                <div>
                    <div class="flex items-center gap-3">
                        <img src="{{ $profile->avatar_path ? asset('storage/' . $profile->avatar_path) : asset('images/writer/author.jpg') }}"
                            alt="{{ $profile->name }}" class="w-12 h-12 rounded-full object-cover border-2 border-amber-500">
                        <div>
                            <h3 class="text-lg font-bold text-white">{{ $profile->name }}</h3>
                            <p class="text-xs text-amber-400">কবি ও লেখক · {{ $profile->location ?: 'বাংলাদেশ' }}</p>
                        </div>
                    </div>
                    @if ($profile->email)
                        <p class="text-xs text-stone-400 mt-4">✉️ {{ $profile->email }}</p>
                    @endif
                </div>

                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-amber-400 mb-3">দ্রুত লিংক</h4>
                    <ul class="grid grid-cols-2 gap-2 text-xs text-stone-400">
                        <li><a href="#home" class="hover:text-white transition">হোম</a></li>
                        <li><a href="#about" class="hover:text-white transition">পরিচিতি</a></li>
                        <li><a href="#books" class="hover:text-white transition">বইসমূহ</a></li>
                        <li><a href="#writings" class="hover:text-white transition">কবিতা ও লেখা</a></li>
                        <li><a href="#gallery" class="hover:text-white transition">গ্যালারি</a></li>
                        <li><a href="#achievements" class="hover:text-white transition">পাঠক মতামত</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-amber-400 mb-3">সাহিত্য ভাবনা</h4>
                    <p class="text-xs text-stone-400 italic leading-relaxed">
                        "{{ $profile->quote ?: 'শব্দই আমার অস্ত্র, কবিতাই আমার যুদ্ধ — মানবতার পক্ষে।' }}"
                    </p>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 text-xs text-stone-400">
                <div>&copy; {{ date('Y') }} {{ $profile->name }}। সর্বস্বত্ব সংরক্ষিত।</div>
                <div class="inline-flex items-center gap-2 rounded-full bg-white/5 border border-white/10 px-4 py-1.5">
                    <span>Developed By :</span>
                    <a href="https://www.facebook.com/Try.to.be.a.rainbow.in.someones.cloud.M2" target="_blank" rel="noopener noreferrer"
                        class="font-semibold text-amber-400 hover:text-amber-300 transition">
                        Md. Mithu Rahman ↗
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Reader Modal -->
    <div id="readerModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-stone-950/60 backdrop-blur-xs p-4">
        <div class="w-full max-w-2xl max-h-[85vh] flex flex-col rounded-2xl bg-[#FAF6EE] border border-amber-200 shadow-2xl overflow-hidden">
            <div class="px-6 py-4 bg-white border-b border-amber-200/70 flex items-center justify-between">
                <div>
                    <span id="rm_category" class="inline-block rounded-full bg-amber-100 px-2.5 py-0.5 text-[11px] font-semibold text-amber-900"></span>
                    <h3 id="rm_title" class="text-xl font-bold text-stone-900 mt-1"></h3>
                </div>
                <button type="button" onclick="closeReaderModal()" class="rounded-full bg-stone-100 w-8 h-8 flex items-center justify-center text-stone-600 hover:bg-stone-200 text-lg">&times;</button>
            </div>
            <div class="p-6 overflow-y-auto">
                <div id="rm_content" class="text-base text-stone-800 leading-loose whitespace-pre-line"></div>
            </div>
        </div>
    </div>

    <script>
        function openReaderModal(title, category, content) {
            document.getElementById('rm_title').textContent = title;
            document.getElementById('rm_category').textContent = category;
            document.getElementById('rm_content').textContent = content;
            const m = document.getElementById('readerModal');
            m.classList.remove('hidden');
            m.classList.add('flex');
        }
        function closeReaderModal() {
            const m = document.getElementById('readerModal');
            m.classList.add('hidden');
            m.classList.remove('flex');
        }
    </script>
</body>

</html>
