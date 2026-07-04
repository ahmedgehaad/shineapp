@extends('layouts.vendor')
@section('page_title', 'حجوزات Shine Shop')

@php
    $filters = [
        '' => ['label' => 'المطلوب الآن', 'hint' => 'الجديدة والمؤكدة'],
        'pending_confirmation' => ['label' => 'جديدة', 'hint' => 'تنتظر ردك'],
        'confirmed' => ['label' => 'مؤكدة', 'hint' => 'جاهزة للتنفيذ'],
        'completed' => ['label' => 'مكتملة', 'hint' => 'تم تنفيذها'],
        'cancelled' => ['label' => 'ملغاة', 'hint' => 'غير نشطة'],
    ];
    $statusClass = [
        'pending_confirmation' => 'pending',
        'confirmed' => 'confirmed',
        'completed' => 'completed',
        'cancelled' => 'cancelled',
    ];
    $statusText = [
        'pending_confirmation' => 'جديدة',
        'confirmed' => 'مؤكدة',
        'completed' => 'مكتملة',
        'cancelled' => 'ملغاة',
    ];
@endphp

@push('styles')
<style>
    .booking-filters{display:grid;grid-template-columns:repeat(5,1fr);gap:10px;margin-bottom:18px}
    .booking-filter{background:#fff;border:1px solid var(--cream-deep);border-radius:8px;padding:12px;text-decoration:none;color:inherit}
    .booking-filter.active{border-color:var(--gold);box-shadow:inset 0 -3px 0 var(--gold)}
    .booking-filter strong{display:flex;justify-content:space-between;align-items:center;font-size:.9rem;margin-bottom:4px}
    .booking-filter span{font-size:.73rem;color:var(--ink-muted)}
    .booking-filter .count{font-size:.78rem;color:var(--rose-deep);font-weight:900}
    .booking-actions{display:flex;gap:6px;flex-wrap:wrap}
    @media(max-width:980px){.booking-filters{grid-template-columns:1fr 1fr}}
    @media(max-width:520px){.booking-filters{grid-template-columns:1fr}.vd-table{min-width:760px}.vd-card-body{overflow-x:auto}}
</style>
@endpush

@section('content')
<div class="booking-filters">
    @foreach($filters as $value => $meta)
        @php
            $count = $value === ''
                ? (int) $statusCounts->get('pending_confirmation', 0) + (int) $statusCounts->get('confirmed', 0)
                : (int) $statusCounts->get($value, 0);
        @endphp
        <a href="{{ route('vendor.bookings.index', ['status' => $value]) }}" class="booking-filter {{ request('status', '') === $value ? 'active' : '' }}">
            <strong>{{ $meta['label'] }} <span class="count">{{ $count }}</span></strong>
            <span>{{ $meta['hint'] }}</span>
        </a>
    @endforeach
</div>

<div class="vd-card">
    <div class="vd-card-head">
        <h3>قائمة الحجوزات</h3>
        <a href="{{ route('vendor.availability') }}" class="btn btn-outline btn-sm">تحديث المواعيد المتاحة</a>
    </div>
    <div class="vd-card-body" style="padding:0">
        @if($bookings->isNotEmpty())
            <table class="vd-table">
                <thead>
                    <tr>
                        <th>الرقم</th>
                        <th>التاريخ</th>
                        <th>العميلة</th>
                        <th>الخدمة</th>
                        <th>التشغيل</th>
                        <th>المكان</th>
                        <th>المبلغ</th>
                        <th>الحالة</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $b)
                        <tr>
                            <td style="font-size:.78rem;color:var(--ink-muted)">{{ $b->booking_reference }}</td>
                            <td>
                                {{ $b->appointment_starts_at->translatedFormat('j F') }}
                                <br><span style="font-size:.78rem;color:var(--ink-muted)">{{ $b->appointment_starts_at->format('H:i') }}</span>
                            </td>
                            <td>
                                <div style="font-weight:800">{{ $b->customer_name }}</div>
                                <div style="font-size:.75rem;color:var(--ink-muted)">{{ $b->customer_phone }}</div>
                                @if($b->notes)
                                    <div style="font-size:.72rem;color:var(--gold);margin-top:3px">لديها ملاحظة</div>
                                @endif
                            </td>
                            <td>{{ $b->service->name_ar }}</td>
                            <td style="min-width:210px">
                                <form method="POST" action="{{ route('vendor.bookings.operations', $b) }}" style="display:grid;gap:6px">
                                    @csrf
                                    @method('PATCH')
                                    <select name="vendor_staff_id" class="form-select" style="height:34px;font-size:.78rem">
                                        <option value="">بدون فني محدد</option>
                                        @foreach($staff as $member)
                                            <option value="{{ $member->id }}" @selected($b->vendor_staff_id === $member->id)>{{ $member->name }}</option>
                                        @endforeach
                                    </select>
                                    <select name="vendor_client_membership_id" class="form-select" style="height:34px;font-size:.78rem">
                                        <option value="">بدون عضوية</option>
                                        @foreach($memberships as $membership)
                                            <option value="{{ $membership->id }}" @selected($b->vendor_client_membership_id === $membership->id)>
                                                {{ $membership->client?->name }} - {{ $membership->package?->name }} ({{ $membership->remaining_sessions }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <button class="btn btn-outline btn-sm" style="justify-self:start">حفظ التشغيل</button>
                                </form>
                            </td>
                            <td>{{ $b->delivery_method === 'home' ? 'منزلية' : 'صالون' }}</td>
                            <td style="font-weight:800">{{ number_format($b->total_amount) }} جنيه</td>
                            <td><span class="status-chip {{ $statusClass[$b->status] ?? 'confirmed' }}">{{ $statusText[$b->status] ?? $b->status }}</span></td>
                            <td>
                                <div class="booking-actions">
                                    @if($b->status === 'pending_confirmation')
                                        <form method="POST" action="{{ route('vendor.bookings.accept', $b) }}">@csrf<button class="btn btn-sm" style="background:var(--success);color:#fff">تأكيد</button></form>
                                        <form method="POST" action="{{ route('vendor.bookings.reject', $b) }}">@csrf<button class="btn btn-sm" style="color:var(--rose-deep);background:none;border:1px solid var(--rose)">رفض</button></form>
                                    @elseif($b->status === 'confirmed')
                                        <form method="POST" action="{{ route('vendor.bookings.complete', $b) }}">@csrf<button class="btn btn-sm" style="background:var(--success);color:#fff">تم التنفيذ</button></form>
                                    @endif
                                    <a href="{{ route('vendor.notes.index') }}" class="btn btn-outline btn-sm">ملاحظة</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div style="padding:16px">{{ $bookings->links() }}</div>
        @else
            <div class="vd-empty">
                <i data-lucide="calendar-search"></i>
                <h3>لا توجد حجوزات في هذا الفلتر</h3>
                <p>لا توجد حجوزات ضمن هذا الفلتر. يمكن تحديث المواعيد المتاحة أو مراجعة الحجوزات المؤكدة القادمة.</p>
                <a href="{{ route('vendor.availability') }}" class="btn btn-primary btn-sm">فتح مواعيد جديدة</a>
            </div>
        @endif
    </div>
</div>
@endsection
