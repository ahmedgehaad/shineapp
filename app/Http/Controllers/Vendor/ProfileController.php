<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\ExpertAvailabilitySlot;
use App\Models\ExpertPortfolioItem;
use App\Services\VendorImageProcessor;
use App\Models\VendorAppointment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function __construct(private readonly VendorImageProcessor $imageProcessor)
    {
    }

    public function edit()
    {
        $expert = auth()->user()->expert->load('services', 'locations', 'portfolioItems');
        return view('vendor.profile.edit', compact('expert'));
    }

    public function update(Request $request)
    {
        $expert = auth()->user()->expert;
        $expert->update($request->validate([
            'name' => 'required|string|max:255',
            'headline' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:2000',
            'profile_image_url' => 'nullable|url|max:500',
            'is_home_available' => 'boolean',
            'is_salon_available' => 'boolean',
        ]));
        return back()->with('success', 'تم تحديث الملف الشخصي.');
    }

    public function availability()
    {
        $expert = auth()->user()->expert;
        $slots = $expert->availabilitySlots()
            ->where('starts_at', '>', now())
            ->orderBy('starts_at')
            ->get()
            ->groupBy(fn ($s) => $s->starts_at->format('Y-m-d'));

        $weekStart = now()->startOfDay();
        $weekEnd = now()->copy()->addDays(13)->endOfDay();

        $bookings = Booking::where('expert_id', $expert->id)
            ->whereBetween('appointment_starts_at', [$weekStart, $weekEnd])
            ->whereNotIn('status', ['cancelled'])
            ->with('service')
            ->orderBy('appointment_starts_at')
            ->get();

        $privateAppointments = VendorAppointment::where('expert_id', $expert->id)
            ->whereBetween('starts_at', [$weekStart, $weekEnd])
            ->whereNotIn('status', ['cancelled'])
            ->orderBy('starts_at')
            ->get();

        $calendarDays = collect(range(0, 13))->map(function ($offset) use ($weekStart, $slots, $bookings, $privateAppointments) {
            $day = $weekStart->copy()->addDays($offset);
            $dateKey = $day->format('Y-m-d');

            return [
                'date' => $day,
                'available' => ($slots[$dateKey] ?? collect())->where('status', 'available')->count(),
                'reserved' => $bookings->filter(fn ($booking) => $booking->appointment_starts_at->isSameDay($day))->count(),
                'private' => $privateAppointments->filter(fn ($appointment) => $appointment->starts_at->isSameDay($day))->count(),
            ];
        });

        $stats = [
            'available' => $expert->availabilitySlots()->where('starts_at', '>', now())->where('status', 'available')->count(),
            'reserved' => $expert->availabilitySlots()->where('starts_at', '>', now())->where('status', 'reserved')->count(),
            'next' => $expert->availabilitySlots()->where('starts_at', '>', now())->where('status', 'available')->orderBy('starts_at')->first(),
        ];

        $defaultDuration = $expert->vendorSetting?->default_service_duration ?? 90;
        $defaultBuffer = $expert->vendorSetting?->booking_buffer_minutes ?? 15;

        return view('vendor.profile.availability', compact('slots', 'calendarDays', 'stats', 'defaultDuration', 'defaultBuffer'));
    }

    public function storeSlot(Request $request)
    {
        $request->validate([
            'date' => 'required|date|after:today',
            'start_time' => 'required',
            'end_time' => 'required',
            'delivery_method' => 'required|in:home,salon,both',
            'slot_duration' => 'required|integer|min:15|max:480',
            'buffer_minutes' => 'required|integer|min:0|max:180',
            'repeat_weeks' => 'nullable|integer|min:1|max:8',
            'weekdays' => 'nullable|array',
            'weekdays.*' => 'integer|min:0|max:6',
        ]);

        $expert = auth()->user()->expert;
        $date = Carbon::parse($request->date);
        $repeatWeeks = max(1, (int) $request->input('repeat_weeks', 1));
        $selectedWeekdays = collect($request->input('weekdays', []))->map(fn ($day) => (int) $day)->unique()->values();
        $targetDates = collect();

        if ($selectedWeekdays->isNotEmpty()) {
            $rangeStart = $date->copy()->startOfWeek(Carbon::SATURDAY);
            for ($week = 0; $week < $repeatWeeks; $week++) {
                foreach ($selectedWeekdays as $weekday) {
                    $target = $rangeStart->copy()->addWeeks($week)->addDays($weekday);
                    if ($target->greaterThan(today())) {
                        $targetDates->push($target);
                    }
                }
            }
        } else {
            $targetDates->push($date);
        }

        $created = 0;
        $skipped = 0;
        $stepMinutes = (int) $request->slot_duration + (int) $request->buffer_minutes;

        foreach ($targetDates->unique(fn ($d) => $d->toDateString()) as $targetDate) {
            $windowStart = $targetDate->copy()->setTimeFromTimeString($request->start_time);
            $windowEnd = $targetDate->copy()->setTimeFromTimeString($request->end_time);

            if ($windowEnd->lte($windowStart)) {
                return back()->withErrors(['end_time' => 'وقت الانتهاء يجب أن يكون بعد وقت البداية.'])->withInput();
            }

            $cursor = $windowStart->copy();
            while ($cursor->copy()->addMinutes((int) $request->slot_duration)->lte($windowEnd)) {
                $slotStart = $cursor->copy();
                $slotEnd = $cursor->copy()->addMinutes((int) $request->slot_duration);

                if ($this->hasCalendarConflict($expert->id, $slotStart, $slotEnd)) {
                    $skipped++;
                } else {
                    ExpertAvailabilitySlot::create([
                        'expert_id' => $expert->id,
                        'starts_at' => $slotStart,
                        'ends_at' => $slotEnd,
                        'status' => 'available',
                        'delivery_method' => $request->delivery_method,
                    ]);
                    $created++;
                }

                $cursor->addMinutes($stepMinutes);
            }
        }

        if ($created === 0) {
            return back()->withErrors(['date' => 'لم يتم إنشاء مواعيد. راجعي المدة أو التداخل مع مواعيد قائمة.'])->withInput();
        }

        $message = "تم إنشاء {$created} موعد متاح.";
        if ($skipped > 0) {
            $message .= " تم تجاهل {$skipped} موعد بسبب التداخل.";
        }

        return back()->with('success', $message);
    }

    public function deleteSlot(ExpertAvailabilitySlot $slot)
    {
        abort_unless($slot->expert_id === auth()->user()->expert->id, 403);
        abort_unless($slot->status === 'available', 422);
        $slot->delete();
        return back()->with('success', 'تم حذف الموعد.');
    }

    private function hasCalendarConflict(int $expertId, Carbon $startsAt, Carbon $endsAt): bool
    {
        return ExpertAvailabilitySlot::where('expert_id', $expertId)
                ->where('starts_at', '<', $endsAt)
                ->where('ends_at', '>', $startsAt)
                ->exists()
            || Booking::where('expert_id', $expertId)
                ->whereNotIn('status', ['cancelled'])
                ->where('appointment_starts_at', '<', $endsAt)
                ->where(function ($query) use ($startsAt) {
                    $query->where('appointment_ends_at', '>', $startsAt)
                        ->orWhere(function ($inner) use ($startsAt) {
                            $inner->whereNull('appointment_ends_at')
                                ->where('appointment_starts_at', '>=', $startsAt);
                        });
                })
                ->exists()
            || VendorAppointment::where('expert_id', $expertId)
                ->whereNotIn('status', ['cancelled'])
                ->where('starts_at', '<', $endsAt)
                ->where(function ($query) use ($startsAt) {
                    $query->where('ends_at', '>', $startsAt)
                        ->orWhere(function ($inner) use ($startsAt) {
                            $inner->whereNull('ends_at')
                                ->where('starts_at', '>=', $startsAt);
                        });
                })
                ->exists();
    }

    public function portfolio()
    {
        $items = auth()->user()->expert->portfolioItems()->orderBy('sort_order')->get();
        return view('vendor.profile.portfolio', compact('items'));
    }

    public function storePortfolio(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'portfolio_image' => 'required|image|max:4096',
            'image_effect' => 'nullable|in:balanced,bright,warm,soft,clean',
            'is_featured' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        $imagePath = $this->imageProcessor->process(
            $request->file('portfolio_image'),
            VendorImageProcessor::PORTFOLIO_PRESET,
            $validated['image_effect'] ?? 'balanced'
        );

        auth()->user()->expert->portfolioItems()->create([
            'title' => $validated['title'],
            'image_url' => '/storage/'.$imagePath,
            'sort_order' => auth()->user()->expert->portfolioItems()->count(),
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'تم إضافة الصورة.');
    }

    public function updatePortfolio(Request $request, ExpertPortfolioItem $item)
    {
        abort_unless($item->expert_id === auth()->user()->expert->id, 403);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'portfolio_image' => 'nullable|image|max:4096',
            'image_effect' => 'nullable|in:balanced,bright,warm,soft,clean',
            'sort_order' => 'nullable|integer|min:0|max:999',
            'is_featured' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        $imageUrl = $item->image_url;
        if ($request->hasFile('portfolio_image')) {
            $this->deleteStoredImage($item->image_url);
            $imagePath = $this->imageProcessor->process(
                $request->file('portfolio_image'),
                VendorImageProcessor::PORTFOLIO_PRESET,
                $validated['image_effect'] ?? 'balanced'
            );
            $imageUrl = '/storage/'.$imagePath;
        }

        $item->update([
            'title' => $validated['title'],
            'image_url' => $imageUrl,
            'sort_order' => $validated['sort_order'] ?? $item->sort_order,
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'تم تحديث الصورة.');
    }

    public function deletePortfolio(ExpertPortfolioItem $item)
    {
        abort_unless($item->expert_id === auth()->user()->expert->id, 403);
        $this->deleteStoredImage($item->image_url);
        $item->delete();
        return back()->with('success', 'تم حذف الصورة.');
    }

    private function deleteStoredImage(?string $imageUrl): void
    {
        if (! $imageUrl || ! str_starts_with($imageUrl, '/storage/')) {
            return;
        }

        Storage::disk('public')->delete(substr($imageUrl, strlen('/storage/')));
    }
}
