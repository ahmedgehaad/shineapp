@extends('layouts.app')
@section('title', 'العروض | Shine Shop')

@section('content')
<section class="page-hero" style="text-align:center">
    <img class="page-hero-img" src="https://images.unsplash.com/photo-1522337660859-02fbefca4702?w=1600&h=600&fit=crop" alt="">
    <div class="wrap">
        <x-breadcrumb :items="['العروض' => '']" />
        <h1 style="color:#fff;font-size:clamp(2rem,4vw,3.4rem);font-weight:800;margin-bottom:12px">عروض مختارة لفترة محدودة</h1>
        <p style="font-size:1.05rem;font-weight:300;opacity:.9;max-width:520px;margin:0 auto">جلسات وباقات من خبيرات موثقات بأسعار مميزة، كل عرض محدد بوقت.</p>
    </div>
</section>

<section class="block">
    <div class="wrap">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:22px">
            <span style="font-size:.9rem;color:var(--ink-soft)">عرض <strong style="color:var(--ink)">{{ $offers->total() }}</strong> عرضًا متاحًا</span>
        </div>

        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:24px">
            @foreach($offers as $offer)
                <a href="{{ route('offers.show', $offer) }}" style="background:var(--white);border-radius:var(--radius);overflow:hidden;box-shadow:var(--shadow-card);display:flex;flex-direction:column;text-decoration:none;color:inherit;transition:transform .4s,box-shadow .4s" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform=''">
                    @if($offer->image_url)
                        <div style="height:190px;overflow:hidden;position:relative">
                            <img src="{{ $offer->image_url }}" style="width:100%;height:100%;object-fit:cover" alt="">
                            @if($offer->discount_label)<span style="position:absolute;top:12px;right:12px;background:var(--rose-deep);color:#fff;font-size:.75rem;font-weight:800;padding:5px 11px;border-radius:100px">{{ $offer->discount_label }}</span>@endif
                            @if($offer->ends_at)<span style="position:absolute;bottom:12px;left:12px;background:rgba(31,26,24,.65);backdrop-filter:blur(8px);color:var(--champagne);font-size:.72rem;font-weight:700;padding:4px 10px;border-radius:100px">ينتهي {{ $offer->ends_at->translatedFormat('j F') }}</span>@endif
                        </div>
                    @endif
                    <div style="padding:20px;flex:1;display:flex;flex-direction:column">
                        <h3 style="font-size:1rem;font-weight:800;margin-bottom:10px;line-height:1.35">{{ $offer->title }}</h3>
                        <div style="display:flex;gap:10px;align-items:baseline;margin-top:auto">
                            @if($offer->offer_price)<span style="font-size:1.3rem;font-weight:800;color:var(--ink)">{{ number_format($offer->offer_price) }} جنيه</span>@endif
                            @if($offer->original_price)<span style="font-size:.9rem;color:var(--ink-muted);text-decoration:line-through">{{ number_format($offer->original_price) }}</span>@endif
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <div style="margin-top:32px">{{ $offers->links() }}</div>
    </div>
</section>
@endsection
