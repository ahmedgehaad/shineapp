<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\ExpertAvailabilitySlot;
use App\Models\VendorAppointment;
use App\Models\VendorInventoryMovement;
use App\Models\VendorClientMembership;
use App\Models\VendorMembershipUsage;
use App\Models\VendorServiceInventoryUsage;
use App\Models\VendorStaff;
use App\Models\VendorStaffCommission;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $expert = auth()->user()->expert;
        $query = $expert->vendorAppointments();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $appointments = $query->latest('starts_at')->paginate(20);
        $clients = $expert->vendorClients()->orderBy('name')->get();
        $staff = VendorStaff::where('expert_id', $expert->id)->where('is_active', true)->orderBy('name')->get();
        $selectedStaffId = $request->filled('staff_id') ? (int) $request->staff_id : null;
        $memberships = VendorClientMembership::where('expert_id', $expert->id)->where('status', 'active')->with('client', 'package')->get();
        $services = $expert->services()->wherePivot('is_active', true)->orderBy('name_ar')->get();
        $calendarView = in_array($request->query('view'), ['day', 'week', 'month'], true) ? $request->query('view') : 'week';
        $weekStart = Carbon::parse($request->query('week', now()->toDateString()))->startOfWeek(Carbon::SATURDAY);
        $weekEnd = $weekStart->copy()->addDays(6)->endOfDay();

        $shineBookings = Booking::where('expert_id', $expert->id)
            ->whereBetween('appointment_starts_at', [$weekStart, $weekEnd])
            ->whereNotIn('status', ['cancelled'])
            ->when($selectedStaffId, fn ($query) => $query->where('vendor_staff_id', $selectedStaffId))
            ->with('service')
            ->orderBy('appointment_starts_at')
            ->get();

        $weekPrivateAppointments = VendorAppointment::where('expert_id', $expert->id)
            ->whereBetween('starts_at', [$weekStart, $weekEnd])
            ->whereNotIn('status', ['cancelled'])
            ->when($selectedStaffId, fn ($query) => $query->where('vendor_staff_id', $selectedStaffId))
            ->orderBy('starts_at')
            ->get();

        $availabilitySlots = ExpertAvailabilitySlot::where('expert_id', $expert->id)
            ->whereBetween('starts_at', [$weekStart, $weekEnd])
            ->orderBy('starts_at')
            ->get();

        $calendarDays = collect(range(0, 6))->map(function ($offset) use ($weekStart, $shineBookings, $weekPrivateAppointments, $availabilitySlots) {
            $day = $weekStart->copy()->addDays($offset);
            $items = collect()
                ->merge($shineBookings->filter(fn ($booking) => $booking->appointment_starts_at->isSameDay($day))->map(fn ($booking) => [
                    'type' => 'shine',
                    'id' => $booking->id,
                    'editable' => false,
                    'starts_at' => $booking->appointment_starts_at,
                    'ends_at' => $booking->appointment_ends_at,
                    'title' => $booking->customer_name,
                    'subtitle' => $booking->service?->name_ar,
                    'status' => $booking->status,
                ]))
                ->merge($weekPrivateAppointments->filter(fn ($appointment) => $appointment->starts_at->isSameDay($day))->map(fn ($appointment) => [
                    'type' => 'private',
                    'id' => $appointment->id,
                    'editable' => true,
                    'starts_at' => $appointment->starts_at,
                    'ends_at' => $appointment->ends_at,
                    'title' => $appointment->client_name,
                    'subtitle' => $appointment->service_name,
                    'status' => $appointment->status,
                ]))
                ->merge($availabilitySlots->filter(fn ($slot) => $slot->starts_at->isSameDay($day))->map(fn ($slot) => [
                    'type' => $slot->status === 'available' ? 'available' : 'blocked',
                    'id' => $slot->id,
                    'editable' => false,
                    'starts_at' => $slot->starts_at,
                    'ends_at' => $slot->ends_at,
                    'title' => $slot->status === 'available' ? 'متاح للحجز' : 'وقت مغلق',
                    'subtitle' => match($slot->delivery_method) { 'home' => 'منزلي', 'salon' => 'داخل الصالون', default => 'كل القنوات' },
                    'status' => $slot->status,
                ]))
                ->sortBy('starts_at')
                ->values();

            return [
                'date' => $day,
                'shine' => $shineBookings->filter(fn ($booking) => $booking->appointment_starts_at->isSameDay($day)),
                'private' => $weekPrivateAppointments->filter(fn ($appointment) => $appointment->starts_at->isSameDay($day)),
                'available' => $availabilitySlots->filter(fn ($slot) => $slot->starts_at->isSameDay($day) && $slot->status === 'available'),
                'items' => $items,
            ];
        });

        $todayCalendar = $calendarDays->first(fn ($day) => $day['date']->isToday());
        $stats = [
            'today_total' => $todayCalendar ? $todayCalendar['items']->whereIn('type', ['shine', 'private'])->count() : 0,
            'week_booked' => $shineBookings->count() + $weekPrivateAppointments->where('status', 'scheduled')->count(),
            'week_available' => $availabilitySlots->where('status', 'available')->count(),
            'week_blocked' => $availabilitySlots->where('status', 'blocked')->count(),
        ];

        $monthStart = Carbon::parse($request->query('month', now()->toDateString()))->startOfMonth();
        $monthEnd = $monthStart->copy()->endOfMonth();
        $monthBookings = Booking::where('expert_id', $expert->id)
            ->whereBetween('appointment_starts_at', [$monthStart, $monthEnd])
            ->whereNotIn('status', ['cancelled'])
            ->when($selectedStaffId, fn ($query) => $query->where('vendor_staff_id', $selectedStaffId))
            ->get();
        $monthPrivateAppointments = VendorAppointment::where('expert_id', $expert->id)
            ->whereBetween('starts_at', [$monthStart, $monthEnd])
            ->whereNotIn('status', ['cancelled'])
            ->when($selectedStaffId, fn ($query) => $query->where('vendor_staff_id', $selectedStaffId))
            ->get();
        $monthAvailability = ExpertAvailabilitySlot::where('expert_id', $expert->id)
            ->whereBetween('starts_at', [$monthStart, $monthEnd])
            ->get();
        $monthDays = collect(range(0, $monthStart->daysInMonth - 1))->map(function ($offset) use ($monthStart, $monthBookings, $monthPrivateAppointments, $monthAvailability) {
            $day = $monthStart->copy()->addDays($offset);

            return [
                'date' => $day,
                'booked' => $monthBookings->filter(fn ($booking) => $booking->appointment_starts_at->isSameDay($day))->count()
                    + $monthPrivateAppointments->filter(fn ($appointment) => $appointment->starts_at->isSameDay($day))->count(),
                'available' => $monthAvailability->filter(fn ($slot) => $slot->starts_at->isSameDay($day) && $slot->status === 'available')->count(),
            ];
        });

        return view('vendor.appointments.index', compact('appointments', 'clients', 'staff', 'memberships', 'services', 'calendarDays', 'weekStart', 'stats', 'selectedStaffId', 'calendarView', 'monthStart', 'monthDays'));
    }

    public function create()
    {
        $clients = auth()->user()->expert->vendorClients()->orderBy('name')->get();
        return view('vendor.appointments.form', ['appointment' => null, 'clients' => $clients]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'client_phone' => 'nullable|string|max:20',
            'vendor_client_id' => 'nullable|exists:vendor_clients,id',
            'vendor_staff_id' => 'nullable|exists:vendor_staff,id',
            'vendor_client_membership_id' => 'nullable|exists:vendor_client_memberships,id',
            'service_name' => 'required|string|max:255',
            'starts_at' => 'required|date',
            'ends_at' => 'nullable|date|after:starts_at',
            'price' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:1000',
            'source' => 'nullable|string|max:50',
        ]);

        $expert = auth()->user()->expert;
        if (! empty($validated['vendor_staff_id'])) {
            abort_unless(VendorStaff::where('expert_id', $expert->id)->where('id', $validated['vendor_staff_id'])->exists(), 403);
        }
        if (! empty($validated['vendor_client_membership_id'])) {
            abort_unless(VendorClientMembership::where('expert_id', $expert->id)->where('id', $validated['vendor_client_membership_id'])->exists(), 403);
        }

        $startsAt = Carbon::parse($validated['starts_at']);
        $endsAt = ! empty($validated['ends_at']) ? Carbon::parse($validated['ends_at']) : $startsAt->copy()->addMinutes(60);
        $validated['starts_at'] = $startsAt;
        $validated['ends_at'] = $endsAt;

        $hasConflict = Booking::where('expert_id', $expert->id)
                ->whereNotIn('status', ['cancelled'])
                ->where('appointment_starts_at', '<', $endsAt)
                ->where('appointment_ends_at', '>', $startsAt)
                ->exists()
            || VendorAppointment::where('expert_id', $expert->id)
                ->whereNotIn('status', ['cancelled'])
                ->where('starts_at', '<', $endsAt)
                ->where(function ($q) use ($startsAt) {
                    $q->where('ends_at', '>', $startsAt)
                        ->orWhere(function ($inner) use ($startsAt) {
                            $inner->whereNull('ends_at')
                                ->where('starts_at', '>=', $startsAt);
                        });
                })
                ->exists();

        if ($hasConflict) {
            return back()->withErrors(['starts_at' => 'يوجد موعد آخر في نفس الوقت. اختاري وقتًا مختلفًا.'])->withInput();
        }

        ExpertAvailabilitySlot::where('expert_id', $expert->id)
            ->where('status', 'available')
            ->where('starts_at', '>=', $startsAt)
            ->where('starts_at', '<', $endsAt)
            ->update(['status' => 'blocked']);

        $expert->vendorAppointments()->create($validated);
        return redirect()->route('vendor.appointments.index')->with('success', 'تمت إضافة الموعد بنجاح.');
    }

    public function update(Request $request, VendorAppointment $appointment)
    {
        abort_unless($appointment->expert_id === $request->user()->expert->id, 403);

        $validated = $request->validate([
            'vendor_staff_id' => 'nullable|exists:vendor_staff,id',
            'starts_at' => 'required|date',
            'ends_at' => 'nullable|date|after:starts_at',
            'notes' => 'nullable|string|max:1000',
        ]);

        if (! empty($validated['vendor_staff_id'])) {
            abort_unless(VendorStaff::where('expert_id', $appointment->expert_id)->where('id', $validated['vendor_staff_id'])->exists(), 403);
        }

        $startsAt = Carbon::parse($validated['starts_at']);
        $endsAt = ! empty($validated['ends_at']) ? Carbon::parse($validated['ends_at']) : $startsAt->copy()->addMinutes(60);

        $hasConflict = Booking::where('expert_id', $appointment->expert_id)
                ->whereNotIn('status', ['cancelled'])
                ->where('appointment_starts_at', '<', $endsAt)
                ->where('appointment_ends_at', '>', $startsAt)
                ->exists()
            || VendorAppointment::where('expert_id', $appointment->expert_id)
                ->where('id', '!=', $appointment->id)
                ->whereNotIn('status', ['cancelled'])
                ->where('starts_at', '<', $endsAt)
                ->where('ends_at', '>', $startsAt)
                ->exists();

        if ($hasConflict) {
            return back()->withErrors(['starts_at' => 'يوجد تعارض مع موعد آخر في نفس الوقت.'])->withInput();
        }

        $appointment->update([
            'vendor_staff_id' => $validated['vendor_staff_id'] ?? null,
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'notes' => $validated['notes'] ?? $appointment->notes,
        ]);

        return back()->with('success', 'تم تحديث موعد التقويم.');
    }

    public function complete(VendorAppointment $appointment)
    {
        abort_unless($appointment->expert_id === auth()->user()->expert->id, 403);
        $appointment->update(['status' => 'completed']);
        $this->deductAppointmentServiceInventory($appointment);

        if ($appointment->vendor_client_id) {
            $client = $appointment->client;
            $client->increment('total_visits');
            $client->increment('total_spent', $appointment->price);
            $client->update(['last_visit_at' => now()]);
        }

        if ($appointment->vendor_client_membership_id && ! VendorMembershipUsage::where('vendor_appointment_id', $appointment->id)->exists()) {
            $membership = VendorClientMembership::where('expert_id', $appointment->expert_id)->find($appointment->vendor_client_membership_id);
            if ($membership && $membership->status === 'active' && $membership->remaining_sessions > 0) {
                VendorMembershipUsage::create([
                    'expert_id' => $appointment->expert_id,
                    'vendor_client_membership_id' => $membership->id,
                    'vendor_appointment_id' => $appointment->id,
                    'sessions_used' => 1,
                    'notes' => 'استخدام مع موعد خاص',
                    'used_at' => now(),
                ]);
                $membership->increment('sessions_used');
                if ($membership->fresh()->remaining_sessions === 0) {
                    $membership->update(['status' => 'completed']);
                }
            }
        }

        if ($appointment->vendor_staff_id) {
            $staff = $appointment->staff;
            if ($staff && in_array($staff->pay_type, ['commission', 'mixed'], true)) {
                $amount = round((float) $appointment->price * ((float) $staff->commission_rate / 100), 2);
                if ($amount > 0) {
                    VendorStaffCommission::create([
                        'vendor_staff_id' => $staff->id,
                        'base_amount' => $appointment->price,
                        'commission_rate' => $staff->commission_rate,
                        'commission_amount' => $amount,
                        'status' => 'pending',
                        'earned_on' => now()->toDateString(),
                    ]);
                }
            }
        }

        $appointment->expert->notifications()->create([
            'type' => 'appointment.completed',
            'title' => 'تم تنفيذ موعد خاص',
            'body' => "{$appointment->client_name} - {$appointment->service_name}",
            'priority' => 'normal',
            'action_url' => route('vendor.appointments.index'),
        ]);

        return back()->with('success', 'تم تسجيل الموعد كمكتمل.');
    }

    private function deductAppointmentServiceInventory(VendorAppointment $appointment): void
    {
        $service = $appointment->expert->services()
            ->where(function ($query) use ($appointment) {
                $query->where('services.name_ar', $appointment->service_name)
                    ->orWhere('expert_service.custom_name', $appointment->service_name);
            })
            ->first();

        if (! $service) {
            return;
        }

        $recipes = VendorServiceInventoryUsage::where('expert_id', $appointment->expert_id)
            ->where('service_id', $service->id)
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
                'service_id' => $service->id,
                'type' => 'service_appointment',
                'quantity' => -1 * $recipe->quantity_used,
                'unit_cost' => $recipe->inventory->unit_cost ?? 0,
                'notes' => 'خصم تلقائي بعد تنفيذ موعد خاص ' . $appointment->client_name,
            ]);

            if ($recipe->inventory->fresh()->quantity <= $recipe->inventory->low_stock_alert) {
                $appointment->expert->notifications()->create([
                    'type' => 'inventory.low_stock',
                    'title' => 'مخزون منخفض',
                    'body' => "منتج {$recipe->inventory->name} وصل إلى {$recipe->inventory->fresh()->quantity}.",
                    'priority' => 'high',
                    'action_url' => route('vendor.inventory.index'),
                ]);
            }
        }
    }

    public function cancel(VendorAppointment $appointment)
    {
        abort_unless($appointment->expert_id === auth()->user()->expert->id, 403);
        $appointment->update(['status' => 'cancelled']);

        ExpertAvailabilitySlot::where('expert_id', $appointment->expert_id)
            ->where('status', 'blocked')
            ->whereBetween('starts_at', [$appointment->starts_at, $appointment->ends_at ?? $appointment->starts_at->copy()->addMinutes(60)])
            ->update(['status' => 'available']);

        return back()->with('success', 'تم إلغاء الموعد.');
    }

    public function noShow(VendorAppointment $appointment)
    {
        abort_unless($appointment->expert_id === auth()->user()->expert->id, 403);
        $appointment->update(['status' => 'no_show']);

        $appointment->expert->notifications()->create([
            'type' => 'appointment.no_show',
            'title' => 'تم تسجيل عدم حضور',
            'body' => "{$appointment->client_name} - {$appointment->service_name}",
            'priority' => 'normal',
            'action_url' => route('vendor.appointments.index'),
        ]);

        return back()->with('success', 'تم تسجيل الموعد كعدم حضور.');
    }
}
