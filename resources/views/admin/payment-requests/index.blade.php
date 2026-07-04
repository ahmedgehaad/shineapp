@extends('layouts.admin')

@section('page_title', 'طلبات الدفع')

@section('content')
<div class="admin-card admin-page-hero">
    <div class="admin-card-body">
        <div class="admin-eyebrow">مراجعة مقدم الحجز</div>
        <h2 style="margin:0 0 8px;font-size:1.45rem">إيصالات InstaPay بانتظار الموافقة</h2>
        <p style="margin:0">راجعي الإيصال ورقم العملية، ثم أكدي الدفع أو ارفضي الطلب مع سبب واضح.</p>
    </div>
</div>

<div class="admin-card">
    <div class="admin-card-head">
        <h3>طلبات قيد المراجعة</h3>
        <span class="admin-status warn">{{ $requests->total() }} طلب</span>
    </div>
    <div class="admin-card-body" style="padding:0">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>الحجز</th>
                    <th>العميلة</th>
                    <th>الخدمة</th>
                    <th>المقدم</th>
                    <th>الإيصال</th>
                    <th>إجراء</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $booking)
                    <tr>
                        <td>
                            <strong>{{ $booking->booking_reference }}</strong><br>
                            <span style="color:var(--admin-muted);font-size:.78rem">{{ $booking->appointment_starts_at?->translatedFormat('j F Y H:i') }}</span>
                        </td>
                        <td>
                            {{ $booking->customer_name }}<br>
                            <span style="color:var(--admin-muted);font-size:.78rem">{{ $booking->customer_phone }}</span>
                        </td>
                        <td>
                            {{ $booking->service?->name_ar }}<br>
                            <span style="color:var(--admin-muted);font-size:.78rem">{{ $booking->expert?->name }}</span>
                        </td>
                        <td>
                            <strong>{{ number_format($booking->deposit_amount) }} جنيه</strong><br>
                            <span style="color:var(--admin-muted);font-size:.78rem">عملية: {{ $booking->deposit_transfer_reference ?: 'غير مذكور' }}</span>
                        </td>
                        <td>
                            @if($booking->deposit_receipt_path)
                                <a class="btn btn-outline btn-sm" href="{{ Storage::disk('public')->url($booking->deposit_receipt_path) }}" target="_blank">فتح الإيصال</a>
                            @else
                                <span class="admin-status muted">لا يوجد</span>
                            @endif
                        </td>
                        <td>
                            <div style="display:flex;gap:8px;flex-wrap:wrap">
                                <form method="POST" action="{{ route('admin.payment-requests.approve', $booking) }}">
                                    @csrf
                                    <button class="btn btn-primary btn-sm">تأكيد الدفع</button>
                                </form>
                                <button class="btn btn-outline btn-sm" data-admin-modal-target="#rejectPayment{{ $booking->id }}">رفض</button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center;color:var(--admin-muted);padding:28px">لا توجد إيصالات بانتظار المراجعة.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div style="padding:16px">{{ $requests->links() }}</div>
    </div>
</div>

@foreach($requests as $booking)
    <div class="admin-modal-backdrop" id="rejectPayment{{ $booking->id }}">
        <div class="admin-modal">
            <div class="admin-modal-head">
                <h3>رفض إيصال الدفع</h3>
                <button class="admin-close" data-admin-modal-close>×</button>
            </div>
            <div class="admin-modal-body">
                <form method="POST" action="{{ route('admin.payment-requests.reject', $booking) }}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">سبب الرفض</label>
                        <textarea name="payment_rejection_reason" class="form-input" rows="3" placeholder="مثال: المبلغ غير مطابق أو الإيصال غير واضح"></textarea>
                    </div>
                    <button class="btn btn-primary">تأكيد الرفض</button>
                </form>
            </div>
        </div>
    </div>
@endforeach
@endsection
