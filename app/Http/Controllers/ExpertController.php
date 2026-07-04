<?php

namespace App\Http\Controllers;

use App\Models\Expert;
use App\Models\ExpertLevel;
use App\Models\Service;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExpertController extends Controller
{
    public function index(Request $request)
    {
        $query = Expert::active()->with(['level', 'locations', 'services', 'availabilitySlots' => fn ($q) => $q->available()->upcoming()->limit(3)]);

        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . $request->q . '%');
        }

        if ($request->filled('service')) {
            $query->whereHas('services', fn ($q) => $q->where('slug', $request->service));
        }

        if ($request->filled('location')) {
            $query->whereHas('locations', fn ($q) => $q->where('slug', $request->location));
        }

        if ($request->filled('level')) {
            $query->whereHas('level', fn ($q) => $q->where('key', $request->level));
        }

        if ($request->filled('delivery_method')) {
            match ($request->delivery_method) {
                'home' => $query->homeAvailable(),
                'salon' => $query->salonAvailable(),
                default => null,
            };
        }

        if ($request->filled('date')) {
            $query->whereHas('availabilitySlots', fn ($q) => $q
                ->whereDate('starts_at', $request->date)
                ->where('status', 'available')
                ->where('starts_at', '>', now()));
        }

        if ($request->filled('availability')) {
            match ($request->availability) {
                'today' => $query->whereHas('availabilitySlots', fn ($q) => $q->whereDate('starts_at', today())->where('status', 'available')->where('starts_at', '>', now())),
                'week' => $query->whereHas('availabilitySlots', fn ($q) => $q->whereBetween('starts_at', [now(), now()->addWeek()])->where('status', 'available')),
                default => null,
            };
        }

        if ($request->filled('min_rating')) {
            $query->minRating((float) $request->min_rating);
        }

        if ($request->filled('max_price')) {
            $query->where('starting_price', '<=', (float) $request->max_price);
        }

        if ($request->filled('min_price')) {
            $query->where('starting_price', '>=', (float) $request->min_price);
        }

        $query->when($request->sort, fn ($q, $sort) => match ($sort) {
            'rating' => $q->orderByDesc('rating_average'),
            'bookings' => $q->orderByDesc('completed_bookings_count'),
            'price_low' => $q->orderBy('starting_price'),
            'price_high' => $q->orderByDesc('starting_price'),
            default => $q->orderByDesc('rating_average'),
        }, fn ($q) => $q->orderByDesc('rating_average'));

        $experts = $query->paginate(12)->withQueryString();

        $services = Service::active()->orderBy('sort_order')->get();
        $locations = Location::active()->orderBy('sort_order')->get();
        $levels = ExpertLevel::active()->orderBy('sort_order')->get();

        return view('experts.index', compact('experts', 'services', 'locations', 'levels'));
    }

    public function show(Expert $expert)
    {
        $expert->load([
            'level',
            'services' => fn ($q) => $q->where('services.is_active', true),
            'locations',
            'portfolioItems' => fn ($q) => $q->active()->orderBy('sort_order'),
            'reviews' => fn ($q) => $q->active()->latest('reviewed_at')->limit(10),
            'availabilitySlots' => fn ($q) => $q->available()->upcoming()->limit(20),
            'vendorSetting',
            'socialLinks' => fn ($q) => $q->where('is_public', true)->orderBy('sort_order'),
            'staff' => fn ($q) => $q->where('is_active', true)->where('show_on_profile', true),
        ]);

        // Track recently viewed
        DB::table('recently_viewed_experts')->insert([
            'user_id' => auth()->id(),
            'session_id' => session()->getId(),
            'expert_id' => $expert->id,
            'viewed_at' => now(),
        ]);

        $similar = Expert::active()
            ->where('id', '!=', $expert->id)
            ->where('expert_level_id', $expert->expert_level_id)
            ->with('level', 'locations')
            ->limit(3)->get();

        $recentlyViewed = Expert::active()
            ->whereIn('id', function ($q) use ($expert) {
                $q->select('expert_id')
                    ->from('recently_viewed_experts')
                    ->where('expert_id', '!=', $expert->id)
                    ->when(auth()->id(), fn ($q) => $q->where('user_id', auth()->id()), fn ($q) => $q->where('session_id', session()->getId()))
                    ->orderByDesc('viewed_at')
                    ->limit(4);
            })
            ->with('level', 'locations')
            ->limit(4)->get();

        return view('experts.show', compact('expert', 'similar', 'recentlyViewed'));
    }
}
