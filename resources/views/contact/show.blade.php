@extends('layouts.app')
@section('title', 'تواصلي معنا | Shine Shop')

@section('content')
<section class="page-hero" style="text-align:center">
    <img class="page-hero-img" src="https://images.unsplash.com/photo-1560066984-138dadb4c035?w=1600&h=600&fit=crop" alt="">
    <div class="wrap">
        <x-breadcrumb :items="['تواصلي معنا' => '']" />
        <h1 style="color:#fff;font-size:clamp(2rem,3.5vw,3rem);font-weight:800;margin-bottom:12px">تواصلي معنا</h1>
        <p style="font-size:1rem;opacity:.8;font-weight:300;max-width:520px;margin:0 auto">لديك سؤال أو ملاحظة؟ فريقنا يرد على رسائل العميلات خلال يوم عمل واحد.</p>
    </div>
</section>

<section class="block">
    <div class="wrap" style="display:grid;grid-template-columns:1fr 1.4fr;gap:40px;align-items:start">
        <div>
            <div style="display:flex;flex-direction:column;gap:16px">
                <div style="background:var(--white);border:1px solid var(--cream-deep);border-radius:var(--radius-sm);padding:20px 22px;display:flex;gap:16px">
                    <div style="width:44px;height:44px;border-radius:12px;background:rgba(233,197,192,.3);color:var(--rose-deep);display:flex;align-items:center;justify-content:center;flex:none"><i data-lucide="mail" style="width:20px;height:20px;stroke:currentColor"></i></div>
                    <div><div style="font-weight:800;font-size:.88rem;margin-bottom:4px">البريد الإلكتروني</div><div style="font-size:.85rem;color:var(--ink-soft)">support@shineshop.eg</div></div>
                </div>
                <div style="background:var(--white);border:1px solid var(--cream-deep);border-radius:var(--radius-sm);padding:20px 22px;display:flex;gap:16px">
                    <div style="width:44px;height:44px;border-radius:12px;background:rgba(217,185,140,.3);color:var(--gold);display:flex;align-items:center;justify-content:center;flex:none"><i data-lucide="clock" style="width:20px;height:20px;stroke:currentColor"></i></div>
                    <div><div style="font-weight:800;font-size:.88rem;margin-bottom:4px">أوقات الدعم</div><div style="font-size:.85rem;color:var(--ink-soft)">السبت – الخميس: ١٠ ص – ١٠ م</div></div>
                </div>
            </div>
        </div>

        <div style="background:var(--white);border:1px solid var(--cream-deep);border-radius:var(--radius);padding:36px;box-shadow:var(--shadow-card)">
            @if(session('success'))
                <div style="background:var(--success-bg);border:1px solid rgba(42,123,46,.2);border-radius:var(--radius-sm);padding:16px 18px;text-align:center;color:var(--success);font-weight:700;margin-bottom:20px">
                    {{ session('success') }}
                </div>
            @endif

            <h2 style="font-size:1.2rem;font-weight:800;margin-bottom:6px">أرسلي رسالتك</h2>
            <p style="color:var(--ink-soft);font-size:.88rem;margin-bottom:26px">أكملي النموذج وسنتواصل معك في أقرب وقت.</p>

            <form method="POST" action="{{ route('contact.store') }}">
                @csrf
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                    <div class="form-group">
                        <label class="form-label">الاسم</label>
                        <input type="text" name="name" class="form-input" value="{{ old('name') }}" required>
                        @error('name')<span style="color:var(--rose-deep);font-size:.78rem">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">رقم الهاتف</label>
                        <input type="tel" name="phone" class="form-input" value="{{ old('phone') }}">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">البريد الإلكتروني</label>
                    <input type="email" name="email" class="form-input" value="{{ old('email') }}">
                    @error('email')<span style="color:var(--rose-deep);font-size:.78rem">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">موضوع الرسالة</label>
                    <select name="inquiry_type" class="form-select" required>
                        <option value="booking">استفسار عن حجز</option>
                        <option value="payment">الدفع والمقدم</option>
                        <option value="cancel">إلغاء / استرداد</option>
                        <option value="quality">جودة الخدمة</option>
                        <option value="other">موضوع آخر</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">الرسالة</label>
                    <textarea name="message" class="form-input" rows="5" required style="resize:vertical">{{ old('message') }}</textarea>
                    @error('message')<span style="color:var(--rose-deep);font-size:.78rem">{{ $message }}</span>@enderror
                </div>
                <button type="submit" class="btn btn-primary btn-full btn-lg">إرسال الرسالة</button>
            </form>
        </div>
    </div>
</section>
@endsection
