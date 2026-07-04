<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\VendorInventory;
use App\Models\VendorServiceInventoryUsage;
use App\Models\VendorStaff;
use App\Services\VendorImageProcessor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ServiceManagementController extends Controller
{
    public function __construct(private readonly VendorImageProcessor $imageProcessor)
    {
    }

    public function index(Request $request)
    {
        $expert = $request->user()->expert;
        $expertServices = $expert->services()->with('category')->orderBy('name_ar')->get();
        $attachedServiceIds = $expertServices->pluck('id');
        $serviceRecipes = VendorServiceInventoryUsage::where('expert_id', $expert->id)
            ->with('inventory')
            ->get()
            ->groupBy('service_id');
        $serviceStaffIds = DB::table('expert_service_staff')
            ->where('expert_id', $expert->id)
            ->get()
            ->groupBy('service_id')
            ->map(fn ($rows) => $rows->pluck('vendor_staff_id')->all());

        return view('vendor.services.index', [
            'expertServices' => $expertServices,
            'catalogServices' => Service::active()->whereNotIn('id', $attachedServiceIds)->with('category')->orderBy('name_ar')->get(),
            'staff' => VendorStaff::where('expert_id', $expert->id)->where('is_active', true)->orderBy('name')->get(),
            'inventoryItems' => VendorInventory::where('expert_id', $expert->id)->orderBy('name')->get(),
            'serviceRecipes' => $serviceRecipes,
            'serviceStaffIds' => $serviceStaffIds,
        ]);
    }

    public function store(Request $request)
    {
        $expert = $request->user()->expert;
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'price' => 'required|numeric|min:0',
            'home_price' => 'nullable|numeric|min:0',
            'actual_cost' => 'nullable|numeric|min:0',
            'duration_minutes' => 'required|integer|min:15|max:480',
            'prep_minutes' => 'nullable|integer|min:0|max:240',
            'cleanup_minutes' => 'nullable|integer|min:0|max:240',
            'deposit_percent' => 'nullable|integer|min:0|max:100',
            'sort_order' => 'nullable|integer|min:0|max:999',
            'custom_name' => 'nullable|string|max:255',
            'custom_description' => 'nullable|string|max:1500',
            'before_care_notes' => 'nullable|string|max:1000',
            'after_care_notes' => 'nullable|string|max:1000',
            'included_items' => 'nullable|string|max:1000',
            'cancellation_policy' => 'nullable|string|max:1000',
            'service_image' => 'nullable|image|max:4096',
            'image_effect' => 'nullable|in:balanced,bright,warm,soft,clean',
            'staff_ids' => 'nullable|array',
            'staff_ids.*' => 'integer|exists:vendor_staff,id',
            'inventory_ids' => 'nullable|array',
            'inventory_ids.*' => 'nullable|integer|exists:vendor_inventory,id',
            'inventory_quantities' => 'nullable|array',
            'inventory_quantities.*' => 'nullable|numeric|min:0',
        ]);

        $imagePath = $request->hasFile('service_image')
            ? $this->imageProcessor->process(
                $request->file('service_image'),
                VendorImageProcessor::SERVICE_PRESET,
                $validated['image_effect'] ?? 'balanced'
            )
            : null;

        $expert->services()->syncWithoutDetaching([
            $validated['service_id'] => [
                'price' => $validated['price'],
                'home_price' => $validated['home_price'] ?? null,
                'actual_cost' => $validated['actual_cost'] ?? 0,
                'duration_minutes' => $validated['duration_minutes'],
                'prep_minutes' => $validated['prep_minutes'] ?? 0,
                'cleanup_minutes' => $validated['cleanup_minutes'] ?? 0,
                'deposit_percent' => $validated['deposit_percent'] ?? 0,
                'sort_order' => $validated['sort_order'] ?? 0,
                'custom_name' => $validated['custom_name'] ?? null,
                'custom_description' => $validated['custom_description'] ?? null,
                'before_care_notes' => $validated['before_care_notes'] ?? null,
                'after_care_notes' => $validated['after_care_notes'] ?? null,
                'included_items' => $validated['included_items'] ?? null,
                'cancellation_policy' => $validated['cancellation_policy'] ?? null,
                'image_path' => $imagePath,
                'is_home_available' => $request->boolean('is_home_available'),
                'is_salon_available' => $request->boolean('is_salon_available', true),
                'is_active' => $request->boolean('is_active', true),
            ],
        ]);

        $this->syncServiceOperations($expert->id, (int) $validated['service_id'], $request);

        $expert->notifications()->create([
            'type' => 'service.updated',
            'title' => 'تم تحديث خدمة',
            'body' => 'تم إضافة أو تحديث خدمة في قائمة خدمات الصالون.',
            'priority' => 'normal',
            'action_url' => route('vendor.services.index'),
        ]);

        return back()->with('success', 'تم حفظ الخدمة في قائمة الصالون.');
    }

    public function update(Request $request, Service $service)
    {
        $expert = $request->user()->expert;
        abort_unless($expert->services()->where('service_id', $service->id)->exists(), 404);

        $validated = $request->validate([
            'price' => 'required|numeric|min:0',
            'home_price' => 'nullable|numeric|min:0',
            'actual_cost' => 'nullable|numeric|min:0',
            'duration_minutes' => 'required|integer|min:15|max:480',
            'prep_minutes' => 'nullable|integer|min:0|max:240',
            'cleanup_minutes' => 'nullable|integer|min:0|max:240',
            'deposit_percent' => 'nullable|integer|min:0|max:100',
            'sort_order' => 'nullable|integer|min:0|max:999',
            'custom_name' => 'nullable|string|max:255',
            'custom_description' => 'nullable|string|max:1500',
            'before_care_notes' => 'nullable|string|max:1000',
            'after_care_notes' => 'nullable|string|max:1000',
            'included_items' => 'nullable|string|max:1000',
            'cancellation_policy' => 'nullable|string|max:1000',
            'service_image' => 'nullable|image|max:4096',
            'image_effect' => 'nullable|in:balanced,bright,warm,soft,clean',
            'staff_ids' => 'nullable|array',
            'staff_ids.*' => 'integer|exists:vendor_staff,id',
            'inventory_ids' => 'nullable|array',
            'inventory_ids.*' => 'nullable|integer|exists:vendor_inventory,id',
            'inventory_quantities' => 'nullable|array',
            'inventory_quantities.*' => 'nullable|numeric|min:0',
        ]);

        $pivot = $expert->services()->where('service_id', $service->id)->firstOrFail()->pivot;
        $imagePath = $pivot->image_path;
        if ($request->hasFile('service_image')) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $this->imageProcessor->process(
                $request->file('service_image'),
                VendorImageProcessor::SERVICE_PRESET,
                $validated['image_effect'] ?? 'balanced'
            );
        }

        $expert->services()->updateExistingPivot($service->id, [
            'price' => $validated['price'],
            'home_price' => $validated['home_price'] ?? null,
            'actual_cost' => $validated['actual_cost'] ?? 0,
            'duration_minutes' => $validated['duration_minutes'],
            'prep_minutes' => $validated['prep_minutes'] ?? 0,
            'cleanup_minutes' => $validated['cleanup_minutes'] ?? 0,
            'deposit_percent' => $validated['deposit_percent'] ?? 0,
            'sort_order' => $validated['sort_order'] ?? 0,
            'custom_name' => $validated['custom_name'] ?? null,
            'custom_description' => $validated['custom_description'] ?? null,
            'before_care_notes' => $validated['before_care_notes'] ?? null,
            'after_care_notes' => $validated['after_care_notes'] ?? null,
            'included_items' => $validated['included_items'] ?? null,
            'cancellation_policy' => $validated['cancellation_policy'] ?? null,
            'image_path' => $imagePath,
            'is_home_available' => $request->boolean('is_home_available'),
            'is_salon_available' => $request->boolean('is_salon_available'),
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->syncServiceOperations($expert->id, $service->id, $request);

        return back()->with('success', 'تم تحديث إعدادات الخدمة.');
    }

    private function syncServiceOperations(int $expertId, int $serviceId, Request $request): void
    {
        $staffIds = collect($request->input('staff_ids', []))
            ->filter(fn ($id) => VendorStaff::where('expert_id', $expertId)->where('id', $id)->exists())
            ->unique()
            ->values();

        DB::table('expert_service_staff')
            ->where('expert_id', $expertId)
            ->where('service_id', $serviceId)
            ->delete();

        foreach ($staffIds as $staffId) {
            DB::table('expert_service_staff')->insert([
                'expert_id' => $expertId,
                'service_id' => $serviceId,
                'vendor_staff_id' => $staffId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        VendorServiceInventoryUsage::where('expert_id', $expertId)
            ->where('service_id', $serviceId)
            ->delete();

        $inventoryIds = $request->input('inventory_ids', []);
        $quantities = $request->input('inventory_quantities', []);

        foreach ($inventoryIds as $index => $inventoryId) {
            if (! $inventoryId || ! isset($quantities[$index]) || (float) $quantities[$index] <= 0) {
                continue;
            }

            $item = VendorInventory::where('expert_id', $expertId)->find($inventoryId);
            if (! $item) {
                continue;
            }

            $quantity = (float) $quantities[$index];
            VendorServiceInventoryUsage::create([
                'expert_id' => $expertId,
                'service_id' => $serviceId,
                'vendor_inventory_id' => $item->id,
                'quantity_used' => $quantity,
                'estimated_cost' => $quantity * (float) $item->unit_cost,
                'auto_deduct' => true,
            ]);
        }
    }
}
