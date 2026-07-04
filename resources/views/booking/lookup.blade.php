@extends('layouts.app')
@section('title', 'إدارة حجزك | Shine Shop')

@section('content')
<section class="page-hero" style="text-align:center">
    <img class="page-hero-img" src="https://images.unsplash.com/photo-1560066984-138dadb4c035?w=1600&h=600&fit=crop" alt="">
    <div class="wrap">
        <x-breadcrumb :items="['إدارة حجزك' => '']" />
        <h1>إدارة حجزك</h1>
        <p style="margin:0 auto">استخدمي رقم الحجز ورقم الهاتف لعرض التفاصيل أو تعديل الموعد أو إلغاء الحجز.</p>
    </div>
</section>

<section class="block">
    <div class="wrap" style="max-width:680px">
        <div class="booking-lookup-card" style="padding:30px">
            <form method="POST" action="{{ route('booking.lookup.find') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label">رقم الحجز</label>
                    <input type="text" name="booking_reference" class="form-input" value="{{ old('booking_reference') }}" placeholder="مثال: SH-123456" required>
                    @error('booking_reference')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">رقم الهاتف المستخدم في الحجز</label>
                    <input type="tel" name="customer_phone" class="form-input" value="{{ old('customer_phone') }}" placeholder="010..." required>
                    @error('customer_phone')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <button class="btn btn-primary btn-full btn-lg">عرض الحجز</button>
            </form>
            <div style="margin-top:18px;background:var(--cream);border-radius:var(--radius-sm);padding:14px 16px;color:var(--ink-soft);font-size:.86rem;line-height:1.7">
                رقم الحجز يظهر في صفحة تأكيد الحجز. لو فقدتيه، تواصلي معنا من صفحة الدعم.
            </div>
        </div>
    </div>
</section>
@endsection
