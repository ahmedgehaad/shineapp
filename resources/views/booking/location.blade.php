@extends('layouts.app')
@section('title', 'اختاري المكان | Shine Shop')
@section('no_footer', true)

@push('styles')
<style>
    .location-summary-row{display:flex;justify-content:space-between;gap:14px;padding:10px 0;border-bottom:1px solid var(--cream-deep);font-size:.86rem}
    .location-summary-row span{color:var(--ink-muted)}
    .location-summary-row strong{text-align:left}
</style>
@endpush

@section('content')
<section class="booking-shell" data-booking-shell>
<div class="booking-progress-shell">
    <div class="wrap"><x-booking-progress :step="3" /></div>
</div>

<div class="wrap booking-location-layout">
    <div>
        <h2 style="font-size:1.4rem;font-weight:800;margin-bottom:6px">اختاري مكان الجلسة</h2>
        <p style="color:var(--ink-soft);font-size:.9rem;margin-bottom:24px">حددي أين تفضلين أن تتم الجلسة</p>

        <form method="POST" action="{{ route('booking.location.store') }}" id="locForm" data-booking-step-form>
            @csrf
            <div style="display:flex;flex-direction:column;gap:14px;margin-bottom:24px">
                <label class="location-option" style="cursor:{{ $pivot->is_home_available && in_array($slot->delivery_method, ['home','both'], true) ? 'pointer' : 'not-allowed' }}" data-loc-label data-location-name="زيارة منزلية" data-location-price="{{ number_format($pivot->home_price ?: $pivot->price) }} جنيه">
                    <input type="radio" name="delivery_method" value="home" @checked($pivot->is_home_available && in_array($slot->delivery_method, ['home','both'], true)) @disabled(! $pivot->is_home_available || ! in_array($slot->delivery_method, ['home','both'], true))>
                    <div style="flex:1">
                        <div style="font-size:1rem;font-weight:800;margin-bottom:4px">زيارة منزلية</div>
                        <div style="font-size:.85rem;color:var(--ink-soft);line-height:1.6">الخبيرة تحضر إليك بكل أدواتها ومستلزماتها. {{ $pivot->home_price ? 'السعر المنزلي: '.number_format($pivot->home_price).' جنيه' : '' }}</div>
                    </div>
                </label>
                <label class="location-option" style="cursor:{{ $pivot->is_salon_available && in_array($slot->delivery_method, ['salon','both'], true) ? 'pointer' : 'not-allowed' }}" data-loc-label data-location-name="صالون الخبيرة" data-location-price="{{ number_format($pivot->price) }} جنيه">
                    <input type="radio" name="delivery_method" value="salon" @checked(!($pivot->is_home_available && in_array($slot->delivery_method, ['home','both'], true)) && $pivot->is_salon_available && in_array($slot->delivery_method, ['salon','both'], true)) @disabled(! $pivot->is_salon_available || ! in_array($slot->delivery_method, ['salon','both'], true))>
                    <div style="flex:1">
                        <div style="font-size:1rem;font-weight:800;margin-bottom:4px">صالون الخبيرة</div>
                        <div style="font-size:.85rem;color:var(--ink-soft);line-height:1.6">زيارة الخبيرة في صالونها المجهز.</div>
                    </div>
                </label>
            </div>

            <div class="form-group">
                <label class="form-label">المنطقة</label>
                <select name="location_id" class="form-select">
                    <option value="">اختاري المنطقة</option>
                    @foreach($locations as $loc)
                        <option value="{{ $loc->id }}">{{ $loc->name_ar }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">عنوان تفصيلي (للزيارة المنزلية)</label>
                <input type="text" name="address_line" class="form-input" placeholder="الشارع، المبنى، الشقة" data-home-address>
            </div>
            <div class="form-group">
                <label class="form-label">ملاحظات للخبيرة (اختياري)</label>
                <textarea name="notes" class="form-input" rows="3" style="resize:vertical" placeholder="مثال: بشرتي حساسة، أفضّل إطلالة طبيعية..."></textarea>
            </div>
        </form>
    </div>

    <aside class="booking-summary-card">
        <div style="font-size:1rem;font-weight:800;margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid var(--cream-deep)">ملخص الحجز</div>
        <div class="location-summary-row"><span>الخدمة</span><strong>{{ $service->pivot->custom_name ?: $service->name_ar }}</strong></div>
        <div class="location-summary-row"><span>الموعد</span><strong>{{ $slot->starts_at->translatedFormat('l j F') }} · {{ $slot->starts_at->format('H:i') }}</strong></div>
        <div class="location-summary-row"><span>المكان المختار</span><strong id="selectedLocationName">-</strong></div>
        <div class="location-summary-row"><span>السعر المتوقع</span><strong id="selectedLocationPrice">-</strong></div>
        <button type="submit" form="locForm" class="btn btn-primary btn-full btn-lg" style="margin-top:20px">التالي، تأكيد الموعد</button>
        <a href="{{ route('booking.time') }}" class="btn btn-outline btn-full" style="margin-top:10px" data-booking-step-link>رجوع</a>
    </aside>
</div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var labels = document.querySelectorAll('[data-loc-label]');
    var nameField = document.getElementById('selectedLocationName');
    var priceField = document.getElementById('selectedLocationPrice');
    var addressInput = document.querySelector('[data-home-address]');
    var addressGroup = addressInput ? addressInput.closest('.form-group') : null;

    function syncLocation(label) {
        var input = label.querySelector('input');
        if (!input || input.disabled) return;
        labels.forEach(function (item) { item.style.borderColor = 'var(--cream-deep)'; });
        label.style.borderColor = 'var(--rose)';
        input.checked = true;
        if (nameField) nameField.textContent = label.dataset.locationName || '-';
        if (priceField) priceField.textContent = label.dataset.locationPrice || '-';
        if (addressGroup) {
            addressGroup.style.display = input.value === 'home' ? '' : 'none';
            addressInput.required = input.value === 'home';
        }
    }

    labels.forEach(function (label) {
        label.addEventListener('click', function () { syncLocation(label); });
        var input = label.querySelector('input');
        if (input && input.checked) syncLocation(label);
    });
});
</script>
@endpush
