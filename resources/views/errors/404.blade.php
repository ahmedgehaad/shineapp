@extends('layouts.app')
@section('title', 'الصفحة غير موجودة | Shine Shop')
@section('content')
<section style="min-height:70vh;display:flex;align-items:center;justify-content:center;text-align:center;padding:60px 20px">
    <div>
        <div style="font-size:6rem;font-weight:800;color:var(--cream-deep);line-height:1;margin-bottom:16px">404</div>
        <h1 style="font-size:1.6rem;font-weight:800;margin-bottom:10px">الصفحة غير موجودة</h1>
        <p style="color:var(--ink-soft);font-size:.95rem;margin-bottom:28px;max-width:400px;margin-left:auto;margin-right:auto">الصفحة اللي بتدوري عليها ممكن تكون اتنقلت أو مش موجودة.</p>
        <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
            <a href="{{ route('home') }}" class="btn btn-primary btn-lg">العودة للرئيسية</a>
            <a href="{{ route('experts.index') }}" class="btn btn-outline btn-lg">تصفحي الخبيرات</a>
        </div>
    </div>
</section>
@endsection
