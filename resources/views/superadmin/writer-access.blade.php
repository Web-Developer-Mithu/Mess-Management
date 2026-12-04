<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Writer Access — Super Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Serif+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Nikosh', 'NikoshBAN', 'Noto Serif Bengali', 'Inter', system-ui, sans-serif; }
    </style>
</head>

<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 py-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <a href="{{ route('superadmin.dashboard') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                    ← Back to Super Admin Dashboard
                </a>
                <h1 class="text-2xl font-bold text-slate-900 mt-1">✍️ Writer Access</h1>
                <p class="text-sm text-slate-500">Manage writer accounts, reset passwords, and view their public websites.</p>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Create New Writer -->
        <div class="rounded-xl border border-slate-200 bg-white p-6 mb-6 shadow-sm">
            <h2 class="text-base font-bold text-slate-900 mb-4">Create New Writer Account</h2>
            <form method="POST" action="{{ route('superadmin.writer-access.store') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Name *</label>
                    <input type="text" name="name" required placeholder="Writer Name"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Email *</label>
                    <input type="email" name="email" required placeholder="writer@example.com"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Password *</label>
                    <input type="password" name="password" required placeholder="Min 6 chars"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Website Slug (Optional)</label>
                    <input type="text" name="slug" placeholder="e.g. asif-ahmed"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
                </div>
                <button type="submit"
                    class="w-full rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 transition">
                    + Create Writer
                </button>
            </form>
        </div>

        <!-- Writers List -->
        <div class="space-y-4">
            @foreach ($writers as $writer)
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-lg font-bold text-slate-900">{{ $writer->name }}</h3>
                            <span class="rounded-full bg-amber-50 border border-amber-200 px-2.5 py-0.5 text-[11px] font-semibold text-amber-700">Writer</span>
                        </div>
                        <div class="text-xs text-slate-500 mt-0.5">{{ $writer->email }}</div>
                        @if ($writer->writerProfile)
                            <div class="mt-2">
                                <a href="{{ route('writer.public', $writer->writerProfile->slug) }}" target="_blank"
                                    class="inline-flex items-center gap-1 text-xs font-semibold text-indigo-600 hover:underline">
                                    🌐 Public Website: {{ route('writer.public', $writer->writerProfile->slug) }} ↗
                                </a>
                            </div>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <form method="POST" action="{{ route('superadmin.writer-access.login', $writer) }}">
                            @csrf
                            <button type="submit"
                                class="rounded-lg bg-emerald-600 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-700 transition whitespace-nowrap">
                                🔑 Direct Login
                            </button>
                        </form>
                        <button type="button"
                            onclick="openEditWriterModal({{ $writer->id }}, {{ json_encode($writer->name) }}, {{ json_encode($writer->email) }}, {{ json_encode($writer->writerProfile?->slug ?? '') }})"
                            class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition whitespace-nowrap">
                            ✏️ Edit
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Edit Writer Modal -->
    <div id="editWriterModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
        <div class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl border border-slate-200">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-slate-900">Edit Writer Account</h3>
                <button type="button" onclick="closeEditWriterModal()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
            </div>
            <form id="editWriterForm" method="POST" action="" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Name *</label>
                    <input type="text" id="ew_name" name="name" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Email *</label>
                    <input type="email" id="ew_email" name="email" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Website Slug *</label>
                    <input type="text" id="ew_slug" name="slug" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">New Password (Optional)</label>
                    <input type="password" name="password" placeholder="Leave blank to keep current"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
                </div>
                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" onclick="closeEditWriterModal()"
                        class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700">
                        Cancel
                    </button>
                    <button type="submit"
                        class="rounded-lg bg-indigo-600 px-5 py-2 text-xs font-semibold text-white hover:bg-indigo-700">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditWriterModal(id, name, email, slug) {
            document.getElementById('editWriterForm').action = "{{ url('/superadmin/writer-access') }}/" + id;
            document.getElementById('ew_name').value = name || '';
            document.getElementById('ew_email').value = email || '';
            document.getElementById('ew_slug').value = slug || '';
            const m = document.getElementById('editWriterModal');
            m.classList.remove('hidden');
            m.classList.add('flex');
        }
        function closeEditWriterModal() {
            const m = document.getElementById('editWriterModal');
            m.classList.add('hidden');
            m.classList.remove('flex');
        }
    </script>
</body>

</html>

