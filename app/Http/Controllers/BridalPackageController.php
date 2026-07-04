<?php

namespace App\Http\Controllers;

use App\Models\BridalPackage;
use App\Models\Expert;
use App\Models\FAQ;

class BridalPackageController extends Controller
{
    public function index()
    {
        $packages = BridalPackage::active()
            ->with('items', 'recommendedLevel')
            ->orderBy('sort_order')->get();

        $bridalExperts = Expert::active()
            ->whereHas('services', fn ($q) => $q->where('slug', 'like', '%bridal%')->orWhere('slug', 'like', '%عروسة%'))
            ->with('level', 'locations')
            ->orderByDesc('rating_average')
            ->limit(3)->get();

        $faqs = FAQ::active()->forPage('bridal-packages')->orderBy('sort_order')->get();

        return view('bridal-packages.index', compact('packages', 'bridalExperts', 'faqs'));
    }

    public function show(BridalPackage $bridalPackage)
    {
        $bridalPackage->load('items', 'recommendedLevel');

        $experts = Expert::active()
            ->with('level', 'locations')
            ->orderByDesc('rating_average')
            ->limit(4)->get();

        $faqs = FAQ::active()->forPage('bridal-package-detail')->orderBy('sort_order')->get();

        return view('bridal-packages.show', compact('bridalPackage', 'experts', 'faqs'));
    }
}
