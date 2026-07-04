@extends('layouts.app')
@section('title', $offer->title . ' | Shine Shop')

@section('content')
<section class="page-hero">
    @if($offer->image_url)<img class="page-hero-img" src="{{ $offer->image_url }}" alt="">@endif
    <div class="wrap">
        <x-breadcrumb :items="['العروض' => route('offers.index'), $offer->title => '']" />
        <div style="display:flex;gap:10px;margin:14px 0 12px;flex-wrap:wrap">
            @if($offer->discount_label)<span style="background:var(--rose-deep);color:#fff;font-size:.75rem;font-weight:800;padding:5px 13px;border-radius:100px">{{ $offer->discount_label }}</span>@endif
        </div>
        <h1 style="color:#fff;font-size:clamp(1.8rem,3.5vw,2.8rem);font-weight:800;margin-bottom:10px">{{ $offer->title }}</h1>
        @if($offer->short_description)<p style="color:rgba(255,255,255,.7);font-size:.95rem">{{ $offer->short_description }}</p>@endif
    </div>
</section>

<section class="block">
    <div class="wrap" style="display:grid;grid-template-columns:1fr 360px;gap:36px;align-items:start">
        <div>
            <h3 style="font-size:1.1rem;font-weight:800;margin-bottom:16px;border-bottom:2px solid var(--cream-deep);padding-bottom:10px">تفاصيل العرض</h3>
            @if($offer->original_price && $offer->offer_price)
                <div style="display:inline-flex;align-items:center;gap:10px;background:var(--success-bg);border:1px solid rgba(42,123,46,.2);border-radius:100px;padding:6px 16px;margin-bottom:16px">
                    <span style="font-size:1.5rem;font-weight:800">{{ number_format($offer->offer_price) }} جنيه</span>
                    <span style="color:var(--ink-muted);text-decoration:line-through">{{ number_format($offer->original_price) }}</span>
                    <span style="font-size:.8rem;font-weight:700;color:var(--success)">وفري {{ number_format($offer->savings) }} جنيه</span>
                </div>
            @endif
            @if($offer->description)
                <div style="color:var(--ink-soft);line-height:1.8;margin-bottom:24px">{!! nl2br(e($offer->description)) !!}</div>
            @endif
            @if($offer->terms)
                <h3 style="font-size:1rem;font-weight:800;margin-bottom:12px">شروط العرض</h3>
                <div style="color:var(--ink-soft);font-size:.88rem;line-height:1.7">{!! nl2br(e($offer->terms)) !!}</div>
            @endif
        </div>

        <div style="background:var(--white);border:1px solid var(--cream-deep);border-radius:var(--radius);box-shadow:var(--shadow-card);padding:28px;position:sticky;top:86px">
            @if($offer->ends_at)
                <div style="background:linear-gradient(135deg,var(--rose-deep),var(--rose));border-radius:var(--radius-sm);padding:12px 16px;margin-bottom:20px;display:flex;align-items:center;gap:10px;color:#fff">
                    <i data-lucide="clock" style="width:18px;height:18px;stroke:currentColor;flex:none"></i>
                    <span style="font-size:.85rem;font-weight:700">ينتهي {{ $offer->ends_at->translatedFormat('j F Y') }}</span>
                </div>
            @endif
            <div style="text-align:center;padding:20px 0;border-bottom:1px solid var(--cream-deep);margin-bottom:18px">
                @if($offer->original_price)<div style="color:var(--ink-muted);text-decoration:line-through;font-size:1rem">{{ number_format($offer->original_price) }} جنيه</div>@endif
                <div style="font-size:2.2rem;font-weight:800">{{ number_format($offer->offer_price ?? $offer->original_price) }} جنيه</div>
            </div>
            @php($firstService = $offer->services->first())
            @php($firstExpert = $eligibleExperts->first())
            @if($firstExpert && $firstService)
                <a href="{{ route('booking.service', ['expert' => $firstExpert->id, 'service' => $firstService->id, 'offer' => $offer->id]) }}" class="btn btn-gold btn-full btn-lg" style="margin-bottom:10px">احجزي العرض</a>
            @endif
            <a href="{{ route('experts.index', ['service' => $firstService?->slug]) }}" class="btn btn-outline btn-full">عرض خبيرات متاحات</a>
        </div>
    </div>
</section>

@if($eligibleExperts->isNotEmpty())
<section class="block" style="background:var(--cream-deep)">
    <div class="wrap">
        <x-section-head eyebrow="خبيرات متاحات" title="خبيرات يقدمن هذا العرض" />
        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:18px">
            @foreach($eligibleExperts as $expert)
                <div>
                    <x-expert-card :expert="$expert" />
                    @if($firstService)
                        <a href="{{ route('booking.service', ['expert' => $expert->id, 'service' => $firstService->id, 'offer' => $offer->id]) }}" class="btn btn-primary btn-full btn-sm" style="margin-top:8px">احجزي العرض مع هذه الخبيرة</a>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($related->isNotEmpty())
<section class="block" style="background:var(--cream)">
    <div class="wrap">
        <x-section-head title="عروض مشابهة" />
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px">
            @foreach($related as $rel)
                <a href="{{ route('offers.show', $rel) }}" style="background:var(--white);border-radius:var(--radius);overflow:hidden;box-shadow:var(--shadow-card);display:block;text-decoration:none;color:inherit">
                    @if($rel->image_url)<div style="height:160px;overflow:hidden"><img src="{{ $rel->image_url }}" style="width:100%;height:100%;object-fit:cover" alt=""></div>@endif
                    <div style="padding:18px">
                        <h4 style="font-size:.95rem;font-weight:800;margin-bottom:8px">{{ $rel->title }}</h4>
                        @if($rel->offer_price)<span style="font-size:1.1rem;font-weight:700">{{ number_format($rel->offer_price) }} جنيه</span>@endif
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
