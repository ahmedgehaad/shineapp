<?php

namespace App\Http\Controllers;

use App\Models\ExpertApplication;
use Illuminate\Http\Request;

class ExpertApplicationController extends Controller
{
    public function show()
    {
        return view('become-expert');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'city' => 'required|string|max:100',
            'area' => 'nullable|string|max:100',
            'years_experience' => 'required|string|max:50',
            'specialties' => 'required|array|min:1',
            'specialties.*' => 'string|max:100',
            'portfolio_url' => 'nullable|string|max:500',
            'bio' => 'nullable|string|max:2000',
        ]);

        ExpertApplication::create($validated);

        return back()->with('success', 'وصلنا طلبك! الفريق سيراجع ملفك ويتواصل معك خلال ٣–٥ أيام عمل.');
    }
}
