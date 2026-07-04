@extends('layouts.app')
@section('title', 'المفضلة | Shine Shop')

@section('content')
<section class="page-hero" style="min-height:200px">
    <img class="page-hero-img" src="https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?w=1600&h=400&fit=crop" alt="">
    <div class="wrap">
        <h1>خبيراتي المفضلة</h1>
        <p>{{ $favorites->count() }} خبيرات محفوظات</p>
    </div>
</section>

<section class="block">
    <div class="wrap">
        @if($favorites->isNotEmpty())
            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px">
                @foreach($favorites as $expert)
                    <div style="position:relative">
                        <x-expert-card :expert="$expert" />
                        <form method="POST" action="{{ route('favorites.toggle', $expert) }}" style="position:absolute;top:12px;left:12px;z-index:5">
                            @csrf
                            <button type="submit" style="width:34px;height:34px;border-radius:50%;background:rgba(255,255,255,.9);border:none;cursor:pointer;display:flex;align-items:center;justify-content:center" title="إزالة من المفضلة">
                                <i data-lucide="heart" style="width:16px;height:16px;stroke:var(--rose-deep);fill:var(--rose-deep)"></i>
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        @else
            <x-empty-state icon="heart" title="لا توجد خبيرات في المفضلة" message="تصفحي الخبيرات واضغطي على القلب لحفظها هنا." :action-url="route('experts.index')" action-label="تصفحي الخبيرات" />
        @endif
    </div>
</section>
@endsection
