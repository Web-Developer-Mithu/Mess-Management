<!DOCTYPE html>
<html lang="bn" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $profile->name }} — Writer Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Serif+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Nikosh', 'NikoshBAN', 'SolaimanLipi', 'Noto Serif Bengali', 'Inter', system-ui, sans-serif; }
    </style>
</head>

<body class="bg-stone-50 text-stone-800 antialiased">
    <div class="flex h-screen overflow-hidden">
        <!-- Mobile Drawer Backdrop -->
        <div id="writerBackdrop" onclick="toggleWriterSidebar(false)"
            class="fixed inset-0 z-30 bg-stone-900/60 backdrop-blur-xs hidden lg:hidden"></div>

        <!-- Sidebar -->
        <aside id="writerSidebar"
            class="fixed inset-y-0 left-0 z-40 w-68 shrink-0 bg-stone-900 text-stone-200 flex flex-col transition-transform duration-300 -translate-x-full lg:static lg:translate-x-0 lg:z-20 shadow-2xl">
            <div class="p-5 border-b border-white/10 flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-500 to-rose-600 text-white flex items-center justify-center font-bold text-lg shadow">
                    {{ mb_substr($profile->name, 0, 1) }}
                </div>
                <div class="min-w-0">
                    <div class="text-sm font-bold text-white truncate">{{ $profile->name }}</div>
                    <div class="text-[11px] text-amber-400 font-medium">Writer Admin Panel</div>
                </div>
            </div>

            <nav class="flex-1 p-4 space-y-1.5 overflow-y-auto text-sm font-semibold">
                <a href="#overviewSection" data-sidebar-nav="overviewSection" onclick="setActiveNav('overviewSection'); toggleWriterSidebar(false)"
                    class="sidebar-nav-link flex items-center gap-3 rounded-xl px-4 py-3 text-amber-300 bg-white/10 transition">
                    <span>📊</span><span>ড্যাশবোর্ড</span>
                </a>
                <a href="#publishSection" data-sidebar-nav="publishSection" onclick="setActiveNav('publishSection'); toggleWriterSidebar(false)"
                    class="sidebar-nav-link flex items-center gap-3 rounded-xl px-4 py-3 text-stone-300 hover:bg-white/5 hover:text-white transition">
                    <span>✍️</span><span>নতুন লেখা পাবলিশ</span>
                </a>
                <a href="#writingsSection" data-sidebar-nav="writingsSection" onclick="setActiveNav('writingsSection'); toggleWriterSidebar(false)"
                    class="sidebar-nav-link flex items-center gap-3 rounded-xl px-4 py-3 text-stone-300 hover:bg-white/5 hover:text-white transition">
                    <span>📚</span><span>সকল লেখাসমূহ ({{ $posts->count() }})</span>
                </a>
                <a href="#profileSection" data-sidebar-nav="profileSection" onclick="setActiveNav('profileSection'); toggleWriterSidebar(false)"
                    class="sidebar-nav-link flex items-center gap-3 rounded-xl px-4 py-3 text-stone-300 hover:bg-white/5 hover:text-white transition">
                    <span>👤</span><span>প্রোফাইল ও পরিচিতি</span>
                </a>
                <a href="#passwordSection" data-sidebar-nav="passwordSection" onclick="setActiveNav('passwordSection'); toggleWriterSidebar(false)"
                    class="sidebar-nav-link flex items-center gap-3 rounded-xl px-4 py-3 text-stone-300 hover:bg-white/5 hover:text-white transition">
                    <span>🔑</span><span>পাসওয়ার্ড পরিবর্তন</span>
                </a>
                <a href="{{ route('writer.public', $profile->slug) }}" target="_blank"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-emerald-300 hover:bg-white/5 hover:text-emerald-200 transition">
                    <span>🌐</span><span>পাবলিক ওয়েবসাইট ↗</span>
                </a>
            </nav>

            <div class="p-4 border-t border-white/10 space-y-2">
                @if (session()->has('impersonate_by'))
                    <form method="POST" action="{{ route('writer.impersonate.leave') }}">
                        @csrf
                        <button type="submit"
                            class="w-full rounded-xl bg-indigo-600 px-4 py-2.5 text-xs font-bold text-white hover:bg-indigo-500 transition">
                            ← Super Admin-এ ফিরুন
                        </button>
                    </form>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full rounded-xl bg-white/10 px-4 py-2.5 text-xs font-bold text-stone-200 hover:bg-rose-600 hover:text-white transition">
                        🚪 লগআউট
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden pb-16 lg:pb-0">
            <!-- Mobile Top Bar -->
            <header class="lg:hidden sticky top-0 z-20 bg-white border-b border-stone-200 px-4 py-3 flex items-center justify-between shadow-xs">
                <button type="button" onclick="toggleWriterSidebar(true)"
                    class="rounded-xl bg-stone-100 p-2 text-stone-700">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <div class="font-bold text-stone-900 text-sm truncate">{{ $profile->name }}</div>
                <a href="{{ route('writer.public', $profile->slug) }}" target="_blank"
                    class="rounded-xl bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">
                    🌐 সাইট
                </a>
            </header>

            <main class="flex-1 overflow-y-auto p-4 sm:p-8 space-y-6">
                @if (session('success'))
                    <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Overview Stats -->
                <div id="overviewSection" class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div class="rounded-2xl bg-white border border-stone-200 p-4 shadow-xs">
                        <div class="text-xs font-semibold text-stone-500">মোট লেখা</div>
                        <div class="text-2xl font-bold text-stone-900 mt-1">{{ $posts->count() }}</div>
                    </div>
                    <div class="rounded-2xl bg-white border border-amber-200 p-4 shadow-xs">
                        <div class="text-xs font-semibold text-amber-700">কবিতা</div>
                        <div class="text-2xl font-bold text-amber-800 mt-1">{{ $posts->where('type', 'poem')->count() }}</div>
                    </div>
                    <div class="rounded-2xl bg-white border border-indigo-200 p-4 shadow-xs">
                        <div class="text-xs font-semibold text-indigo-700">বই</div>
                        <div class="text-2xl font-bold text-indigo-800 mt-1">{{ $posts->where('type', 'book')->count() }}</div>
                    </div>
                    <div class="rounded-2xl bg-white border border-emerald-200 p-4 shadow-xs">
                        <div class="text-xs font-semibold text-emerald-700">গল্প / প্রবন্ধ</div>
                        <div class="text-2xl font-bold text-emerald-800 mt-1">{{ $posts->whereIn('type', ['story', 'article'])->count() }}</div>
                    </div>
                </div>

                <!-- Publish New Writing -->
                <div id="publishSection" class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-stone-900 mb-4">✍️ নতুন লেখা পাবলিশ করুন</h2>
                    <form method="POST" action="{{ route('writer.posts.store') }}" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-stone-700 mb-1">ধরন *</label>
                                <select name="type" required class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                                    <option value="poem">কবিতা (Poem)</option>
                                    <option value="story">ছোট গল্প (Story)</option>
                                    <option value="article">প্রবন্ধ (Article)</option>
                                    <option value="book">বই (Book)</option>
                                </select>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-semibold text-stone-700 mb-1">শিরোনাম (Title) *</label>
                                <input type="text" name="title" required placeholder="লেখার শিরোনাম..."
                                    class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-stone-700 mb-1">ক্যাটাগরি / সাল</label>
                                <input type="text" name="category" placeholder="যেমন: প্রেমের কবিতা"
                                    class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-stone-700 mb-1">মূল লেখা *</label>
                            <textarea name="content" rows="5" required placeholder="আপনার কবিতা, গল্প বা প্রবন্ধ লিখুন..."
                                class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"></textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-stone-700 mb-1">লেখার ছবি / কভার (ঐচ্ছিক)</label>
                            <input type="file" name="image" accept="image/*"
                                class="w-full rounded-lg border border-stone-300 px-3 py-2 text-xs text-stone-600 file:mr-3 file:rounded-md file:border-0 file:bg-amber-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-amber-800">
                        </div>
                        <div class="flex items-center justify-between">
                            <label class="inline-flex items-center gap-2 text-xs font-semibold text-stone-700">
                                <input type="checkbox" name="is_published" value="1" checked class="rounded text-amber-600">
                                ওয়েবসাইটে পাবলিশ করুন
                            </label>
                            <button type="submit"
                                class="rounded-lg bg-amber-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-amber-700 transition">
                                পাবলিশ করুন
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Published Writings -->
                <div id="writingsSection" class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-stone-900 mb-4">📚 আমার লেখাসমূহ ({{ $posts->count() }})</h2>
                    <div class="space-y-4">
                        @foreach ($posts as $post)
                            @php
                                $postImageUrl = $post->image_path
                                    ? asset('storage/' . $post->image_path)
                                    : match (true) {
                                        str_contains($post->title, 'পানি') => asset('images/writer/book-pani.jpg'),
                                        str_contains($post->title, 'পর জনম') => asset('images/writer/book-por.jpg'),
                                        str_contains($post->title, 'তোমার স্বপ্নে') => asset('images/writer/book-toma.jpg'),
                                        default => '',
                                    };
                            @endphp
                            <div class="rounded-xl border border-stone-200 p-4 bg-stone-50/50">
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                                    <div class="flex items-center gap-3">
                                        @if ($postImageUrl)
                                            <img src="{{ $postImageUrl }}" alt="{{ $post->title }}"
                                                class="w-12 h-12 rounded-lg object-cover border border-stone-200 shrink-0">
                                        @endif
                                        <div>
                                            <span class="inline-block rounded-full bg-amber-100 px-2.5 py-0.5 text-[11px] font-semibold text-amber-800 uppercase">
                                                {{ $post->type }} {{ $post->category ? '• ' . $post->category : '' }}
                                            </span>
                                            <h3 class="text-base font-bold text-stone-900 mt-1">{{ $post->title }}</h3>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <button type="button"
                                            onclick="openEditPostModal({{ $post->id }}, '{{ $post->type }}', {{ json_encode($post->title) }}, {{ json_encode($post->category ?? '') }}, {{ json_encode($post->content) }}, {{ $post->is_published ? 'true' : 'false' }}, {{ json_encode($postImageUrl) }})"
                                            class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                                            এডিট
                                        </button>
                                        <form method="POST" action="{{ route('writer.posts.destroy', $post) }}"
                                            onsubmit="return confirm('এই লেখাটি মুছে ফেলতে চান?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-800">মুছুন</button>
                                        </form>
                                    </div>
                                </div>
                                <p class="mt-2 text-xs text-stone-600 whitespace-pre-line line-clamp-3">{{ $post->content }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Update Profile -->
                <div id="profileSection" class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-stone-900 mb-4">👤 প্রোফাইল তথ্য আপডেট করুন</h2>
                    <form method="POST" action="{{ route('writer.profile.update') }}" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-stone-700 mb-1">নাম *</label>
                                <input type="text" name="name" value="{{ old('name', $profile->name) }}" required
                                    class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-stone-700 mb-1">ইমেইল</label>
                                <input type="email" name="email" value="{{ old('email', $profile->email) }}"
                                    class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-stone-700 mb-1">অবস্থান (Location)</label>
                                <input type="text" name="location" value="{{ old('location', $profile->location) }}"
                                    class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-stone-700 mb-1">পরিচিতি (Tagline)</label>
                                <input type="text" name="tagline" value="{{ old('tagline', $profile->tagline) }}"
                                    class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-stone-700 mb-1">প্রিয় উক্তি (Quote)</label>
                                <input type="text" name="quote" value="{{ old('quote', $profile->quote) }}"
                                    class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-stone-700 mb-1">বিস্তারিত জীবনী (Bio)</label>
                            <textarea name="bio" rows="4" class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">{{ old('bio', $profile->bio) }}</textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-stone-700 mb-1">প্রোফাইল ছবি (Avatar)</label>
                            <div class="flex flex-wrap items-center gap-4">
                                <img src="{{ $profile->avatar_path ? asset('storage/' . $profile->avatar_path) : asset('images/writer/author.jpg') }}"
                                    alt="{{ $profile->name }}" class="w-16 h-16 rounded-full object-cover border border-stone-200">
                                <div class="flex-1 min-w-[200px]">
                                    <input type="file" name="avatar" accept="image/*"
                                        class="w-full rounded-lg border border-stone-300 px-3 py-2 text-xs text-stone-600 file:mr-3 file:rounded-md file:border-0 file:bg-amber-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-amber-800">
                                    @if ($profile->avatar_path)
                                        <label class="mt-1.5 inline-flex items-center gap-1.5 text-xs font-semibold text-rose-600 cursor-pointer">
                                            <input type="checkbox" name="remove_avatar" value="1" class="rounded">
                                            বর্তমান ছবি মুছে ফেলুন
                                        </label>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="rounded-lg bg-amber-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-amber-700 transition">
                                প্রোফাইল সেভ করুন
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Change Password -->
                <div id="passwordSection" class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-stone-900 mb-4">🔑 পাসওয়ার্ড পরিবর্তন করুন</h2>
                    <form method="POST" action="{{ route('writer.password.update') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="block text-xs font-semibold text-stone-700 mb-1">বর্তমান পাসওয়ার্ড *</label>
                            <input type="password" name="current_password" required class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-stone-700 mb-1">নতুন পাসওয়ার্ড *</label>
                            <input type="password" name="password" required class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-stone-700 mb-1">নিশ্চিত করুন *</label>
                            <input type="password" name="password_confirmation" required class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                        </div>
                        <button type="submit" class="rounded-lg bg-stone-900 px-4 py-2 text-sm font-semibold text-white hover:bg-stone-800">
                            পাসওয়ার্ড আপডেট
                        </button>
                    </form>
                </div>
            </main>
        </div>
    </div>

    <!-- Mobile App Bottom Navigation -->
    <nav class="lg:hidden fixed bottom-0 inset-x-0 z-30 bg-white border-t border-stone-200 px-2 py-1.5 flex items-center justify-around shadow-lg">
        <a href="#overviewSection" data-bottom-nav="overviewSection" onclick="setActiveNav('overviewSection')"
            class="bottom-nav-link flex flex-col items-center gap-0.5 px-3 py-1 text-amber-700 font-semibold text-[11px]">
            <span>📊</span><span>ড্যাশবোর্ড</span>
        </a>
        <a href="#publishSection" data-bottom-nav="publishSection" onclick="setActiveNav('publishSection')"
            class="bottom-nav-link flex flex-col items-center gap-0.5 px-3 py-1 text-stone-600 font-semibold text-[11px]">
            <span>✍️</span><span>পাবলিশ</span>
        </a>
        <a href="#writingsSection" data-bottom-nav="writingsSection" onclick="setActiveNav('writingsSection')"
            class="bottom-nav-link flex flex-col items-center gap-0.5 px-3 py-1 text-stone-600 font-semibold text-[11px]">
            <span>📚</span><span>লেখা</span>
        </a>
        <button type="button" onclick="toggleWriterSidebar(true)" class="flex flex-col items-center gap-0.5 px-3 py-1 text-stone-600 font-semibold text-[11px]">
            <span>☰</span><span>মেনু</span>
        </button>
    </nav>

    <!-- Edit Post Modal -->
    <div id="editPostModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-stone-900/50 p-4">
        <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-xl border border-stone-200">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-stone-900">লেখা এডিট করুন</h3>
                <button type="button" onclick="closeEditPostModal()" class="text-stone-400 hover:text-stone-600 text-xl leading-none">&times;</button>
            </div>
            <form id="editPostForm" method="POST" action="" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-1">ধরন *</label>
                        <select id="ep_type" name="type" required class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                            <option value="poem">কবিতা (Poem)</option>
                            <option value="story">ছোট গল্প (Story)</option>
                            <option value="article">প্রবন্ধ (Article)</option>
                            <option value="book">বই (Book)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-1">ক্যাটাগরি</label>
                        <input type="text" id="ep_category" name="category" class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1">শিরোনাম *</label>
                    <input type="text" id="ep_title" name="title" required class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1">মূল লেখা *</label>
                    <textarea id="ep_content" name="content" rows="5" required class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1">লেখার ছবি / কভার (ঐচ্ছিক)</label>
                    <div id="ep_image_preview_wrap" style="display: none;" class="mb-2 items-center gap-3">
                        <img id="ep_image_preview" src="" alt="Current" class="w-14 h-14 rounded-lg object-cover border border-stone-200">
                        <label class="inline-flex items-center gap-1.5 text-xs font-semibold text-rose-600 cursor-pointer">
                            <input type="checkbox" id="ep_remove_image" name="remove_image" value="1" class="rounded">
                            বর্তমান ছবি মুছে ফেলুন
                        </label>
                    </div>
                    <input type="file" name="image" accept="image/*"
                        class="w-full rounded-lg border border-stone-300 px-3 py-2 text-xs text-stone-600 file:mr-3 file:rounded-md file:border-0 file:bg-amber-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-amber-800">
                </div>
                <label class="inline-flex items-center gap-2 text-xs font-semibold text-stone-700">
                    <input type="checkbox" id="ep_published" name="is_published" value="1" class="rounded text-amber-600">
                    ওয়েবসাইটে পাবলিশ করুন
                </label>
                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" onclick="closeEditPostModal()" class="rounded-lg border border-stone-300 px-4 py-2 text-xs font-semibold text-stone-700">বাতিল</button>
                    <button type="submit" class="rounded-lg bg-amber-600 px-5 py-2 text-xs font-semibold text-white hover:bg-amber-700">আপডেট করুন</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function setActiveNav(sectionId) {
            document.querySelectorAll('.sidebar-nav-link').forEach(el => {
                const isActive = el.dataset.sidebarNav === sectionId;
                el.classList.toggle('text-amber-300', isActive);
                el.classList.toggle('bg-white/10', isActive);
                el.classList.toggle('text-stone-300', !isActive);
            });
            document.querySelectorAll('.bottom-nav-link').forEach(el => {
                const isActive = el.dataset.bottomNav === sectionId;
                el.classList.toggle('text-amber-700', isActive);
                el.classList.toggle('text-stone-600', !isActive);
            });
        }
        function toggleWriterSidebar(open) {
            const s = document.getElementById('writerSidebar');
            const b = document.getElementById('writerBackdrop');
            if (open) {
                s.classList.remove('-translate-x-full');
                b.classList.remove('hidden');
            } else {
                s.classList.add('-translate-x-full');
                b.classList.add('hidden');
            }
        }
        function openEditPostModal(id, type, title, category, content, isPublished, imageUrl) {
            document.getElementById('editPostForm').action = "{{ url('/writer/posts') }}/" + id;
            document.getElementById('ep_type').value = type;
            document.getElementById('ep_title').value = title || '';
            document.getElementById('ep_category').value = category || '';
            document.getElementById('ep_content').value = content || '';
            document.getElementById('ep_published').checked = !!isPublished;
            document.getElementById('ep_remove_image').checked = false;
            const previewWrap = document.getElementById('ep_image_preview_wrap');
            const previewImg = document.getElementById('ep_image_preview');
            if (imageUrl) {
                previewImg.src = imageUrl;
                previewWrap.style.display = 'flex';
            } else {
                previewImg.src = '';
                previewWrap.style.display = 'none';
            }
            const m = document.getElementById('editPostModal');
            m.classList.remove('hidden');
            m.classList.add('flex');
        }
        function closeEditPostModal() {
            const m = document.getElementById('editPostModal');
            m.classList.add('hidden');
            m.classList.remove('flex');
        }
    </script>
</body>

</html>
