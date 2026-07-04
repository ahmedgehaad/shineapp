@props(['service'])

<a href="{{ route('services.show', $service) }}" class="svc-card">
    <img src="{{ $service->image_url ?: 'https://images.unsplash.com/photo-1560066984-138dadb4c035?w=600&h=420&fit=crop' }}" alt="{{ $service->name_ar }}" loading="lazy">
    <div class="svc-card-body">
        <h3>{{ $service->name_ar }}</h3>
        @if($service->short_description)
            <p>{{ Str::limit($service->short_description, 80) }}</p>
        @endif
        <span class="svc-price">يبدأ من {{ number_format($service->starting_price) }} جنيه</span>
    </div>
</a>
