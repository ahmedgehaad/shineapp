<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\ExpertReview;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === auth()->id(), 403);
        abort_unless($booking->status === 'completed', 422);
        abort_if($booking->review()->exists(), 422);

        $validated = $request->validate([
            'rating' => 'required|numeric|min:1|max:5',
            'service_rating' => 'nullable|numeric|min:1|max:5',
            'punctuality_rating' => 'nullable|numeric|min:1|max:5',
            'cleanliness_rating' => 'nullable|numeric|min:1|max:5',
            'comment' => 'required|string|max:1000',
        ]);

        ExpertReview::create([
            'expert_id' => $booking->expert_id,
            'service_id' => $booking->service_id,
            'booking_id' => $booking->id,
            'user_id' => auth()->id(),
            'customer_name' => auth()->user()->name,
            'rating' => $validated['rating'],
            'service_rating' => $validated['service_rating'] ?? $validated['rating'],
            'punctuality_rating' => $validated['punctuality_rating'] ?? $validated['rating'],
            'cleanliness_rating' => $validated['cleanliness_rating'] ?? $validated['rating'],
            'comment' => $validated['comment'],
            'booking_reference' => $booking->booking_reference,
            'is_verified' => true,
            'reviewed_at' => now(),
        ]);

        $expert = $booking->expert;
        $expert->update([
            'reviews_count' => $expert->reviews()->active()->count(),
            'rating_average' => $expert->reviews()->active()->avg('rating'),
        ]);

        return back()->with('success', 'شكرًا! تم إضافة تقييمك.');
    }
}
