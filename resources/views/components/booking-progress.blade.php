@props(['step' => 1])

<div class="booking-progress" aria-label="خطوات الحجز">
    @foreach([1 => 'الخدمة', 2 => 'الموعد', 3 => 'المكان', 4 => 'التأكيد'] as $num => $label)
        <div class="bp-step {{ $num < $step ? 'done' : '' }} {{ $num === $step ? 'active' : '' }}">
            <span class="bp-num">
                @if($num < $step)
                    <i data-lucide="check" style="width:14px;height:14px;stroke:#fff"></i>
                @else
                    {{ ['١', '٢', '٣', '٤'][$num - 1] }}
                @endif
            </span>
            <span class="bp-label">{{ $label }}</span>
        </div>
        @unless($loop->last)
            <div class="bp-line {{ $num < $step ? 'done' : '' }}"></div>
        @endunless
    @endforeach
</div>
