@extends('layouts.app')
@section('title', 'اختاري الخدمة | Shine Shop')
@section('no_footer', true)

@push('styles')
<style>
    .booking-service-layout{display:grid;grid-template-columns:1fr 360px;gap:32px;align-items:start;padding-bottom:60px}
    .booking-service-list{display:flex;flex-direction:column;gap:12px}
    .booking-service-card{border:2px solid var(--cream-deep);border-radius:8px;padding:18px 20px;cursor:pointer;display:flex;align-items:center;gap:16px;transition:border-color .2s, box-shadow .2s, background .2s;background:#fff}
    .booking-service-card:hover{border-color:var(--gold);box-shadow:0 10px 24px rgba(31,26,24,.06)}
    .booking-service-card.selected{border-color:var(--rose);background:rgba(233,197,192,.07)}
    .booking-service-card input{display:none}
    .booking-summary-card{background:var(--white);border:1px solid var(--cream-deep);border-radius:8px;box-shadow:var(--shadow-card);padding:22px;position:sticky;top:86px}
    .booking-summary-title{font-size:1rem;font-weight:900;margin-bottom:14px;padding-bottom:12px;border-bottom:1px solid var(--cream-deep)}
    .booking-summary-row{display:flex;justify-content:space-between;gap:14px;padding:9px 0;border-bottom:1px solid var(--cream-deep);font-size:.86rem}
    .booking-summary-row span{color:var(--ink-muted)}
    .booking-summary-row strong{text-align:left}
    .service-note{background:var(--cream);border-radius:8px;padding:11px 12px;font-size:.78rem;color:var(--ink-soft);line-height:1.65;margin-top:12px}
    @media(max-width:900px){.booking-service-layout{grid-template-columns:1fr}.booking-summary-card{position:static}.booking-service-card{align-items:flex-start}}
    @media(max-width:560px){.booking-service-card{display:block}.booking-service-card img{margin-bottom:12px}.booking-service-card [data-price-block]{margin-top:12px;text-align:right!important}}
</style>
@endpush

@section('content')
<section class="booking-shell" data-booking-shell>
<div class="booking-progress-shell">
    <div class="wrap"><x-booking-progress :step="1" /></div>
</div>

<div class="wrap booking-service-layout">
    <div>
        <h2 style="font-size:1.4rem;font-weight:800;margin-bottom:6px">اختاري الخدمة</h2>
        <p style="color:var(--ink-soft);font-size:.9rem;margin-bottom:24px">حددي الخدمة من {{ $expert->name }}</p>

        <div style="display:flex;align-items:center;gap:14px;background:var(--white);border:1px solid var(--cream-deep);border-radius:var(--radius-sm);padding:14px 16px;margin-bottom:24px">
            <img src="{{ $expert->profile_image_url }}" style="width:52px;height:52px;border-radius:50%;object-fit:cover;border:2px solid var(--gold)" alt="">
            <div><div style="font-weight:800">{{ $expert->name }}</div><div style="font-size:.82rem;color:var(--ink-soft)"><x-level-badge :level="$expert->level" /> &middot; ★ {{ number_format($expert->rating_average, 1) }}</div></div>
        </div>

        <form method="POST" action="{{ route('booking.service.store') }}" id="svcForm" data-booking-step-form>
            @csrf
            <div class="booking-service-list">
                @foreach($expert->services as $svc)
                    @php($isSelected = (int) session('booking.prefill_service_id') === $svc->id || (!session('booking.prefill_service_id') && $loop->first))
                    <label class="booking-service-card {{ $isSelected ? 'selected' : '' }}"
                        data-svc-label
                        data-service-name="{{ $svc->pivot->custom_name ?: $svc->name_ar }}"
                        data-service-description="{{ $svc->pivot->custom_description ?: $svc->short_description }}"
                        data-service-duration="{{ $svc->pivot->duration_minutes }}"
                        data-service-prep="{{ $svc->pivot->prep_minutes ?? 0 }}"
                        data-service-cleanup="{{ $svc->pivot->cleanup_minutes ?? 0 }}"
                        data-service-deposit="{{ $svc->pivot->deposit_percent ?? 0 }}"
                        data-service-price="{{ number_format($svc->pivot->price) }}"
                        data-service-home-price="{{ $svc->pivot->home_price ? number_format($svc->pivot->home_price) : '' }}"
                        data-service-note="{{ $svc->pivot->before_care_notes ?: ($svc->pivot->after_care_notes ?: $svc->pivot->cancellation_policy) }}">
                        <input type="radio" name="service_id" value="{{ $svc->id }}" @checked($isSelected)>
                        @if($svc->pivot->image_path)
                            <img src="{{ asset('storage/'.$svc->pivot->image_path) }}" alt="{{ $svc->pivot->custom_name ?: $svc->name_ar }}" style="width:82px;height:82px;border-radius:12px;object-fit:cover;flex:none">
                        @endif
                        <div style="flex:1">
                            <div style="font-size:.95rem;font-weight:700;margin-bottom:4px">{{ $svc->pivot->custom_name ?: $svc->name_ar }}</div>
                            <div style="font-size:.8rem;color:var(--ink-soft);line-height:1.6">{{ $svc->pivot->custom_description ?: $svc->short_description }}</div>
                            <div style="font-size:.78rem;color:var(--ink-muted);margin-top:7px">
                                {{ $svc->pivot->duration_minutes }} دقيقة · تجهيز {{ $svc->pivot->prep_minutes ?? 0 }}د · لمسة نهائية {{ $svc->pivot->cleanup_minutes ?? 0 }}د
                            </div>
                            @if($svc->pivot->before_care_notes || $svc->pivot->after_care_notes)
                                <div style="font-size:.76rem;color:var(--ink-muted);margin-top:6px">{{ $svc->pivot->before_care_notes ?: $svc->pivot->after_care_notes }}</div>
                            @endif
                        </div>
                        <div style="font-size:.9rem;font-weight:800;text-align:left" data-price-block>
                            <div>{{ number_format($svc->pivot->price) }} جنيه</div>
                            @if($svc->pivot->home_price)
                                <small style="display:block;color:var(--ink-muted);font-weight:600">منزلي {{ number_format($svc->pivot->home_price) }}</small>
                            @endif
                        </div>
                    </label>
                @endforeach
            </div>
            <input type="hidden" name="service_option_id" value="">
        </form>
    </div>

    <aside class="booking-summary-card">
        <div style="font-size:1rem;font-weight:800;margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid var(--cream-deep)">ملخص الحجز</div>
        <div style="display:flex;justify-content:space-between;font-size:.88rem;margin-bottom:8px;color:var(--ink-soft)"><span>الخبيرة</span><span>{{ $expert->name }}</span></div>
        <div class="booking-summary-row"><span>الخدمة</span><strong id="selectedServiceName">-</strong></div>
        <div class="booking-summary-row"><span>المدة</span><strong id="selectedServiceDuration">-</strong></div>
        <div class="booking-summary-row"><span>التجهيز/التنظيف</span><strong id="selectedServiceBuffer">-</strong></div>
        <div class="booking-summary-row"><span>سعر الصالون</span><strong id="selectedServicePrice">-</strong></div>
        <div class="booking-summary-row"><span>سعر المنزلي</span><strong id="selectedServiceHomePrice">-</strong></div>
        <div class="service-note" id="selectedServiceNote" style="display:none"></div>
        <button type="submit" form="svcForm" class="btn btn-primary btn-full btn-lg" style="margin-top:20px">التالي، اختاري الموعد</button>
    </aside>
</div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var cards = document.querySelectorAll('[data-svc-label]');
    var fields = {
        name: document.getElementById('selectedServiceName'),
        duration: document.getElementById('selectedServiceDuration'),
        buffer: document.getElementById('selectedServiceBuffer'),
        price: document.getElementById('selectedServicePrice'),
        homePrice: document.getElementById('selectedServiceHomePrice'),
        note: document.getElementById('selectedServiceNote')
    };

    function selectCard(card) {
        cards.forEach(function (item) { item.classList.remove('selected'); });
        card.classList.add('selected');
        card.querySelector('input').checked = true;
        if (!fields.name) return;
        fields.name.textContent = card.dataset.serviceName || '-';
        fields.duration.textContent = (card.dataset.serviceDuration || '-') + ' دقيقة';
        fields.buffer.textContent = 'تجهيز ' + (card.dataset.servicePrep || 0) + 'د / تنظيف ' + (card.dataset.serviceCleanup || 0) + 'د';
        fields.price.textContent = (card.dataset.servicePrice || '-') + ' جنيه';
        fields.homePrice.textContent = card.dataset.serviceHomePrice ? card.dataset.serviceHomePrice + ' جنيه' : 'غير متاح';
        if (card.dataset.serviceNote) {
            fields.note.textContent = card.dataset.serviceNote;
            fields.note.style.display = '';
        } else if (fields.note) {
            fields.note.style.display = 'none';
        }
    }

    cards.forEach(function (card) {
        card.addEventListener('click', function () { selectCard(card); });
    });

    var selected = Array.from(cards).find(function (card) { return card.querySelector('input').checked; }) || cards[0];
    if (selected) selectCard(selected);
});
</script>
@endpush
