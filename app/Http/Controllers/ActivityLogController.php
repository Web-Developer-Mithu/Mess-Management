<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Expense;
use App\Models\Meal;
use App\Models\Member;
use App\Models\Mess;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::with('user.mess')
            ->where(function ($q) {
                $q->where('is_hidden', false)->orWhereNull('is_hidden');
            })
            ->when($request->filled('mess_id'), fn ($q) => $q->where('mess_id', $request->integer('mess_id')))
            ->when($request->filled('user_id'), fn ($q) => $q->where('user_id', $request->integer('user_id')))
            ->when($request->filled('action'), fn ($q) => $q->where('action', $request->string('action')))
            ->when($request->filled('model'), fn ($q) => $q->where('model_type', 'like', '%' . $request->string('model') . '%'))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('created_at', '>=', $request->date('from')))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('created_at', '<=', $request->date('to')))
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%' . $request->string('search') . '%';
                $q->where(function ($inner) use ($term) {
                    $inner->where('details', 'like', $term)
                        ->orWhere('ip_address', 'like', $term)
                        ->orWhere('user_agent', 'like', $term);
                });
            });

        $logs = $query
            ->latest()
            ->paginate(25)
            ->appends($request->query());

        $trashCount = ActivityLog::onlyTrashed()
            ->where(fn ($q) => $q->where('is_hidden', false)->orWhereNull('is_hidden'))
            ->count();
        $hiddenCount = ActivityLog::withTrashed()->where('is_hidden', true)->count();
        $totalCount = ActivityLog::where(fn ($q) => $q->where('is_hidden', false)->orWhereNull('is_hidden'))->count();
        $createdCount = ActivityLog::where('action', 'created')->where(fn ($q) => $q->where('is_hidden', false)->orWhereNull('is_hidden'))->count();
        $updatedCount = ActivityLog::where('action', 'updated')->where(fn ($q) => $q->where('is_hidden', false)->orWhereNull('is_hidden'))->count();
        $deletedCount = ActivityLog::where('action', 'deleted')->where(fn ($q) => $q->where('is_hidden', false)->orWhereNull('is_hidden'))->count();

        $messes = Mess::orderBy('name')->get(['id', 'name']);
        $users = User::orderBy('name')->get(['id', 'name', 'email']);
        $actions = ActivityLog::query()->distinct()->orderBy('action')->pluck('action');

        return view('activity_logs.index', compact(
            'logs', 'trashCount', 'hiddenCount', 'totalCount', 'createdCount', 'updatedCount', 'deletedCount', 'messes', 'users', 'actions'
        ));
    }

    public function destroy(ActivityLog $activityLog)
    {
        $this->syncDeleteModel($activityLog);
        $activityLog->delete();

        return back()->with('success', 'লগটি ট্র্যাশে পাঠানো হয়েছে এবং মেস থেকে সংশ্লিষ্ট মূল ডাটাও সাময়িকভাবে সরানো হয়েছে।');
    }

    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'log_ids' => ['required', 'array'],
            'log_ids.*' => ['integer', 'exists:activity_logs,id'],
        ]);

        $logs = ActivityLog::whereIn('id', $validated['log_ids'])->get();
        foreach ($logs as $log) {
            $this->syncDeleteModel($log);
            $log->delete();
        }

        return back()->with('success', "নির্বাচিত {$logs->count()}টি লগ ও মেসের সংশ্লিষ্ট ডাটা ট্র্যাশে সরানো হয়েছে।");
    }

    public function trash(Request $request)
    {
        $query = ActivityLog::onlyTrashed()->with('user.mess')
            ->where(function ($q) {
                $q->where('is_hidden', false)->orWhereNull('is_hidden');
            })
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%' . $request->string('search') . '%';
                $q->where(function ($inner) use ($term) {
                    $inner->where('details', 'like', $term)
                        ->orWhere('ip_address', 'like', $term)
                        ->orWhere('action', 'like', $term);
                });
            });

        $trashedLogs = $query->latest('deleted_at')->paginate(25)->appends($request->query());
        $activeCount = ActivityLog::where(fn ($q) => $q->where('is_hidden', false)->orWhereNull('is_hidden'))->count();
        $trashCount = $trashedLogs->total();
        $hiddenCount = ActivityLog::withTrashed()->where('is_hidden', true)->count();

        return view('activity_logs.trash', compact('trashedLogs', 'activeCount', 'trashCount', 'hiddenCount'));
    }

    public function restoreLog(int $id)
    {
        $log = ActivityLog::onlyTrashed()->findOrFail($id);
        $this->syncRestoreModel($log);
        $log->restore();

        return back()->with('success', 'লগটি সফলভাবে পুনরুদ্ধার (Restore) করা হয়েছে এবং মেসের ডেটাও ফিরে এসেছে।');
    }

    public function restoreAll()
    {
        $logs = ActivityLog::onlyTrashed()
            ->where(fn ($q) => $q->where('is_hidden', false)->orWhereNull('is_hidden'))
            ->get();

        foreach ($logs as $log) {
            $this->syncRestoreModel($log);
            $log->restore();
        }

        return redirect()->route('superadmin.activity.logs')->with('success', "ট্র্যাশের সকল ({$logs->count()}টি) লগ ও মেস ডাটা পুনরুদ্ধার করা হয়েছে।");
    }

    public function hide(int $id)
    {
        $log = ActivityLog::withTrashed()->findOrFail($id);
        $log->update([
            'is_hidden' => true,
            'hidden_at' => now(),
        ]);

        return back()->with('success', 'আইটেমটি ট্র্যাশ থেকে হাইড করা হয়েছে এবং সেটি সুপার এডমিনের "হিডেন আইটেমস" সেকশনে পাঠানো হয়েছে।');
    }

    public function bulkHide(Request $request)
    {
        $validated = $request->validate([
            'log_ids' => ['required', 'array'],
            'log_ids.*' => ['integer', 'exists:activity_logs,id'],
        ]);

        $count = ActivityLog::withTrashed()
            ->whereIn('id', $validated['log_ids'])
            ->update([
                'is_hidden' => true,
                'hidden_at' => now(),
            ]);

        return back()->with('success', "নির্বাচিত {$count}টি আইটেম হাইড করে 'হিডেন আইটেমস' সেকশনে সরানো হয়েছে।");
    }

    public function hiddenItems(Request $request)
    {
        $query = ActivityLog::withTrashed()->with('user.mess')
            ->where('is_hidden', true)
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%' . $request->string('search') . '%';
                $q->where(function ($inner) use ($term) {
                    $inner->where('details', 'like', $term)
                        ->orWhere('ip_address', 'like', $term)
                        ->orWhere('action', 'like', $term);
                });
            });

        $hiddenLogs = $query->latest('hidden_at')->paginate(25)->appends($request->query());
        $activeCount = ActivityLog::where(fn ($q) => $q->where('is_hidden', false)->orWhereNull('is_hidden'))->count();
        $trashCount = ActivityLog::onlyTrashed()->where(fn ($q) => $q->where('is_hidden', false)->orWhereNull('is_hidden'))->count();
        $hiddenCount = $hiddenLogs->total();

        return view('activity_logs.hidden-items', compact('hiddenLogs', 'activeCount', 'trashCount', 'hiddenCount'));
    }

    public function unhide(int $id)
    {
        $log = ActivityLog::withTrashed()->findOrFail($id);
        $log->update([
            'is_hidden' => false,
            'hidden_at' => null,
        ]);

        return back()->with('success', 'আইটেমটি সফলভাবে আনহাইড (Unhide) করা হয়েছে।');
    }

    private function syncDeleteModel(ActivityLog $log): void
    {
        if (! $log->model_type || ! $log->model_id) {
            return;
        }

        try {
            $modelClass = $log->model_type;
            if (class_exists($modelClass)) {
                $instance = $modelClass::query()->withoutGlobalScopes()->where('id', $log->model_id)->first();
                if ($instance) {
                    $instance->delete();
                }
            }
        } catch (\Throwable $e) {
            // Ignore if already deleted or doesn't exist
        }
    }

    private function syncRestoreModel(ActivityLog $log): void
    {
        if (! $log->model_type || ! $log->model_id) {
            return;
        }

        try {
            $modelClass = $log->model_type;
            if (class_exists($modelClass)) {
                $instance = $modelClass::query()->withoutGlobalScopes()->where('id', $log->model_id)->first();
                if ($instance) {
                    if (method_exists($instance, 'restore')) {
                        $instance->restore();
                    }

                    return;
                }

                if (! empty($log->old_values)) {
                    $payload = $log->old_values;
                    $payload['id'] = $log->model_id;
                    if (isset($log->mess_id)) {
                        $payload['mess_id'] = $log->mess_id;
                    }
                    $modelClass::query()->withoutGlobalScopes()->create($payload);
                }
            }
        } catch (\Throwable $e) {
            // Ignore if unable to restore
        }
    }

    public function restore(ActivityLog $activityLog)
    {
        $this->syncRestoreModel($activityLog);

        return redirect()->route('superadmin.activity.logs')->with('success', 'রেকর্ডটি সফলভাবে পুনরুদ্ধার করা হয়েছে।');
    }
}
