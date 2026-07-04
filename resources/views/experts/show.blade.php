@extends('layouts.app')
@section('title', $expert->name . ' | Shine Shop')
@section('meta_description', Str::limit(strip_tags($expert->bio ?: $expert->headline ?: 'احجزي مع '.$expert->name.' على Shine Shop'), 155))
@section('og_image', $expert->profile_image_url)

@push('styles')
<style>
.profile-hero{background:var(--ink);padding:70px 0 40px;color:#fff;position:relative}
.profile-hero::before{content:'';position:absolute;inset:0;background:radial-gradient(ellipse at 50% 0%,rgba(184,145,90,.12),transparent 60%)}
.profile-photo{width:130px;height:130px;border-radius:50%;object-fit:cover;border:4px solid var(--gold);flex:none}
.profile-layout{display:grid;grid-template-columns:1fr 340px;gap:32px;align-items:start}
.portfolio-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}
.portfolio-grid img{width:100%;aspect-ratio:1;object-fit:cover;border-radius:var(--radius-sm);cursor:pointer;transition:transform .3s}
.portfolio-grid img:hover{transform:scale(1.03)}
.book-panel{background:var(--white);border:1px solid var(--cream-deep);border-radius:var(--radius);box-shadow:var(--shadow-card);padding:24px;position:sticky;top:86px}
@media(max-width:900px){.profile-layout{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BeautySalon',
    'name' => $expert->name,
    'image' => $expert->profile_image_url,
    'description' => $expert->bio,
    'aggregateRating' => [
        '@type' => 'AggregateRating',
        'ratingValue' => (float) $expert->rating_average,
        'reviewCount' => (int) $expert->reviews_count,
    ],
    'areaServed' => $expert->locations->pluck('name_ar')->values(),
    'url' => route('experts.show', $expert),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
</script>
<section class="profile-hero">
    <div class="wrap" style="position:relative;z-index:2">
        <x-breadcrumb :items="['الخبيرات' => route('experts.index'), $expert->name => '']" />

        <div style="display:flex;align-items:center;gap:24px;margin-top:24px;flex-wrap:wrap">
            <img class="profile-photo" src="{{ $expert->profile_image_url }}" alt="{{ $expert->name }}">
            <div>
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px">
                    <x-level-badge :level="$expert->level" />
                </div>
                <h1 style="font-size:1.8rem;font-weight:800;margin-bottom:4px">{{ $expert->name }}</h1>
                <div style="font-size:.92rem;color:rgba(255,255,255,.7)">{{ $expert->headline }}</div>
                <div style="display:flex;gap:16px;margin-top:10px;flex-wrap:wrap;font-size:.88rem">
                    <span style="display:flex;align-items:center;gap:5px"><span style="color:#FFB800">★</span> <strong>{{ number_format($expert->rating_average, 1) }}</strong> <span style="color:rgba(255,255,255,.5)">({{ $expert->reviews_count }})</span></span>
                    <span style="color:rgba(255,255,255,.5)">{{ $expert->completed_bookings_count }}+ حجز</span>
                    @if($expert->locations->isNotEmpty())
                        <span style="color:rgba(255,255,255,.5)">{{ $expert->locations->pluck('name_ar')->join('، ') }}</span>
                    @endif
                </div>
            {{-- Favorite + Share --}}
            <div style="display:flex;gap:10px;margin-top:16px;margin-right:auto;align-items:center">
                @auth
                    <form method="POST" action="{{ route('favorites.toggle', $expert) }}">
                        @csrf
                        <button type="submit" class="fav-btn {{ auth()->user()->hasFavorited($expert) ? 'active' : '' }}" title="{{ auth()->user()->hasFavorited($expert) ? 'إزالة من المفضلة' : 'إضافة للمفضلة' }}">
                            <i data-lucide="heart"></i>
                        </button>
                    </form>
                @endauth
                <div class="share-btns">
                    <a href="https://wa.me/?text={{ urlencode($expert->name . ' - Shine Shop ' . url()->current()) }}" target="_blank" class="share-btn"><i data-lucide="message-circle"></i>واتساب</a>
                    <button class="share-btn" onclick="navigator.clipboard.writeText('{{ url()->current() }}');this.textContent='تم النسخ'"><i data-lucide="link"></i>نسخ الرابط</button>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="block">
    <div class="wrap">
        <div class="profile-layout">
            <div>
                {{-- Tabs --}}
                <div class="tabs-nav" data-tabs="profile">
                    @if($expert->vendorSetting?->show_portfolio_on_profile ?? true)
                        <button class="tab-btn active" data-tab="portfolio">الأعمال</button>
                    @endif
                    @if($expert->vendorSetting?->show_reviews_on_profile ?? true)
                        <button class="tab-btn {{ !($expert->vendorSetting?->show_portfolio_on_profile ?? true) ? 'active' : '' }}" data-tab="reviews">التقييمات</button>
                    @endif
                    <button class="tab-btn" data-tab="about">عن الخبيرة</button>
                    @php($visibleStaff = $expert->staff->where('show_on_profile', true)->where('is_active', true))
                    @if(($expert->vendorSetting?->show_staff_on_profile ?? true) && $visibleStaff->isNotEmpty())
                        <button class="tab-btn" data-tab="team">الفريق</button>
                    @endif
                    @if($expert->vendorSetting?->show_prices_on_profile ?? true)
                        <button class="tab-btn" data-tab="services">الخدمات والأسعار</button>
                    @endif
                </div>

                {{-- Portfolio --}}
                @if($expert->vendorSetting?->show_portfolio_on_profile ?? true)
                <div class="tab-panel active" data-panel="portfolio">
                    @if($expert->portfolioItems->isNotEmpty())
                        <div class="portfolio-grid" style="margin-top:16px">
                            @foreach($expert->portfolioItems as $item)
                                <img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy" class="gallery-img">
                            @endforeach
                        </div>
                    @else
                        <x-empty-state icon="image" title="لا توجد أعمال حاليًا" />
                    @endif
                </div>
                @endif

                {{-- Reviews --}}
                @if($expert->vendorSetting?->show_reviews_on_profile ?? true)
                <div class="tab-panel {{ !($expert->vendorSetting?->show_portfolio_on_profile ?? true) ? 'active' : '' }}" data-panel="reviews">
                    <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:16px">
                        <button type="button" class="tab-btn active" data-review-filter="all">كل التقييمات</button>
                        @foreach($expert->services->take(6) as $svc)
                            <button type="button" class="tab-btn" data-review-filter="service-{{ $svc->id }}">{{ $svc->pivot->custom_name ?: $svc->name_ar }}</button>
                        @endforeach
                    </div>
                    @foreach($expert->reviews as $review)
                        <div class="review-card" data-review-service="service-{{ $review->service_id }}" style="background:var(--white);border:1px solid var(--cream-deep);border-radius:var(--radius-sm);padding:18px;margin-top:14px">
                            <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px">
                                <div>
                                    <div style="font-weight:700;font-size:.88rem">{{ $review->customer_name }}</div>
                                    <div style="font-size:.75rem;color:var(--ink-muted)">{{ $review->service?->name_ar }} · {{ $review->is_verified ? 'تقييم موثق' : 'تقييم' }} · {{ $review->reviewed_at?->translatedFormat('F Y') }}</div>
                                </div>
                                <div style="margin-right:auto;color:#FFB800;font-size:.9rem">
                                    @for($i = 0; $i < floor($review->rating); $i++) ★ @endfor
                                </div>
                            </div>
                            <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:8px">
                                <span style="background:var(--cream);border-radius:999px;padding:4px 9px;font-size:.72rem">الخدمة {{ number_format($review->service_rating ?: $review->rating, 1) }}</span>
                                <span style="background:var(--cream);border-radius:999px;padding:4px 9px;font-size:.72rem">الالتزام {{ number_format($review->punctuality_rating ?: $review->rating, 1) }}</span>
                                <span style="background:var(--cream);border-radius:999px;padding:4px 9px;font-size:.72rem">النظافة {{ number_format($review->cleanliness_rating ?: $review->rating, 1) }}</span>
                            </div>
                            <p style="font-size:.88rem;color:var(--ink-soft);line-height:1.7">{{ $review->comment }}</p>
                        </div>
                    @endforeach
                </div>
                @endif

                {{-- About --}}
                <div class="tab-panel {{ !($expert->vendorSetting?->show_portfolio_on_profile ?? true) && !($expert->vendorSetting?->show_reviews_on_profile ?? true) ? 'active' : '' }}" data-panel="about">
                    <div style="padding:20px 0;line-height:1.8;color:var(--ink-soft)">
                        {!! nl2br(e($expert->bio)) !!}
                    </div>
                    @php($publicSocialLinks = $expert->socialLinks->where('is_public', true))
                    @if(($expert->vendorSetting?->show_social_links_on_profile ?? true) && $publicSocialLinks->isNotEmpty())
                        <h4 style="font-weight:800;margin:20px 0 10px">قنوات التواصل الرسمية</h4>
                        <div style="display:flex;gap:8px;flex-wrap:wrap">
                            @foreach($publicSocialLinks as $link)
                                <a href="{{ $link->url }}" target="_blank" rel="noopener" style="background:var(--cream-deep);padding:7px 14px;border-radius:100px;font-size:.82rem;text-decoration:none;color:var(--ink)">{{ $link->platform }}</a>
                            @endforeach
                        </div>
                    @endif
                    @if($expert->locations->isNotEmpty())
                        <h4 style="font-weight:800;margin:20px 0 10px">مناطق العمل</h4>
                        <div style="display:flex;gap:8px;flex-wrap:wrap">
                            @foreach($expert->locations as $loc)
                                <span style="background:var(--cream-deep);padding:5px 14px;border-radius:100px;font-size:.82rem">{{ $loc->name_ar }}</span>
                            @endforeach
                        </div>
                    @endif
                    @if($expert->vendorSetting?->working_hours)
                        <h4 style="font-weight:800;margin:20px 0 10px">ساعات العمل</h4>
                        <div style="display:grid;gap:6px">
                            @foreach($expert->vendorSetting->working_hours as $day => $hours)
                                <div style="background:var(--cream);border-radius:var(--radius-sm);padding:8px 12px;font-size:.84rem">{{ $day }} · {{ is_array($hours) ? collect($hours)->join(' - ') : $hours }}</div>
                            @endforeach
                        </div>
                    @endif
                    @if($expert->vendorSetting?->cancellation_policy)
                        <h4 style="font-weight:800;margin:20px 0 10px">سياسة الإلغاء</h4>
                        <p style="font-size:.88rem;color:var(--ink-soft);line-height:1.7">{{ $expert->vendorSetting->cancellation_policy }}</p>
                    @endif
                </div>

                @if(($expert->vendorSetting?->show_staff_on_profile ?? true) && $visibleStaff->isNotEmpty())
                    <div class="tab-panel" data-panel="team">
                        <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:12px;margin-top:16px">
                            @foreach($visibleStaff as $member)
                                <div style="background:var(--white);border:1px solid var(--cream-deep);border-radius:var(--radius-sm);padding:16px">
                                    <strong style="display:block">{{ $member->name }}</strong>
                                    <span style="display:block;color:var(--gold);font-size:.82rem;font-weight:700;margin:4px 0">{{ $member->role_title }}</span>
                                    @if($member->specialties)
                                        <p style="font-size:.8rem;color:var(--ink-muted);margin:0 0 8px">{{ collect($member->specialties)->join('، ') }}</p>
                                    @endif
                                    @if($member->bio)
                                        <p style="font-size:.84rem;color:var(--ink-soft);line-height:1.6;margin:0">{{ $member->bio }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Services & Prices --}}
                @if($expert->vendorSetting?->show_prices_on_profile ?? true)
                <div class="tab-panel" data-panel="services">
                    <div style="margin-top:16px">
                        @foreach($expert->services as $svc)
                            <div style="display:grid;grid-template-columns:1fr auto;gap:14px;align-items:center;padding:14px 0;border-bottom:1px solid var(--cream-deep)">
                                <div style="display:flex;gap:12px;align-items:center">
                                    @if($svc->pivot->image_path)
                                        <img src="{{ asset('storage/'.$svc->pivot->image_path) }}" alt="{{ $svc->pivot->custom_name ?: $svc->name_ar }}" style="width:58px;height:58px;border-radius:var(--radius-sm);object-fit:cover">
                                    @endif
                                    <div>
                                        <div style="font-weight:700;font-size:.92rem">{{ $svc->pivot->custom_name ?: $svc->name_ar }}</div>
                                        <div style="font-size:.78rem;color:var(--ink-muted)">{{ $svc->pivot->duration_minutes }} دقيقة · تجهيز {{ $svc->pivot->prep_minutes ?? 0 }}د · تنظيف {{ $svc->pivot->cleanup_minutes ?? 0 }}د{{ $svc->pivot->included_items ? ' · '.$svc->pivot->included_items : '' }}</div>
                                        @if($svc->pivot->custom_description)
                                            <p style="margin:5px 0 0;font-size:.78rem;color:var(--ink-soft);line-height:1.5">{{ $svc->pivot->custom_description }}</p>
                                        @endif
                                        @if($svc->pivot->before_care_notes || $svc->pivot->after_care_notes || $svc->pivot->cancellation_policy)
                                            <p style="margin:5px 0 0;font-size:.76rem;color:var(--ink-muted);line-height:1.5">{{ $svc->pivot->before_care_notes ?: $svc->pivot->after_care_notes ?: $svc->pivot->cancellation_policy }}</p>
                                        @endif
                                    </div>
                                </div>
                                <div style="text-align:left">
                                    <div style="font-size:1.05rem;font-weight:700">{{ number_format($svc->pivot->price) }} جنيه</div>
                                    @if($svc->pivot->home_price)<small style="display:block;color:var(--ink-muted)">منزلي {{ number_format($svc->pivot->home_price) }} جنيه</small>@endif
                                    <a href="{{ route('booking.service', ['expert' => $expert->id, 'service' => $svc->id]) }}" class="btn btn-primary btn-sm" style="margin-top:8px">احجزي هذه الخدمة</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            {{-- Booking Panel --}}
            <div class="book-panel">
                <div style="text-align:center;margin-bottom:16px">
                    <div style="font-size:1.8rem;font-weight:800;color:var(--gold)">{{ number_format($expert->starting_price) }} <span style="font-size:.85rem;font-weight:400;color:var(--ink-soft)">جنيه</span></div>
                    <div style="font-size:.82rem;color:var(--ink-muted)">يبدأ من</div>
                </div>

                @if($expert->availabilitySlots->isNotEmpty())
                    <div style="margin-bottom:16px">
                        <div style="font-size:.85rem;font-weight:700;margin-bottom:10px">أقرب المواعيد المتاحة</div>
                        @foreach($expert->availabilitySlots->take(3) as $slot)
                            <div style="display:flex;align-items:center;justify-content:space-between;padding:8px 12px;background:var(--cream);border-radius:var(--radius-sm);margin-bottom:6px;font-size:.82rem">
                                <span>{{ $slot->starts_at->translatedFormat('l j F') }}</span>
                                <span style="font-weight:700">{{ $slot->starts_at->format('H:i') }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif

                <a href="{{ route('booking.service', ['expert' => $expert->id]) }}" class="btn btn-gold btn-full btn-lg">احجزي موعدًا</a>
            </div>
        </div>
    </div>
</section>

{{-- Similar --}}
@if($similar->isNotEmpty())
<section class="block" style="background:var(--cream)">
    <div class="wrap">
        <x-section-head title="خبيرات مشابهة" />
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px">
            @foreach($similar as $sim)
                <x-expert-card :expert="$sim" />
            @endforeach
        </div>
    </div>
</section>
@endif

@if($recentlyViewed->isNotEmpty())
<section class="block">
    <div class="wrap">
        <x-section-head title="شاهدتِ مؤخرًا" />
        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:18px">
            @foreach($recentlyViewed as $rv)
                <x-expert-card :expert="$rv" />
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-review-filter]').forEach(function (button) {
        button.addEventListener('click', function () {
            var filter = button.dataset.reviewFilter;
            document.querySelectorAll('[data-review-filter]').forEach(function (btn) { btn.classList.remove('active'); });
            button.classList.add('active');
            document.querySelectorAll('[data-review-service]').forEach(function (card) {
                card.style.display = filter === 'all' || card.dataset.reviewService === filter ? '' : 'none';
            });
        });
    });
});
</script>
@endpush
