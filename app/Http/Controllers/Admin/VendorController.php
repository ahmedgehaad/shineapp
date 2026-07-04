<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expert;
use App\Models\ExpertLevel;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function index(Request $request)
    {
        $query = Expert::with('level', 'user');

        if ($request->filled('q')) {
            $query->where('name', 'like', "%{$request->q}%")
                ->orWhere('slug', 'like', "%{$request->q}%");
        }

        return view('admin.vendors.index', [
            'vendors' => $query->latest()->paginate(20),
            'levels' => ExpertLevel::orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, Expert $expert)
    {
        $validated = $request->validate([
            'expert_level_id' => 'required|exists:expert_levels,id',
            'is_active' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'starting_price' => 'required|numeric|min:0',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_featured'] = $request->boolean('is_featured');
        $expert->update($validated);

        return back()->with('success', 'تم تحديث إعدادات مقدم الخدمة.');
    }
}
