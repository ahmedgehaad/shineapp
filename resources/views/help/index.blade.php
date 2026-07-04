@extends('layouts.app')
@section('title', 'مركز المساعدة | Shine Shop')

@section('content')
<section class="page-hero" style="text-align:center">
    <img class="page-hero-img" src="https://images.unsplash.com/photo-1633681926022-84c23e8cb2d6?w=1600&h=600&fit=crop" alt="">
    <div class="wrap">
        <x-breadcrumb :items="['مركز المساعدة' => '']" />
        <h1 style="color:#fff;font-size:clamp(2rem,3.5vw,3rem);font-weight:800;margin-bottom:14px">كيف يمكننا مساعدتك؟</h1>
        <p style="font-size:1rem;opacity:.8;font-weight:300">ابحثي عن إجابتك أو تصفحي الأقسام أدناه</p>
    </div>
</section>

<section class="block">
    <div class="wrap" style="max-width:900px">
        @foreach($faqs as $category => $items)
            <div style="margin-bottom:40px;scroll-margin-top:100px" id="{{ Str::slug($category) }}">
                <h2 style="font-size:1.1rem;font-weight:800;margin-bottom:18px;padding-bottom:10px;border-bottom:2px solid var(--cream-deep)">{{ $category }}</h2>
                <div class="faq">
                    @foreach($items as $faq)
                        <div class="faq-item">
                            <div class="faq-q"><span>{{ $faq->question }}</span><i data-lucide="chevron-down"></i></div>
                            <div class="faq-a">{{ $faq->answer }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        <div style="background:linear-gradient(135deg,var(--rose-deep),#8A4A4A);border-radius:var(--radius);padding:28px 32px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:20px;color:#fff;margin-top:40px">
            <div>
                <h3 style="font-size:1.1rem;font-weight:800;margin-bottom:4px">لم تجدي إجابتك؟</h3>
                <p style="font-size:.88rem;opacity:.85">فريق الدعم متاح للمساعدة</p>
            </div>
            <a href="{{ route('contact') }}" class="btn btn-gold btn-lg">تواصلي معنا</a>
        </div>
    </div>
</section>
@endsection
