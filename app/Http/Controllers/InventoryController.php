<?php

namespace App\Http\Controllers;

use App\Models\BazarList;
use App\Models\InventoryItem;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $items = InventoryItem::orderBy('item_name')->get();

        $totalItems = $items->count();
        $lowStockItems = $items->filter(fn ($item) => $item->isLowStock());
        $lowStockCount = $lowStockItems->count();

        return view('inventory.index', compact('items', 'totalItems', 'lowStockCount', 'lowStockItems'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_name' => ['required', 'string', 'max:255'],
            'unit' => ['required', 'string', 'max:50'],
            'current_stock' => ['required', 'numeric', 'min:0'],
            'min_alert_stock' => ['required', 'numeric', 'min:0'],
            'last_restocked_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $validated['last_restocked_date'] = $validated['last_restocked_date'] ?? now()->toDateString();

        InventoryItem::create($validated);

        return redirect()->route('inventory.index')->with('success', 'নতুন স্টক আইটেম সফলভাবে যোগ করা হয়েছে।');
    }

    public function update(Request $request, InventoryItem $inventoryItem)
    {
        $validated = $request->validate([
            'item_name' => ['required', 'string', 'max:255'],
            'unit' => ['required', 'string', 'max:50'],
            'current_stock' => ['required', 'numeric', 'min:0'],
            'min_alert_stock' => ['required', 'numeric', 'min:0'],
            'last_restocked_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $inventoryItem->update($validated);

        return redirect()->route('inventory.index')->with('success', 'স্টক তথ্য আপডেট করা হয়েছে।');
    }

    public function adjustStock(Request $request, InventoryItem $inventoryItem)
    {
        $validated = $request->validate([
            'action' => ['required', 'in:add,subtract'],
            'quantity' => ['required', 'numeric', 'min:0.01'],
        ]);

        $qty = (float) $validated['quantity'];
        if ($validated['action'] === 'add') {
            $inventoryItem->current_stock += $qty;
            $inventoryItem->last_restocked_date = now()->toDateString();
            $msg = 'স্টক সফলভাবে বৃদ্ধি করা হয়েছে (+ ' . $qty . ' ' . $inventoryItem->unit . ')।';
        } else {
            $inventoryItem->current_stock = max(0, (float) $inventoryItem->current_stock - $qty);
            $msg = 'স্টক সফলভাবে কমানো হয়েছে (- ' . $qty . ' ' . $inventoryItem->unit . ')।';
        }

        $inventoryItem->save();

        return redirect()->route('inventory.index')->with('success', $msg);
    }

    public function sendToBazar(InventoryItem $inventoryItem)
    {
        // 1-Click Send to Bazar List
        BazarList::create([
            'item_name' => $inventoryItem->item_name,
            'quantity' => 'প্রয়োজনমতো (' . $inventoryItem->unit . ')',
            'notes' => 'স্টক শেষ পর্যায়ে (বর্তমান স্টক: ' . $inventoryItem->current_stock . ' ' . $inventoryItem->unit . ')',
            'status' => 'pending',
            'date' => now()->toDateString(),
        ]);

        return redirect()->route('inventory.index')->with('success', $inventoryItem->item_name . ' সরাসরি বাজারের ফর্দে যোগ করা হয়েছে!');
    }

    public function destroy(InventoryItem $inventoryItem)
    {
        $inventoryItem->delete();

        return redirect()->route('inventory.index')->with('success', 'স্টক আইটেম মুছে ফেলা হয়েছে।');
    }
}
