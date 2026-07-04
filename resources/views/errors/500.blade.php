@extends('layouts.app')
@section('title', 'خطأ | Shine Shop')
@section('content')
<section style="min-height:70vh;display:flex;align-items:center;justify-content:center;text-align:center;padding:60px 20px">
    <div>
        <div style="font-size:6rem;font-weight:800;color:var(--cream-deep);line-height:1;margin-bottom:16px">500</div>
        <h1 style="font-size:1.6rem;font-weight:800;margin-bottom:10px">حدث خطأ غير متوقع</h1>
        <p style="color:var(--ink-soft);font-size:.95rem;margin-bottom:28px">نعتذر عن هذا الخطأ. الفريق التقني يعمل على حله.</p>
        <a href="{{ route('home') }}" class="btn btn-primary btn-lg">العودة للرئيسية</a>
    </div>
</section>
@endsection
