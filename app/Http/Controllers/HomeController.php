<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Service;
use App\Models\Expert;
use App\Models\ExpertLevel;
use App\Models\Offer;
use App\Models\BridalPackage;
use App\Models\Location;
use App\Models\ServiceCategory;

class HomeController extends Controller
{
    public function index()
    {
        $page = Page::with(['sections.contentBlocks' => fn ($q) => $q->active()])
            ->where('key', 'home')
            ->firstOrFail();

        $services = Service::active()->with('category')
            ->orderBy('sort_order')->take(6)->get();

        $experts = Expert::active()->featured()
            ->with(['level', 'locations', 'services', 'availabilitySlots' => fn ($q) => $q->available()->upcoming()->limit(5)])
            ->orderByDesc('rating_average')->take(4)->get();

        $levels = ExpertLevel::active()->orderBy('sort_order')->get();

        $offers = Offer::active()->current()
            ->orderByDesc('is_featured')->latest()
            ->take(3)->get();

        $bridalPackages = BridalPackage::active()->featured()
            ->orderBy('sort_order')->take(3)->get();

        $locations = Location::active()->orderBy('sort_order')->get();
        $categories = ServiceCategory::active()->orderBy('sort_order')->get();

        return view('home', compact(
            'page', 'services', 'experts', 'levels',
            'offers', 'bridalPackages', 'locations', 'categories'
        ));
    }
}
