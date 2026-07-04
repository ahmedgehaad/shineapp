@extends('layouts.admin')
@section('page_title', 'إدارة الحجوزات')
@php($labels=['pending_confirmation'=>'بانتظار التأكيد','confirmed'=>'مؤكد','completed'=>'مكتمل','cancelled'=>'ملغى'])
@section('content')
<div style="display:flex;gap:8px;margin-bottom:14px;flex-wrap:wrap">
@foreach([''=>'الكل','pending_confirmation'=>'بانتظار التأكيد','confirmed'=>'مؤكد','completed'=>'مكتمل','cancelled'=>'ملغى'] as $status=>$label)
<a class="btn btn-sm {{ request('status','')===$status?'btn-primary':'btn-outline' }}" href="{{ route('admin.bookings.index',['status'=>$status]) }}">{{ $label }} {{ $status!=='' ? '('.($statusCounts[$status] ?? 0).')' : '' }}</a>
@endforeach
</div>
<div class="admin-card"><div class="admin-card-head"><h3>الحجوزات</h3></div><div class="admin-card-body" style="padding:0">
<table class="admin-table"><thead><tr><th>الرقم</th><th>العميلة</th><th>مقدم الخدمة</th><th>الخدمة</th><th>الموعد</th><th>المبلغ</th><th>الحالة</th><th></th></tr></thead><tbody>
@foreach($bookings as $booking)
<tr><td>{{ $booking->booking_reference }}</td><td>{{ $booking->customer_name }}<br><span style="color:var(--ink-muted);font-size:.78rem">{{ $booking->customer_phone }}</span></td><td>{{ $booking->expert?->name }}</td><td>{{ $booking->service?->name_ar }}</td><td>{{ $booking->appointment_starts_at?->translatedFormat('j F H:i') }}</td><td>{{ number_format($booking->total_amount) }}</td><td>{{ $labels[$booking->status] ?? $booking->status }}</td><td><a href="#" data-admin-modal-target="#bookingModal{{ $booking->id }}" class="btn btn-outline btn-sm">تعديل</a></td></tr>
@endforeach
</tbody></table><div style="padding:16px">{{ $bookings->links() }}</div></div></div>
@foreach($bookings as $booking)
<div class="admin-modal-backdrop" id="bookingModal{{ $booking->id }}"><div class="admin-modal"><div class="admin-modal-head"><h3>تعديل الحجز</h3><button class="admin-close" data-admin-modal-close>×</button></div><div class="admin-modal-body">
<form method="POST" action="{{ route('admin.bookings.update',$booking) }}">@csrf @method('PATCH')
<div class="form-row"><div class="form-group"><label class="form-label">حالة الحجز</label><select name="status" class="form-select">@foreach($labels as $key=>$label)<option value="{{ $key }}" @selected($booking->status===$key)>{{ $label }}</option>@endforeach</select></div><div class="form-group"><label class="form-label">حالة الدفع</label><select name="payment_status" class="form-select">@foreach(['unpaid'=>'غير مدفوع','pending'=>'قيد المعالجة','paid'=>'مدفوع'] as $key=>$label)<option value="{{ $key }}" @selected($booking->payment_status===$key)>{{ $label }}</option>@endforeach</select></div></div>
<button class="btn btn-primary">حفظ</button></form></div></div></div>
@endforeach
@endsection
