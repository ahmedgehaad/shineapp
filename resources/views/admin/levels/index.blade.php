@extends('layouts.admin')
@section('page_title', 'إدارة المستويات')

@section('content')
<div style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:16px;flex-wrap:wrap">
    <div>
        <h2 style="margin:0 0 6px;font-size:1.4rem">مستويات مقدمي الخدمات</h2>
        <p style="margin:0;color:var(--ink-muted);font-size:.88rem">أضف أو عدل مستويات الخبرة التي تظهر في الموقع، الفلاتر، ملفات مقدمي الخدمات، وقواعد العمولات.</p>
    </div>
    <a href="#" data-admin-modal-target="#levelCreateModal" class="btn btn-primary">إضافة مستوى</a>
</div>

<div class="admin-card">
    <div class="admin-card-head">
        <h3>قائمة المستويات</h3>
        <span style="color:var(--ink-muted);font-size:.82rem">{{ $levels->count() }} مستوى</span>
    </div>
    <div class="admin-card-body" style="padding:0">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>المستوى</th>
                    <th>الكود</th>
                    <th>شروط الترقية</th>
                    <th>مقدمو الخدمات</th>
                    <th>الترتيب</th>
                    <th>الحالة</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($levels as $level)
                    <tr>
                        <td>
                            <x-level-badge :level="$level" />
                            <div style="color:var(--ink-muted);font-size:.78rem;margin-top:6px;max-width:320px">{{ $level->description ?: 'لا يوجد وصف بعد.' }}</div>
                        </td>
                        <td>{{ $level->key }}</td>
                        <td>
                            <strong>{{ $level->min_completed_bookings ?? 0 }}</strong> حجز مكتمل
                            <br>
                            <span style="color:var(--ink-muted)">تقييم {{ number_format((float) ($level->min_rating ?? 0), 2) }}+</span>
                        </td>
                        <td>{{ $level->experts_count }}</td>
                        <td>{{ $level->sort_order }}</td>
                        <td>{{ $level->is_active ? 'مفعل' : 'غير مفعل' }}</td>
                        <td><a href="#" data-admin-modal-target="#levelEditModal{{ $level->id }}" class="btn btn-outline btn-sm">تعديل</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="padding:28px;text-align:center;color:var(--ink-muted)">
                            لا توجد مستويات بعد. ابدأ بإضافة أول مستوى لمقدمي الخدمات.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="admin-card">
    <div class="admin-card-head"><h3>ملاحظة تشغيلية</h3></div>
    <div class="admin-card-body" style="color:var(--ink-muted);font-size:.9rem;line-height:1.8">
        تعديل تعريف المستوى يغير ظهوره في الموقع والفلاتر وقواعد العمولة. أما تغيير مستوى مقدم خدمة محدد فيتم من صفحة
        <a href="{{ route('admin.vendors.index') }}" style="color:var(--rose-deep);font-weight:800">مقدمي الخدمات</a>.
    </div>
</div>

@include('admin.levels.partials.form-modal', ['modalId' => 'levelCreateModal', 'level' => null, 'badgeClasses' => $badgeClasses])

@foreach($levels as $level)
    @include('admin.levels.partials.form-modal', ['modalId' => 'levelEditModal'.$level->id, 'level' => $level, 'badgeClasses' => $badgeClasses])
@endforeach
@endsection
