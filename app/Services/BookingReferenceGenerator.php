<?php

namespace App\Services;

use App\Models\Booking;

class BookingReferenceGenerator
{
    public static function generate(): string
    {
        $year = date('Y');
        $lastBooking = Booking::where('booking_reference', 'like', "SS-{$year}-%")
            ->orderByDesc('id')->first();

        $nextNumber = 1;
        if ($lastBooking) {
            $parts = explode('-', $lastBooking->booking_reference);
            $nextNumber = ((int) end($parts)) + 1;
        }

        return sprintf('SS-%s-%06d', $year, $nextNumber);
    }
}
