<?php

namespace App\Http\Controllers;

use App\Models\BazarList;
use App\Models\Expense;
use App\Models\Member;
use Illuminate\Http\Request;

class BazarListController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'all');
        $query = BazarList::with(['assignedMember', 'expense'])->latest('created_at');

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $items = $query->paginate(20)->withQueryString();
        $members = Member::where('status', 'active')->orderBy('name')->get();

        $pendingCount = BazarList::where('status', 'pending')->count();
        $purchasedCount = BazarList::where('status', 'purchased')->count();
        $estimatedPendingTotal = (float) BazarList::where('status', 'pending')->sum('estimated_cost');
        $actualPurchasedTotal = (float) BazarList::where('status', 'purchased')->sum('actual_cost');

        return view('bazar.index', compact(
            'items',
            'members',
            'status',
            'pendingCount',
            'purchasedCount',
            'estimatedPendingTotal',
            'actualPurchasedTotal'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_name' => ['required', 'string', 'max:255'],
            'quantity' => ['nullable', 'string', 'max:100'],
            'estimated_cost' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:255'],
            'assigned_member_id' => ['nullable', 'exists:members,id'],
            'date' => ['nullable', 'date'],
        ]);

        $validated['status'] = 'pending';
        $validated['date'] = $validated['date'] ?? now()->toDateString();

        BazarList::create($validated);

        return redirect()->route('bazar.index')->with('success', 'বাজারের আইটেম যুক্ত করা হয়েছে।');
    }

    public function update(Request $request, BazarList $bazarList)
    {
        $validated = $request->validate([
            'item_name' => ['required', 'string', 'max:255'],
            'quantity' => ['nullable', 'string', 'max:100'],
            'estimated_cost' => ['nullable', 'numeric', 'min:0'],
            'actual_cost' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'in:pending,purchased'],
            'notes' => ['nullable', 'string', 'max:255'],
            'assigned_member_id' => ['nullable', 'exists:members,id'],
            'date' => ['nullable', 'date'],
        ]);

        $bazarList->update($validated);

        return redirect()->route('bazar.index')->with('success', 'বাজারের আইটেম আপডেট করা হয়েছে।');
    }

    public function toggleStatus(BazarList $bazarList)
    {
        $newStatus = $bazarList->status === 'pending' ? 'purchased' : 'pending';
        $bazarList->update(['status' => $newStatus]);

        return redirect()->back()->with('success', 'বাজারের স্ট্যাটাস পরিবর্তিত হয়েছে।');
    }

    public function convertToExpense(Request $request, BazarList $bazarList)
    {
        $validated = $request->validate([
            'actual_cost' => ['required', 'numeric', 'min:0.01'],
            'category' => ['required', 'string', 'max:100'],
        ]);

        $date = $bazarList->date ? $bazarList->date->toDateString() : now()->toDateString();

        // Create expense in expenses table
        $expense = Expense::create([
            'title' => $bazarList->item_name . ($bazarList->quantity ? ' (' . $bazarList->quantity . ')' : ''),
            'amount' => $validated['actual_cost'],
            'date' => $date,
            'category' => $validated['category'],
            'type' => 'meal',
            'is_fixed' => false,
            'expense_type' => 'shared',
            'member_id' => $bazarList->assigned_member_id,
        ]);

        $bazarList->update([
            'status' => 'purchased',
            'actual_cost' => $validated['actual_cost'],
            'expense_id' => $expense->id,
        ]);

        return redirect()->route('bazar.index')->with('success', 'বাজারের খরচ সফলভাবে মেসের খরচে যুক্ত করা হয়েছে!');
    }

    public function destroy(BazarList $bazarList)
    {
        $bazarList->delete();

        return redirect()->route('bazar.index')->with('success', 'বাজার আইটেম মুছে ফেলা হয়েছে।');
    }
}
