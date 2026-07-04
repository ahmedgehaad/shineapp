<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminAuditLog;

class AuditLogController extends Controller
{
    public function index()
    {
        return view('admin.audit.index', [
            'logs' => AdminAuditLog::with('user')->latest()->paginate(30),
        ]);
    }
}
