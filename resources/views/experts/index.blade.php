@extends('layouts.app')
@section('title', 'الخبيرات | Shine Shop')

@push('styles')
<style>
    .filter-toggle{display:none;margin-bottom:14px}
    .active-filters{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px}
    .filter-chip{display:inline-flex;align-items:center;gap:6px;background:var(--cream);border:1px solid var(--cream-deep);border-radius:999px;padding:6px 10px;font-size:.78rem;font-weight:700;color:var(--ink-soft)}
    @media(max-width:900px){
        .experts-page-layout{display:block!important}
        .filter-sidebar{width:auto!important;position:static!important;margin-bottom:18px;display:none}
        .filter-sidebar.open{display:block}
        .filter-toggle{display:inline-flex}
        .experts-results-grid{grid-template-columns:1fr 1fr!important}
    }
    @media(max-width:560px){.experts-results-grid{grid-template-columns:1fr!important}}
</style>
@endpush

@section('content')
<section class="page-hero">
    <img class="page-hero-img" src="https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?w=1600&h=600&fit=crop" alt="">
    <div class="wrap">
        <x-breadcrumb :items="['الخبيرات' => '']" />
        <h1>خبيرات التجميل</h1>
        <p>اكتشفي خبيرات موثقات بمستويات واضحة، فلتري حسب الخدمة والمنطقة والمستوى.</p>
        <div class="hero-stats">
            <div class="hero-stat"><strong>+{{ \App\Models\Expert::active()->count() * 35 }}</strong><span>خبيرة موثقة</span></div>
            <div class="hero-stat"><strong>4.8</strong><span>متوسط التقييم</span></div>
            <div class="hero-stat"><strong>3</strong><span>مستويات احترافية</span></div>
        </div>
    </div>
</section>

<section class="block">
    <div class="wrap">
        <div class="experts-specialty-tabs" aria-label="تصفية حسب التخصص">
            <a class="specialty-tab {{ request('service') ? '' : 'active' }}" href="{{ route('experts.index', request()->except('service', 'page')) }}">كل التخصصات</a>
            @foreach($services as $svc)
                <a class="specialty-tab {{ request('service') === $svc->slug ? 'active' : '' }}" href="{{ route('experts.index', array_merge(request()->except('page'), ['service' => $svc->slug])) }}">{{ $svc->name_ar }}</a>
            @endforeach
        </div>
        <div class="experts-page-layout" style="display:flex;gap:28px;align-items:flex-start">
            {{-- FILTERS --}}
            <aside class="filter-sidebar" style="width:260px;flex:none;background:var(--white);border:1px solid var(--cream-deep);border-radius:var(--radius);padding:24px;position:sticky;top:86px">
                <form action="{{ route('experts.index') }}" method="GET">
                    <h3 style="font-size:1rem;font-weight:800;margin-bottom:18px">فلتر البحث</h3>

                    <div class="form-group">
                        <label class="form-label">بحث بالاسم</label>
                        <input type="text" name="q" class="form-input" value="{{ request('q') }}" placeholder="اسم الخبيرة...">
                    </div>

                    <div class="form-group">
                        <label class="form-label">الخدمة</label>
                        <select name="service" class="form-select">
                            <option value="">الكل</option>
                            @foreach($services as $svc)
                                <option value="{{ $svc->slug }}" @selected(request('service') === $svc->slug)>{{ $svc->name_ar }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">المنطقة</label>
                        <select name="location" class="form-select">
                            <option value="">الكل</option>
                            @foreach($locations as $loc)
                                <option value="{{ $loc->slug }}" @selected(request('location') === $loc->slug)>{{ $loc->name_ar }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">المستوى</label>
                        <select name="level" class="form-select">
                            <option value="">الكل</option>
                            @foreach($levels as $lvl)
                                <option value="{{ $lvl->key }}" @selected(request('level') === $lvl->key)>{{ $lvl->name_ar }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">نوع الجلسة</label>
                        <select name="delivery_method" class="form-select">
                            <option value="">الكل</option>
                            <option value="home" @selected(request('delivery_method') === 'home')>زيارة منزلية</option>
                            <option value="salon" @selected(request('delivery_method') === 'salon')>في الصالون</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">تاريخ متاح</label>
                        <input type="date" name="date" class="form-input" value="{{ request('date') }}" min="{{ now()->toDateString() }}">
                    </div>

                    <div class="form-group">
                        <label class="form-label">التوافر السريع</label>
                        <select name="availability" class="form-select">
                            <option value="">أي وقت</option>
                            <option value="today" @selected(request('availability') === 'today')>متاح اليوم</option>
                            <option value="week" @selected(request('availability') === 'week')>متاح هذا الأسبوع</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">أقل تقييم</label>
                        <select name="min_rating" class="form-select">
                            <option value="">الكل</option>
                            <option value="4" @selected(request('min_rating') === '4')>4+ نجوم</option>
                            <option value="4.5" @selected(request('min_rating') === '4.5')>4.5+ نجوم</option>
                        </select>
                    </div>

                    <div class="form-row">
                        <div class="form-group"><label class="form-label">من سعر</label><input type="number" name="min_price" class="form-input" value="{{ request('min_price') }}" min="0"></div>
                        <div class="form-group"><label class="form-label">إلى سعر</label><input type="number" name="max_price" class="form-input" value="{{ request('max_price') }}" min="0"></div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">الترتيب</label>
                        <select name="sort" class="form-select">
                            <option value="rating" @selected(request('sort') === 'rating')>الأعلى تقييمًا</option>
                            <option value="bookings" @selected(request('sort') === 'bookings')>الأكثر حجوزات</option>
                            <option value="price_low" @selected(request('sort') === 'price_low')>السعر: الأقل</option>
                            <option value="price_high" @selected(request('sort') === 'price_high')>السعر: الأعلى</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary btn-full">تطبيق الفلتر</button>
                    @if(request()->hasAny(['service', 'location', 'level', 'delivery_method', 'date', 'availability', 'min_rating', 'min_price', 'max_price']))
                        <a href="{{ route('experts.index') }}" class="btn btn-outline btn-full" style="margin-top:8px">إزالة الفلاتر</a>
                    @endif
                </form>
            </aside>

            {{-- RESULTS --}}
            <div style="flex:1">
                <button type="button" class="btn btn-outline filter-toggle" onclick="document.querySelector('.filter-sidebar').classList.toggle('open')"><i data-lucide="sliders-horizontal"></i> الفلاتر</button>
                @php($filterLabels = [
                    'service' => 'الخدمة: '.request('service'),
                    'location' => 'المنطقة: '.request('location'),
                    'level' => 'المستوى: '.request('level'),
                    'delivery_method' => request('delivery_method') === 'home' ? 'زيارة منزلية' : (request('delivery_method') === 'salon' ? 'داخل الصالون' : null),
                    'date' => request('date') ? 'تاريخ: '.request('date') : null,
                    'availability' => request('availability') === 'today' ? 'متاح اليوم' : (request('availability') === 'week' ? 'متاح هذا الأسبوع' : null),
                    'min_rating' => request('min_rating') ? 'تقييم '.request('min_rating').'+' : null,
                    'min_price' => request('min_price') ? 'من '.request('min_price').' جنيه' : null,
                    'max_price' => request('max_price') ? 'حتى '.request('max_price').' جنيه' : null,
                ])
                @if(collect($filterLabels)->filter()->isNotEmpty())
                    <div class="active-filters">
                        @foreach(collect($filterLabels)->filter() as $label)
                            <span class="filter-chip">{{ $label }}</span>
                        @endforeach
                        <a class="filter-chip" href="{{ route('experts.index') }}">مسح الكل</a>
                    </div>
                @endif
                <div class="experts-toolbar">
                    <span class="experts-count">عرض <strong style="color:var(--ink)">{{ $experts->total() }}</strong> خبيرة مناسبة</span>
                    @if(request('service'))
                        <a href="{{ route('experts.index', request()->except('service', 'page')) }}" class="filter-chip">إزالة التخصص</a>
                    @endif
                </div>

                @if($experts->isNotEmpty())
                    <div class="experts-results-grid" style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px">
                        @foreach($experts as $expert)
                            <x-expert-card :expert="$expert" />
                        @endforeach
                    </div>

                    <div style="margin-top:32px">
                        {{ $experts->links() }}
                    </div>
                @else
                    <x-empty-state icon="search" title="لا توجد نتائج" message="جربي تغيير معايير البحث." :action-url="route('experts.index')" action-label="إزالة الفلاتر" />
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
