<?php

namespace App\Http\Controllers;

use App\Models\Expert;
use Illuminate\Http\Request;

class CompareController extends Controller
{
    public function index(Request $request)
    {
        $ids = array_filter(explode(',', $request->query('experts', '')));
        $experts = collect();

        if (count($ids) >= 2 && count($ids) <= 3) {
            $experts = Expert::whereIn('id', $ids)
                ->with('level', 'services', 'locations', 'reviews')
                ->get();
        }

        return view('experts.compare', compact('experts'));
    }
}
