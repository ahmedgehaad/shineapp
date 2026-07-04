@props(['expert'])

@php
    $badgeClass = str_replace('level-', '', $expert->level->badge_class);
    $nextSlot = $expert->availabilitySlots?->where('status', 'available')->where('starts_at', '>', now())->sortBy('starts_at')->first();
@endphp

<div class="expert-card card-{{ $badgeClass }}">
    <div class="ec-photo">
        <img src="{{ $expert->profile_image_url ?: 'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?w=600&h=700&fit=crop' }}" alt="{{ $expert->name }}" loading="lazy">
        <div class="ec-rate"><span class="star">★</span> {{ number_format($expert->rating_average, 1) }} <span style="color:var(--ink-soft);font-weight:400">({{ $expert->reviews_count }})</span></div>
        <div class="ec-verified">✓</div>
    </div>
    <div class="ec-body">
        <div class="ec-level-row"><x-level-badge :level="$expert->level" /></div>
        <div class="ec-name">{{ $expert->name }}</div>
        <div class="ec-spec">{{ $expert->headline }}</div>
        <div class="ec-loc-row">
            @if($expert->relationLoaded('locations') && $expert->locations->isNotEmpty())
                <span class="ec-loc">{{ $expert->locations->first()->name_ar }}</span>
            @endif
            @if($expert->is_home_available)<span class="visit-badge badge-home">منزلي</span>@endif
            @if($expert->is_salon_available)<span class="visit-badge badge-salon">صالون</span>@endif
        </div>
        @if($nextSlot)
            <div class="ec-slot"><span class="slot-dot"></span><span>أقرب موعد:</span><b>{{ $nextSlot->starts_at->translatedFormat('l g:i A') }}</b></div>
        @endif
        <div class="ec-foot">
            <div class="ec-price"><small>يبدأ من</small><b>{{ number_format($expert->starting_price) }} <span>جنيه</span></b></div>
            <a href="{{ route('experts.show', $expert) }}" class="ec-btn">عرض الملف ←</a>
        </div>
    </div>
</div>
