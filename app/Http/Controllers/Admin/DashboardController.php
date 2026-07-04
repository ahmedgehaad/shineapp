<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\CommissionRule;
use App\Models\Expert;
use App\Models\Offer;
use App\Models\Page;
use App\Models\Service;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'vendorsCount' => Expert::count(),
            'activeVendorsCount' => Expert::where('is_active', true)->count(),
            'customersCount' => User::where('role', 'customer')->count(),
            'bookingsCount' => Booking::count(),
            'pendingBookingsCount' => Booking::where('status', 'pending_confirmation')->count(),
            'monthRevenue' => Booking::where('status', 'completed')
                ->whereMonth('appointment_starts_at', now()->month)
                ->whereYear('appointment_starts_at', now()->year)
                ->sum('total_amount'),
            'commissionRulesCount' => CommissionRule::where('is_active', true)->count(),
            'servicesCount' => Service::count(),
            'offersCount' => Offer::count(),
            'pagesCount' => Page::count(),
            'recentVendors' => Expert::with('level')->latest()->limit(6)->get(),
            'recentBookings' => Booking::with('expert', 'service')->latest()->limit(6)->get(),
        ]);
    }
}
