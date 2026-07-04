<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\ExpertAvailabilitySlot;
use Illuminate\Http\Request;

class AccountBookingController extends Controller
{
    public function index()
    {
        $upcoming = Booking::where('user_id', auth()->id())
            ->upcoming()->with('expert.level', 'service')
            ->orderBy('appointment_starts_at')->get();

        $completed = Booking::where('user_id', auth()->id())
            ->completed()->with('expert.level', 'service', 'review')
            ->latest('appointment_starts_at')->get();

        $cancelled = Booking::where('user_id', auth()->id())
            ->cancelled()->with('expert.level', 'service')
            ->latest()->get();

        return view('account.bookings.index', compact('upcoming', 'completed', 'cancelled'));
    }

    public function show(Booking $booking)
    {
        abort_unless($booking->user_id === auth()->id(), 403);
        $booking->load('expert.level', 'service', 'serviceOption', 'location', 'review');

        $availableSlots = collect();
        if (in_array($booking->status, ['pending_confirmation', 'confirmed'])) {
            $availableSlots = ExpertAvailabilitySlot::where('expert_id', $booking->expert_id)
                ->whereIn('delivery_method', [$booking->delivery_method, 'both'])
                ->available()->upcoming()->limit(10)->get();
        }

        return view('account.bookings.show', compact('booking', 'availableSlots'));
    }

    public function cancel(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === auth()->id(), 403);
        abort_unless(in_array($booking->status, ['pending_confirmation', 'confirmed']), 422);

        $request->validate(['reason' => 'nullable|string|max:500']);

        $booking->update([
            'status' => 'cancelled',
            'cancellation_reason' => $request->reason,
            'cancelled_at' => now(),
        ]);

        if ($booking->expert_availability_slot_id) {
            ExpertAvailabilitySlot::where('id', $booking->expert_availability_slot_id)
                ->update(['status' => 'available']);
        }

        return redirect()->route('account.bookings')->with('success', 'تم إلغاء الحجز بنجاح.');
    }

    public function rebook(Booking $booking)
    {
        abort_unless($booking->user_id === auth()->id(), 403);

        session([
            'booking.expert_id' => $booking->expert_id,
            'booking.prefill_service_id' => $booking->service_id,
        ]);

        return redirect()->route('booking.service', ['expert' => $booking->expert_id, 'service' => $booking->service_id]);
    }

    public function reschedule(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === auth()->id(), 403);
        abort_unless(in_array($booking->status, ['pending_confirmation', 'confirmed']), 422);

        $request->validate(['slot_id' => 'required|exists:expert_availability_slots,id']);

        $newSlot = ExpertAvailabilitySlot::where('id', $request->slot_id)
            ->where('expert_id', $booking->expert_id)
            ->whereIn('delivery_method', [$booking->delivery_method, 'both'])
            ->where('status', 'available')
            ->firstOrFail();

        if ($booking->expert_availability_slot_id) {
            ExpertAvailabilitySlot::where('id', $booking->expert_availability_slot_id)
                ->update(['status' => 'available']);
        }

        $booking->update([
            'expert_availability_slot_id' => $newSlot->id,
            'appointment_starts_at' => $newSlot->starts_at,
            'appointment_ends_at' => $newSlot->ends_at,
        ]);

        $newSlot->update(['status' => 'reserved']);

        return back()->with('success', 'تم تعديل الموعد بنجاح.');
    }
}
