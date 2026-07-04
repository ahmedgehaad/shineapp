@extends('layouts.admin')
@section('page_title', 'العمولات والتحصيل')

@php
    $typeLabels = [
        'percentage' => 'نسبة من الحجز',
        'fixed_per_booking' => 'مبلغ ثابت لكل حجز',
        'monthly_fixed' => 'اشتراك شهري ثابت',
        'mixed' => 'نسبة + ثابت',
    ];
@endphp

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;gap:12px;flex-wrap:wrap">
    <p style="color:var(--ink-muted);font-size:.86rem;margin:0">يمكن تطبيق العمولة على كل مقدمي الخدمات، أو على مستوى معين، أو على مقدم خدمة محدد.</p>
    <a href="#" data-admin-modal-target="#commissionCreateModal" class="btn btn-primary">إضافة قاعدة عمولة</a>
</div>

<div class="admin-card">
    <div class="admin-card-head"><h3>قواعد العمولات</h3></div>
    <div class="admin-card-body" style="padding:0">
        <table class="admin-table">
            <thead><tr><th>النطاق</th><th>النوع</th><th>النسبة</th><th>ثابت/حجز</th><th>شهري</th><th>الحالة</th><th></th></tr></thead>
            <tbody>
                @foreach($rules as $rule)
                    <tr>
                        <td>{{ $rule->expert?->name ?? $rule->level?->name_ar ?? 'عام' }}</td>
                        <td>{{ $typeLabels[$rule->type] ?? $rule->type }}</td>
                        <td>{{ $rule->percentage_rate ? $rule->percentage_rate.'%' : '-' }}</td>
                        <td>{{ $rule->fixed_amount ? number_format($rule->fixed_amount).' جنيه' : '-' }}</td>
                        <td>{{ $rule->monthly_amount ? number_format($rule->monthly_amount).' جنيه' : '-' }}</td>
                        <td>{{ $rule->is_active ? 'فعالة' : 'متوقفة' }}</td>
                        <td style="white-space:nowrap">
                            <a href="#" data-admin-modal-target="#commissionEditModal{{ $rule->id }}" class="btn btn-outline btn-sm">تعديل</a>
                            <form method="POST" action="{{ route('admin.commissions.destroy', $rule) }}" style="display:inline" onsubmit="return confirm('حذف قاعدة العمولة؟')">@csrf @method('DELETE')<button class="btn btn-outline btn-sm">حذف</button></form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div style="padding:16px">{{ $rules->links() }}</div>
    </div>
</div>

@include('admin.commissions.partials.form-modal', ['modalId' => 'commissionCreateModal', 'rule' => null, 'vendors' => $vendors, 'levels' => $levels])
@foreach($rules as $rule)
    @include('admin.commissions.partials.form-modal', ['modalId' => 'commissionEditModal'.$rule->id, 'rule' => $rule, 'vendors' => $vendors, 'levels' => $levels])
@endforeach
@endsection
