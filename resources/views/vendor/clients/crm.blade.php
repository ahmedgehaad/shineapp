@extends('layouts.vendor')
@section('title', 'ملف العميلة')

@section('content')
<div class="vd-page-head">
    <div><h1>{{ $client->name }}</h1><p>{{ $client->phone }} · {{ $client->email ?: 'بدون بريد' }}</p></div>
    <a href="{{ route('vendor.clients.index') }}" class="btn btn-outline">العودة للعملاء</a>
</div>

<div class="vd-grid two">
    <div class="vd-card">
        <div class="vd-card-head"><h3>بيانات CRM</h3><button class="btn btn-outline btn-sm" data-modal-target="#crmProfileModal">تعديل</button></div>
        <div class="vd-card-body">
            <div class="vd-list-row"><div><strong>الحساسيات</strong><p>{{ $client->profile?->allergies ?: 'لا توجد بيانات مسجلة' }}</p></div></div>
            <div class="vd-list-row"><div><strong>التفضيلات</strong><p>{{ $client->profile?->preferences ?: 'لا توجد بيانات مسجلة' }}</p></div></div>
            <div class="vd-list-row"><div><strong>ملاحظات البشرة/الشعر</strong><p>{{ $client->profile?->skin_hair_notes ?: 'لا توجد بيانات مسجلة' }}</p></div></div>
            <div class="vd-list-row"><div><strong>مصدر العميلة</strong><p>{{ $client->profile?->source ?: $client->source ?: 'غير محدد' }}</p></div><span>{{ $client->profile?->birthday?->format('Y-m-d') ?: 'بدون تاريخ ميلاد' }}</span></div>
        </div>
    </div>
    <div class="vd-card">
        <div class="vd-card-head"><h3>ملخص العلاقة</h3></div>
        <div class="vd-card-body">
            <div class="vd-kpi-row"><span>الزيارات</span><strong>{{ $client->total_visits }}</strong></div>
            <div class="vd-kpi-row"><span>إجمالي الإنفاق</span><strong>{{ number_format($client->total_spent) }} جنيه</strong></div>
            <div class="vd-kpi-row"><span>آخر زيارة</span><strong>{{ $client->last_visit_at?->format('Y-m-d') ?: '-' }}</strong></div>
            <div class="vd-kpi-row"><span>آخر خدمة</span><strong>{{ $lastAppointment?->service_name ?: '-' }}</strong></div>
            <div class="vd-kpi-row"><span>معدل الحضور</span><strong>{{ $attendanceRate }}%</strong></div>
            <div class="vd-kpi-row"><span>مرات عدم الحضور</span><strong>{{ $noShows->count() }}</strong></div>
        </div>
    </div>
</div>

<div class="vd-grid two">
    <div class="vd-card">
        <div class="vd-card-head"><h3>صور قبل/بعد ومراجع</h3></div>
        <div class="vd-card-body">
            <button class="btn btn-outline btn-sm" data-modal-target="#clientMediaModal" style="margin-bottom:16px">إضافة صورة</button>
            @foreach($client->media as $media)
                <div class="vd-list-row"><div><strong>{{ $media->title ?: $media->type }}</strong><p>{{ $media->notes }}</p></div><a href="{{ $media->image_url }}" target="_blank">عرض</a></div>
            @endforeach
        </div>
    </div>
    <div class="vd-card">
        <div class="vd-card-head"><h3>العضويات والفواتير</h3></div>
        @foreach($client->memberships as $membership)
            <div class="vd-list-row"><div><strong>{{ $membership->package->name }}</strong><p>{{ $membership->sessions_used }}/{{ $membership->sessions_total }} جلسات · ينتهي {{ $membership->expires_on?->format('Y-m-d') ?: '-' }}</p></div><span>{{ $membership->status }}</span></div>
        @endforeach
        @foreach($client->posSales as $sale)
            <div class="vd-list-row"><div><strong>{{ $sale->invoice_number }}</strong><p>{{ $sale->items->pluck('name')->join('، ') }}</p></div><span>{{ number_format($sale->total_amount) }}</span></div>
        @endforeach
    </div>
</div>

<div class="vd-card">
    <div class="vd-card-head"><h3>تاريخ الزيارات والتعاملات</h3></div>
    @forelse($visitTimeline as $visit)
        <div class="vd-list-row">
            <div>
                <strong>{{ $visit['title'] ?: $visit['type'] }}</strong>
                <p>{{ $visit['type'] }} · {{ $visit['date']?->format('Y-m-d H:i') ?: '-' }} · {{ $visit['status'] }}</p>
            </div>
            <span class="vd-chip warning">{{ number_format($visit['amount']) }} جنيه</span>
        </div>
    @empty
        <div class="vd-empty"><i data-lucide="history"></i><h3>لا يوجد تاريخ زيارات</h3><p>سيظهر هنا سجل المواعيد والفواتير المرتبطة بالعميلة.</p></div>
    @endforelse
</div>

<div class="vd-modal-backdrop" id="crmProfileModal">
    <div class="vd-modal">
        <div class="vd-modal-head">
            <h3>تعديل ملف العميلة</h3>
            <button type="button" class="vd-modal-close" data-modal-close><i data-lucide="x"></i></button>
        </div>
        <form method="POST" action="{{ route('vendor.clients.crm.update', $client) }}" class="vd-modal-body">
            @csrf
            @method('PATCH')
            <div class="form-group"><label class="form-label">الحساسيات</label><textarea name="allergies" class="form-input" rows="2">{{ $client->profile?->allergies }}</textarea></div>
            <div class="form-group"><label class="form-label">التفضيلات</label><textarea name="preferences" class="form-input" rows="2">{{ $client->profile?->preferences }}</textarea></div>
            <div class="form-group"><label class="form-label">ملاحظات البشرة/الشعر</label><textarea name="skin_hair_notes" class="form-input" rows="2">{{ $client->profile?->skin_hair_notes }}</textarea></div>
            <div class="form-row">
                <div class="form-group"><label class="form-label">تاريخ الميلاد</label><input type="date" name="birthday" class="form-input" value="{{ $client->profile?->birthday?->format('Y-m-d') }}"></div>
                <div class="form-group"><label class="form-label">مصدر العميلة</label><input name="source" class="form-input" value="{{ $client->profile?->source }}"></div>
            </div>
            <button class="btn btn-primary">حفظ الملف</button>
        </form>
    </div>
</div>

<div class="vd-modal-backdrop" id="clientMediaModal">
    <div class="vd-modal">
        <div class="vd-modal-head">
            <h3>إضافة صورة للملف</h3>
            <button type="button" class="vd-modal-close" data-modal-close><i data-lucide="x"></i></button>
        </div>
        <form method="POST" action="{{ route('vendor.clients.media.store', $client) }}" class="vd-modal-body" enctype="multipart/form-data">
            @csrf
            <div class="form-row">
                <select name="type" class="form-select"><option value="before">قبل</option><option value="after">بعد</option><option value="reference">مرجع</option><option value="formula">تركيبة</option></select>
                <input name="title" class="form-input" placeholder="العنوان">
            </div>
            <div class="form-group">
                <label class="form-label">رفع صورة من الجهاز</label>
                <input type="file" name="image_file" class="form-input" accept="image/*">
            </div>
            <div class="form-group">
                <label class="form-label">أو رابط صورة</label>
                <input name="image_url" class="form-input" placeholder="https://example.com/image.jpg">
            </div>
            <textarea name="notes" class="form-input" rows="2" placeholder="ملاحظات"></textarea>
            <button class="btn btn-primary" style="margin-top:8px">إضافة الصورة</button>
        </form>
    </div>
</div>
@endsection
