<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\VendorInventory;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $expert = auth()->user()->expert;
        $items = $expert->vendorInventory()->orderBy('name')->paginate(20);
        $lowStockItems = $expert->vendorInventory()->lowStock()->get();
        return view('vendor.inventory.index', compact('items', 'lowStockItems'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:50',
            'quantity' => 'required|integer|min:0',
            'low_stock_alert' => 'nullable|integer|min:0',
            'unit_cost' => 'nullable|numeric|min:0',
            'expires_at' => 'nullable|date',
            'notes' => 'nullable|string|max:500',
        ]);

        auth()->user()->expert->vendorInventory()->create($validated);
        return back()->with('success', 'تم إضافة المنتج.');
    }

    public function update(Request $request, VendorInventory $item)
    {
        abort_unless($item->expert_id === auth()->user()->expert->id, 403);
        $item->update($request->validate([
            'quantity' => 'required|integer|min:0',
            'notes' => 'nullable|string|max:500',
        ]));
        return back()->with('success', 'تم تحديث المخزون.');
    }

    public function destroy(VendorInventory $item)
    {
        abort_unless($item->expert_id === auth()->user()->expert->id, 403);
        $item->delete();
        return back()->with('success', 'تم حذف المنتج.');
    }
}
