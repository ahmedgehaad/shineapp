@extends('layouts.app')
@section('title', 'الخدمات | Shine Shop')

@section('content')
<section class="page-hero">
    <img class="page-hero-img" src="https://images.unsplash.com/photo-1560066984-138dadb4c035?w=1600&h=600&fit=crop" alt="">
    <div class="wrap">
        <x-breadcrumb :items="['الخدمات' => '']" />
        <h1>خدمات التجميل</h1>
        <p>اكتشفي خدمات متنوعة من ميك أب وشعر وأظافر وعناية بالبشرة، من خبيرات موثقات في مصر.</p>
    </div>
</section>

<section class="block">
    <div class="wrap">
        @foreach($categories as $category)
            @if($category->services->isNotEmpty())
                <div style="margin-bottom:48px">
                    <h2 style="font-size:1.3rem;font-weight:800;margin-bottom:20px;padding-bottom:12px;border-bottom:2px solid var(--cream-deep)">{{ $category->name_ar }}</h2>
                    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px">
                        @foreach($category->services as $service)
                            <x-service-card :service="$service" />
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach
    </div>
</section>
@endsection
