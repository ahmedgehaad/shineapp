<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\VendorAppointment;
use App\Models\VendorInventoryMovement;
use App\Models\VendorPosSale;
use App\Models\VendorPosSaleItem;
use App\Models\VendorPayout;
use App\Models\VendorStaffCommission;
use Illuminate\Http\Request;

class ReportsController extends Controller
{
    public function index(Request $request)
    {
        $expert = auth()->user()->expert;
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);

        $shineEarnings = Booking::where('expert_id', $expert->id)
            ->where('status', 'completed')
            ->whereMonth('appointment_starts_at', $month)
            ->whereYear('appointment_starts_at', $year)
            ->sum('total_amount');

        $walkinEarnings = VendorAppointment::where('expert_id', $expert->id)
            ->where('status', 'completed')
            ->whereMonth('starts_at', $month)
            ->whereYear('starts_at', $year)
            ->sum('price');

        $posEarnings = VendorPosSale::where('expert_id', $expert->id)
            ->where('status', 'completed')
            ->whereMonth('sold_at', $month)
            ->whereYear('sold_at', $year)
            ->sum('total_amount');

        $expenses = $expert->vendorExpenses()
            ->whereMonth('expense_date', $month)
            ->whereYear('expense_date', $year)
            ->sum('amount');

        $shineBookingsCount = Booking::where('expert_id', $expert->id)
            ->where('status', 'completed')
            ->whereMonth('appointment_starts_at', $month)
            ->whereYear('appointment_starts_at', $year)
            ->count();

        $walkinCount = VendorAppointment::where('expert_id', $expert->id)
            ->where('status', 'completed')
            ->whereMonth('starts_at', $month)
            ->whereYear('starts_at', $year)
            ->count();

        $productCost = VendorInventoryMovement::whereHas('inventory', fn ($query) => $query->where('expert_id', $expert->id))
            ->where('quantity', '<', 0)
            ->whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->get()
            ->sum(fn ($movement) => abs((float) $movement->quantity) * (float) $movement->unit_cost);

        $staffCommissions = VendorStaffCommission::whereHas('staff', fn ($query) => $query->where('expert_id', $expert->id))
            ->whereMonth('earned_on', $month)
            ->whereYear('earned_on', $year)
            ->sum('commission_amount');
        $platformDues = VendorPayout::where('expert_id', $expert->id)
            ->whereMonth('period_to', $month)
            ->whereYear('period_to', $year)
            ->sum('commission_amount');

        $totalEarnings = $shineEarnings + $walkinEarnings + $posEarnings;
        $netProfit = $totalEarnings - $expenses - $productCost - $staffCommissions - $platformDues;

        $expensesByCategory = $expert->vendorExpenses()
            ->whereMonth('expense_date', $month)
            ->whereYear('expense_date', $year)
            ->selectRaw('category, SUM(amount) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $bestService = Booking::where('expert_id', $expert->id)
            ->whereMonth('appointment_starts_at', $month)
            ->whereYear('appointment_starts_at', $year)
            ->where('status', 'completed')
            ->with('service')
            ->get()
            ->groupBy('service_id')
            ->map(fn ($rows) => ['name' => $rows->first()->service?->name_ar ?? 'خدمة', 'total' => $rows->sum('total_amount'), 'count' => $rows->count()])
            ->sortByDesc('total')
            ->first();

        $bestStaff = VendorStaffCommission::whereHas('staff', fn ($query) => $query->where('expert_id', $expert->id))
            ->whereMonth('earned_on', $month)
            ->whereYear('earned_on', $year)
            ->with('staff')
            ->get()
            ->groupBy('vendor_staff_id')
            ->map(fn ($rows) => ['name' => $rows->first()->staff?->name ?? 'فني', 'total' => $rows->sum('base_amount'), 'commission' => $rows->sum('commission_amount')])
            ->sortByDesc('total')
            ->first();

        $cancelledCount = Booking::where('expert_id', $expert->id)
            ->whereMonth('appointment_starts_at', $month)
            ->whereYear('appointment_starts_at', $year)
            ->where('status', 'cancelled')
            ->count();
        $allBookingsCount = Booking::where('expert_id', $expert->id)
            ->whereMonth('appointment_starts_at', $month)
            ->whereYear('appointment_starts_at', $year)
            ->count();
        $cancellationRate = $allBookingsCount > 0 ? round(($cancelledCount / $allBookingsCount) * 100) : 0;
        $returningCustomers = $expert->vendorClients()->where('total_visits', '>', 1)->count();
        $averageBookingValue = ($shineBookingsCount + $walkinCount) > 0 ? round(($shineEarnings + $walkinEarnings) / ($shineBookingsCount + $walkinCount)) : 0;

        $maxBreakdownValue = max(1, $shineEarnings, $walkinEarnings, $posEarnings, $expenses, $productCost, $staffCommissions, $platformDues, abs($netProfit));

        $breakdownChart = collect([
            ['label' => 'حجوزات Shine', 'value' => $shineEarnings, 'color' => '#B8915A'],
            ['label' => 'مواعيد خاصة', 'value' => $walkinEarnings, 'color' => '#48677E'],
            ['label' => 'نقطة البيع', 'value' => $posEarnings, 'color' => '#6E8B6A'],
            ['label' => 'مصروفات', 'value' => $expenses, 'color' => '#C77B7B'],
            ['label' => 'تكلفة منتجات', 'value' => $productCost, 'color' => '#8D817A'],
            ['label' => 'عمولات فنيين', 'value' => $staffCommissions, 'color' => '#A56B4E'],
            ['label' => 'مستحقات المنصة', 'value' => $platformDues, 'color' => '#7F6A93'],
            ['label' => 'صافي الربح', 'value' => $netProfit, 'color' => $netProfit >= 0 ? '#2A7B2E' : '#C77B7B'],
        ])->map(fn ($item) => $item + ['percent' => round((abs((float) $item['value']) / $maxBreakdownValue) * 100)]);

        return view('vendor.reports.index', compact(
            'month', 'year', 'shineEarnings', 'walkinEarnings',
            'posEarnings', 'totalEarnings', 'expenses', 'productCost', 'platformDues',
            'staffCommissions', 'netProfit',
            'shineBookingsCount', 'walkinCount', 'expensesByCategory',
            'breakdownChart', 'bestService', 'bestStaff', 'cancellationRate',
            'returningCustomers', 'averageBookingValue'
        ));
    }
}
