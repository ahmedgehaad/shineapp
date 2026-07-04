<?php

namespace App\Http\Controllers;

use App\Models\Expert;
use App\Models\Service;
use App\Models\Location;
use App\Models\Booking;
use App\Models\ExpertAvailabilitySlot;
use App\Models\Offer;
use App\Services\BookingReferenceGenerator;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function service(Request $request)
    {
        $expert = Expert::active()->with(['level', 'services' => fn ($q) => $q->where('services.is_active', true)->wherePivot('is_active', true)])->findOrFail($request->query('expert', session('booking.expert_id')));

        session(['booking.expert_id' => $expert->id]);
        if ($request->filled('service')) {
            session(['booking.prefill_service_id' => (int) $request->service]);
        }
        if ($request->filled('offer')) {
            session(['booking.offer_id' => (int) $request->offer]);
        }

        return view('booking.service', compact('expert'));
    }

    public function storeService(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'service_option_id' => 'nullable|exists:service_options,id',
        ]);

        session([
            'booking.service_id' => $request->service_id,
            'booking.service_option_id' => $request->service_option_id,
        ]);

        return redirect()->route('booking.time');
    }

    public function time()
    {
        $this->ensureBookingSession(['expert_id', 'service_id']);

        $expert = Expert::with(['availabilitySlots' => fn ($q) => $q->available()->upcoming()])->findOrFail(session('booking.expert_id'));
        $service = Service::findOrFail(session('booking.service_id'));
        $pivot = $expert->services()->where('service_id', $service->id)->firstOrFail()->pivot;

        return view('booking.time', compact('expert', 'service', 'pivot'));
    }

    public function storeTime(Request $request)
    {
        $request->validate(['slot_id' => 'required|exists:expert_availability_slots,id']);

        $slot = ExpertAvailabilitySlot::where('id', $request->slot_id)
            ->where('expert_id', session('booking.expert_id'))
            ->where('status', 'available')
            ->where('starts_at', '>', now())
            ->firstOrFail();

        session(['booking.slot_id' => $slot->id]);

        return redirect()->route('booking.location');
    }

    public function location()
    {
        $this->ensureBookingSession(['expert_id', 'service_id', 'slot_id']);

        $expert = Expert::findOrFail(session('booking.expert_id'));
        $service = $expert->services()->where('service_id', session('booking.service_id'))->firstOrFail();
        $pivot = $service->pivot;
        $slot = ExpertAvailabilitySlot::where('id', session('booking.slot_id'))
            ->where('expert_id', $expert->id)
            ->where('status', 'available')
            ->where('starts_at', '>', now())
            ->firstOrFail();
        $locations = Location::active()->orderBy('sort_order')->get();

        return view('booking.location', compact('expert', 'locations', 'slot', 'service', 'pivot'));
    }

    public function storeLocation(Request $request)
    {
        $validated = $request->validate([
            'delivery_method' => 'required|in:home,salon',
            'location_id' => 'nullable|exists:locations,id',
            'address_line' => 'nullable|string|max:500',
            'notes' => 'nullable|string|max:1000',
        ]);

        $slot = ExpertAvailabilitySlot::where('id', session('booking.slot_id'))
            ->where('expert_id', session('booking.expert_id'))
            ->where('status', 'available')
            ->firstOrFail();

        if ($slot->delivery_method !== 'both' && $slot->delivery_method !== $validated['delivery_method']) {
            return back()->withErrors(['delivery_method' => 'طريقة تنفيذ الخدمة غير متاحة لهذا الموعد.'])->withInput();
        }

        $service = $slot->expert->services()->where('service_id', session('booking.service_id'))->firstOrFail();
        if ($validated['delivery_method'] === 'home' && ! $service->pivot->is_home_available) {
            return back()->withErrors(['delivery_method' => 'هذه الخدمة غير متاحة كزيارة منزلية.'])->withInput();
        }
        if ($validated['delivery_method'] === 'salon' && ! $service->pivot->is_salon_available) {
            return back()->withErrors(['delivery_method' => 'هذه الخدمة غير متاحة داخل الصالون.'])->withInput();
        }

        session([
            'booking.delivery_method' => $validated['delivery_method'],
            'booking.location_id' => $validated['location_id'] ?? null,
            'booking.address_line' => $validated['address_line'] ?? null,
            'booking.notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('booking.summary');
    }

    public function summary()
    {
        $this->ensureBookingSession(['expert_id', 'service_id', 'slot_id', 'delivery_method']);

        $expert = Expert::with('level')->findOrFail(session('booking.expert_id'));
        $service = Service::findOrFail(session('booking.service_id'));
        $slot = ExpertAvailabilitySlot::where('id', session('booking.slot_id'))
            ->where('expert_id', $expert->id)
            ->where('status', 'available')
            ->where('starts_at', '>', now())
            ->firstOrFail();
        $location = session('booking.location_id') ? Location::find(session('booking.location_id')) : null;

        $pivot = $expert->services()->where('service_id', $service->id)->first()?->pivot;
        $servicePrice = session('booking.delivery_method') === 'home' && $pivot?->home_price
            ? $pivot->home_price
            : ($pivot?->price ?? $service->starting_price);
        $offer = session('booking.offer_id') ? Offer::current()->with('services')->find(session('booking.offer_id')) : null;
        $discountAmount = 0;
        if ($offer && $offer->services->contains('id', $service->id) && $offer->offer_price) {
            $discountAmount = max(0, $servicePrice - (float) $offer->offer_price);
        }
        $totalAmount = max(0, $servicePrice - $discountAmount);
        $depositPercent = (float) ($pivot?->deposit_percent ?: optional($expert->vendorSetting)->default_deposit_percent ?: 20);
        $depositAmount = round($totalAmount * ($depositPercent / 100), 2);
        $remainingAmount = max(0, $totalAmount - $depositAmount);

        return view('booking.summary', compact('expert', 'service', 'slot', 'location', 'servicePrice', 'totalAmount', 'pivot', 'depositPercent', 'depositAmount', 'remainingAmount', 'offer', 'discountAmount'));
    }

    public function confirm(Request $request)
    {
        $this->ensureBookingSession(['expert_id', 'service_id', 'slot_id', 'delivery_method']);

        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'nullable|email|max:255',
            'payment_method' => 'required|in:instapay',
            'deposit_receipt' => 'required|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
            'deposit_transfer_reference' => 'nullable|string|max:80',
        ]);

        $expert = Expert::findOrFail(session('booking.expert_id'));
        $service = Service::findOrFail(session('booking.service_id'));
        $slot = ExpertAvailabilitySlot::where('id', session('booking.slot_id'))
            ->where('expert_id', $expert->id)
            ->where('status', 'available')
            ->where('starts_at', '>', now())
            ->first();

        if (! $slot) {
            session()->forget('booking.slot_id');
            return redirect()->route('booking.time')->withErrors(['slot_id' => 'الموعد لم يعد متاحًا. اختاري موعدًا آخر.']);
        }

        $pivot = $expert->services()->where('service_id', $service->id)->first()?->pivot;
        $servicePrice = session('booking.delivery_method') === 'home' && $pivot?->home_price
            ? $pivot->home_price
            : ($pivot?->price ?? $service->starting_price);
        $depositPercent = (float) ($pivot?->deposit_percent ?: optional($expert->vendorSetting)->default_deposit_percent ?: 20);
        $offer = session('booking.offer_id') ? Offer::current()->with('services')->find(session('booking.offer_id')) : null;
        $discountAmount = 0;
        if ($offer && $offer->services->contains('id', $service->id) && $offer->offer_price) {
            $discountAmount = max(0, $servicePrice - (float) $offer->offer_price);
        }

        $receiptPath = $request->file('deposit_receipt')->store('booking-receipts', 'public');

        $booking = Booking::create([
            'booking_reference' => BookingReferenceGenerator::generate(),
            'user_id' => auth()->id(),
            'expert_id' => $expert->id,
            'service_id' => $service->id,
            'service_option_id' => session('booking.service_option_id'),
            'expert_availability_slot_id' => $slot->id,
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'customer_email' => $request->customer_email,
            'appointment_starts_at' => $slot->starts_at,
            'appointment_ends_at' => $slot->ends_at,
            'delivery_method' => session('booking.delivery_method'),
            'location_id' => session('booking.location_id'),
            'address_line' => session('booking.address_line'),
            'notes' => session('booking.notes'),
            'service_price' => $servicePrice,
            'discount_amount' => $discountAmount,
            'total_amount' => max(0, $servicePrice - $discountAmount),
            'deposit_percent' => $depositPercent,
            'payment_method' => 'wallet',
            'payment_status' => 'pending',
            'deposit_receipt_path' => $receiptPath,
            'deposit_transfer_reference' => $request->deposit_transfer_reference,
            'status' => 'pending_confirmation',
        ]);

        $slot->update(['status' => 'reserved']);

        session()->forget('booking');

        return redirect()->route('booking.success', $booking);
    }

    public function success(Booking $booking)
    {
        $booking->load('expert.level', 'service', 'location');

        return view('booking.success', compact('booking'));
    }

    public function lookup()
    {
        return view('booking.lookup');
    }

    public function findGuestBooking(Request $request)
    {
        $validated = $request->validate([
            'booking_reference' => 'required|string|max:30',
            'customer_phone' => 'required|string|max:30',
        ]);

        $booking = Booking::where('booking_reference', trim($validated['booking_reference']))
            ->where('customer_phone', trim($validated['customer_phone']))
            ->first();

        if (! $booking) {
            return back()
                ->withErrors(['booking_reference' => 'لم نجد حجزًا بهذه البيانات. تأكدي من رقم الحجز ورقم الهاتف.'])
                ->withInput();
        }

        session()->put("guest_booking_access.{$booking->id}", true);

        return redirect()->route('booking.guest.show', $booking);
    }

    public function guestShow(Booking $booking)
    {
        $this->authorizeGuestBooking($booking);

        $booking->load('expert.level', 'service', 'serviceOption', 'location');
        $availableSlots = collect();
        if (in_array($booking->status, ['pending_confirmation', 'confirmed'], true)) {
            $availableSlots = ExpertAvailabilitySlot::where('expert_id', $booking->expert_id)
                ->whereIn('delivery_method', [$booking->delivery_method, 'both'])
                ->available()
                ->upcoming()
                ->limit(10)
                ->get();
        }

        return view('booking.guest-show', compact('booking', 'availableSlots'));
    }

    public function guestCancel(Request $request, Booking $booking)
    {
        $this->authorizeGuestBooking($booking);
        abort_unless(in_array($booking->status, ['pending_confirmation', 'confirmed'], true), 422);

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

        return redirect()->route('booking.guest.show', $booking)->with('success', 'تم إلغاء الحجز بنجاح.');
    }

    public function guestReschedule(Request $request, Booking $booking)
    {
        $this->authorizeGuestBooking($booking);
        abort_unless(in_array($booking->status, ['pending_confirmation', 'confirmed'], true), 422);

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

        return redirect()->route('booking.guest.show', $booking)->with('success', 'تم تعديل الموعد بنجاح.');
    }

    private function ensureBookingSession(array $keys): void
    {
        foreach ($keys as $key) {
            if (!session("booking.{$key}")) {
                abort(redirect()->route('experts.index'));
            }
        }
    }

    private function authorizeGuestBooking(Booking $booking): void
    {
        if (auth()->check() && $booking->user_id === auth()->id()) {
            return;
        }

        abort_unless(session()->has("guest_booking_access.{$booking->id}"), 403);
    }
}
