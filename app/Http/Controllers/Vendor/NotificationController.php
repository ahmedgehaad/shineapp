<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\VendorNotification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $expert = $request->user()->expert;

        return view('vendor.notifications.index', [
            'notifications' => VendorNotification::where('expert_id', $expert->id)
                ->latest()
                ->paginate(30),
            'unreadCount' => VendorNotification::where('expert_id', $expert->id)->unread()->count(),
        ]);
    }

    public function markRead(Request $request, VendorNotification $notification)
    {
        abort_unless($notification->expert_id === $request->user()->expert->id, 403);
        $notification->update(['read_at' => now()]);

        return back()->with('success', 'تم تعليم الإشعار كمقروء.');
    }

    public function markAllRead(Request $request)
    {
        VendorNotification::where('expert_id', $request->user()->expert->id)
            ->unread()
            ->update(['read_at' => now()]);

        return back()->with('success', 'تم تعليم كل الإشعارات كمقروءة.');
    }
}
