@extends('layouts.app')
@section('title', $page->seo_title ?? 'كيف يعمل Shine Shop')

@section('content')
@php $hero = $page->section('hero'); @endphp
<section class="page-hero" style="text-align:center;min-height:360px">
    <img class="page-hero-img" src="https://images.unsplash.com/photo-1596462502278-27bfdc403348?w=1600&h=600&fit=crop" alt="">
    <div class="wrap">
        <x-breadcrumb :items="['كيف يعمل' => '']" />
        <h1 style="color:#fff;font-size:clamp(2.4rem,5vw,4.2rem);font-weight:800;margin:16px 0">{!! $hero?->title ?? $page->hero_title ?? 'حجز تجميل بدون تعقيد' !!}</h1>
        <p style="font-size:1.1rem;font-weight:300;opacity:.8;max-width:540px;margin:0 auto">{{ $hero?->subtitle ?? $page->hero_subtitle }}</p>
    </div>
</section>

{{-- Steps --}}
@php $steps = $page->section('steps'); @endphp
@if($steps)
<section class="block" style="background:var(--cream)">
    <div class="wrap">
        <x-section-head eyebrow="خطوات الحجز" title="أربع خطوات بسيطة" />
        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:24px">
            @foreach($steps->contentBlocks as $i => $block)
                <div style="background:var(--white);border-radius:var(--radius);padding:32px 24px;box-shadow:var(--shadow-card);text-align:center">
                    <div style="width:60px;height:60px;border-radius:50%;background:linear-gradient(135deg,var(--rose),var(--rose-deep));color:#fff;font-size:1.4rem;font-weight:800;display:flex;align-items:center;justify-content:center;margin:0 auto 20px">{{ ['١','٢','٣','✦'][$i] ?? ($i+1) }}</div>
                    @if($block->icon)<div style="width:56px;height:56px;border-radius:var(--radius-sm);background:var(--cream-deep);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;color:var(--rose-deep)"><i data-lucide="{{ $block->icon }}" style="width:24px;height:24px;stroke:currentColor"></i></div>@endif
                    <h3 style="font-size:1.05rem;font-weight:800;margin-bottom:10px">{{ $block->title }}</h3>
                    <p style="font-size:.87rem;color:var(--ink-soft);line-height:1.7">{{ $block->subtitle }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Features --}}
@php $features = $page->section('features'); @endphp
@if($features)
<section class="block">
    <div class="wrap">
        <x-section-head eyebrow="مميزات المنصة" title="لماذا Shine Shop؟" />
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:24px">
            @foreach($features->contentBlocks as $block)
                <div style="background:var(--white);border-radius:var(--radius);padding:28px;border:1px solid var(--cream-deep)">
                    @if($block->icon)<div style="width:52px;height:52px;border-radius:var(--radius-sm);background:rgba(233,197,192,.3);color:var(--rose-deep);display:flex;align-items:center;justify-content:center;margin-bottom:18px"><i data-lucide="{{ $block->icon }}" style="width:24px;height:24px;stroke:currentColor"></i></div>@endif
                    <h3 style="font-size:1rem;font-weight:800;margin-bottom:8px">{{ $block->title }}</h3>
                    <p style="font-size:.87rem;color:var(--ink-soft);line-height:1.7">{{ $block->subtitle }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Levels --}}
<section class="block" style="background:var(--cream-deep)">
    <div class="wrap">
        <x-section-head eyebrow="نظام المستويات" title="٣ مستويات، معيار واحد للجودة" subtitle="كل مستوى يعكس عدد الحجوزات المكتملة ومتوسط التقييم، شفافية كاملة في الاختيار." />
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;text-align:center">
            @foreach($levels as $level)
                <div style="background:var(--white);border-radius:var(--radius-sm);padding:18px 10px;border:1px solid var(--cream-deep)">
                    <x-level-badge :level="$level" />
                    <strong style="display:block;font-size:.8rem;font-weight:700;margin-top:8px">{{ $level->min_completed_bookings }}+ حجز</strong>
                    <span style="font-size:.72rem;color:var(--ink-soft)">{{ $level->min_rating }}+ تقييم</span>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- FAQ --}}
@if($faqs->isNotEmpty())
<section class="block">
    <div class="wrap" style="max-width:900px">
        <x-section-head eyebrow="أسئلة شائعة" title="كل ما تريدين معرفته" />
        <div class="faq">
            @foreach($faqs as $faq)
                <div class="faq-item"><div class="faq-q"><span>{{ $faq->question }}</span><i data-lucide="chevron-down"></i></div><div class="faq-a">{{ $faq->answer }}</div></div>
            @endforeach
        </div>
    </div>
</section>
@endif

<section style="background:linear-gradient(135deg,var(--rose-deep),#8A4A4A);padding:80px 0;text-align:center;color:#fff">
    <div class="wrap">
        <h2 style="font-size:clamp(2rem,3.5vw,3rem);font-weight:800;margin-bottom:14px">مستعدة لتجربتك الأولى؟</h2>
        <p style="font-size:1rem;opacity:.85;margin-bottom:32px">ابحثي عن خبيرتك المثالية واحجزي الآن.</p>
        <div style="display:flex;justify-content:center;gap:14px;flex-wrap:wrap">
            <a href="{{ route('experts.index') }}" class="btn btn-gold btn-lg">تصفحي الخبيرات</a>
            <a href="{{ route('register') }}" class="btn btn-lg" style="background:rgba(255,255,255,.1);color:#fff;border:1.5px solid rgba(255,255,255,.3)">إنشاء حساب مجاني</a>
        </div>
    </div>
</section>
@endsection
