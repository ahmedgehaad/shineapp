@extends('layouts.app')
@section('title', 'غير مصرح | Shine Shop')
@section('content')
<section style="min-height:70vh;display:flex;align-items:center;justify-content:center;text-align:center;padding:60px 20px">
    <div>
        <div style="font-size:6rem;font-weight:800;color:var(--cream-deep);line-height:1;margin-bottom:16px">403</div>
        <h1 style="font-size:1.6rem;font-weight:800;margin-bottom:10px">غير مصرح بالدخول</h1>
        <p style="color:var(--ink-soft);font-size:.95rem;margin-bottom:28px">مش مسموح لك بالدخول لهذه الصفحة.</p>
        <a href="{{ route('home') }}" class="btn btn-primary btn-lg">العودة للرئيسية</a>
    </div>
</section>
@endsection
