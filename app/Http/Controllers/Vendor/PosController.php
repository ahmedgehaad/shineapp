<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\VendorClient;
use App\Models\VendorInventory;
use App\Models\VendorInventoryMovement;
use App\Models\VendorPosSale;
use App\Models\VendorPosSaleItem;
use App\Models\VendorServiceInventoryUsage;
use App\Models\VendorStaff;
use App\Models\VendorStaffCommission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    public function index(Request $request)
    {
        $expert = $request->user()->expert;

        return view('vendor.pos.index', [
            'sales' => VendorPosSale::where('expert_id', $expert->id)->with('items', 'client')->latest('sold_at')->paginate(15),
            'clients' => VendorClient::where('expert_id', $expert->id)->orderBy('name')->get(),
            'services' => $expert->services()->wherePivot('is_active', true)->orderBy('name_ar')->get(),
            'inventory' => VendorInventory::where('expert_id', $expert->id)->orderBy('name')->get(),
            'staff' => VendorStaff::where('expert_id', $expert->id)->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $expert = $request->user()->expert;

        $validated = $request->validate([
            'vendor_client_id' => 'nullable|exists:vendor_clients,id',
            'customer_name' => 'nullable|string|max:120',
            'customer_phone' => 'nullable|string|max:30',
            'payment_method' => 'required|string|max:30',
            'secondary_payment_method' => 'nullable|string|max:30',
            'secondary_paid_amount' => 'nullable|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:1000',
            'items' => 'required|array|min:1',
            'items.*.type' => 'required|in:service,product',
            'items.*.service_id' => 'nullable|exists:services,id',
            'items.*.vendor_inventory_id' => 'nullable|exists:vendor_inventory,id',
            'items.*.vendor_staff_id' => 'nullable|exists:vendor_staff,id',
            'items.*.name' => 'nullable|string|max:160',
            'items.*.quantity' => 'required|integer|min:1|max:99',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($expert, $validated) {
            $subtotal = collect($validated['items'])->sum(fn ($item) => $item['quantity'] * $item['unit_price']);
            $discount = min((float) ($validated['discount_amount'] ?? 0), $subtotal);
            $taxPercent = (float) optional($expert->vendorSetting)->tax_percent;
            $tax = round(($subtotal - $discount) * ($taxPercent / 100), 2);
            $total = $subtotal - $discount + $tax;
            $secondaryPaid = min((float) ($validated['secondary_paid_amount'] ?? 0), $total);

            $sale = VendorPosSale::create([
                'expert_id' => $expert->id,
                'vendor_client_id' => $validated['vendor_client_id'] ?? null,
                'invoice_number' => 'INV-' . now()->format('ymdHis') . '-' . $expert->id,
                'customer_name' => $validated['customer_name'] ?? null,
                'customer_phone' => $validated['customer_phone'] ?? null,
                'subtotal' => $subtotal,
                'discount_amount' => $discount,
                'tax_amount' => $tax,
                'total_amount' => $total,
                'paid_amount' => $total,
                'payment_method' => $validated['payment_method'],
                'secondary_payment_method' => $validated['secondary_payment_method'] ?? null,
                'secondary_paid_amount' => $secondaryPaid,
                'payment_status' => 'paid',
                'status' => 'completed',
                'notes' => $validated['notes'] ?? null,
                'sold_at' => now(),
            ]);

            foreach ($validated['items'] as $item) {
                $lineTotal = $item['quantity'] * $item['unit_price'];
                $inventory = !empty($item['vendor_inventory_id'])
                    ? VendorInventory::where('expert_id', $expert->id)->find($item['vendor_inventory_id'])
                    : null;
                $service = !empty($item['service_id']) ? Service::find($item['service_id']) : null;
                $staff = !empty($item['vendor_staff_id'])
                    ? VendorStaff::where('expert_id', $expert->id)->find($item['vendor_staff_id'])
                    : null;
                $commissionAmount = $staff ? round($lineTotal * ((float) $staff->commission_rate / 100), 2) : 0;

                $saleItem = VendorPosSaleItem::create([
                    'vendor_pos_sale_id' => $sale->id,
                    'service_id' => $service?->id,
                    'vendor_inventory_id' => $inventory?->id,
                    'vendor_staff_id' => $staff?->id,
                    'type' => $item['type'],
                    'name' => $item['name'] ?: ($service?->name_ar ?? $inventory?->name ?? 'بند بيع'),
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'line_total' => $lineTotal,
                    'unit_cost' => $inventory?->unit_cost ?? 0,
                    'staff_commission_amount' => $commissionAmount,
                ]);

                if ($inventory) {
                    $inventory->decrement('quantity', $item['quantity']);
                    VendorInventoryMovement::create([
                        'vendor_inventory_id' => $inventory->id,
                        'vendor_pos_sale_id' => $sale->id,
                        'type' => 'sale',
                        'quantity' => -1 * $item['quantity'],
                        'unit_cost' => $inventory->unit_cost,
                        'notes' => 'خصم تلقائي من فاتورة ' . $sale->invoice_number,
                    ]);

                    if ($inventory->fresh()->quantity <= $inventory->low_stock_alert) {
                        $expert->notifications()->create([
                            'type' => 'inventory.low_stock',
                            'title' => 'مخزون منخفض',
                            'body' => "منتج {$inventory->name} وصل إلى {$inventory->fresh()->quantity}.",
                            'priority' => 'high',
                            'action_url' => route('vendor.inventory.index'),
                        ]);
                    }
                }

                if ($service) {
                    $recipes = VendorServiceInventoryUsage::where('expert_id', $expert->id)
                        ->where('service_id', $service->id)
                        ->where('auto_deduct', true)
                        ->with('inventory')
                        ->get();

                    foreach ($recipes as $recipe) {
                        if (! $recipe->inventory) {
                            continue;
                        }

                        $quantity = $recipe->quantity_used * $item['quantity'];
                        $recipe->inventory->decrement('quantity', $quantity);
                        VendorInventoryMovement::create([
                            'vendor_inventory_id' => $recipe->inventory->id,
                            'vendor_pos_sale_id' => $sale->id,
                            'service_id' => $service->id,
                            'type' => 'service_pos',
                            'quantity' => -1 * $quantity,
                            'unit_cost' => $recipe->inventory->unit_cost,
                            'notes' => 'خصم وصفة خدمة من فاتورة ' . $sale->invoice_number,
                        ]);

                        if ($recipe->inventory->fresh()->quantity <= $recipe->inventory->low_stock_alert) {
                            $expert->notifications()->create([
                                'type' => 'inventory.low_stock',
                                'title' => 'مخزون منخفض',
                                'body' => "منتج {$recipe->inventory->name} وصل إلى {$recipe->inventory->fresh()->quantity}.",
                                'priority' => 'high',
                                'action_url' => route('vendor.inventory.index'),
                            ]);
                        }
                    }
                }

                if ($staff && $commissionAmount > 0) {
                    VendorStaffCommission::create([
                        'vendor_staff_id' => $staff->id,
                        'vendor_pos_sale_item_id' => $saleItem->id,
                        'base_amount' => $lineTotal,
                        'commission_rate' => $staff->commission_rate,
                        'commission_amount' => $commissionAmount,
                        'status' => 'pending',
                        'earned_on' => now()->toDateString(),
                    ]);
                }
            }

            if ($sale->client) {
                $sale->client->increment('total_visits');
                $sale->client->increment('total_spent', $sale->total_amount);
                $sale->client->forceFill(['last_visit_at' => now()])->save();
                $sale->client->profile()->updateOrCreate([], [
                    'lifetime_value' => $sale->client->total_spent,
                    'last_visit_at' => now(),
                ]);
            }
        });

        return back()->with('success', 'تم إصدار الفاتورة وتحديث المخزون والعمولات.');
    }

    public function refund(Request $request, VendorPosSale $sale)
    {
        abort_unless($sale->expert_id === $request->user()->expert->id, 403);

        $validated = $request->validate([
            'refund_amount' => 'required|numeric|min:0.01',
            'refund_reason' => 'nullable|string|max:500',
        ]);

        $amount = min((float) $validated['refund_amount'], (float) $sale->total_amount);
        $sale->update([
            'refund_amount' => $amount,
            'refunded_at' => now(),
            'refund_reason' => $validated['refund_reason'] ?? null,
            'payment_status' => $amount >= (float) $sale->total_amount ? 'refunded' : 'partially_refunded',
            'status' => $amount >= (float) $sale->total_amount ? 'refunded' : 'completed',
        ]);

        return back()->with('success', 'تم تسجيل الاسترداد على الفاتورة.');
    }
}
