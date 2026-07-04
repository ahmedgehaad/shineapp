<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\VendorAppointment;
use App\Models\VendorMessageLog;
use App\Models\VendorPayout;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $expert = auth()->user()->expert;

        $todayBookings = Booking::where('expert_id', $expert->id)
            ->whereDate('appointment_starts_at', today())
            ->whereIn('status', ['pending_confirmation', 'confirmed'])
            ->with('service')->orderBy('appointment_starts_at')->get();

        $todayWalkins = VendorAppointment::where('expert_id', $expert->id)
            ->today()->where('status', 'scheduled')
            ->orderBy('starts_at')->get();

        $pendingBookings = Booking::where('expert_id', $expert->id)
            ->where('status', 'pending_confirmation')
            ->with('service')->count();

        $shineMonthEarnings = Booking::where('expert_id', $expert->id)
            ->where('status', 'completed')
            ->whereMonth('appointment_starts_at', now()->month)
            ->whereYear('appointment_starts_at', now()->year)
            ->sum('total_amount');

        $walkinMonthEarnings = VendorAppointment::where('expert_id', $expert->id)
            ->where('status', 'completed')
            ->whereMonth('starts_at', now()->month)
            ->whereYear('starts_at', now()->year)
            ->sum('price');

        $totalMonthEarnings = $shineMonthEarnings + $walkinMonthEarnings;

        $monthExpenses = $expert->vendorExpenses()
            ->whereMonth('expense_date', now()->month)
            ->whereYear('expense_date', now()->year)
            ->sum('amount');

        $netProfit = $totalMonthEarnings - $monthExpenses;

        $lowStockCount = $expert->vendorInventory()->lowStock()->count();
        $lowStockItems = $expert->vendorInventory()->lowStock()->orderBy('quantity')->limit(3)->get();

        $upcomingBookings = Booking::where('expert_id', $expert->id)
            ->whereIn('status', ['pending_confirmation', 'confirmed'])
            ->where('appointment_starts_at', '>', now())
            ->with('service')->orderBy('appointment_starts_at')
            ->limit(5)->get();

        $recentReviews = $expert->reviews()->active()
            ->latest('reviewed_at')->limit(3)->get();

        $soonBookings = Booking::where('expert_id', $expert->id)
            ->where('status', 'confirmed')
            ->whereBetween('appointment_starts_at', [now(), now()->addHours(2)])
            ->with('service')
            ->orderBy('appointment_starts_at')
            ->limit(3)
            ->get();

        $soonWalkins = VendorAppointment::where('expert_id', $expert->id)
            ->where('status', 'scheduled')
            ->whereBetween('starts_at', [now(), now()->addHours(2)])
            ->orderBy('starts_at')
            ->limit(3)
            ->get();

        $noShowCount = VendorAppointment::where('expert_id', $expert->id)
            ->where('status', 'no_show')
            ->where('updated_at', '>=', now()->subDays(7))
            ->count();

        $failedMessages = VendorMessageLog::where('expert_id', $expert->id)
            ->where('status', 'failed')
            ->latest()
            ->limit(3)
            ->get();

        $pendingPayouts = VendorPayout::where('expert_id', $expert->id)
            ->whereIn('status', ['pending', 'approved', 'processing'])
            ->orderBy('period_to')
            ->get();

        $incompleteServices = $expert->services()
            ->wherePivot('is_active', true)
            ->where(function ($query) {
                $query->whereNull('expert_service.image_path')
                    ->orWhere('expert_service.price', '<=', 0);
            })
            ->limit(3)
            ->get();

        $bookingStatusCounts = Booking::where('expert_id', $expert->id)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalBookings = max(1, $bookingStatusCounts->sum());

        $bookingFunnel = collect([
            ['label' => 'جديدة', 'status' => 'pending_confirmation', 'count' => (int) $bookingStatusCounts->get('pending_confirmation', 0), 'color' => '#C77B7B'],
            ['label' => 'مؤكدة', 'status' => 'confirmed', 'count' => (int) $bookingStatusCounts->get('confirmed', 0), 'color' => '#B8915A'],
            ['label' => 'مكتملة', 'status' => 'completed', 'count' => (int) $bookingStatusCounts->get('completed', 0), 'color' => '#2A7B2E'],
            ['label' => 'ملغاة', 'status' => 'cancelled', 'count' => (int) $bookingStatusCounts->get('cancelled', 0), 'color' => '#8D817A'],
        ])->map(fn ($item) => $item + ['percent' => round(($item['count'] / $totalBookings) * 100)]);

        $profileChecks = collect([
            ['label' => 'الصورة الشخصية', 'done' => filled($expert->profile_image_url), 'url' => route('vendor.profile.edit')],
            ['label' => 'نبذة واضحة', 'done' => filled($expert->bio), 'url' => route('vendor.profile.edit')],
            ['label' => 'الخدمات والأسعار', 'done' => $expert->services()->count() > 0, 'url' => route('vendor.profile.edit')],
            ['label' => 'المواعيد المتاحة', 'done' => $expert->availabilitySlots()->where('starts_at', '>', now())->count() > 0, 'url' => route('vendor.availability')],
            ['label' => 'صور البورتفوليو', 'done' => $expert->portfolioItems()->count() >= 3, 'url' => route('vendor.portfolio')],
        ]);

        $profileHealth = (int) round(($profileChecks->where('done', true)->count() / max(1, $profileChecks->count())) * 100);
        $nextProfileStep = $profileChecks->firstWhere('done', false);

        $onboardingItems = collect([
            ['label' => 'مراجعة بيانات الملف العام', 'done' => filled($expert->bio), 'url' => route('vendor.profile.edit')],
            ['label' => 'إضافة 3 صور أعمال على الأقل', 'done' => $expert->portfolioItems()->count() >= 3, 'url' => route('vendor.portfolio')],
            ['label' => 'إتاحة مواعيد الأسبوع القادم', 'done' => $expert->availabilitySlots()->where('starts_at', '>', now())->count() >= 5, 'url' => route('vendor.availability')],
            ['label' => 'إضافة أول عميلة خاصة', 'done' => $expert->vendorClients()->exists(), 'url' => route('vendor.clients.create')],
            ['label' => 'سجلي المخزون الأساسي', 'done' => $expert->vendorInventory()->exists(), 'url' => route('vendor.inventory.index')],
        ]);

        $actionQueue = collect();

        if ($pendingBookings > 0) {
            $actionQueue->push([
                'type' => 'danger',
                'icon' => 'calendar-check',
                'title' => "{$pendingBookings} حجز بانتظار التأكيد",
                'body' => 'يرجى تأكيد الحجوزات الجديدة أو رفضها لإبلاغ العميلة بحالة الطلب.',
                'url' => route('vendor.bookings.index', ['status' => 'pending_confirmation']),
                'cta' => 'مراجعة الحجوزات',
            ]);
        }

        if ($soonBookings->isNotEmpty()) {
            $next = $soonBookings->first();
            $actionQueue->push([
                'type' => 'warning',
                'icon' => 'clock',
                'title' => 'موعد Shine قريب خلال ساعتين',
                'body' => "{$next->customer_name} - {$next->appointment_starts_at->translatedFormat('اليوم H:i')}",
                'url' => route('vendor.bookings.index', ['status' => 'confirmed']),
                'cta' => 'عرض الجدول',
            ]);
        }

        if ($soonWalkins->isNotEmpty()) {
            $next = $soonWalkins->first();
            $actionQueue->push([
                'type' => 'warning',
                'icon' => 'timer',
                'title' => 'موعد خاص قريب خلال ساعتين',
                'body' => "{$next->client_name} - {$next->starts_at->translatedFormat('اليوم H:i')}",
                'url' => route('vendor.appointments.index'),
                'cta' => 'فتح التقويم',
            ]);
        }

        if ($noShowCount > 0) {
            $actionQueue->push([
                'type' => 'danger',
                'icon' => 'phone-call',
                'title' => "{$noShowCount} عميلة لم تحضر تحتاج متابعة",
                'body' => 'راجعي المواعيد الفائتة وأضيفي ملاحظة أو رسالة متابعة.',
                'url' => route('vendor.appointments.index', ['status' => 'no_show']),
                'cta' => 'متابعة العميلات',
            ]);
        }

        if ($lowStockCount > 0) {
            $actionQueue->push([
                'type' => 'warning',
                'icon' => 'package',
                'title' => "{$lowStockCount} منتج منخفض الكمية",
                'body' => $lowStockItems->pluck('name')->join('، ') ?: 'يرجى مراجعة المنتجات منخفضة الكمية.',
                'url' => route('vendor.inventory.index'),
                'cta' => 'مراجعة المخزون',
            ]);
        }

        if ($profileHealth < 100 && $nextProfileStep) {
            $actionQueue->push([
                'type' => 'info',
                'icon' => 'user-check',
                'title' => "قوة الملف {$profileHealth}%",
                'body' => 'الخطوة التالية: '.$nextProfileStep['label'],
                'url' => $nextProfileStep['url'],
                'cta' => 'استكمال الملف',
            ]);
        }

        if ($incompleteServices->isNotEmpty()) {
            $actionQueue->push([
                'type' => 'info',
                'icon' => 'image-plus',
                'title' => $incompleteServices->count().' خدمة تحتاج صورة أو سعر',
                'body' => $incompleteServices->map(fn ($service) => $service->pivot->custom_name ?: $service->name_ar)->join('، '),
                'url' => route('vendor.services.index'),
                'cta' => 'تحديث الخدمات',
            ]);
        }

        if ($failedMessages->isNotEmpty()) {
            $actionQueue->push([
                'type' => 'danger',
                'icon' => 'message-circle-warning',
                'title' => $failedMessages->count().' رسائل لم ترسل',
                'body' => $failedMessages->pluck('recipient')->filter()->join('، ') ?: 'راجعي سجل الرسائل والأتمتة.',
                'url' => route('vendor.automations.index'),
                'cta' => 'مراجعة الرسائل',
            ]);
        }

        if ($pendingPayouts->isNotEmpty()) {
            $actionQueue->push([
                'type' => 'warning',
                'icon' => 'wallet-cards',
                'title' => 'تسوية مالية مستحقة',
                'body' => 'إجمالي مستحق: '.number_format($pendingPayouts->sum('net_amount')).' جنيه',
                'url' => route('vendor.reports.index'),
                'cta' => 'مراجعة المالية',
            ]);
        }

        if ($actionQueue->isEmpty()) {
            $actionQueue->push([
                'type' => 'success',
                'icon' => 'sparkles',
                'title' => 'كل شيء تحت السيطرة',
                'body' => 'لا توجد إجراءات عاجلة الآن. يمكنك إضافة مواعيد جديدة أو تسجيل عميلة خاصة.',
                'url' => route('vendor.appointments.create'),
                'cta' => 'إضافة موعد',
            ]);
        }

        $primaryAction = $actionQueue->first();
        $smartAlerts = $actionQueue->take(3);

        return view('vendor.dashboard', compact(
            'expert', 'todayBookings', 'todayWalkins', 'pendingBookings',
            'shineMonthEarnings', 'walkinMonthEarnings', 'totalMonthEarnings',
            'monthExpenses', 'netProfit', 'lowStockCount', 'lowStockItems',
            'upcomingBookings', 'recentReviews', 'bookingFunnel', 'actionQueue',
            'primaryAction', 'smartAlerts', 'profileChecks', 'profileHealth',
            'onboardingItems', 'soonBookings'
        ));
    }
}
