<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\VendorStaff;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StaffController extends Controller
{
    public function index()
    {
        $staff = auth()->user()->expert->staff()->latest()->paginate(12);

        return view('vendor.staff.index', compact('staff'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role_title' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'bio' => 'nullable|string',
            'specialties_text' => 'nullable|string|max:255',
            'employment_type' => 'required|in:full_time,part_time,freelance',
            'pay_type' => 'required|in:fixed,commission,mixed',
            'fixed_salary' => 'nullable|numeric|min:0',
            'commission_rate' => 'nullable|numeric|min:0|max:100',
            'is_active' => 'nullable|boolean',
            'show_on_profile' => 'nullable|boolean',
        ]);

        $validated['specialties'] = collect(explode(',', $validated['specialties_text'] ?? ''))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values()
            ->all();
        unset($validated['specialties_text']);

        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['show_on_profile'] = $request->boolean('show_on_profile', true);

        auth()->user()->expert->staff()->create($validated);

        return back()->with('success', 'تم إضافة عضو الفريق.');
    }

    public function update(Request $request, VendorStaff $staff)
    {
        abort_unless($staff->expert_id === auth()->user()->expert->id, 403);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role_title' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'bio' => 'nullable|string',
            'specialties_text' => 'nullable|string|max:255',
            'employment_type' => 'required|in:full_time,part_time,freelance',
            'pay_type' => 'required|in:fixed,commission,mixed',
            'fixed_salary' => 'nullable|numeric|min:0',
            'commission_rate' => 'nullable|numeric|min:0|max:100',
            'is_active' => 'nullable|boolean',
            'show_on_profile' => 'nullable|boolean',
        ]);

        $validated['specialties'] = Str::of($validated['specialties_text'] ?? '')
            ->explode(',')
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values()
            ->all();
        unset($validated['specialties_text']);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['show_on_profile'] = $request->boolean('show_on_profile');

        $staff->update($validated);

        return back()->with('success', 'تم تحديث بيانات عضو الفريق.');
    }

    public function destroy(VendorStaff $staff)
    {
        abort_unless($staff->expert_id === auth()->user()->expert->id, 403);
        $staff->delete();

        return back()->with('success', 'تم حذف عضو الفريق.');
    }
}
