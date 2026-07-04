<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function index()
    {
        return view('admin.services.index', [
            'services' => Service::with('category')->orderBy('sort_order')->paginate(20),
            'categories' => ServiceCategory::orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validated($request);
        $validated['slug'] = $validated['slug'] ?: Str::slug($validated['name_en'] ?: $validated['name_ar']);
        Service::create($validated);

        return back()->with('success', 'تم إنشاء الخدمة.');
    }

    public function update(Request $request, Service $service)
    {
        $validated = $this->validated($request, $service);
        $validated['slug'] = $validated['slug'] ?: $service->slug;
        $service->update($validated);

        return back()->with('success', 'تم تحديث الخدمة.');
    }

    private function validated(Request $request, ?Service $service = null): array
    {
        $id = $service?->id ?? 'NULL';
        $validated = $request->validate([
            'service_category_id' => 'required|exists:service_categories,id',
            'name_ar' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'slug' => "nullable|string|max:255|unique:services,slug,{$id}",
            'short_description' => 'nullable|string',
            'starting_price' => 'required|numeric|min:0',
            'duration_min_minutes' => 'nullable|integer|min:0',
            'duration_max_minutes' => 'nullable|integer|min:0',
            'is_featured' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_home_available'] = $request->boolean('is_home_available', true);
        $validated['is_salon_available'] = $request->boolean('is_salon_available', true);

        return $validated;
    }
}
