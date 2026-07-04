@props(['icon' => 'inbox', 'title', 'message' => null, 'actionUrl' => null, 'actionLabel' => null])

<div class="empty-state" style="text-align:center;padding:60px 20px">
    <i data-lucide="{{ $icon }}" style="width:52px;height:52px;stroke:var(--cream-deep);display:block;margin:0 auto 16px"></i>
    <h3 style="font-size:1.1rem;font-weight:800;margin-bottom:8px">{{ $title }}</h3>
    @if($message)
        <p style="font-size:.88rem;color:var(--ink-soft);margin-bottom:20px">{{ $message }}</p>
    @endif
    @if($actionUrl)
        <a href="{{ $actionUrl }}" class="btn btn-primary">{{ $actionLabel }}</a>
    @endif
</div>
