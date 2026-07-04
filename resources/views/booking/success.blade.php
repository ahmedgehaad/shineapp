@extends('layouts.app')
@section('title', 'تم تأكيد الحجز | Shine Shop')
@section('no_header', true)
@section('no_footer', true)

@section('content')
<div style="background:var(--cream);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:40px 16px">
    <div style="background:var(--white);border-radius:var(--radius-lg);box-shadow:var(--shadow-lift);width:100%;max-width:620px;overflow:hidden">
        <div style="background:linear-gradient(135deg,var(--rose-deep),#8A4A4A 50%,#2E2420);padding:50px 40px;text-align:center;color:#fff">
            <div style="width:80px;height:80px;border-radius:50%;background:rgba(255,255,255,.15);border:3px solid rgba(255,255,255,.3);display:flex;align-items:center;justify-content:center;margin:0 auto 20px">
                <i data-lucide="check" style="width:36px;height:36px;stroke:#fff;stroke-width:2.5"></i>
            </div>
            <h1 style="font-size:1.8rem;font-weight:800;margin-bottom:8px">تم استلام طلب الحجز</h1>
            <p style="opacity:.8;font-size:.92rem">سنراجع إيصال الدفع ثم نؤكد الحجز</p>
            <div style="background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);border-radius:100px;padding:6px 16px;margin-top:14px;display:inline-flex;align-items:center;gap:8px;font-size:.82rem;color:rgba(255,255,255,.9);font-weight:600">
                رقم الحجز: {{ $booking->booking_reference }}
            </div>
        </div>

        <div style="padding:32px">
            <div style="display:flex;align-items:center;gap:12px;background:var(--cream);border-radius:var(--radius-sm);padding:14px 16px;margin-bottom:24px">
                <img src="{{ $booking->expert->profile_image_url }}" style="width:48px;height:48px;border-radius:50%;object-fit:cover;border:2px solid var(--gold)" alt="">
                <div><div style="font-weight:800;font-size:.92rem">{{ $booking->expert->name }}</div><x-level-badge :level="$booking->expert->level" /></div>
            </div>

            <div style="display:flex;flex-direction:column;gap:0;margin-bottom:24px">
                @foreach([
                    ['sparkles', 'الخدمة', $booking->service->name_ar],
                    ['calendar', 'الموعد', $booking->appointment_starts_at->translatedFormat('l j F Y') . '، ' . $booking->appointment_starts_at->format('H:i')],
                    ['home', 'المكان', ($booking->delivery_method === 'home' ? 'زيارة منزلية' : 'صالون الخبيرة') . ($booking->location ? '، ' . $booking->location->name_ar : '')],
                ] as [$icon, $label, $value])
                    <div style="display:flex;align-items:center;gap:14px;padding:14px 0;border-bottom:1px solid var(--cream-deep)">
                        <div style="width:40px;height:40px;border-radius:12px;background:var(--cream-deep);display:flex;align-items:center;justify-content:center;color:var(--rose-deep);flex:none"><i data-lucide="{{ $icon }}" style="width:18px;height:18px;stroke:currentColor"></i></div>
                        <div><div style="font-size:.78rem;color:var(--ink-muted)">{{ $label }}</div><div style="font-weight:700;font-size:.92rem">{{ $value }}</div></div>
                    </div>
                @endforeach
            </div>

            <div style="display:flex;align-items:center;justify-content:space-between;background:var(--success-bg);border:1px solid rgba(42,123,46,.2);border-radius:var(--radius-sm);padding:14px 16px;margin-bottom:24px">
                <span style="font-size:.85rem;color:#1a5e1e;font-weight:700">المقدم المرسل للمراجعة</span>
                <span style="font-size:1.1rem;font-weight:800;color:#1a5e1e">{{ number_format($booking->deposit_amount) }} جنيه</span>
            </div>

            <div style="display:flex;flex-direction:column;gap:10px">
                @auth
                    <a href="{{ route('account.bookings.show', $booking) }}" class="btn btn-primary btn-full">عرض تفاصيل الحجز</a>
                    <a href="{{ route('account.bookings') }}" class="btn btn-outline btn-full">جميع حجوزاتي</a>
                @else
                    <a href="{{ route('booking.lookup') }}" class="btn btn-primary btn-full">إدارة الحجز برقم الهاتف</a>
                    <a href="{{ route('register') }}" class="btn btn-outline btn-full">إنشاء حساب لمتابعة حجوزاتك</a>
                @endauth
                <a href="{{ route('home') }}" style="text-align:center;color:var(--ink-soft);font-size:.88rem;margin-top:8px">العودة للرئيسية</a>
            </div>
        </div>
    </div>
</div>
@endsection
