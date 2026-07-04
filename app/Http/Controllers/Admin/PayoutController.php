<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminAuditLog;
use App\Models\Expert;
use App\Models\VendorPayout;
use Illuminate\Http\Request;

class PayoutController extends Controller
{
    public function index()
    {
        return view('admin.payouts.index', [
            'payouts' => VendorPayout::with('expert')->latest()->paginate(20),
            'vendors' => Expert::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'expert_id' => 'required|exists:experts,id',
            'period_from' => 'required|date',
            'period_to' => 'required|date|after_or_equal:period_from',
            'gross_amount' => 'required|numeric|min:0',
            'commission_amount' => 'required|numeric|min:0',
            'adjustments_amount' => 'nullable|numeric',
            'payment_method' => 'nullable|string|max:80',
            'notes' => 'nullable|string|max:1000',
        ]);
        $net = $validated['gross_amount'] - $validated['commission_amount'] + ($validated['adjustments_amount'] ?? 0);
        $payout = VendorPayout::create($validated + [
            'reference' => 'PAY-' . now()->format('ymdHis'),
            'net_amount' => $net,
            'status' => 'pending',
        ]);

        AdminAuditLog::create(['user_id' => $request->user()->id, 'action' => 'payout.create', 'subject_type' => VendorPayout::class, 'subject_id' => $payout->id, 'after' => $payout->toArray(), 'ip_address' => $request->ip()]);

        return back()->with('success', 'تم إنشاء تسوية مالية.');
    }

    public function update(Request $request, VendorPayout $payout)
    {
        $validated = $request->validate(['status' => 'required|in:pending,approved,paid,held,cancelled', 'notes' => 'nullable|string|max:1000']);
        $before = $payout->toArray();
        $payout->update($validated + ['paid_at' => $validated['status'] === 'paid' ? now() : $payout->paid_at]);
        AdminAuditLog::create(['user_id' => $request->user()->id, 'action' => 'payout.update', 'subject_type' => VendorPayout::class, 'subject_id' => $payout->id, 'before' => $before, 'after' => $payout->fresh()->toArray(), 'ip_address' => $request->ip()]);
        return back()->with('success', 'تم تحديث التسوية.');
    }
}
