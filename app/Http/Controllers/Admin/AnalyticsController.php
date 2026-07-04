<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\CommissionRule;
use App\Models\Expert;
use App\Models\VendorPayout;

class AnalyticsController extends Controller
{
    public function index()
    {
        $bookings = Booking::query();
        $completed = (clone $bookings)->where('status', 'completed');
        $gmv = (clone $completed)->sum('total_amount');
        $cancellations = (clone $bookings)->where('status', 'cancelled')->count();
        $total = (clone $bookings)->count();

        return view('admin.analytics.index', [
            'gmv' => $gmv,
            'estimatedCommission' => round($gmv * ((CommissionRule::where('is_active', true)->avg('percentage_rate') ?: 0) / 100), 2),
            'pendingPayouts' => VendorPayout::where('status', 'pending')->sum('net_amount'),
            'conversionRate' => $total ? round(((clone $completed)->count() / $total) * 100, 1) : 0,
            'cancellationRate' => $total ? round(($cancellations / $total) * 100, 1) : 0,
            'topProviders' => Expert::withCount(['bookings as completed_bookings' => fn ($q) => $q->where('status', 'completed')])
                ->withSum(['bookings as revenue' => fn ($q) => $q->where('status', 'completed')], 'total_amount')
                ->orderByDesc('revenue')
                ->limit(10)
                ->get(),
        ]);
    }
}
