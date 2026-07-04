<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminAuditLog;
use App\Models\Booking;
use App\Models\BookingDispute;
use Illuminate\Http\Request;

class DisputeController extends Controller
{
    public function index()
    {
        return view('admin.disputes.index', [
            'disputes' => BookingDispute::with('booking.expert', 'opener', 'resolver')->latest()->paginate(20),
            'bookings' => Booking::with('expert')->latest()->limit(50)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'type' => 'required|string|max:80',
            'customer_message' => 'nullable|string|max:1500',
        ]);
        $dispute = BookingDispute::create($validated + ['opened_by' => $request->user()->id, 'status' => 'open']);
        AdminAuditLog::create(['user_id' => $request->user()->id, 'action' => 'dispute.open', 'subject_type' => BookingDispute::class, 'subject_id' => $dispute->id, 'after' => $dispute->toArray(), 'ip_address' => $request->ip()]);
        return back()->with('success', 'تم فتح النزاع.');
    }

    public function update(Request $request, BookingDispute $dispute)
    {
        $validated = $request->validate([
            'status' => 'required|in:open,waiting_vendor,waiting_customer,resolved,rejected',
            'vendor_response' => 'nullable|string|max:1500',
            'admin_decision' => 'nullable|string|max:1500',
            'refund_amount' => 'nullable|numeric|min:0',
        ]);
        $before = $dispute->toArray();
        $dispute->update($validated + [
            'resolved_by' => in_array($validated['status'], ['resolved', 'rejected'], true) ? $request->user()->id : $dispute->resolved_by,
            'resolved_at' => in_array($validated['status'], ['resolved', 'rejected'], true) ? now() : $dispute->resolved_at,
        ]);
        AdminAuditLog::create(['user_id' => $request->user()->id, 'action' => 'dispute.update', 'subject_type' => BookingDispute::class, 'subject_id' => $dispute->id, 'before' => $before, 'after' => $dispute->fresh()->toArray(), 'ip_address' => $request->ip()]);
        return back()->with('success', 'تم تحديث النزاع.');
    }
}
