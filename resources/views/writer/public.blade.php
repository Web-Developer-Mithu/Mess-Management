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

<body class="bg-[#FAF7F2] text-stone-800 antialiased selection:bg-amber-200 selection:text-stone-900">
    <!-- Navbar -->
    <header class="sticky top-0 z-40 bg-[#FAF7F2]/90 backdrop-blur-md border-b border-stone-200/80">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between">
            <a href="#home" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-amber-600 to-rose-700 text-white flex items-center justify-center font-bold text-lg shadow-sm">
                    {{ mb_substr($profile->name, 0, 1) }}
                </div>
                <div>
                    <div class="text-base font-bold text-stone-900 leading-tight">{{ $profile->name }}</div>
                    <div class="text-[11px] text-amber-700 font-medium">কবি ও লেখক</div>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-6 text-sm font-semibold text-stone-700">
                <a href="#home" class="hover:text-amber-700 transition">হোম</a>
                <a href="#about" class="hover:text-amber-700 transition">পরিচিতি</a>
                <a href="#books" class="hover:text-amber-700 transition">বইসমূহ</a>
                <a href="#writings" class="hover:text-amber-700 transition">কবিতা ও লেখা</a>
                <a href="#achievements" class="hover:text-amber-700 transition">অর্জন</a>
                <a href="#contact" class="hover:text-amber-700 transition">যোগাযোগ</a>
            </nav>

            <a href="{{ route('login') }}"
                class="rounded-full bg-stone-900 px-4 py-2 text-xs font-semibold text-white hover:bg-amber-700 transition">
                Writer Login
            </a>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="home" class="relative overflow-hidden py-16 sm:py-24 px-4 sm:px-6">
        <div class="max-w-5xl mx-auto text-center">
            <span class="inline-block rounded-full bg-amber-100 border border-amber-200 px-4 py-1 text-xs font-semibold text-amber-800 mb-5">
                বাংলাদেশের সৃজনশীল কলম • ২০২৬ প্রথম আলো ফিচার্ড
            </span>
            <h1 class="text-4xl sm:text-6xl font-bold text-stone-900 tracking-tight leading-tight">
                {{ $profile->name }}
            </h1>
            <p class="mt-4 text-base sm:text-lg text-stone-600 max-w-2xl mx-auto leading-relaxed">
                {{ $profile->tagline }}
            </p>
            @if ($profile->quote)
                <blockquote class="mt-6 text-lg sm:text-xl font-semibold italic text-amber-800">
                    "{{ $profile->quote }}"
                </blockquote>
            @endif

            <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                <a href="#books"
                    class="rounded-full bg-amber-700 px-6 py-3 text-sm font-semibold text-white shadow-md hover:bg-amber-800 transition">
                    বইসমূহ দেখুন
                </a>
                <a href="#writings"
                    class="rounded-full border border-stone-300 bg-white px-6 py-3 text-sm font-semibold text-stone-800 hover:border-amber-600 hover:text-amber-800 transition">
                    কবিতা পড়ুন →
                </a>
            </div>

            <!-- Stats -->
            <div class="mt-14 grid grid-cols-2 sm:grid-cols-4 gap-4 max-w-3xl mx-auto">
                <div class="rounded-2xl bg-white border border-stone-200/80 p-4 shadow-xs">
                    <div class="text-2xl font-bold text-amber-700">{{ $books->count() }}+</div>
                    <div class="text-xs text-stone-500 mt-1">প্রকাশিত বই</div>
                </div>
                <div class="rounded-2xl bg-white border border-stone-200/80 p-4 shadow-xs">
                    <div class="text-2xl font-bold text-amber-700">৭+</div>
                    <div class="text-xs text-stone-500 mt-1">বছরের যাত্রা</div>
                </div>
                <div class="rounded-2xl bg-white border border-stone-200/80 p-4 shadow-xs">
                    <div class="text-2xl font-bold text-amber-700">হাজার+</div>
                    <div class="text-xs text-stone-500 mt-1">পাঠকের ভালোবাসা</div>
                </div>
                <div class="rounded-2xl bg-white border border-stone-200/80 p-4 shadow-xs">
                    <div class="text-2xl font-bold text-amber-700">২০২৬</div>
                    <div class="text-xs text-stone-500 mt-1">প্রথম আলো ফিচার্ড</div>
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
                        <span class="rounded-full bg-stone-100 border border-stone-200 px-3 py-1 text-xs font-medium text-stone-700">{{ $tag }}</span>
                    @endforeach
                </div>
            </div>

            <div class="rounded-2xl bg-[#FAF7F2] border border-stone-200 p-6 space-y-4">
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
    <section id="books" class="py-16 px-4 sm:px-6">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-10">
                <div class="text-xs font-bold uppercase tracking-wider text-amber-700">প্রকাশনা</div>
                <h2 class="text-3xl font-bold text-stone-900 mt-1">প্রকাশিত বইসমূহ</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($books as $book)
                    <div class="rounded-2xl bg-white border border-stone-200 p-6 shadow-sm hover:shadow-md hover:border-amber-300 transition flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between text-xs font-semibold text-amber-700 mb-3">
                                <span>{{ $book->category ?: 'কাব্যগ্রন্থ' }}</span>
                                <span>{{ $book->published_year }}</span>
                            </div>
                            <h3 class="text-xl font-bold text-stone-900 mb-2">{{ $book->title }}</h3>
                            <p class="text-sm text-stone-600 leading-relaxed">{{ $book->content }}</p>
                        </div>
                        <div class="mt-5 pt-4 border-t border-stone-100 text-xs font-semibold text-stone-500">
                            লেখক: {{ $profile->name }}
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
                    <article class="rounded-2xl bg-[#FAF7F2] border border-stone-200 p-6 flex flex-col justify-between">
                        <div>
                            <span class="inline-block rounded-full bg-amber-100 px-3 py-0.5 text-[11px] font-semibold text-amber-800 mb-3">
                                {{ $writing->category ?: ucfirst($writing->type) }}
                            </span>
                            <h3 class="text-xl font-bold text-stone-900 mb-3">{{ $writing->title }}</h3>
                            <div class="text-sm text-stone-700 leading-relaxed whitespace-pre-line">
                                {{ $writing->content }}
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Achievements & Testimonials -->
    <section id="achievements" class="py-16 px-4 sm:px-6">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-10">
                <div class="text-xs font-bold uppercase tracking-wider text-amber-700">অর্জন ও পাঠক মতামত</div>
                <h2 class="text-3xl font-bold text-stone-900 mt-1">পাঠকের ভালোবাসা ও স্বীকৃতি</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="rounded-2xl bg-white border border-stone-200 p-6 shadow-xs">
                    <div class="text-amber-500 text-sm mb-2">★★★★★</div>
                    <p class="text-sm text-stone-700 italic">"পানি লাগবো পানি? পড়ে চোখে জল এসে গেল। এত সহজ শব্দে এত গভীর অনুভূতি — আসিফ আহমেদ সত্যিই অসাধারণ।"</p>
                    <div class="mt-4 text-xs font-bold text-stone-900">রাহেলা বেগম • ঢাকা</div>
                </div>
                <div class="rounded-2xl bg-white border border-stone-200 p-6 shadow-xs">
                    <div class="text-amber-500 text-sm mb-2">★★★★★</div>
                    <p class="text-sm text-stone-700 italic">"পর জনম বইটি আমার জীবনের সাথে এতটাই মিলে গেছে যে মনে হলো এই কবিতাগুলো আমার কথা বলছে।"</p>
                    <div class="mt-4 text-xs font-bold text-stone-900">মোহাম্মদ তানভীর • চট্টগ্রাম</div>
                </div>
                <div class="rounded-2xl bg-white border border-stone-200 p-6 shadow-xs">
                    <div class="text-amber-500 text-sm mb-2">★★★★★</div>
                    <p class="text-sm text-stone-700 italic">"তোমার স্বপ্নে আমি পড়ার পর রাতে ঘুম আসেনি। কবিতার প্রতিটি লাইন যেন মনের কথা বলছে।"</p>
                    <div class="mt-4 text-xs font-bold text-stone-900">ফারহানা আক্তার • সিলেট</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact & Footer -->
    <footer id="contact" class="bg-stone-900 text-stone-300 py-12 px-4 sm:px-6">
        <div class="max-w-5xl mx-auto flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
            <div>
                <h3 class="text-xl font-bold text-white">{{ $profile->name }}</h3>
                <p class="text-xs text-stone-400 mt-1">কবি ও লেখক · {{ $profile->location ?: 'বাংলাদেশ' }}</p>
                @if ($profile->email)
                    <p class="text-xs text-amber-400 mt-2">✉️ {{ $profile->email }}</p>
                @endif
            </div>
            <div class="text-xs text-stone-400">
                &copy; {{ date('Y') }} {{ $profile->name }}। সর্বস্বত্ব সংরক্ষিত।
            </div>
        </div>
    </footer>
</body>

</html>

