<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\VendorInventory;
use App\Models\VendorServiceInventoryUsage;
use Illuminate\Http\Request;

class InventoryRecipeController extends Controller
{
    public function index(Request $request)
    {
        $expert = $request->user()->expert;

        return view('vendor.inventory-recipes.index', [
            'recipes' => VendorServiceInventoryUsage::where('expert_id', $expert->id)->with('service', 'inventory')->get(),
            'services' => $expert->services()->orderBy('name_ar')->get(),
            'inventory' => VendorInventory::where('expert_id', $expert->id)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $expert = $request->user()->expert;
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'vendor_inventory_id' => 'required|exists:vendor_inventory,id',
            'quantity_used' => 'required|numeric|min:0.01',
            'estimated_cost' => 'nullable|numeric|min:0',
        ]);

        VendorServiceInventoryUsage::updateOrCreate(
            ['expert_id' => $expert->id, 'service_id' => $validated['service_id'], 'vendor_inventory_id' => $validated['vendor_inventory_id']],
            $validated + ['expert_id' => $expert->id, 'auto_deduct' => $request->boolean('auto_deduct', true)]
        );

        return back()->with('success', 'تم ربط المنتج بالخدمة.');
    }
}
