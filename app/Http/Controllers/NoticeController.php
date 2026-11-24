<?php

namespace App\Http\Controllers;

use App\Models\Notice;
use Illuminate\Http\Request;

class NoticeController extends Controller
{
    public function index()
    {
        $notices = Notice::orderByDesc('is_active')
            ->orderByRaw("FIELD(priority, 'urgent', 'normal')")
            ->latest('date')
            ->latest('created_at')
            ->paginate(15);

        return view('notices.index', compact('notices'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'priority' => ['required', 'in:normal,urgent'],
            'date' => ['nullable', 'date'],
        ]);

        $validated['is_active'] = true;
        $validated['date'] = $validated['date'] ?? now()->toDateString();

        Notice::create($validated);

        return redirect()->route('notices.index')->with('success', 'নতুন নোটিশ সফলভাবে প্রকাশ করা হয়েছে।');
    }

    public function update(Request $request, Notice $notice)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'priority' => ['required', 'in:normal,urgent'],
            'is_active' => ['required', 'boolean'],
            'date' => ['nullable', 'date'],
        ]);

        $notice->update($validated);

        return redirect()->route('notices.index')->with('success', 'নোটিশ আপডেট করা হয়েছে।');
    }

    public function toggleActive(Notice $notice)
    {
        $notice->update(['is_active' => !$notice->is_active]);

        return redirect()->back()->with('success', 'নোটিশের স্ট্যাটাস পরিবর্তিত হয়েছে।');
    }

    public function destroy(Notice $notice)
    {
        $notice->delete();

        return redirect()->route('notices.index')->with('success', 'নোটিশ মুছে ফেলা হয়েছে।');
    }
}
