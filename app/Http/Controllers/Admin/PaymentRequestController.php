<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentRequestController extends Controller
{
    public function index()
    {
        $requests = Booking::with(['expert', 'service', 'paymentReviewer'])
            ->whereNotNull('deposit_receipt_path')
            ->where('payment_status', 'pending')
            ->latest()
            ->paginate(20);

        return view('admin.payment-requests.index', compact('requests'));
    }

    public function approve(Request $request, Booking $booking)
    {
        abort_unless($booking->deposit_receipt_path && $booking->payment_status === 'pending', 404);

        $booking->update([
            'payment_status' => 'paid',
            'status' => 'confirmed',
            'payment_reviewed_by' => $request->user()->id,
            'payment_reviewed_at' => now(),
            'payment_rejection_reason' => null,
        ]);

        return back()->with('success', 'تم تأكيد الدفع والحجز.');
    }

    public function reject(Request $request, Booking $booking)
    {
        abort_unless($booking->deposit_receipt_path && $booking->payment_status === 'pending', 404);

        $validated = $request->validate([
            'payment_rejection_reason' => 'nullable|string|max:500',
        ]);

        $booking->update([
            'payment_status' => 'unpaid',
            'payment_reviewed_by' => $request->user()->id,
            'payment_reviewed_at' => now(),
            'payment_rejection_reason' => $validated['payment_rejection_reason'] ?? null,
        ]);

        return back()->with('success', 'تم رفض إيصال الدفع.');
    }

    public static function receiptUrl(Booking $booking): ?string
    {
        return $booking->deposit_receipt_path
            ? Storage::disk('public')->url($booking->deposit_receipt_path)
            : null;
    }
}
