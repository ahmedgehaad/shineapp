@props(['eyebrow' => null, 'title', 'subtitle' => null])

<div class="section-head">
    @if($eyebrow)
        <span class="eyebrow">{{ $eyebrow }}</span>
    @endif
    <h2>{!! $title !!}</h2>
    @if($subtitle)
        <p>{{ $subtitle }}</p>
    @endif
</div>
