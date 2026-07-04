<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RolePermission;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    public function index()
    {
        return view('admin.permissions.index', [
            'permissions' => RolePermission::orderBy('role')->orderBy('permission')->get(),
            'roles' => ['admin', 'finance_admin', 'content_admin', 'support_admin', 'super_admin'],
            'availablePermissions' => ['bookings.manage', 'vendors.manage', 'finance.manage', 'content.manage', 'approvals.review', 'settings.manage', 'reports.view'],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate(['role' => 'required|string|max:80', 'permission' => 'required|string|max:120']);
        RolePermission::updateOrCreate($validated, ['allowed' => $request->boolean('allowed', true)]);
        return back()->with('success', 'تم تحديث الصلاحية.');
    }
}
