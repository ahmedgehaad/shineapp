<?php

namespace App\Http\Controllers;

use App\Models\Expert;
use App\Models\Offer;

class OfferController extends Controller
{
    public function index()
    {
        $offers = Offer::active()->current()
            ->with('services')
            ->latest()
            ->paginate(12);

        $featured = Offer::active()->current()->featured()
            ->with('services')
            ->first();

        return view('offers.index', compact('offers', 'featured'));
    }

    public function show(Offer $offer)
    {
        $offer->load('services');

        $eligibleExperts = Expert::active()
            ->whereHas('services', fn ($q) => $q->whereIn('services.id', $offer->services->pluck('id')))
            ->with('level', 'locations')
            ->orderByDesc('rating_average')
            ->limit(4)->get();

        $related = Offer::active()->current()
            ->where('id', '!=', $offer->id)
            ->limit(3)->get();

        return view('offers.show', compact('offer', 'related', 'eligibleExperts'));
    }
}
