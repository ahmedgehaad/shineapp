@extends('layouts.vendor')
@section('title', 'الرسائل التلقائية')
@section('page_title', 'الرسائل التلقائية')

@php
    $triggerLabels = [
        'booking_confirmation' => 'تأكيد حجز',
        'booking_reminder' => 'تذكير قبل الموعد',
        'after_service' => 'متابعة بعد الخدمة',
        'review_request' => 'طلب تقييم',
        'no_show_recovery' => 'استرجاع No-show',
        'inactive_customer' => 'عميلة لم تزر منذ فترة',
        'birthday' => 'رسالة عيد ميلاد',
    ];
@endphp

@section('content')
<div class="vd-page-head">
    <div><h1>الرسائل التلقائية</h1><p>قوالب واتساب/SMS للتذكير، المتابعة، وطلب التقييم. الإرسال الفعلي يحتاج ربط مزود رسائل.</p></div>
    <button class="btn btn-primary" data-modal-target="#templateModal"><i data-lucide="message-square-plus"></i> قالب جديد</button>
</div>

<div class="vd-grid two">
    <div class="vd-card">
        <div class="vd-card-head"><h3>قوالب جاهزة مقترحة</h3><span style="font-size:.78rem;color:var(--ink-muted)">للاستخدام السريع</span></div>
        @foreach($recommendedTemplates as $template)
            <div class="vd-list-row">
                <div>
                    <strong>{{ $template['title'] }}</strong>
                    <p>{{ $triggerLabels[$template['trigger']] }} · {{ str($template['body'])->limit(75) }}</p>
                </div>
                <button class="btn btn-outline btn-sm" type="button" data-modal-target="#templateModal">إنشاء قالب</button>
            </div>
        @endforeach
    </div>

    <div class="vd-card">
        <div class="vd-card-head"><h3>قوالب الرسائل</h3><span style="font-size:.78rem;color:var(--ink-muted)">{{ $templates->count() }} قالب</span></div>
        @forelse($templates as $template)
            <div class="vd-list-row">
                <div>
                    <strong>{{ $template->title }}</strong>
                    <p>{{ strtoupper($template->channel) }} · {{ $triggerLabels[$template->trigger] ?? $template->trigger }}</p>
                </div>
                <span class="vd-chip {{ $template->is_active ? 'success' : '' }}">{{ $template->is_active ? 'نشط' : 'متوقف' }}</span>
            </div>
        @empty
            <div class="vd-empty"><i data-lucide="message-circle"></i><h3>لا توجد قوالب</h3><p>ابدئي بقالب تذكير قبل الموعد أو متابعة بعد الخدمة.</p></div>
        @endforelse
    </div>

    <div class="vd-card">
        <div class="vd-card-head"><h3>سجل الرسائل</h3><span style="font-size:.78rem;color:var(--ink-muted)">آخر 30 عملية</span></div>
        @forelse($logs as $log)
            <div class="vd-list-row">
                <div><strong>{{ $log->recipient }}</strong><p>{{ $triggerLabels[$log->trigger] ?? $log->trigger }} · {{ str($log->body)->limit(70) }}</p></div>
                <span class="vd-chip {{ $log->status === 'sent' ? 'success' : ($log->status === 'failed' ? '' : 'warning') }}">{{ ['sent' => 'مرسلة', 'queued' => 'مجدولة', 'failed' => 'فشلت'][$log->status] ?? $log->status }}</span>
            </div>
        @empty
            <div class="vd-empty"><i data-lucide="history"></i><h3>لا يوجد سجل إرسال</h3><p>سيظهر هنا سجل الرسائل بعد تفعيل الربط.</p></div>
        @endforelse
    </div>
</div>

<div class="vd-modal-backdrop" id="templateModal">
    <div class="vd-modal">
        <div class="vd-modal-head"><h3>قالب رسالة</h3><button type="button" class="vd-modal-close" data-modal-close><i data-lucide="x"></i></button></div>
        <form method="POST" action="{{ route('vendor.automations.templates.store') }}" class="vd-modal-body">@csrf
            <div class="form-row">
                <div class="form-group"><label class="form-label">الكود الداخلي</label><input name="key" class="form-input" placeholder="reminder_24h" required></div>
                <div class="form-group"><label class="form-label">القناة</label><select name="channel" class="form-select"><option value="whatsapp">WhatsApp</option><option value="sms">SMS</option><option value="email">Email</option></select></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label class="form-label">المحفز</label><select name="trigger" class="form-select"><option value="booking_confirmation">تأكيد حجز</option><option value="booking_reminder">تذكير قبل الموعد</option><option value="after_service">متابعة بعد الخدمة</option><option value="review_request">طلب تقييم</option><option value="no_show_recovery">استرجاع no-show</option><option value="inactive_customer">عميلة لم تزر منذ فترة</option><option value="birthday">رسالة عيد ميلاد</option></select></div>
                <div class="form-group"><label class="form-label">عنوان القالب</label><input name="title" class="form-input" placeholder="تذكير قبل الموعد" required></div>
            </div>
            <div class="form-group"><label class="form-label">نص الرسالة</label><textarea name="body" class="form-input" rows="5" placeholder="مرحبًا {client_name}، نذكرك بموعدك يوم {date}..." required></textarea></div>
            <label style="display:flex;gap:8px;margin:12px 0"><input type="checkbox" name="is_active" value="1" checked> نشط</label>
            <button class="btn btn-primary">حفظ القالب</button>
        </form>
    </div>
</div>
@endsection
