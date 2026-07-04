@extends('layouts.vendor')
@section('page_title', 'الفريق والفنيون')

@php
    $employmentLabels = ['full_time' => 'دوام كامل', 'part_time' => 'دوام جزئي', 'freelance' => 'تعاون حر'];
    $payLabels = ['fixed' => 'راتب ثابت', 'commission' => 'مكافأة فني', 'mixed' => 'راتب + مكافأة فني'];
@endphp

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;gap:12px;flex-wrap:wrap">
    <div>
        <h2 style="font-size:1rem;font-weight:900;margin-bottom:4px">إدارة الفريق داخل الصالون</h2>
        <p style="color:var(--ink-muted);font-size:.84rem">إدارة الفنيين والمساعدين، الرواتب، ومكافآت الفنيين الداخلية. عمولة منصة Shine تُدار من لوحة الأدمن فقط.</p>
    </div>
    <a href="#" data-modal-target="#staffCreateModal" class="btn btn-primary">إضافة عضو فريق</a>
</div>

<div class="vd-card" style="border-color:#ead8bd;background:#fffaf2;margin-bottom:14px">
    <div class="vd-card-body" style="font-size:.86rem;color:var(--ink-muted);line-height:1.7">
        أي نسبة تظهر هنا تخص أجر الفني أو مكافأة عضو الفريق داخل الصالون فقط، ولا تؤثر على عمولة Shine أو مستحقات المنصة.
    </div>
</div>

<div class="vd-card">
    <div class="vd-card-body" style="padding:0">
        @if($staff->isNotEmpty())
            <table class="vd-table">
                <thead><tr><th>الاسم</th><th>الدور</th><th>التخصصات</th><th>التعاقد</th><th>نظام أجر الفريق</th><th>الظهور</th><th></th></tr></thead>
                <tbody>
                    @foreach($staff as $member)
                        <tr>
                            <td><strong>{{ $member->name }}</strong><br><span style="font-size:.75rem;color:var(--ink-muted)">{{ $member->phone }}</span></td>
                            <td>{{ $member->role_title }}</td>
                            <td style="max-width:220px">{{ collect($member->specialties ?? [])->join('، ') ?: '-' }}</td>
                            <td>{{ $employmentLabels[$member->employment_type] ?? $member->employment_type }}</td>
                            <td>{{ $payLabels[$member->pay_type] ?? $member->pay_type }}</td>
                            <td><span class="status-chip {{ $member->show_on_profile ? 'ok' : 'cancelled' }}">{{ $member->show_on_profile ? 'ظاهر' : 'داخلي' }}</span></td>
                            <td style="white-space:nowrap">
                                <a href="#" data-modal-target="#staffEditModal{{ $member->id }}" style="color:var(--rose-deep);font-size:.82rem;text-decoration:none;font-weight:800">تعديل</a>
                                <form method="POST" action="{{ route('vendor.staff.destroy', $member) }}" style="display:inline" onsubmit="return confirm('حذف عضو الفريق؟')">@csrf @method('DELETE')<button style="background:none;border:none;color:var(--ink-muted);font-size:.82rem;cursor:pointer;font-family:inherit">حذف</button></form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div style="padding:16px">{{ $staff->links() }}</div>
        @else
            <div class="vd-empty">
                <i data-lucide="scissors"></i>
                <h3>إضافة فريق الصالون</h3>
                <p>إدارة الفنيين تساعدك في توزيع العمل واحتساب الرواتب ومكافآت الفريق الداخلية وإظهار الفريق للعميلات.</p>
                <a href="#" data-modal-target="#staffCreateModal" class="btn btn-primary btn-sm">إضافة أول عضو</a>
            </div>
        @endif
    </div>
</div>

@include('vendor.staff.partials.form-modal', ['modalId' => 'staffCreateModal', 'member' => null])

@foreach($staff as $member)
    @include('vendor.staff.partials.form-modal', ['modalId' => 'staffEditModal'.$member->id, 'member' => $member])
@endforeach
@endsection
