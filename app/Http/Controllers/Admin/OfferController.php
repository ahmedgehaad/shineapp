<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OfferController extends Controller
{
    public function index()
    {
        return view('admin.offers.index', [
            'offers' => Offer::latest()->paginate(20),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validated($request);
        $validated['slug'] = $validated['slug'] ?: Str::slug($validated['title']);
        Offer::create($validated);

        return back()->with('success', 'تم إنشاء العرض.');
    }

    public function update(Request $request, Offer $offer)
    {
        $validated = $this->validated($request, $offer);
        $validated['slug'] = $validated['slug'] ?: $offer->slug;
        $offer->update($validated);

        return back()->with('success', 'تم تحديث العرض.');
    }

    private function validated(Request $request, ?Offer $offer = null): array
    {
        $id = $offer?->id ?? 'NULL';
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => "nullable|string|max:255|unique:offers,slug,{$id}",
            'short_description' => 'nullable|string',
            'discount_label' => 'nullable|string|max:255',
            'original_price' => 'nullable|numeric|min:0',
            'offer_price' => 'nullable|numeric|min:0',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date',
            'is_featured' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
