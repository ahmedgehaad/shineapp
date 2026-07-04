@extends('layouts.app')
@section('title', 'تسجيل الدخول | Shine Shop')
@section('no_header', true)
@section('no_footer', true)

@section('content')
<div class="auth-wrapper">
    <div class="auth-visual">
        <img src="https://images.unsplash.com/photo-1522337660859-02fbefca4702?w=800&h=1000&fit=crop" alt="">
        <div class="auth-visual-content">
            <a href="{{ route('home') }}" class="logo" style="font-size:1.5rem;color:#fff;margin-bottom:auto;display:block">Shine <em style="color:var(--champagne);font-style:normal">Shop</em></a>
            <p style="font-size:1.2rem;font-weight:300;line-height:1.7;margin-top:auto;color:rgba(255,255,255,.85)">خبيرات التجميل<br><strong style="font-weight:700">في متناول يدك</strong><br>في كل وقت.</p>
        </div>
    </div>
    <div class="auth-form-side">
        <div class="auth-card">
            <div class="auth-logo">
                <a href="{{ route('home') }}" class="logo" style="font-size:1.5rem;display:inline-block">Shine <em>Shop</em><span class="logo-dot"></span></a>
            </div>
            <h1>أهلًا بعودتك</h1>
            <p class="auth-sub">سجلي الدخول لمتابعة حجوزاتك وخبيراتك المفضلات.</p>

            @if($errors->any())
                <div style="background:rgba(168,92,92,.1);border:1px solid rgba(168,92,92,.25);border-radius:var(--radius-sm);padding:12px 16px;font-size:.85rem;color:var(--rose-deep);margin-bottom:20px">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label">البريد الإلكتروني</label>
                    <input type="email" name="email" class="form-input" value="{{ old('email') }}" placeholder="example@email.com" required autofocus>
                </div>
                <div class="form-group" style="position:relative">
                    <label class="form-label">كلمة المرور</label>
                    <input type="password" name="password" class="form-input" placeholder="أدخلي كلمة المرور" required>
                </div>
                <button type="submit" class="btn btn-primary btn-full btn-lg" style="margin-top:8px">تسجيل الدخول</button>
            </form>

            <div class="auth-switch">ليس لديك حساب؟ <a href="{{ route('register') }}">إنشاء حساب مجاني</a></div>
            <div style="text-align:center;margin-top:14px"><a href="{{ route('home') }}" style="font-size:.85rem;color:var(--ink-muted);text-decoration:none">← العودة للرئيسية</a></div>
        </div>
    </div>
</div>
@endsection
