@extends('layouts.app')
@section('title', 'إنشاء حساب | Shine Shop')
@section('no_header', true)
@section('no_footer', true)

@section('content')
<div class="auth-wrapper">
    <div class="auth-visual">
        <img src="https://images.unsplash.com/photo-1596462502278-27bfdc403348?w=800&h=1000&fit=crop" alt="">
        <div class="auth-visual-content">
            <a href="{{ route('home') }}" class="logo" style="font-size:1.5rem;color:#fff;display:block">Shine <em style="color:var(--champagne);font-style:normal">Shop</em></a>
            <p style="font-size:1.2rem;font-weight:300;line-height:1.7;margin-top:auto;color:rgba(255,255,255,.85)">ابدئي رحلتك<br><strong style="font-weight:700">مع خبيرتك المثالية</strong><br>في خطوات بسيطة.</p>
        </div>
    </div>
    <div class="auth-form-side">
        <div class="auth-card">
            <div class="auth-logo">
                <a href="{{ route('home') }}" class="logo" style="font-size:1.5rem;display:inline-block">Shine <em>Shop</em><span class="logo-dot"></span></a>
            </div>
            <h1>إنشاء حساب مجاني</h1>
            <p class="auth-sub">انضمي لمنصة Shine Shop واحجزي خبيرتك.</p>

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">الاسم الكامل</label>
                        <input type="text" name="name" class="form-input" value="{{ old('name') }}" placeholder="اسمك الكريم" required>
                        @error('name')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">رقم الهاتف</label>
                        <input type="tel" name="phone" class="form-input" value="{{ old('phone') }}" placeholder="010xxxxxxxx">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">البريد الإلكتروني</label>
                    <input type="email" name="email" class="form-input" value="{{ old('email') }}" placeholder="example@email.com" required>
                    @error('email')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">كلمة المرور</label>
                    <input type="password" name="password" class="form-input" placeholder="٨ أحرف على الأقل" required>
                    @error('password')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">تأكيد كلمة المرور</label>
                    <input type="password" name="password_confirmation" class="form-input" placeholder="أعيدي كتابة كلمة المرور" required>
                </div>
                <button type="submit" class="btn btn-primary btn-full btn-lg" style="margin-top:8px">إنشاء الحساب</button>
            </form>

            <div class="auth-switch">لديك حساب بالفعل؟ <a href="{{ route('login') }}">تسجيل الدخول</a></div>
            <div style="text-align:center;margin-top:14px"><a href="{{ route('home') }}" style="font-size:.85rem;color:var(--ink-muted);text-decoration:none">← العودة للرئيسية</a></div>
        </div>
    </div>
</div>
@endsection
