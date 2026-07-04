<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with('expert', 'service')->latest('appointment_starts_at');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return view('admin.bookings.index', [
            'bookings' => $query->paginate(20)->withQueryString(),
            'statusCounts' => Booking::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status'),
        ]);
    }

    public function update(Request $request, Booking $booking)
    {
        $booking->update($request->validate([
            'status' => 'required|in:pending_confirmation,confirmed,cancelled,completed',
            'payment_status' => 'required|in:unpaid,pending,paid',
        ]));

        return back()->with('success', 'تم تحديث الحجز.');
    }
}
