@extends('layouts.admin')
@section('page_title', 'مركز التحكم')

@section('content')
<div class="admin-stats">
    <div class="admin-stat"><div class="admin-stat-icon"><i data-lucide="store"></i></div><div class="label">مقدمو الخدمات</div><div class="value">{{ $vendorsCount }}</div></div>
    <div class="admin-stat"><div class="admin-stat-icon"><i data-lucide="activity"></i></div><div class="label">النشطون</div><div class="value">{{ $activeVendorsCount }}</div></div>
    <div class="admin-stat"><div class="admin-stat-icon"><i data-lucide="calendar-check"></i></div><div class="label">الحجوزات</div><div class="value">{{ $bookingsCount }}</div></div>
    <div class="admin-stat"><div class="admin-stat-icon"><i data-lucide="wallet"></i></div><div class="label">دخل الشهر</div><div class="value">{{ number_format($monthRevenue) }}</div></div>
    <div class="admin-stat"><div class="admin-stat-icon"><i data-lucide="users"></i></div><div class="label">المستخدمون</div><div class="value">{{ $customersCount }}</div></div>
    <div class="admin-stat"><div class="admin-stat-icon"><i data-lucide="sparkles"></i></div><div class="label">الخدمات</div><div class="value">{{ $servicesCount }}</div></div>
    <div class="admin-stat"><div class="admin-stat-icon"><i data-lucide="tags"></i></div><div class="label">العروض</div><div class="value">{{ $offersCount }}</div></div>
    <div class="admin-stat"><div class="admin-stat-icon"><i data-lucide="files"></i></div><div class="label">الصفحات</div><div class="value">{{ $pagesCount }}</div></div>
</div>

<div class="admin-shortcuts" style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;margin-bottom:16px">
    <a class="admin-card" href="{{ route('admin.content.index') }}" style="text-decoration:none;color:inherit;margin:0"><div class="admin-card-body"><div class="admin-shortcut-icon"><i data-lucide="file-text"></i></div><div><strong>محتوى الموقع</strong><p style="color:var(--admin-muted);font-size:.82rem;margin-top:6px">العناوين والـ SEO والـ hero.</p></div><i class="admin-shortcut-arrow" data-lucide="chevron-left"></i></div></a>
    <a class="admin-card" href="{{ route('admin.services.index') }}" style="text-decoration:none;color:inherit;margin:0"><div class="admin-card-body"><div class="admin-shortcut-icon"><i data-lucide="sparkles"></i></div><div><strong>الخدمات والأسعار</strong><p style="color:var(--admin-muted);font-size:.82rem;margin-top:6px">إدارة الخدمات والحالة والظهور.</p></div><i class="admin-shortcut-arrow" data-lucide="chevron-left"></i></div></a>
    <a class="admin-card" href="{{ route('admin.vendors.index') }}" style="text-decoration:none;color:inherit;margin:0"><div class="admin-card-body"><div class="admin-shortcut-icon"><i data-lucide="store"></i></div><div><strong>مقدمو الخدمات</strong><p style="color:var(--admin-muted);font-size:.82rem;margin-top:6px">تفعيل، تمييز، وتغيير المستوى.</p></div><i class="admin-shortcut-arrow" data-lucide="chevron-left"></i></div></a>
    <a class="admin-card" href="{{ route('admin.commissions.index') }}" style="text-decoration:none;color:inherit;margin:0"><div class="admin-card-body"><div class="admin-shortcut-icon"><i data-lucide="percent"></i></div><div><strong>العمولات</strong><p style="color:var(--admin-muted);font-size:.82rem;margin-top:6px">نسبة، ثابت، شهري، أو مختلط.</p></div><i class="admin-shortcut-arrow" data-lucide="chevron-left"></i></div></a>
</div>

<div class="admin-dashboard-tables" style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
    <div class="admin-card">
        <div class="admin-card-head"><h3>آخر الحجوزات</h3><a href="{{ route('admin.bookings.index') }}" class="btn btn-outline btn-sm">عرض الكل</a></div>
        <div class="admin-card-body" style="padding:0">
            <table class="admin-table">
                <thead><tr><th>الحجز</th><th>مقدم الخدمة</th><th>المبلغ</th><th>الحالة</th></tr></thead>
                <tbody>
                    @foreach($recentBookings as $booking)
                        @php
                            $bookingStatus = [
                                'pending_confirmation' => ['label' => 'بانتظار التأكيد', 'class' => 'warn'],
                                'confirmed' => ['label' => 'مؤكد', 'class' => 'success'],
                                'completed' => ['label' => 'مكتمل', 'class' => 'success'],
                                'cancelled' => ['label' => 'ملغى', 'class' => 'danger'],
                            ][$booking->status] ?? ['label' => $booking->status, 'class' => 'muted'];
                        @endphp
                        <tr>
                            <td><strong>{{ $booking->booking_reference }}</strong></td>
                            <td>{{ $booking->expert?->name }}</td>
                            <td>{{ number_format($booking->total_amount) }}</td>
                            <td><span class="admin-status {{ $bookingStatus['class'] }}">{{ $bookingStatus['label'] }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="admin-card">
        <div class="admin-card-head"><h3>آخر مقدمي الخدمات</h3><a href="{{ route('admin.vendors.index') }}" class="btn btn-outline btn-sm">إدارة</a></div>
        <div class="admin-card-body" style="padding:0">
            <table class="admin-table">
                <thead><tr><th>مقدم الخدمة</th><th>المستوى</th><th>الحالة</th></tr></thead>
                <tbody>
                    @foreach($recentVendors as $vendor)
                        <tr>
                            <td><strong>{{ $vendor->name }}</strong></td>
                            <td>{{ $vendor->level?->name_ar }}</td>
                            <td><span class="admin-status {{ $vendor->is_active ? 'success' : 'muted' }}">{{ $vendor->is_active ? 'نشط' : 'غير نشط' }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
