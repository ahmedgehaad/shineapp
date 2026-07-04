@extends('layouts.app')
@section('title', 'مراجعة الحجز | Shine Shop')
@section('no_footer', true)

@section('content')
<section class="booking-shell" data-booking-shell>
<div class="booking-progress-shell">
    <div class="wrap"><x-booking-progress :step="4" /></div>
</div>

<div class="wrap booking-summary-layout">
    <div>
        <h2 style="font-size:1.4rem;font-weight:800;margin-bottom:6px">تأكيد موعدك</h2>
        <p style="color:var(--ink-soft);font-size:.9rem;margin-bottom:24px">راجعي الاختيارات الأخيرة، وبعدها ثبتي الموعد بخطوة دفع بسيطة.</p>

        {{-- Expert --}}
        <div class="checkout-card" style="margin-bottom:16px">
            <div class="checkout-card-head">الخبيرة</div>
            <div style="padding:18px 20px;display:flex;align-items:center;gap:14px">
                <img src="{{ $expert->profile_image_url }}" style="width:52px;height:52px;border-radius:50%;object-fit:cover;border:2px solid var(--gold)" alt="">
                <div><div style="font-weight:800">{{ $expert->name }}</div><div style="font-size:.8rem;color:var(--ink-soft)"><x-level-badge :level="$expert->level" /> &middot; ★ {{ number_format($expert->rating_average, 1) }}</div></div>
            </div>
        </div>

        {{-- Service --}}
        <div class="checkout-card" style="margin-bottom:16px">
            <div class="checkout-card-head">الخدمة والموعد</div>
            <div style="padding:18px 20px">
                <div style="display:flex;align-items:center;gap:14px;padding:10px 0;border-bottom:1px solid var(--cream-deep)">
                    <div><div style="font-size:.75rem;color:var(--ink-muted)">الخدمة</div><div style="font-weight:700">{{ $pivot?->custom_name ?: $service->name_ar }}</div><div style="font-size:.78rem;color:var(--ink-soft);margin-top:4px">{{ $pivot?->custom_description }}</div></div>
                    <div style="margin-right:auto;font-size:1.05rem;font-weight:700">{{ number_format($servicePrice) }} جنيه</div>
                </div>
                @if($pivot?->included_items || $pivot?->before_care_notes || $pivot?->after_care_notes)
                    <div style="padding:10px 0;border-bottom:1px solid var(--cream-deep)">
                        @if($pivot?->included_items)<div style="font-size:.82rem;color:var(--ink-soft)">يشمل السعر: {{ $pivot->included_items }}</div>@endif
                        @if($pivot?->before_care_notes)<div style="font-size:.82rem;color:var(--ink-soft);margin-top:5px">قبل الخدمة: {{ $pivot->before_care_notes }}</div>@endif
                        @if($pivot?->after_care_notes)<div style="font-size:.82rem;color:var(--ink-soft);margin-top:5px">بعد الخدمة: {{ $pivot->after_care_notes }}</div>@endif
                    </div>
                @endif
                <div style="display:flex;align-items:center;gap:14px;padding:10px 0;border-bottom:1px solid var(--cream-deep)">
                    <div><div style="font-size:.75rem;color:var(--ink-muted)">الموعد</div><div style="font-weight:700">{{ $slot->starts_at->translatedFormat('l j F Y') }} &middot; {{ $slot->starts_at->format('H:i') }}</div></div>
                </div>
                <div style="display:flex;align-items:center;gap:14px;padding:10px 0">
                    <div><div style="font-size:.75rem;color:var(--ink-muted)">المكان</div><div style="font-weight:700">{{ session('booking.delivery_method') === 'home' ? 'زيارة منزلية' : 'صالون الخبيرة' }}{{ $location ? '، ' . $location->name_ar : '' }}</div></div>
                </div>
                @if($pivot?->cancellation_policy || $expert->vendorSetting?->cancellation_policy)
                    <div style="font-size:.82rem;color:var(--ink-soft);line-height:1.7;padding-top:10px">سياسة الإلغاء: {{ $pivot?->cancellation_policy ?: $expert->vendorSetting?->cancellation_policy }}</div>
                @endif
            </div>
        </div>

        {{-- Customer info --}}
        <div class="checkout-card" style="margin-bottom:16px">
            <div class="checkout-card-head">بياناتك</div>
            <div style="padding:18px 20px">
                <form method="POST" action="{{ route('booking.confirm') }}" id="confirmForm" enctype="multipart/form-data" data-booking-step-form data-booking-final-form>
                    @csrf
                    <div class="customer-info-grid" style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                        <div class="form-group"><label class="form-label">الاسم</label><input type="text" name="customer_name" class="form-input" value="{{ auth()->user()?->name }}" required></div>
                        <div class="form-group"><label class="form-label">رقم الهاتف</label><input type="tel" name="customer_phone" class="form-input" value="{{ old('customer_phone', auth()->user()?->phone) }}" required></div>
                    </div>
                    <div class="form-group"><label class="form-label">البريد الإلكتروني (اختياري)</label><input type="email" name="customer_email" class="form-input" value="{{ auth()->user()?->email }}"></div>
                    <div class="form-group">
                        <label class="form-label">تثبيت الموعد عبر InstaPay</label>
                        <div style="border:2px solid var(--rose);border-radius:var(--radius-sm);padding:16px;background:rgba(233,197,192,.06)">
                            <input type="hidden" name="payment_method" value="instapay">
                            <div style="display:flex;align-items:flex-start;gap:12px;margin-bottom:12px">
                                <div style="width:38px;height:38px;border-radius:10px;background:var(--ink);color:#fff;display:grid;place-items:center;flex:none"><i data-lucide="wallet-cards" style="width:18px;height:18px"></i></div>
                                <div>
                                    <div style="font-weight:900">ثبتي الموعد بمقدم {{ number_format($depositAmount) }} جنيه</div>
                                    <div style="font-size:.86rem;color:var(--ink-soft);line-height:1.65;margin-top:3px">حوّلي على InstaPay: <strong style="color:var(--ink);direction:ltr;display:inline-block">{{ config('services.instapay.phone') }}</strong>، ثم ارفعي صورة التحويل ليتم تأكيد موعدك.</div>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group" style="margin-bottom:0">
                                    <label class="form-label">صورة التحويل</label>
                                    <input type="file" name="deposit_receipt" class="form-input" accept="image/*,.pdf" required>
                                    @error('deposit_receipt')<span class="form-error">{{ $message }}</span>@enderror
                                </div>
                                <div class="form-group" style="margin-bottom:0">
                                    <label class="form-label">رقم العملية (اختياري)</label>
                                    <input type="text" name="deposit_transfer_reference" class="form-input" value="{{ old('deposit_transfer_reference') }}" placeholder="Transaction ID">
                                    @error('deposit_transfer_reference')<span class="form-error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Confirm Panel --}}
    <aside class="booking-summary-card" style="padding:28px">
        <div style="font-size:1rem;font-weight:800;margin-bottom:16px">تفاصيل الدفع</div>
        <div style="display:flex;justify-content:space-between;padding:8px 0;font-size:.88rem;color:var(--ink-soft)"><span>{{ $service->name_ar }}</span><span style="font-weight:600;color:var(--ink)">{{ number_format($servicePrice) }} جنيه</span></div>
        @if($offer && $discountAmount > 0)
            <div style="display:flex;justify-content:space-between;padding:8px 0;font-size:.88rem;color:var(--success);font-weight:700"><span>{{ $offer->title }}</span><span>- {{ number_format($discountAmount) }} جنيه</span></div>
        @endif
        <div style="display:flex;justify-content:space-between;padding:12px 0;font-size:1.05rem;font-weight:800;border-top:1px solid var(--cream-deep);margin-top:8px"><span>الإجمالي</span><span>{{ number_format($totalAmount) }} جنيه</span></div>
        <div style="display:flex;justify-content:space-between;padding:8px 0;font-size:.88rem;color:var(--rose-deep);font-weight:700"><span>مقدم تثبيت الموعد ({{ rtrim(rtrim(number_format($depositPercent, 2), '0'), '.') }}٪)</span><span>{{ number_format($depositAmount) }} جنيه</span></div>
        <div style="display:flex;justify-content:space-between;padding:8px 0;font-size:.88rem;color:var(--ink-soft)"><span>المتبقي بعد الخدمة</span><span>{{ number_format($remainingAmount) }} جنيه</span></div>

        <div style="background:rgba(42,123,46,.08);border:1px solid rgba(42,123,46,.2);border-radius:var(--radius-sm);padding:12px 14px;font-size:.82rem;color:#1a5e1e;line-height:1.65;margin:16px 0">
            بعد رفع صورة التحويل سيصلك تأكيد الموعد برقم الحجز، ويمكنك متابعة الحجز من حسابك أو من إدارة الحجز للضيفات.
        </div>

        <button type="submit" form="confirmForm" class="btn btn-gold btn-full btn-lg" style="margin-bottom:12px">تأكيد الموعد</button>
        <a href="{{ route('booking.location') }}" class="btn btn-outline btn-full" data-booking-step-link>رجوع</a>
    </aside>
</div>
</section>
@endsection
