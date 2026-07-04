<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\ExpertLevel;
use App\Models\FAQ;

class PageController extends Controller
{
    public function howItWorks()
    {
        $page = Page::with(['sections.contentBlocks' => fn ($q) => $q->active()])
            ->where('key', 'how-it-works')
            ->firstOrFail();

        $levels = ExpertLevel::active()->orderBy('sort_order')->get();
        $faqs = FAQ::active()->forPage('how-it-works')->orderBy('sort_order')->get();

        return view('pages.how-it-works', compact('page', 'levels', 'faqs'));
    }
}
