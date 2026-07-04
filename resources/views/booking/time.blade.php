@extends('layouts.app')
@section('title', 'اختاري الموعد | Shine Shop')
@section('no_footer', true)

@push('styles')
<style>
    .booking-time-page .booking-progress-shell{padding:14px 0;margin-bottom:36px}
    .booking-time-layout{display:grid;grid-template-columns:minmax(0,1fr) 360px;gap:34px;align-items:start;padding-bottom:64px}
    .time-page-head{margin-bottom:22px}
    .time-page-kicker{display:inline-flex;align-items:center;gap:8px;color:var(--rose-deep);font-size:.82rem;font-weight:900;margin-bottom:8px}
    .time-page-kicker::before{content:'';width:9px;height:9px;border-radius:50%;background:var(--gold)}
    .time-page-title{font-size:clamp(1.55rem,3vw,2.2rem);font-weight:950;line-height:1.25;margin:0 0 8px;color:var(--ink)}
    .time-page-copy{color:var(--ink-soft);font-size:.95rem;line-height:1.8;max-width:680px;margin:0}
    .day-section{border:1px solid rgba(184,145,90,.24);border-radius:18px;background:rgba(255,253,251,.92);margin-bottom:16px;overflow:hidden;box-shadow:0 18px 46px -34px rgba(63,40,35,.45)}
    .day-head{display:flex;align-items:center;justify-content:space-between;gap:14px;padding:17px 20px;border-bottom:1px solid rgba(184,145,90,.16);background:linear-gradient(90deg,rgba(247,241,234,.86),rgba(255,253,251,.95))}
    .day-head strong{font-size:1rem;font-weight:950;color:var(--ink)}
    .day-head span{font-size:.8rem;color:var(--rose-deep);font-weight:900;background:rgba(168,92,92,.08);border:1px solid rgba(168,92,92,.12);padding:6px 10px;border-radius:999px;white-space:nowrap}
    .slot-options{display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:12px;padding:16px}
    .time-slot{position:relative;border:1.5px solid rgba(184,145,90,.26);border-radius:16px;padding:16px 16px 15px;cursor:pointer;background:#fff;display:block;min-height:104px;transition:border-color .18s, background .18s, color .18s, box-shadow .18s, transform .18s}
    .time-slot:hover{border-color:var(--gold);box-shadow:0 16px 34px -26px rgba(63,40,35,.5);transform:translateY(-1px)}
    .time-slot input{position:absolute;opacity:0;pointer-events:none}
    .time-slot::after{content:'';position:absolute;top:16px;left:16px;width:18px;height:18px;border-radius:50%;border:2px solid rgba(31,26,24,.18);box-shadow:inset 0 0 0 4px #fff;background:#fff}
    .time-slot:has(input:checked){border-color:var(--ink);background:linear-gradient(135deg,var(--ink),#352a25);color:#fff;box-shadow:0 20px 42px -28px rgba(31,26,24,.8)}
    .time-slot:has(input:checked)::after{border-color:var(--gold);background:var(--gold)}
    .time-slot:has(input:checked) .slot-sub,.time-slot:has(input:checked) .slot-method{color:rgba(255,255,255,.78)}
    .slot-main{display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding-left:32px;font-weight:950;font-size:1.08rem;line-height:1.35}
    .slot-main svg{width:18px;height:18px;flex:none;margin-top:2px;color:currentColor}
    .slot-sub{display:block;margin-top:12px;font-size:.78rem;color:var(--ink-muted);font-weight:800;line-height:1.55}
    .slot-method{display:inline-flex;margin-top:8px;color:var(--rose-deep);font-size:.78rem;font-weight:900}
    .booking-summary-card{background:rgba(255,253,251,.96);border:1px solid rgba(184,145,90,.26);border-radius:20px;box-shadow:0 22px 60px -38px rgba(63,40,35,.7);padding:22px;position:sticky;top:96px}
    .time-summary-title{font-size:1.08rem;font-weight:950;margin-bottom:16px;padding-bottom:14px;border-bottom:1px solid rgba(184,145,90,.18)}
    .summary-row{display:flex;align-items:flex-start;justify-content:space-between;gap:14px;border-bottom:1px solid rgba(184,145,90,.14);padding:12px 0}
    .summary-row span{font-size:.78rem;color:var(--ink-muted);font-weight:800}
    .summary-row strong{font-size:.9rem;text-align:left;line-height:1.55;max-width:64%}
    .selected-slot-box{margin:16px 0 18px;padding:16px;border-radius:16px;background:linear-gradient(135deg,rgba(247,241,234,.9),rgba(255,253,251,.96));border:1px solid rgba(184,145,90,.2)}
    .selected-slot-label{display:block;font-size:.76rem;color:var(--ink-muted);font-weight:900;margin-bottom:6px}
    .selected-slot-value{display:block;font-size:.96rem;color:var(--ink);font-weight:950;line-height:1.55}
    .selected-slot-method{display:block;margin-top:7px;color:var(--rose-deep);font-size:.82rem;font-weight:900}
    .time-actions{display:grid;gap:10px}
    @media(max-width:900px){
        .booking-time-layout{grid-template-columns:1fr;gap:22px}
        .booking-summary-card{position:static;order:-1}
        .slot-options{grid-template-columns:repeat(2,minmax(0,1fr))}
    }
    @media(max-width:560px){
        .booking-time-page .booking-progress-shell{margin-bottom:24px}
        .booking-time-layout{padding-bottom:42px}
        .time-page-title{font-size:1.55rem}
        .day-head{align-items:flex-start;flex-direction:column}
        .slot-options{grid-template-columns:1fr;padding:12px}
        .time-slot{min-height:96px}
        .booking-summary-card{padding:18px}
        .summary-row strong{max-width:58%}
    }
</style>
@endpush

@section('content')
<section class="booking-shell booking-time-page" data-booking-shell>
<div class="booking-progress-shell">
    <div class="wrap"><x-booking-progress :step="2" /></div>
</div>

<div class="wrap booking-time-layout">
    <div>
        <header class="time-page-head">
            <div class="time-page-kicker">اختيار الموعد</div>
            <h2 class="time-page-title">اختاري وقت يناسب يومك</h2>
            <p class="time-page-copy">المواعيد المتاحة مع {{ $expert->name }} لخدمة {{ $service->name_ar }}. اختاري الموعد، وبعدها حددي مكان الجلسة.</p>
        </header>

        <form method="POST" action="{{ route('booking.time.store') }}" id="timeForm" data-booking-step-form>
            @csrf
            @if($expert->availabilitySlots->isNotEmpty())
                @foreach($expert->availabilitySlots->groupBy(fn ($s) => $s->starts_at->format('Y-m-d')) as $date => $slots)
                    @php($dateLabel = \Carbon\Carbon::parse($date)->locale('ar')->translatedFormat('l j F Y'))
                    <section class="day-section">
                        <div class="day-head">
                            <strong>{{ $dateLabel }}</strong>
                            <span>{{ $slots->count() }} موعد متاح</span>
                        </div>
                        <div class="slot-options">
                            @foreach($slots as $slot)
                                @php($methodLabel = match($slot->delivery_method) { 'home' => 'منزلي فقط', 'salon' => 'داخل الصالون فقط', default => 'منزلي أو صالون' })
                                <label class="time-slot"
                                    data-time-slot
                                    data-slot-date="{{ $slot->starts_at->copy()->locale('ar')->translatedFormat('l j F Y') }}"
                                    data-slot-time="{{ $slot->starts_at->format('H:i') }} - {{ $slot->ends_at->format('H:i') }}"
                                    data-slot-method="{{ $methodLabel }}">
                                    <input type="radio" name="slot_id" value="{{ $slot->id }}" required>
                                    <span class="slot-main">
                                        <span>{{ $slot->starts_at->format('H:i') }} - {{ $slot->ends_at->format('H:i') }}</span>
                                        <i data-lucide="clock"></i>
                                    </span>
                                    <span class="slot-sub">مدة مناسبة للخدمة المختارة</span>
                                    <span class="slot-method">{{ $methodLabel }}</span>
                                </label>
                            @endforeach
                        </div>
                    </section>
                @endforeach
            @else
                <x-empty-state icon="calendar-x" title="لا توجد مواعيد متاحة حاليًا" message="اختاري خبيرة أخرى أو عودي لاحقًا عند فتح مواعيد جديدة." />
            @endif
        </form>
    </div>

    <aside class="booking-summary-card">
        <div class="time-summary-title">ملخص الحجز</div>
        <div class="summary-row"><span>الخبيرة</span><strong>{{ $expert->name }}</strong></div>
        <div class="summary-row"><span>الخدمة</span><strong>{{ $service->name_ar }}</strong></div>
        <div class="summary-row"><span>المدة</span><strong>{{ $service->duration_min_minutes ?? 60 }} - {{ $service->duration_max_minutes ?? 90 }} دقيقة</strong></div>

        <div class="selected-slot-box">
            <span class="selected-slot-label">الموعد المختار</span>
            <strong class="selected-slot-value" id="selectedSlotSummary">اختاري موعدًا من القائمة</strong>
            <span class="selected-slot-method" id="selectedSlotMethod">سيظهر نوع الجلسة هنا</span>
        </div>

        <div class="time-actions">
            <button type="submit" form="timeForm" class="btn btn-primary btn-full btn-lg" @disabled($expert->availabilitySlots->isEmpty())>التالي، اختيار المكان</button>
            <a href="{{ route('booking.service') }}" class="btn btn-outline btn-full" data-booking-step-link>رجوع</a>
        </div>
    </aside>
</div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var slots = document.querySelectorAll('[data-time-slot]');
    var summary = document.getElementById('selectedSlotSummary');
    var method = document.getElementById('selectedSlotMethod');

    function syncSlot(slot) {
        if (!summary || !method) return;
        summary.textContent = (slot.dataset.slotDate || '') + ' · ' + (slot.dataset.slotTime || '');
        method.textContent = slot.dataset.slotMethod || '-';
    }

    slots.forEach(function (slot) {
        slot.addEventListener('click', function () { syncSlot(slot); });
        var input = slot.querySelector('input');
        if (input) {
            input.addEventListener('change', function () { syncSlot(slot); });
        }
    });
});
</script>
@endpush
