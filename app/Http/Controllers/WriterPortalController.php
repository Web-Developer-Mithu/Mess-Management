<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\WriterPost;
use App\Models\WriterProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class WriterPortalController extends Controller
{
    // Super Admin: Writer Access Management
    public function writerAccess(): View
    {
        $writers = User::where('role', User::ROLE_WRITER)
            ->with('writerProfile')
            ->latest()
            ->get();

        return view('superadmin.writer-access', compact('writers'));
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
        ]);

        $profile->update($validated);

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
            'is_published' => ['nullable', 'boolean'],
        ]);

        $profile->posts()->create([
            'type' => $validated['type'],
            'title' => $validated['title'],
            'category' => $validated['category'] ?? null,
            'published_year' => $validated['published_year'] ?? date('Y'),
            'content' => $validated['content'],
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
            'is_published' => ['nullable', 'boolean'],
        ]);

        $post->update([
            'type' => $validated['type'],
            'title' => $validated['title'],
            'category' => $validated['category'] ?? null,
            'published_year' => $validated['published_year'] ?? $post->published_year,
            'content' => $validated['content'],
            'is_published' => $request->boolean('is_published'),
        ]);

        return back()->with('success', 'Writing updated successfully.');
    }

    public function destroyPost(WriterPost $post): RedirectResponse
    {
        $profile = auth()->user()->writerProfile;
        abort_unless($profile && $post->writer_profile_id === $profile->id, 403);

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

