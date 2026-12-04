<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $profile->name }} — Writer Portal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Serif+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Nikosh', 'NikoshBAN', 'Noto Serif Bengali', 'Inter', system-ui, sans-serif; }
    </style>
</head>

<body class="min-h-screen bg-stone-50 text-stone-800 antialiased pb-20 sm:pb-8">
    <!-- Top Bar -->
    <header class="sticky top-0 z-20 bg-white border-b border-stone-200 px-4 sm:px-6 py-3.5 shadow-xs">
        <div class="max-w-5xl mx-auto flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-amber-600 text-white flex items-center justify-center font-bold">✍️</div>
                <div>
                    <div class="text-sm font-bold text-stone-900">{{ $profile->name }}</div>
                    <div class="text-[11px] text-stone-500">Writer Portal</div>
                </div>
            </div>
            <div class="flex items-center gap-2">
                @if (session()->has('impersonate_by'))
                    <form method="POST" action="{{ route('writer.impersonate.leave') }}">
                        @csrf
                        <button type="submit"
                            class="rounded-lg bg-indigo-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-indigo-700 transition">
                            ← Super Admin-এ ফিরুন
                        </button>
                    </form>
                @endif
                <a href="{{ route('writer.public', $profile->slug) }}" target="_blank"
                    class="rounded-lg bg-emerald-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-emerald-700 transition">
                    🌐 আমার ওয়েবসাইট দেখুন ↗
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="rounded-lg border border-stone-300 bg-white px-3.5 py-2 text-xs font-semibold text-stone-700 hover:bg-stone-100">
                        লগআউট
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 sm:px-6 py-8 space-y-6">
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

        <!-- Publish New Writing -->
        <div id="publishSection" class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-stone-900 mb-4">নতুন লেখা পাবলিশ করুন</h2>
            <form method="POST" action="{{ route('writer.posts.store') }}" class="space-y-4">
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
            <h2 class="text-lg font-bold text-stone-900 mb-4">আমার লেখাসমূহ ({{ $posts->count() }})</h2>
            <div class="space-y-4">
                @foreach ($posts as $post)
                    <div class="rounded-xl border border-stone-200 p-4 bg-stone-50/50">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                            <div>
                                <span class="inline-block rounded-full bg-amber-100 px-2.5 py-0.5 text-[11px] font-semibold text-amber-800 uppercase">
                                    {{ $post->type }} {{ $post->category ? '• ' . $post->category : '' }}
                                </span>
                                <h3 class="text-base font-bold text-stone-900 mt-1">{{ $post->title }}</h3>
                            </div>
                            <div class="flex items-center gap-3">
                                <button type="button"
                                    onclick="openEditPostModal({{ $post->id }}, '{{ $post->type }}', {{ json_encode($post->title) }}, {{ json_encode($post->category ?? '') }}, {{ json_encode($post->content) }}, {{ $post->is_published ? 'true' : 'false' }})"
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
            <h2 class="text-lg font-bold text-stone-900 mb-4">প্রোফাইল তথ্য আপডেট করুন</h2>
            <form method="POST" action="{{ route('writer.profile.update') }}" class="space-y-4">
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
                <div class="flex justify-end">
                    <button type="submit" class="rounded-lg bg-amber-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-amber-700 transition">
                        প্রোফাইল সেভ করুন
                    </button>
                </div>
            </form>
        </div>

        <!-- Change Password -->
        <div id="passwordSection" class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-stone-900 mb-4">পাসওয়ার্ড পরিবর্তন করুন</h2>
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

    <!-- Mobile App Bottom Navigation -->
    <nav class="sm:hidden fixed bottom-0 inset-x-0 z-30 bg-white border-t border-stone-200 px-2 py-1.5 flex items-center justify-around shadow-lg">
        <a href="#publishSection" class="flex flex-col items-center gap-0.5 px-3 py-1 text-amber-700 font-semibold text-[11px]">
            <span>✍️</span>
            <span>পাবলিশ</span>
        </a>
        <a href="#writingsSection" class="flex flex-col items-center gap-0.5 px-3 py-1 text-stone-600 font-semibold text-[11px]">
            <span>📚</span>
            <span>লেখাসমূহ</span>
        </a>
        <a href="{{ route('writer.public', $profile->slug) }}" target="_blank" class="flex flex-col items-center gap-0.5 px-3 py-1 text-emerald-700 font-semibold text-[11px]">
            <span>🌐</span>
            <span>ওয়েবসাইট</span>
        </a>
        <a href="#passwordSection" class="flex flex-col items-center gap-0.5 px-3 py-1 text-stone-600 font-semibold text-[11px]">
            <span>🔑</span>
            <span>পাসওয়ার্ড</span>
        </a>
    </nav>

    <!-- Edit Post Modal -->
    <div id="editPostModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-stone-900/50 p-4">
        <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-xl border border-stone-200">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-stone-900">লেখা এডিট করুন</h3>
                <button type="button" onclick="closeEditPostModal()" class="text-stone-400 hover:text-stone-600 text-xl leading-none">&times;</button>
            </div>
            <form id="editPostForm" method="POST" action="" class="space-y-4">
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
        function openEditPostModal(id, type, title, category, content, isPublished) {
            document.getElementById('editPostForm').action = "{{ url('/writer/posts') }}/" + id;
            document.getElementById('ep_type').value = type;
            document.getElementById('ep_title').value = title || '';
            document.getElementById('ep_category').value = category || '';
            document.getElementById('ep_content').value = content || '';
            document.getElementById('ep_published').checked = !!isPublished;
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

