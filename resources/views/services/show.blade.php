@extends('layouts.app')
@section('title', $service->name_ar . ' | Shine Shop')
@section('meta_description', Str::limit(strip_tags($service->description ?: $service->short_description ?: 'احجزي '.$service->name_ar.' مع خبيرات موثقات في Shine Shop'), 155))
@section('og_image', $service->image_url)

@section('content')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    'name' => $service->name_ar,
    'description' => $service->description ?: $service->short_description,
    'provider' => ['@type' => 'Organization', 'name' => 'Shine Shop'],
    'offers' => [
        '@type' => 'AggregateOffer',
        'lowPrice' => (float) $service->starting_price,
        'priceCurrency' => 'EGP',
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
</script>
<section class="page-hero">
    @if($service->image_url)<img class="page-hero-img" src="{{ $service->image_url }}" alt="">@endif
    <div class="wrap">
        <x-breadcrumb :items="['الخدمات' => route('services.index'), $service->name_ar => '']" />
        <h1>{{ $service->name_ar }}</h1>
        @if($service->short_description)<p>{{ $service->short_description }}</p>@endif
        <div style="display:flex;gap:16px;margin-top:14px;flex-wrap:wrap;font-size:.88rem;color:var(--ink-soft)">
            <span>يبدأ من <strong style="color:var(--ink)">{{ number_format($service->starting_price) }} جنيه</strong></span>
            @if($service->duration_label)<span>{{ $service->duration_label }}</span>@endif
            @if($service->is_home_available)<span style="color:var(--success)">زيارة منزلية متاحة</span>@endif
        </div>
    </div>
</section>

<section class="block">
    <div class="wrap" style="display:grid;grid-template-columns:1fr 360px;gap:36px;align-items:start">
        <div>
            {{-- Tabs --}}
            <div class="tabs-nav" data-tabs="svc">
                <button class="tab-btn active" data-tab="experts">الخبيرات المتاحة</button>
                <button class="tab-btn" data-tab="about">عن الخدمة</button>
                <button class="tab-btn" data-tab="faq">أسئلة شائعة</button>
            </div>

            <div class="tab-panel active" data-panel="experts">
                @if($service->experts->isNotEmpty())
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-top:20px">
                        @foreach($service->experts as $expert)
                            <div>
                                <x-expert-card :expert="$expert" />
                                <a href="{{ route('booking.service', ['expert' => $expert->id, 'service' => $service->id]) }}" class="btn btn-primary btn-full btn-sm" style="margin-top:8px">احجزي هذه الخدمة</a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <x-empty-state icon="users" title="لا توجد خبيرات حاليًا" message="سنضيف خبيرات لهذه الخدمة قريبًا." />
                @endif
            </div>

            <div class="tab-panel" data-panel="about">
                <div style="padding:20px 0;color:var(--ink-soft);line-height:1.8;font-size:.95rem">
                    {!! nl2br(e($service->description)) !!}
                </div>
                <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-top:12px">
                    <div style="background:var(--white);border:1px solid var(--cream-deep);border-radius:var(--radius-sm);padding:14px"><strong>قبل الحجز</strong><p style="font-size:.82rem;color:var(--ink-soft);line-height:1.6;margin-top:6px">راجعي صور الأعمال والتقييمات وسياسة الإلغاء في ملف الخبيرة.</p></div>
                    <div style="background:var(--white);border:1px solid var(--cream-deep);border-radius:var(--radius-sm);padding:14px"><strong>طرق التنفيذ</strong><p style="font-size:.82rem;color:var(--ink-soft);line-height:1.6;margin-top:6px">اختاري زيارة منزلية أو داخل الصالون حسب توافر الخبيرة والخدمة.</p></div>
                    <div style="background:var(--white);border:1px solid var(--cream-deep);border-radius:var(--radius-sm);padding:14px"><strong>الدفع</strong><p style="font-size:.82rem;color:var(--ink-soft);line-height:1.6;margin-top:6px">يظهر المقدم والمتبقي بوضوح قبل تأكيد الحجز.</p></div>
                </div>
            </div>

            <div class="tab-panel" data-panel="faq">
                @if($faqs->isNotEmpty())
                    <div class="faq" style="margin-top:16px">
                        @foreach($faqs as $faq)
                            <div class="faq-item">
                                <div class="faq-q"><span>{{ $faq->question }}</span><i data-lucide="chevron-down"></i></div>
                                <div class="faq-a">{{ $faq->answer }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- Sidebar --}}
        <div style="background:var(--white);border:1px solid var(--cream-deep);border-radius:var(--radius);padding:24px;box-shadow:var(--shadow-card);position:sticky;top:86px">
            <h3 style="font-size:1rem;font-weight:800;margin-bottom:16px">{{ $service->name_ar }}</h3>
            @if($service->options->isNotEmpty())
                <div style="margin-bottom:16px">
                    @foreach($service->options as $option)
                        <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--cream-deep);font-size:.88rem">
                            <span>{{ $option->name_ar }}</span>
                            <span style="font-weight:700">{{ number_format($option->price) }} جنيه</span>
                        </div>
                    @endforeach
                </div>
            @endif
            <a href="{{ route('experts.index', ['service' => $service->slug]) }}" class="btn btn-primary btn-full btn-lg">ابحثي عن خبيرة</a>
        </div>
    </div>
</section>

{{-- Related --}}
@if($related->isNotEmpty())
<section class="block" style="background:var(--cream)">
    <div class="wrap">
        <x-section-head title="خدمات مشابهة" />
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px">
            @foreach($related as $svc)
                <x-service-card :service="$svc" />
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
