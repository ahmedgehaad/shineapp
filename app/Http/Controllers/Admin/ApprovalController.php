<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminApprovalItem;
use App\Models\AdminAuditLog;
use App\Models\ExpertApplication;
use Illuminate\Http\Request;

class ApprovalController extends Controller
{
    public function index()
    {
        return view('admin.approvals.index', [
            'items' => AdminApprovalItem::with('expert', 'user', 'reviewer')->latest()->paginate(20),
            'applications' => ExpertApplication::latest()->limit(20)->get(),
        ]);
    }

    public function update(Request $request, AdminApprovalItem $approval)
    {
        $validated = $request->validate([
            'status' => 'required|in:approved,rejected,needs_changes',
            'review_notes' => 'nullable|string|max:1000',
        ]);
        $before = $approval->toArray();
        $approval->update($validated + ['reviewed_by' => $request->user()->id, 'reviewed_at' => now()]);

        AdminAuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'approval.' . $validated['status'],
            'subject_type' => AdminApprovalItem::class,
            'subject_id' => $approval->id,
            'before' => $before,
            'after' => $approval->fresh()->toArray(),
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'تم تحديث طلب الموافقة.');
    }
}
