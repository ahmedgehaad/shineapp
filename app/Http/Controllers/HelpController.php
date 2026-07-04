<?php

namespace App\Http\Controllers;

use App\Models\FAQ;

class HelpController extends Controller
{
    public function index()
    {
        $faqs = FAQ::active()->forPage('help')
            ->orderBy('category')->orderBy('sort_order')
            ->get()->groupBy('category');

        return view('help.index', compact('faqs'));
    }
}
