<a href="{{ route('account.bookings.show', $booking) }}" class="booking-list-card">
    <div class="booking-list-card-inner">
        <div class="booking-list-accent {{ $statusClass }}"></div>
        <img src="{{ $booking->expert->profile_image_url }}" style="width:52px;height:52px;border-radius:50%;object-fit:cover;flex:none" alt="">
        <div class="booking-list-card-main">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:4px;flex-wrap:wrap">
                <span style="font-weight:800;font-size:.95rem">{{ $booking->service->name_ar }}</span>
                <span style="font-size:.72rem;font-weight:700;padding:3px 10px;border-radius:100px;{{ $statusClass === 'upcoming' ? 'background:rgba(199,123,123,.15);color:var(--rose-deep)' : ($statusClass === 'completed' ? 'background:var(--success-bg);color:var(--success)' : 'background:var(--cream-deep);color:var(--ink-muted)') }}">{{ $statusLabel }}</span>
            </div>
            <div style="font-size:.82rem;color:var(--ink-soft);margin-bottom:5px">{{ $booking->expert->name }} &middot; <x-level-badge :level="$booking->expert->level" /></div>
            <div class="booking-list-meta">
                <span><i data-lucide="calendar" style="width:13px;height:13px;stroke:currentColor"></i>{{ $booking->appointment_starts_at->translatedFormat('l j F Y') }} &middot; {{ $booking->appointment_starts_at->format('H:i') }}</span>
                <span><i data-lucide="hash" style="width:13px;height:13px;stroke:currentColor"></i>{{ $booking->booking_reference }}</span>
            </div>
        </div>
        <i data-lucide="chevron-left" style="width:18px;height:18px;stroke:var(--ink-muted);flex:none"></i>
    </div>
</a>
