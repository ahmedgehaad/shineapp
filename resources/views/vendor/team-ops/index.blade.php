@extends('layouts.vendor')
@section('title', 'تشغيل الفريق')
@section('page_title', 'تشغيل الفريق')

@php
    $statusLabels = ['scheduled' => 'مجدول', 'present' => 'حاضر', 'late' => 'متأخر', 'absent' => 'غائب'];
@endphp

@section('content')
<div class="vd-page-head">
    <div><h1>تشغيل الفريق</h1><p>متابعة حضور الفنيين، الشيفتات، الإجازات، ومكافآت الفريق الداخلية. عمولة Shine لا تُدار من هنا.</p></div>
</div>

<div class="vd-grid two">
    <div class="vd-card">
        <div class="vd-card-head"><h3>تسجيل شيفت أو حضور</h3></div>
        <div class="vd-card-body">
            <form method="POST" action="{{ route('vendor.team-ops.shifts.store') }}">@csrf
                <div class="form-row">
                    <div class="form-group"><label class="form-label">عضو الفريق</label><select name="vendor_staff_id" class="form-select">@foreach($staff as $member)<option value="{{ $member->id }}">{{ $member->name }}</option>@endforeach</select></div>
                    <div class="form-group"><label class="form-label">التاريخ</label><input type="date" name="shift_date" class="form-input" required></div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label class="form-label">من</label><input type="time" name="starts_at" class="form-input"></div>
                    <div class="form-group"><label class="form-label">إلى</label><input type="time" name="ends_at" class="form-input"></div>
                    <div class="form-group"><label class="form-label">الحالة</label><select name="status" class="form-select"><option value="scheduled">مجدول</option><option value="present">حاضر</option><option value="late">متأخر</option><option value="absent">غائب</option></select></div>
                </div>
                <div class="form-group"><label class="form-label">ملاحظات</label><input name="notes" class="form-input" placeholder="اختياري"></div>
                <button class="btn btn-primary btn-sm">تسجيل الشيفت</button>
            </form>
        </div>
    </div>

    <div class="vd-card">
        <div class="vd-card-head"><h3>تسجيل إجازة</h3></div>
        <div class="vd-card-body">
            <form method="POST" action="{{ route('vendor.team-ops.time-off.store') }}">@csrf
                <div class="form-group"><label class="form-label">عضو الفريق</label><select name="vendor_staff_id" class="form-select">@foreach($staff as $member)<option value="{{ $member->id }}">{{ $member->name }}</option>@endforeach</select></div>
                <div class="form-row">
                    <div class="form-group"><label class="form-label">من</label><input type="date" name="starts_on" class="form-input" required></div>
                    <div class="form-group"><label class="form-label">إلى</label><input type="date" name="ends_on" class="form-input" required></div>
                    <div class="form-group"><label class="form-label">الحالة</label><select name="status" class="form-select"><option value="approved">موافق عليها</option><option value="requested">طلب</option><option value="rejected">مرفوضة</option></select></div>
                </div>
                <div class="form-group"><label class="form-label">السبب</label><input name="reason" class="form-input" placeholder="اختياري"></div>
                <button class="btn btn-primary btn-sm">حفظ الإجازة</button>
            </form>
        </div>
    </div>
</div>

<div class="vd-card">
    <div class="vd-card-head"><h3>أداء ومكافآت الفريق</h3><span style="font-size:.78rem;color:var(--ink-muted)">{{ $staff->count() }} عضو</span></div>
    @forelse($staff as $member)
        @php($performance = $staffPerformance->get($member->id, ['completed_count' => 0, 'revenue' => 0, 'no_shows' => 0]))
        <div class="vd-list-row">
            <div>
                <strong>{{ $member->name }}</strong>
                <p>{{ $member->role_title }} · {{ $member->shifts->count() }} شيفت · {{ $member->timeOffs->count() }} إجازة · {{ $performance['completed_count'] }} خدمة مكتملة · {{ $performance['no_shows'] }} no-show</p>
            </div>
            <div style="display:flex;gap:8px;align-items:center">
                <span class="vd-chip {{ $member->is_active ? 'success' : '' }}">{{ $member->is_active ? 'نشط' : 'متوقف' }}</span>
                <strong>{{ number_format($performance['revenue']) }} جنيه</strong>
                <span class="vd-chip warning">{{ number_format($member->commissions->sum('commission_amount')) }} عمولة</span>
            </div>
        </div>
    @empty
        <div class="vd-empty"><i data-lucide="users"></i><h3>لا يوجد فريق بعد</h3><p>أضيفي الفنيين من صفحة الفريق والفنيين أولًا.</p></div>
    @endforelse
</div>
@endsection
