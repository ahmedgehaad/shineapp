@extends('layouts.app')
@section('title', 'باقات العروسة | Shine Shop')

@section('content')
<section class="page-hero">
    <img class="page-hero-img" src="https://images.unsplash.com/photo-1519741497674-611481863552?w=1600&h=600&fit=crop" alt="">
    <div class="wrap">
        <x-breadcrumb :items="['باقات العروسة' => '']" />
        <h1 style="color:#fff;font-size:clamp(2rem,4vw,3.2rem);font-weight:800;margin:14px 0 12px">يوم زفافك<br>يستحق الأفضل</h1>
        <p style="color:rgba(255,255,255,.75);font-size:1rem;font-weight:300;max-width:520px">قارني باقات العروسة من خبيرات مختارات، ميك أب، تصفيف شعر، جلسة تجربة وتنسيق لأفراد العائلة.</p>
    </div>
</section>

<section class="block">
    <div class="wrap">
        <x-section-head eyebrow="اختاري الباقة" title="باقات مصممة<br>لكل عروسة" />
        <div class="bridal-package-grid" style="display:grid;grid-template-columns:repeat(3,1fr);gap:26px">
            @foreach($packages as $pkg)
                <div style="background:var(--white);border-radius:var(--radius);overflow:hidden;box-shadow:var(--shadow-card);display:flex;flex-direction:column;{{ $pkg->is_featured ? 'border:2px solid var(--gold)' : '' }}">
                    @if($pkg->image_url)<div style="height:200px;overflow:hidden"><img src="{{ $pkg->image_url }}" style="width:100%;height:100%;object-fit:cover" alt="{{ $pkg->name_ar }}"></div>@endif
                    <div style="padding:24px;flex:1;display:flex;flex-direction:column">
                        <h3 style="font-size:1.2rem;font-weight:800;margin-bottom:8px">{{ $pkg->name_ar }}</h3>
                        <p style="color:var(--ink-soft);font-size:.9rem;line-height:1.65;margin-bottom:16px;flex:1">{{ $pkg->short_description }}</p>
                        @foreach($pkg->items as $item)
                            <div style="display:flex;align-items:center;gap:8px;font-size:.84rem;color:var(--ink-soft);margin-bottom:5px">
                                <i data-lucide="check-circle" style="width:14px;height:14px;stroke:var(--success);flex:none"></i>
                                {{ $item->title }}
                            </div>
                        @endforeach
                        <div class="bridal-package-foot" style="display:flex;align-items:center;justify-content:space-between;border-top:1px solid var(--cream-deep);padding-top:16px;margin-top:16px">
                            <div><small style="font-size:.78rem;color:var(--ink-soft);display:block">يبدأ من</small><span style="font-size:1.5rem;font-weight:700">{{ number_format($pkg->starting_price) }} جنيه</span></div>
                            <a href="{{ route('bridal-packages.show', $pkg) }}" class="btn {{ $pkg->is_featured ? 'btn-gold' : 'btn-outline' }} btn-sm">{{ $pkg->is_featured ? 'احجزي الباقة' : 'عرض التفاصيل' }}</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@if($bridalExperts->isNotEmpty())
<section class="block" style="background:var(--cream-deep)">
    <div class="wrap">
        <x-section-head eyebrow="خبيرات العروسة" title="متخصصات في إطلالة العروسة" />
        <div class="bridal-experts-grid" style="display:grid;grid-template-columns:repeat(3,1fr);gap:22px">
            @foreach($bridalExperts as $expert)
                <x-expert-card :expert="$expert" />
            @endforeach
        </div>
    </div>
</section>
@endif

@if($faqs->isNotEmpty())
<section class="block">
    <div class="wrap" style="max-width:800px">
        <x-section-head eyebrow="أسئلة شائعة" title="كل ما تريدين معرفته" />
        <div class="faq">
            @foreach($faqs as $faq)
                <div class="faq-item"><div class="faq-q"><span>{{ $faq->question }}</span><i data-lucide="chevron-down"></i></div><div class="faq-a">{{ $faq->answer }}</div></div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
