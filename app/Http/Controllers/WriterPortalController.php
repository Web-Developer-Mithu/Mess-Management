<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\WriterPost;
use App\Models\WriterProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class WriterPortalController extends Controller
{
    // Super Admin: Writer Access Management
    public function writerAccess(): View
    {
        $this->ensureAsifSeeded();

        $writers = User::where('role', User::ROLE_WRITER)
            ->with('writerProfile')
            ->latest()
            ->get();

        return view('superadmin.writer-access', compact('writers'));
    }

    private function ensureAsifSeeded(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'asif.ahmed.writer@gmail.com'],
            [
                'name' => 'Asif Ahmed',
                'password' => Hash::make('Asif@1234'),
                'role' => User::ROLE_WRITER,
            ]
        );

        $profile = WriterProfile::firstOrCreate(
            ['slug' => 'asif-ahmed'],
            [
                'user_id' => $user->id,
                'name' => 'আসিফ আহমেদ',
                'tagline' => 'কবি, গল্পকার ও সাহিত্যানুরাগী — শব্দের মাধ্যমে মানুষের হৃদয় স্পর্শ করার সাধনায় নিবেদিত একটি সৃষ্টিশীল মন।',
                'quote' => 'শব্দই আমার অস্ত্র, কবিতাই আমার যুদ্ধ — মানবতার পক্ষে।',
                'bio' => "আমি আসিফ আহমেদ। ছেলেবেলা থেকেই শব্দের প্রতি আমার এক অদ্ভুত টান অনুভব করতাম। গ্রামের মাঠে বসে সন্ধ্যার আলো দেখতে দেখতে মনে হতো — এই সৌন্দর্যটুকু ধরে রাখতে হবে কোথাও।\n\nসেখান থেকেই শুরু কলমের সঙ্গে বন্ধুত্ব। আজ গল্প, কবিতা ও প্রবন্ধের মাধ্যমে আমি পাঠকের কাছে পৌঁছাতে চাই — সেই একই অনুভূতি নিয়ে, যেটা একসময় আমাকে লিখতে অনুপ্রাণিত করেছিল।",
                'email' => 'asif.ahmed.writer@gmail.com',
                'location' => 'বাংলাদেশ',
            ]
        );

        if (!$profile->posts()->exists()) {
            $profile->posts()->createMany([
                [
                    'type' => WriterPost::TYPE_BOOK,
                    'title' => 'পানি লাগবো পানি?',
                    'category' => 'কাব্যগ্রন্থ',
                    'published_year' => '২০২৪',
                    'content' => 'এই বইয়ে জীবনের তৃষ্ণা, মানুষের প্রতি আকাঙ্ক্ষা এবং অস্তিত্বের প্রশ্নগুলো কবিতার ভাষায় উঠে এসেছে। এটি এখন পর্যন্ত সবচেয়ে বেশি বিক্রিত বই হিসেবে স্বীকৃতি পায়।',
                    'is_published' => true,
                ],
                [
                    'type' => WriterPost::TYPE_BOOK,
                    'title' => 'পর জনম',
                    'category' => 'কাব্যগ্রন্থ',
                    'published_year' => '২০২৩',
                    'content' => 'পরজন্মের স্বপ্ন, প্রেম ও বিচ্ছেদের ব্যথা নিয়ে রচিত এই কাব্যগ্রন্থ পাঠকের মনে গভীর ছাপ ফেলেছে।',
                    'is_published' => true,
                ],
                [
                    'type' => WriterPost::TYPE_BOOK,
                    'title' => 'তোমার স্বপ্নে আমি',
                    'category' => 'কাব্যগ্রন্থ',
                    'published_year' => '২০২৩',
                    'content' => 'প্রিয়জনের স্বপ্নে বিচরণের অনুভূতি নিয়ে রচিত এই বইটি প্রেম, বিরহ ও আশার এক অপূর্ব সমন্বয়।',
                    'is_published' => true,
                ],
                [
                    'type' => WriterPost::TYPE_POEM,
                    'title' => 'নব উদ্যম',
                    'category' => 'বিশেষ কবিতা',
                    'published_year' => '২০২৬',
                    'content' => "এলো আজ নব উদ্যম\nহলো পঁচিশও অবসান\nঘুরেফিরে পৌষ-মাঘ\nনিয়ে শীতকাল ভিন্নতর।\nঅগ্রহায়ণে যাত্রা শীতের\nসকাল দিগন্ত পার\nবেয়ে গাছপালার উপর\nকুয়াশার চাদর গায়ে থান।\n\nক্রমে নব দিনের আগমন আসে\nপৌষ পেরিয়ে,\nমাঘে ঘোমটা খোলা শীতের\nসকাল ঘটায় পূর্ণরূপ—\nপ্রতাপশালী সূর্যটা ঢাকা\nপড়ে কুয়াশার ভারী আবরণে,\nলজ্জা রাঙা রূপ নিয়ে\nউঁকি দেয় পূর্ব দিগন্তে।\n\nসোনাঝরা এক চিলতে\nরোদ যেন শীতার্ত শরীরে দুর্লভ।\nখেজুর রসের কদর\nভাপা পিঠা আর ক্ষুধার্ত মন—\nকুয়াশারা বন্ধু হয়ে\nরাত জাগে সারাক্ষণ\nঅবহেলে করছে\nযারা রাত্রি নিরসন।",
                    'is_published' => true,
                ],
                [
                    'type' => WriterPost::TYPE_POEM,
                    'title' => 'তোমার কাছে ফেরা',
                    'category' => 'প্রেমের কবিতা',
                    'published_year' => '২০২৪',
                    'content' => "তোমার স্মৃতির পথে হেঁটে\nফিরে আসি বারবার,\nজানি তুমি নেই সেখানে\nতবু মন মানে না আর।\nশূন্য ঘরে তোমার গন্ধ\nআলো হয়ে ভাসে,\nপ্রতিটি সন্ধ্যা তোমাকে\nআরও কাছে টানে।",
                    'is_published' => true,
                ],
                [
                    'type' => WriterPost::TYPE_POEM,
                    'title' => 'বৃষ্টির গান',
                    'category' => 'প্রকৃতির কবিতা',
                    'published_year' => '২০২৩',
                    'content' => "বৃষ্টি পড়ে টাপুর টুপুর\nমাটির বুকে মিশে,\nমেঘের ভিড়ে রোদ লুকিয়ে\nহাসে আড়াল ঘেঁষে।\nপ্রতিটি ফোঁটায় জীবনের কথা\nমাটি শুনে মনে,\nবৃষ্টিতে ভেজা পৃথিবীটা\nজাগে নতুন আনে।",
                    'is_published' => true,
                ],
            ]);
        }
    }

    public function storeWriter(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'slug' => ['nullable', 'string', 'max:100', 'unique:writer_profiles,slug'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => User::ROLE_WRITER,
        ]);

        $slug = !empty($validated['slug'])
            ? Str::slug($validated['slug'])
            : Str::slug($validated['name']) . '-' . $user->id;

        WriterProfile::create([
            'user_id' => $user->id,
            'slug' => $slug,
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        return back()->with('success', 'Writer account created successfully.');
    }

    public function resetWriterPassword(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->isWriter(), 404);

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:6'],
        ]);

        $user->update(['password' => Hash::make($validated['password'])]);

        return back()->with('success', "Password updated for {$user->name}.");
    }

    public function updateWriter(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->isWriter(), 404);

        $profile = $user->writerProfile;
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,' . $user->id],
            'slug' => ['required', 'string', 'max:100', 'unique:writer_profiles,slug,' . ($profile?->id ?? 'NULL')],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $userData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];
        if (!empty($validated['password'])) {
            $userData['password'] = Hash::make($validated['password']);
        }
        $user->update($userData);

        if ($profile) {
            $profile->update([
                'slug' => Str::slug($validated['slug']),
                'name' => $validated['name'],
                'email' => $validated['email'],
            ]);
        }

        return back()->with('success', 'Writer account updated successfully.');
    }

    public function impersonateWriter(User $user): RedirectResponse
    {
        abort_unless($user->isWriter(), 404);

        session(['impersonate_by' => auth()->id()]);
        Auth::login($user);

        return redirect()->route('writer.dashboard')->with('success', "Logged in as {$user->name}.");
    }

    public function leaveImpersonation(): RedirectResponse
    {
        if (session()->has('impersonate_by')) {
            $superAdminId = session()->pull('impersonate_by');
            Auth::loginUsingId($superAdminId);

            return redirect()->route('superadmin.writer-access.index')->with('success', 'Returned to Super Admin.');
        }

        return redirect()->route('writer.dashboard');
    }

    public function updateOwnPassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        auth()->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Password changed successfully.');
    }

    // Writer Portal (Only accessible by ROLE_WRITER)
    public function dashboard(): View
    {
        $profile = auth()->user()->writerProfile;
        abort_unless($profile !== null, 404, 'Writer profile not found.');

        $posts = $profile->posts()->latest()->get();

        return view('writer.dashboard', compact('profile', 'posts'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $profile = auth()->user()->writerProfile;
        abort_unless($profile !== null, 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:500'],
            'quote' => ['nullable', 'string', 'max:500'],
            'bio' => ['nullable', 'string', 'max:5000'],
            'email' => ['nullable', 'email', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'avatar' => ['nullable', 'image', 'max:2048'],
            'remove_avatar' => ['nullable', 'boolean'],
        ]);

        $avatarPath = $profile->avatar_path;
        if ($request->boolean('remove_avatar') && $avatarPath) {
            Storage::disk('public')->delete($avatarPath);
            $avatarPath = null;
        }
        if ($request->hasFile('avatar')) {
            if ($avatarPath) {
                Storage::disk('public')->delete($avatarPath);
            }
            $avatarPath = $request->file('avatar')->store('writer-avatars', 'public');
        }

        $profile->update([
            'name' => $validated['name'],
            'tagline' => $validated['tagline'] ?? null,
            'quote' => $validated['quote'] ?? null,
            'bio' => $validated['bio'] ?? null,
            'email' => $validated['email'] ?? null,
            'location' => $validated['location'] ?? null,
            'avatar_path' => $avatarPath,
        ]);

        return back()->with('success', 'Profile updated successfully.');
    }

    public function storePost(Request $request): RedirectResponse
    {
        $profile = auth()->user()->writerProfile;
        abort_unless($profile !== null, 404);

        $validated = $request->validate([
            'type' => ['required', 'in:poem,book,story,article'],
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'published_year' => ['nullable', 'string', 'max:20'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('writer-posts', 'public');
        }

        $profile->posts()->create([
            'type' => $validated['type'],
            'title' => $validated['title'],
            'category' => $validated['category'] ?? null,
            'published_year' => $validated['published_year'] ?? date('Y'),
            'content' => $validated['content'],
            'image_path' => $imagePath,
            'is_published' => $request->boolean('is_published', true),
        ]);

        return back()->with('success', 'Writing published successfully.');
    }

    public function updatePost(Request $request, WriterPost $post): RedirectResponse
    {
        $profile = auth()->user()->writerProfile;
        abort_unless($profile && $post->writer_profile_id === $profile->id, 403);

        $validated = $request->validate([
            'type' => ['required', 'in:poem,book,story,article'],
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'published_year' => ['nullable', 'string', 'max:20'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $imagePath = $post->image_path;
        if ($request->boolean('remove_image') && $imagePath) {
            Storage::disk('public')->delete($imagePath);
            $imagePath = null;
        }
        if ($request->hasFile('image')) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image')->store('writer-posts', 'public');
        }

        $post->update([
            'type' => $validated['type'],
            'title' => $validated['title'],
            'category' => $validated['category'] ?? null,
            'published_year' => $validated['published_year'] ?? $post->published_year,
            'content' => $validated['content'],
            'image_path' => $imagePath,
            'is_published' => $request->boolean('is_published'),
        ]);

        return back()->with('success', 'Writing updated successfully.');
    }

    public function destroyPost(WriterPost $post): RedirectResponse
    {
        $profile = auth()->user()->writerProfile;
        abort_unless($profile && $post->writer_profile_id === $profile->id, 403);

        if ($post->image_path) {
            Storage::disk('public')->delete($post->image_path);
        }

        $post->delete();

        return back()->with('success', 'Writing deleted successfully.');
    }

    // Public Frontend Website (No domain needed: /w/{slug})
    public function publicSite(string $slug): View
    {
        $profile = WriterProfile::where('slug', $slug)->firstOrFail();
        $posts = $profile->posts()->where('is_published', true)->latest()->get();

        $books = $posts->where('type', WriterPost::TYPE_BOOK)->values();
        $writings = $posts->where('type', '!=', WriterPost::TYPE_BOOK)->values();

        return view('writer.public', compact('profile', 'books', 'writings'));
    }
}

