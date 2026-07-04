<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\FAQ;

class ServiceController extends Controller
{
    public function index()
    {
        $categories = ServiceCategory::active()
            ->with(['services' => fn ($q) => $q->active()->orderBy('sort_order')])
            ->orderBy('sort_order')->get();

        $featured = Service::active()->featured()
            ->with('category')->orderBy('sort_order')->get();

        return view('services.index', compact('categories', 'featured'));
    }

    public function show(Service $service)
    {
        $service->load([
            'category',
            'options' => fn ($q) => $q->active()->orderBy('sort_order'),
            'experts' => fn ($q) => $q->where('experts.is_active', true)->with('level', 'locations')->limit(4),
            'reviews' => fn ($q) => $q->active()->latest('reviewed_at')->limit(6),
        ]);

        $faqs = FAQ::active()->forPage('service-detail')->orderBy('sort_order')->get();

        $related = Service::active()
            ->where('service_category_id', $service->service_category_id)
            ->where('id', '!=', $service->id)
            ->take(3)->get();

        return view('services.show', compact('service', 'faqs', 'related'));
    }
}
