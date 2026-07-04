@extends('layouts.app')
@section('title', $bridalPackage->name_ar . ' | Shine Shop')

@section('content')
<section class="page-hero" style="background:var(--ink);color:#fff;padding:80px 0 50px">
    <div class="wrap">
        <x-breadcrumb :items="['باقات العروسة' => route('bridal-packages.index'), $bridalPackage->name_ar => '']" />
        <h1 style="color:#fff;font-size:clamp(1.8rem,3.5vw,2.8rem);font-weight:800;margin:12px 0 8px">{{ $bridalPackage->name_ar }}</h1>
        <p style="color:rgba(255,255,255,.7);font-size:.95rem">{{ $bridalPackage->short_description }}</p>
    </div>
</section>

<section class="block">
    <div class="wrap" style="display:grid;grid-template-columns:1fr 360px;gap:36px;align-items:start">
        <div>
            <h3 style="font-size:1.1rem;font-weight:800;margin-bottom:16px;padding-bottom:10px;border-bottom:2px solid var(--cream-deep)">ما تشمله الباقة</h3>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:32px">
                @foreach($bridalPackage->items as $item)
                    <div style="background:var(--white);border:1px solid var(--cream-deep);border-radius:var(--radius-sm);padding:16px 18px;display:flex;align-items:flex-start;gap:12px">
                        <i data-lucide="check-circle" style="width:18px;height:18px;stroke:var(--success);flex:none;margin-top:2px"></i>
                        <div>
                            <div style="font-weight:700;font-size:.9rem">{{ $item->title }}</div>
                            @if($item->description)<small style="color:var(--ink-soft);font-size:.78rem">{{ $item->description }}</small>@endif
                        </div>
                    </div>
                @endforeach
            </div>

            @if($bridalPackage->description)
                <h3 style="font-size:1.1rem;font-weight:800;margin-bottom:12px">عن الباقة</h3>
                <div style="color:var(--ink-soft);line-height:1.8;margin-bottom:32px">{!! nl2br(e($bridalPackage->description)) !!}</div>
            @endif

            @if($experts->isNotEmpty())
                <h3 style="font-size:1.1rem;font-weight:800;margin-bottom:16px">خبيرات متاحات</h3>
                @foreach($experts->take(3) as $expert)
                    <a href="{{ route('experts.show', $expert) }}" style="display:flex;align-items:center;gap:14px;padding:14px 16px;border:1px solid var(--cream-deep);border-radius:var(--radius-sm);margin-bottom:10px;background:var(--white);text-decoration:none;color:inherit;transition:border-color .2s" onmouseover="this.style.borderColor='var(--rose)'" onmouseout="this.style.borderColor='var(--cream-deep)'">
                        <img src="{{ $expert->profile_image_url }}" style="width:52px;height:52px;border-radius:50%;object-fit:cover" alt="{{ $expert->name }}">
                        <div style="flex:1">
                            <div style="font-weight:700;font-size:.92rem">{{ $expert->name }} <x-level-badge :level="$expert->level" /></div>
                            <div style="font-size:.8rem;color:var(--ink-soft)">{{ $expert->locations->first()?->name_ar }} &middot; ★ {{ number_format($expert->rating_average, 1) }}</div>
                        </div>
                        <i data-lucide="chevron-left" style="width:18px;height:18px;stroke:var(--ink-muted)"></i>
                    </a>
                @endforeach
            @endif
        </div>

        <div style="background:var(--white);border:1px solid var(--cream-deep);border-radius:var(--radius);box-shadow:var(--shadow-card);padding:28px;position:sticky;top:86px">
            <div style="font-size:1.1rem;font-weight:800;margin-bottom:18px">احجزي الباقة</div>
            <div style="text-align:center;padding:16px 0;margin-bottom:16px">
                <small style="font-size:.78rem;color:var(--ink-soft);display:block">يبدأ من</small>
                <div style="font-size:2rem;font-weight:800;color:var(--gold)">{{ number_format($bridalPackage->starting_price) }} جنيه</div>
            </div>
            @if($bridalPackage->includes_trial_session)
                <div style="background:var(--success-bg);border-radius:var(--radius-sm);padding:10px 14px;font-size:.82rem;color:var(--success);font-weight:600;margin-bottom:16px;text-align:center">تشمل جلسة تجربة مسبقة</div>
            @endif
            @php($firstExpert = $experts->first())
            @if($firstExpert)
                <a href="{{ route('booking.service', ['expert' => $firstExpert->id]) }}" class="btn btn-gold btn-full btn-lg" style="margin-bottom:10px">ابدئي حجز الباقة مع خبيرة</a>
            @endif
            <a href="{{ route('experts.index', ['service' => 'bridal']) }}" class="btn btn-outline btn-full">تصفحي خبيرات الباقة</a>
            <a href="{{ route('contact', ['subject' => 'bridal-package-'.$bridalPackage->slug]) }}" class="btn btn-outline btn-full" style="margin-top:10px">طلب استشارة للباقة</a>
        </div>
    </div>
</section>

@if($faqs->isNotEmpty())
<section class="block" style="background:var(--cream)">
    <div class="wrap" style="max-width:780px">
        <x-section-head title="أسئلة شائعة" />
        <div class="faq">
            @foreach($faqs as $faq)
                <div class="faq-item"><div class="faq-q"><span>{{ $faq->question }}</span><i data-lucide="chevron-down"></i></div><div class="faq-a">{{ $faq->answer }}</div></div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
