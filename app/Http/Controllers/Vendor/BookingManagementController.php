<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\VendorClientMembership;
use App\Models\VendorInventoryMovement;
use App\Models\VendorMembershipUsage;
use App\Models\VendorServiceInventoryUsage;
use App\Models\VendorStaff;
use App\Models\VendorStaffCommission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingManagementController extends Controller
{
    public function index(Request $request)
    {
        $expert = auth()->user()->expert;
        $query = Booking::where('expert_id', $expert->id)->with('service', 'location', 'staff', 'membership.package');
        $statusCounts = Booking::where('expert_id', $expert->id)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            $query->whereIn('status', ['pending_confirmation', 'confirmed']);
        }

        $bookings = $query->latest('appointment_starts_at')->paginate(15);

        $staff = VendorStaff::where('expert_id', $expert->id)->where('is_active', true)->orderBy('name')->get();
        $memberships = VendorClientMembership::where('expert_id', $expert->id)
            ->where('status', 'active')
            ->with('client', 'package')
            ->get();

        return view('vendor.bookings.index', compact('bookings', 'statusCounts', 'staff', 'memberships'));
    }

    public function show(Booking $booking)
    {
        abort_unless($booking->expert_id === auth()->user()->expert->id, 403);
        $booking->load('service', 'location', 'serviceOption');
        return view('vendor.bookings.show', compact('booking'));
    }

    public function accept(Booking $booking)
    {
        abort_unless($booking->expert_id === auth()->user()->expert->id, 403);
        $booking->update(['status' => 'confirmed']);
        $booking->expert->notifications()->create([
            'type' => 'booking.confirmed',
            'title' => 'تم تأكيد حجز',
            'body' => "{$booking->customer_name} - {$booking->appointment_starts_at->translatedFormat('j F H:i')}",
            'priority' => 'normal',
            'action_url' => route('vendor.bookings.index', ['status' => 'confirmed']),
        ]);
        return back()->with('success', 'تم تأكيد الحجز.');
    }

    public function reject(Request $request, Booking $booking)
    {
        abort_unless($booking->expert_id === auth()->user()->expert->id, 403);
        $booking->update([
            'status' => 'cancelled',
            'cancellation_reason' => $request->input('reason', 'تم الرفض من الخبيرة'),
            'cancelled_at' => now(),
        ]);
        if ($booking->expert_availability_slot_id) {
            $booking->availabilitySlot?->update(['status' => 'available']);
        }
        $booking->expert->notifications()->create([
            'type' => 'booking.cancelled',
            'title' => 'تم إلغاء حجز',
            'body' => "تم إلغاء حجز {$booking->customer_name} وإتاحة الموعد مرة أخرى.",
            'priority' => 'normal',
            'action_url' => route('vendor.bookings.index', ['status' => 'cancelled']),
        ]);
        return back()->with('success', 'تم رفض الحجز.');
    }

    public function complete(Booking $booking)
    {
        abort_unless($booking->expert_id === auth()->user()->expert->id, 403);
        DB::transaction(function () use ($booking) {
            $booking->update(['status' => 'completed']);
            $this->deductServiceInventory($booking);
            $this->consumeMembership($booking);
            $this->recordStaffCommission($booking);
            $booking->expert->notifications()->create([
                'type' => 'booking.completed',
                'title' => 'تم تنفيذ حجز',
                'body' => "{$booking->customer_name} - {$booking->service?->name_ar} بقيمة " . number_format($booking->total_amount) . ' جنيه.',
                'priority' => 'normal',
                'action_url' => route('vendor.reports.index'),
            ]);
        });
        return back()->with('success', 'تم إكمال الحجز.');
    }

    public function updateOperations(Request $request, Booking $booking)
    {
        abort_unless($booking->expert_id === $request->user()->expert->id, 403);

        $validated = $request->validate([
            'vendor_staff_id' => 'nullable|exists:vendor_staff,id',
            'vendor_client_membership_id' => 'nullable|exists:vendor_client_memberships,id',
        ]);

        if (! empty($validated['vendor_staff_id'])) {
            abort_unless(VendorStaff::where('expert_id', $booking->expert_id)->where('id', $validated['vendor_staff_id'])->exists(), 403);
        }

        if (! empty($validated['vendor_client_membership_id'])) {
            abort_unless(VendorClientMembership::where('expert_id', $booking->expert_id)->where('id', $validated['vendor_client_membership_id'])->exists(), 403);
        }

        $booking->update($validated);

        return back()->with('success', 'تم تحديث بيانات تشغيل الحجز.');
    }

    private function deductServiceInventory(Booking $booking): void
    {
        $recipes = VendorServiceInventoryUsage::where('expert_id', $booking->expert_id)
            ->where('service_id', $booking->service_id)
            ->where('auto_deduct', true)
            ->with('inventory')
            ->get();

        foreach ($recipes as $recipe) {
            if (! $recipe->inventory) {
                continue;
            }

            $recipe->inventory->decrement('quantity', $recipe->quantity_used);
            VendorInventoryMovement::create([
                'vendor_inventory_id' => $recipe->inventory->id,
                'service_id' => $booking->service_id,
                'type' => 'service_booking',
                'quantity' => -1 * $recipe->quantity_used,
                'unit_cost' => $recipe->inventory->unit_cost ?? 0,
                'notes' => 'خصم تلقائي بعد تنفيذ حجز ' . $booking->booking_reference,
            ]);

            if ($recipe->inventory->fresh()->quantity <= $recipe->inventory->low_stock_alert) {
                $booking->expert->notifications()->create([
                    'type' => 'inventory.low_stock',
                    'title' => 'مخزون منخفض',
                    'body' => "منتج {$recipe->inventory->name} وصل إلى {$recipe->inventory->fresh()->quantity}.",
                    'priority' => 'high',
                    'action_url' => route('vendor.inventory.index'),
                ]);
            }
        }
    }

    private function consumeMembership(Booking $booking): void
    {
        if (! $booking->vendor_client_membership_id || VendorMembershipUsage::where('booking_id', $booking->id)->exists()) {
            return;
        }

        $membership = VendorClientMembership::where('expert_id', $booking->expert_id)->find($booking->vendor_client_membership_id);
        if (! $membership || $membership->status !== 'active' || $membership->remaining_sessions < 1) {
            return;
        }

        VendorMembershipUsage::create([
            'expert_id' => $booking->expert_id,
            'vendor_client_membership_id' => $membership->id,
            'booking_id' => $booking->id,
            'sessions_used' => 1,
            'notes' => 'استخدام تلقائي مع حجز Shine',
            'used_at' => now(),
        ]);

        $membership->increment('sessions_used');
        if ($membership->fresh()->remaining_sessions === 0) {
            $membership->update(['status' => 'completed']);
        }
    }

    private function recordStaffCommission(Booking $booking): void
    {
        if (! $booking->vendor_staff_id || VendorStaffCommission::where('booking_id', $booking->id)->exists()) {
            return;
        }

        $staff = VendorStaff::where('expert_id', $booking->expert_id)->find($booking->vendor_staff_id);
        if (! $staff || ! in_array($staff->pay_type, ['commission', 'mixed'], true)) {
            return;
        }

        $amount = round((float) $booking->total_amount * ((float) $staff->commission_rate / 100), 2);
        if ($amount <= 0) {
            return;
        }

        VendorStaffCommission::create([
            'vendor_staff_id' => $staff->id,
            'booking_id' => $booking->id,
            'base_amount' => $booking->total_amount,
            'commission_rate' => $staff->commission_rate,
            'commission_amount' => $amount,
            'status' => 'pending',
            'earned_on' => now()->toDateString(),
        ]);
    }
}
