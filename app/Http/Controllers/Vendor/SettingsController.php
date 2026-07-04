<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function edit()
    {
        $expert = auth()->user()->expert;
        $settings = $expert->vendorSetting()->firstOrCreate([]);
        $cancellationPolicy = $expert->cancellationPolicy()->firstOrCreate([]);
        $socialLinks = $expert->socialLinks()->get();
        $locations = Location::active()
            ->orderBy('governorate')
            ->orderBy('city')
            ->orderBy('sort_order')
            ->orderBy('name_ar')
            ->get();
        $governorates = $locations->pluck('governorate')->filter()->unique()->values();
        $cities = $locations
            ->map(fn (Location $location) => [
                'governorate' => $location->governorate,
                'city' => $location->city,
            ])
            ->unique(fn (array $item) => $item['governorate'].'|'.$item['city'])
            ->values();

        return view('vendor.settings.edit', compact('expert', 'settings', 'cancellationPolicy', 'socialLinks', 'locations', 'governorates', 'cities'));
    }

    public function update(Request $request)
    {
        $expert = auth()->user()->expert;

        $validated = $request->validate([
            'salon_name' => 'nullable|string|max:255',
            'legal_business_name' => 'nullable|string|max:255',
            'public_phone' => 'nullable|string|max:50',
            'whatsapp_number' => 'nullable|string|max:50',
            'business_email' => 'nullable|email|max:255',
            'address_line' => 'nullable|string|max:255',
            'governorate' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',
            'area' => 'nullable|string|max:100',
            'location_id' => 'nullable|exists:locations,id',
            'working_hours' => 'nullable|array',
            'working_hours.*.open' => 'nullable|string|max:10',
            'working_hours.*.close' => 'nullable|string|max:10',
            'working_hours.*.closed' => 'nullable|boolean',
            'booking_policy' => 'nullable|string|max:255',
            'cancellation_policy' => 'nullable|string',
            'default_service_duration' => 'required|integer|min:15|max:480',
            'booking_buffer_minutes' => 'required|integer|min:0|max:180',
            'booking_channels' => 'nullable|array',
            'max_advance_booking_days' => 'required|integer|min:1|max:365',
            'min_notice_hours' => 'required|integer|min:0|max:168',
            'default_deposit_percent' => 'nullable|numeric|min:0|max:100',
            'tax_percent' => 'nullable|numeric|min:0|max:100',
            'receipt_prefix' => 'nullable|string|max:12',
            'reminder_hours_before' => 'required|integer|min:1|max:168',
            'public_profile_note' => 'nullable|string|max:1000',
            'free_cancel_hours' => 'required|integer|min:0|max:720',
            'late_cancel_fee' => 'nullable|numeric|min:0',
            'no_show_fee' => 'nullable|numeric|min:0',
            'reschedule_hours' => 'required|integer|min:0|max:720',
        ]);

        $booleanFields = [
            'accepts_home_visits',
            'accepts_salon_visits',
            'show_staff_on_profile',
            'show_prices_on_profile',
            'show_social_links_on_profile',
            'show_reviews_on_profile',
            'show_portfolio_on_profile',
            'require_deposit',
            'allow_online_payment',
            'allow_cash_payment',
            'auto_deduct_inventory',
            'low_stock_notifications',
            'auto_confirm_bookings',
            'send_booking_reminders',
            'send_follow_up_messages',
            'send_review_requests',
        ];

        foreach ($booleanFields as $field) {
            $validated[$field] = $request->boolean($field);
        }

        if (! empty($validated['location_id'])) {
            $location = Location::active()->findOrFail($validated['location_id']);
            $validated['governorate'] = $location->governorate;
            $validated['city'] = $location->city;
            $validated['area'] = $location->name_ar;
        }

        $validated['booking_channels'] = $request->input('booking_channels', []);
        $validated['working_hours'] = collect($request->input('working_hours', []))
            ->map(fn ($day) => [
                'open' => $day['open'] ?? null,
                'close' => $day['close'] ?? null,
                'closed' => filter_var($day['closed'] ?? false, FILTER_VALIDATE_BOOLEAN),
            ])
            ->all();

        $policy = [
            'free_cancel_hours' => $validated['free_cancel_hours'],
            'deposit_percent' => $validated['default_deposit_percent'] ?? 0,
            'late_cancel_fee' => $validated['late_cancel_fee'] ?? 0,
            'no_show_fee' => $validated['no_show_fee'] ?? 0,
            'allow_reschedule' => $request->boolean('allow_reschedule'),
            'reschedule_hours' => $validated['reschedule_hours'],
            'policy_text' => $validated['cancellation_policy'] ?? null,
        ];

        unset(
            $validated['free_cancel_hours'],
            $validated['late_cancel_fee'],
            $validated['no_show_fee'],
            $validated['reschedule_hours']
        );

        $expert->vendorSetting()->updateOrCreate([], $validated);
        $expert->cancellationPolicy()->updateOrCreate([], $policy);

        return back()->with('success', 'تم حفظ إعدادات الصالون.');
    }

    public function storeSocial(Request $request)
    {
        $validated = $request->validate([
            'platform' => 'required|string|max:80',
            'url' => 'required|url|max:255',
            'is_public' => 'nullable|boolean',
        ]);

        $validated['is_public'] = $request->boolean('is_public', true);
        $validated['sort_order'] = auth()->user()->expert->socialLinks()->count() + 1;

        auth()->user()->expert->socialLinks()->create($validated);

        return back()->with('success', 'تم ربط قناة التواصل.');
    }

    public function destroySocial($socialLink)
    {
        $link = auth()->user()->expert->socialLinks()->findOrFail($socialLink);
        $link->delete();

        return back()->with('success', 'تم حذف قناة التواصل.');
    }
}
