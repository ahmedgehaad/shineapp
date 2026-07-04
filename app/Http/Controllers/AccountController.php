<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function show()
    {
        $user = auth()->user();
        $bookings = Booking::where('user_id', $user->id)
            ->with('expert.level', 'service', 'review')
            ->latest('appointment_starts_at')
            ->get();

        return view('account.show', [
            'user' => $user,
            'upcoming' => $bookings->whereIn('status', ['pending_confirmation', 'confirmed'])->sortBy('appointment_starts_at')->values(),
            'completed' => $bookings->where('status', 'completed')->values(),
            'cancelled' => $bookings->where('status', 'cancelled')->values(),
            'favorites' => $user->favoriteExperts()->with('level', 'locations', 'services')->latest('user_favorite_experts.created_at')->get(),
            'reviews' => $user->reviews()->with('expert')->latest('reviewed_at')->get(),
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'preferred_locations' => 'nullable|string|max:500',
            'preferred_services' => 'nullable|string|max:500',
        ]);

        $validated['preferred_locations'] = collect(explode(',', $validated['preferred_locations'] ?? ''))->map(fn ($item) => trim($item))->filter()->values()->all();
        $validated['preferred_services'] = collect(explode(',', $validated['preferred_services'] ?? ''))->map(fn ($item) => trim($item))->filter()->values()->all();
        $validated['booking_reminders_enabled'] = $request->boolean('booking_reminders_enabled');

        $request->user()->update($validated);

        return back()->with('success', 'تم تحديث بيانات الحساب.');
    }
}
