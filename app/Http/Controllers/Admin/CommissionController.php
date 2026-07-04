<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CommissionRule;
use App\Models\Expert;
use App\Models\ExpertLevel;
use Illuminate\Http\Request;

class CommissionController extends Controller
{
    public function index()
    {
        return view('admin.commissions.index', [
            'rules' => CommissionRule::with('expert', 'level')->latest()->paginate(20),
            'vendors' => Expert::orderBy('name')->get(),
            'levels' => ExpertLevel::orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request)
    {
        CommissionRule::create($this->validated($request));

        return back()->with('success', 'تم إنشاء قاعدة العمولة.');
    }

    public function update(Request $request, CommissionRule $rule)
    {
        $rule->update($this->validated($request));

        return back()->with('success', 'تم تحديث قاعدة العمولة.');
    }

    public function destroy(CommissionRule $rule)
    {
        $rule->delete();

        return back()->with('success', 'تم حذف قاعدة العمولة.');
    }

    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'expert_id' => 'nullable|exists:experts,id',
            'expert_level_id' => 'nullable|exists:expert_levels,id',
            'type' => 'required|in:percentage,fixed_per_booking,monthly_fixed,mixed',
            'percentage_rate' => 'nullable|numeric|min:0|max:100',
            'fixed_amount' => 'nullable|numeric|min:0',
            'monthly_amount' => 'nullable|numeric|min:0',
            'is_active' => 'nullable|boolean',
            'notes' => 'nullable|string',
        ]);

        $validated['expert_id'] = $validated['expert_id'] ?: null;
        $validated['expert_level_id'] = $validated['expert_level_id'] ?: null;
        $validated['is_active'] = $request->boolean('is_active', true);

        return $validated;
    }
}
