@props(['items'])

<div class="breadcrumb">
    <a href="{{ route('home') }}">الرئيسية</a>
    @foreach($items as $label => $url)
        <span class="sep">/</span>
        @if($loop->last)
            <span class="crumb-now">{{ $label }}</span>
        @else
            <a href="{{ $url }}">{{ $label }}</a>
        @endif
    @endforeach
</div>
