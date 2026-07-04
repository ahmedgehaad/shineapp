@extends('layouts.app')
@section('title', 'قارني الخبيرات | Shine Shop')

@section('content')
<section class="page-hero" style="min-height:200px">
    <img class="page-hero-img" src="https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?w=1600&h=400&fit=crop" alt="">
    <div class="wrap"><h1>قارني الخبيرات</h1><p>اختاري ٢–٣ خبيرات للمقارنة</p></div>
</section>

<section class="block">
    <div class="wrap">
        @if($experts->count() >= 2)
            <div style="display:grid;grid-template-columns:repeat({{ $experts->count() }},1fr);gap:20px">
                @foreach($experts as $expert)
                    <div style="background:var(--white);border:1px solid var(--cream-deep);border-radius:var(--radius);overflow:hidden;box-shadow:var(--shadow-card)">
                        <div style="text-align:center;padding:28px 20px;border-bottom:1px solid var(--cream-deep);background:var(--cream)">
                            <img src="{{ $expert->profile_image_url }}" style="width:80px;height:80px;border-radius:50%;object-fit:cover;border:3px solid var(--gold);margin:0 auto 12px;display:block" alt="">
                            <x-level-badge :level="$expert->level" />
                            <div style="font-weight:800;font-size:1.05rem;margin-top:8px">{{ $expert->name }}</div>
                            <div style="font-size:.82rem;color:var(--ink-soft)">{{ $expert->headline }}</div>
                        </div>
                        <div style="padding:20px">
                            @foreach([
                                ['التقييم', number_format($expert->rating_average, 1) . ' ★ (' . $expert->reviews_count . ')'],
                                ['الحجوزات المكتملة', $expert->completed_bookings_count . '+'],
                                ['يبدأ من', number_format($expert->starting_price) . ' جنيه'],
                                ['المناطق', $expert->locations->pluck('name_ar')->join('، ') ?: ''],
                                ['زيارة منزلية', $expert->is_home_available ? 'متاحة' : 'غير متاحة'],
                            ] as [$label, $value])
                                <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--cream-deep);font-size:.85rem">
                                    <span style="color:var(--ink-muted)">{{ $label }}</span>
                                    <span style="font-weight:700">{{ $value }}</span>
                                </div>
                            @endforeach
                            <div style="margin-top:16px">
                                <a href="{{ route('experts.show', $expert) }}" class="btn btn-primary btn-full btn-sm">عرض الملف</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <x-empty-state icon="columns" title="اختاري خبيرات للمقارنة" message="أضيفي ٢–٣ خبيرات من صفحة الخبيرات للمقارنة بينهم." :action-url="route('experts.index')" action-label="تصفحي الخبيرات" />
        @endif
    </div>
</section>
@endsection
