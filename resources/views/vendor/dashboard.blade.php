@extends('layouts.vendor')
@section('page_title', 'مساحة العمل اليومية')

@php
    $money = fn ($value) => number_format((float) $value).' جنيه';
    $bookingStatusLabel = [
        'pending_confirmation' => 'جديدة',
        'confirmed' => 'مؤكدة',
        'completed' => 'مكتملة',
        'cancelled' => 'ملغاة',
    ];
@endphp

@push('styles')
<style>
    .vd-content{max-width:1180px;margin:0 auto}
    .workspace-hero{background:#fff;border:1px solid var(--cream-deep);border-right:4px solid var(--gold);border-radius:8px;padding:16px 18px;margin-bottom:14px;display:grid;grid-template-columns:1fr auto;gap:18px;align-items:center}
    .workspace-hero h2{font-size:1.28rem;font-weight:900;margin:4px 0;color:var(--ink)}
    .workspace-hero p{color:var(--ink-muted);line-height:1.7;margin:0;max-width:620px;font-size:.9rem}
    .workspace-hero .eyebrow{color:var(--gold);font-size:.76rem;font-weight:900}
    .hero-action{min-width:210px;text-align:right}
    .hero-action strong{display:block;font-size:.88rem;margin-bottom:4px;color:var(--ink)}
    .hero-action span{display:block;color:var(--ink-muted);font-size:.76rem;line-height:1.5;margin-bottom:10px;max-width:240px}
    .action-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:10px;margin-bottom:14px}
    .action-card{background:#fff;border:1px solid var(--cream-deep);border-radius:8px;padding:13px;display:flex;gap:10px;align-items:flex-start;text-decoration:none;color:inherit;min-height:92px}
    .action-card:hover{border-color:rgba(184,145,90,.55);box-shadow:0 8px 20px rgba(43,33,29,.05)}
    .action-icon{width:34px;height:34px;border-radius:8px;display:flex;align-items:center;justify-content:center;flex:none}
    .action-icon svg{width:18px;height:18px}
    .action-card.danger .action-icon{background:rgba(199,123,123,.14);color:var(--rose-deep)}
    .action-card.warning .action-icon{background:rgba(184,145,90,.16);color:var(--gold)}
    .action-card.info .action-icon{background:rgba(72,103,126,.12);color:#48677E}
    .action-card.success .action-icon{background:rgba(42,123,46,.12);color:var(--success)}
    .action-card h3{font-size:.86rem;font-weight:900;margin:0 0 4px}
    .action-card p{font-size:.76rem;color:var(--ink-soft);line-height:1.5;margin:0 0 8px}
    .action-card .link{font-size:.78rem;font-weight:800;color:var(--rose-deep)}
    .stat-context{display:flex;align-items:center;gap:6px;margin-top:8px;font-size:.73rem;color:var(--ink-muted)}
    .trend-up{color:var(--success);font-weight:800}
    .trend-warn{color:var(--rose-deep);font-weight:800}
    .salon-os{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin-bottom:16px}
    .salon-os a{background:#fff;border:1px solid var(--cream-deep);border-radius:8px;padding:14px;text-decoration:none;color:inherit;display:flex;gap:10px;align-items:flex-start;min-height:92px}
    .salon-os a:hover{border-color:var(--gold);box-shadow:0 8px 20px rgba(43,33,29,.05)}
    .salon-os i{width:20px;height:20px;stroke:var(--gold);flex:none;margin-top:2px}
    .salon-os strong{display:block;font-size:.86rem;font-weight:900;margin-bottom:4px}
    .salon-os span{display:block;font-size:.75rem;color:var(--ink-muted);line-height:1.45}
    .workspace-grid{display:grid;grid-template-columns:minmax(0,1.25fr) minmax(320px,.85fr);gap:14px}
    .timeline{padding:8px 20px 18px}
    .timeline-item{display:grid;grid-template-columns:64px 1fr;gap:12px;position:relative;padding:12px 0}
    .timeline-item:not(:last-child)::after{content:"";position:absolute;right:31px;top:45px;bottom:-10px;width:1px;background:var(--cream-deep)}
    .timeline-time{width:62px;height:34px;border-radius:10px;background:var(--cream);display:flex;align-items:center;justify-content:center;font-weight:900;color:var(--ink)}
    .timeline-body{background:#fff;border:1px solid var(--cream-deep);border-radius:12px;padding:12px}
    .timeline-body strong{display:block;font-size:.9rem;margin-bottom:3px}
    .timeline-body span{font-size:.78rem;color:var(--ink-muted)}
    .mini-list{display:flex;flex-direction:column;gap:10px}
    .mini-row{display:flex;justify-content:space-between;gap:12px;align-items:center;padding:10px 0;border-bottom:1px solid var(--cream-deep)}
    .mini-row:last-child{border-bottom:0}
    .funnel-row{display:grid;grid-template-columns:80px 1fr 44px;gap:10px;align-items:center;margin-bottom:12px}
    .funnel-bar{height:10px;border-radius:99px;background:var(--cream-deep);overflow:hidden}
    .funnel-fill{height:100%;border-radius:99px;min-width:6px}
    .health-ring{width:82px;height:82px;border-radius:50%;display:grid;place-items:center;background:conic-gradient(var(--gold) calc(var(--score) * 1%), var(--cream-deep) 0);position:relative;flex:none}
    .health-ring::after{content:"";position:absolute;inset:8px;background:#fff;border-radius:50%}
    .health-ring span{position:relative;z-index:1;font-weight:900}
    .check-row{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:8px 0;border-bottom:1px solid var(--cream-deep);font-size:.84rem}
    .check-row:last-child{border-bottom:0}
    .check-state{font-size:.72rem;font-weight:900;padding:3px 9px;border-radius:99px}
    .check-state.done{background:rgba(42,123,46,.1);color:var(--success)}
    .check-state.todo{background:rgba(184,145,90,.14);color:var(--gold)}
    .empty-designed{text-align:center;padding:34px 18px;color:var(--ink-muted)}
    .empty-designed svg{width:38px;height:38px;stroke:var(--gold);margin-bottom:10px}
    @media(max-width:1100px){.workspace-hero,.workspace-grid{grid-template-columns:1fr}.salon-os{grid-template-columns:1fr 1fr}.action-grid{grid-template-columns:1fr}.vd-stats{grid-template-columns:1fr 1fr}}
    @media(max-width:560px){.workspace-hero{padding:18px}.workspace-hero h2{font-size:1.25rem}.salon-os{grid-template-columns:1fr}.vd-stats{grid-template-columns:1fr}.timeline-item{grid-template-columns:54px 1fr}.timeline-time{width:52px}}
</style>
@endpush

@section('content')
<section class="workspace-hero">
    <div>
        <div class="eyebrow">صباح الخير</div>
        <h2>{{ $expert->name }}، ما الإجراء المطلوب الآن؟</h2>
        <p>ابدأ بالإجراء الأعلى أولوية، ثم راجع جدول اليوم والتنبيهات. الهدف أن تكون الحجوزات والمواعيد والمخزون واضحة من أول نظرة.</p>
    </div>
    <div class="hero-action">
        <strong>{{ $primaryAction['title'] }}</strong>
        <span>{{ $primaryAction['body'] }}</span>
        <a href="{{ $primaryAction['url'] }}" class="btn btn-primary btn-sm">{{ $primaryAction['cta'] }}</a>
    </div>
</section>

<div class="action-grid" aria-label="قائمة الإجراءات اليومية">
    @foreach($actionQueue as $action)
        <a href="{{ $action['url'] }}" class="action-card {{ $action['type'] }}">
            <span class="action-icon"><i data-lucide="{{ $action['icon'] }}"></i></span>
            <span>
                <h3>{{ $action['title'] }}</h3>
                <p>{{ $action['body'] }}</p>
                <span class="link">{{ $action['cta'] }}</span>
            </span>
        </a>
    @endforeach
</div>

<div class="salon-os" aria-label="مركز إدارة الصالون">
    <a href="{{ route('vendor.appointments.index') }}">
        <i data-lucide="calendar-days"></i>
        <div><strong>تقويم الصالون</strong><span>عرض أسبوعي ومواعيد خاصة داخل نفس الصفحة.</span></div>
    </a>
    <a href="{{ route('vendor.staff.index') }}">
        <i data-lucide="scissors"></i>
        <div><strong>الفريق والفنيون</strong><span>إضافة وإدارة الفنيين وطريقة الدفع والظهور العام.</span></div>
    </a>
    <a href="{{ route('vendor.settings.edit') }}">
        <i data-lucide="sliders-horizontal"></i>
        <div><strong>إعدادات الصالون</strong><span>سياسات الحجز، واتساب، مدة الخدمة وقنوات السوشيال.</span></div>
    </a>
    <a href="{{ route('vendor.reports.index') }}">
        <i data-lucide="bar-chart-3"></i>
        <div><strong>الأرباح والتقارير</strong><span>تفصيل الدخل والمصروفات وصافي الربح.</span></div>
    </a>
</div>

<div class="vd-stats">
    <div class="vd-stat">
        <div class="label">صافي ربح الشهر</div>
        <div class="value" dir="ltr" style="color:{{ $netProfit >= 0 ? 'var(--success)' : 'var(--rose-deep)' }}">{{ $netProfit < 0 ? '-' : '' }}{{ number_format(abs($netProfit)) }}</div>
        <div class="sub">بعد خصم المصروفات</div>
    </div>
    <div class="vd-stat">
        <div class="label">حجوزات تنتظر التأكيد</div>
        <div class="value">{{ $pendingBookings }}</div>
        <div class="stat-context {{ $pendingBookings ? 'trend-warn' : 'trend-up' }}">
            <i data-lucide="{{ $pendingBookings ? 'alert-circle' : 'check-circle-2' }}" style="width:15px;height:15px"></i>
            {{ $pendingBookings ? 'يتطلب إجراءً سريعًا' : 'لا توجد حجوزات معلقة' }}
        </div>
    </div>
    <div class="vd-stat">
        <div class="label">إجمالي دخل الشهر</div>
        <div class="value">{{ number_format($totalMonthEarnings) }}</div>
        <div class="sub">Shine + المواعيد الخاصة</div>
    </div>
    <div class="vd-stat">
        <div class="label">منتجات منخفضة</div>
        <div class="value">{{ $lowStockCount }}</div>
        <div class="stat-context {{ $lowStockCount ? 'trend-warn' : 'trend-up' }}">
            {{ $lowStockCount ? 'مراجعة المخزون مطلوبة' : 'المخزون ضمن الحدود الآمنة' }}
        </div>
    </div>
</div>

<div class="workspace-grid">
    <div>
        <div class="vd-card">
            <div class="vd-card-head">
                <h3>جدول اليوم</h3>
                <span style="font-size:.78rem;color:var(--ink-muted)">{{ now()->translatedFormat('l j F') }}</span>
            </div>
            @if($todayBookings->isNotEmpty() || $todayWalkins->isNotEmpty())
                <div class="timeline">
                    @foreach($todayBookings as $b)
                        <div class="timeline-item">
                            <div class="timeline-time">{{ $b->appointment_starts_at->format('H:i') }}</div>
                            <div class="timeline-body">
                                <strong>{{ $b->customer_name }}</strong>
                                <span>{{ $b->service->name_ar }} · Shine · {{ $bookingStatusLabel[$b->status] ?? $b->status }}</span>
                            </div>
                        </div>
                    @endforeach
                    @foreach($todayWalkins as $a)
                        <div class="timeline-item">
                            <div class="timeline-time">{{ $a->starts_at->format('H:i') }}</div>
                            <div class="timeline-body">
                                <strong>{{ $a->client_name }}</strong>
                                <span>{{ $a->service_name }} · موعد خاص · {{ $a->source }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-designed">
                    <i data-lucide="calendar-check"></i>
                    <p>لا توجد مواعيد اليوم.</p>
                    <a href="{{ route('vendor.appointments.create') }}" class="btn btn-primary btn-sm">إضافة موعد خاص</a>
                </div>
            @endif
        </div>

        <div class="vd-card">
            <div class="vd-card-head">
                <h3>الحجوزات التي تحتاج إجراء</h3>
                <a href="{{ route('vendor.bookings.index', ['status' => 'pending_confirmation']) }}" style="font-size:.82rem;color:var(--rose-deep);font-weight:800;text-decoration:none">عرض الكل</a>
            </div>
            <div class="vd-card-body" style="padding:0">
                @forelse($upcomingBookings->where('status', 'pending_confirmation')->take(4) as $b)
                    <div style="padding:14px 20px;border-bottom:1px solid var(--cream-deep);display:flex;justify-content:space-between;gap:12px;align-items:center;flex-wrap:wrap">
                        <div>
                            <strong style="display:block">{{ $b->customer_name }}</strong>
                            <span style="font-size:.8rem;color:var(--ink-muted)">{{ $b->service->name_ar }} · {{ $b->appointment_starts_at->translatedFormat('j F H:i') }}</span>
                        </div>
                        <form method="POST" action="{{ route('vendor.bookings.accept', $b) }}">@csrf<button class="btn btn-sm" style="background:var(--success);color:#fff">تأكيد</button></form>
                    </div>
                @empty
                    <div class="empty-designed">
                        <i data-lucide="badge-check"></i>
                        <p>لا توجد حجوزات معلقة الآن.</p>
                        <a href="{{ route('vendor.bookings.index') }}" class="btn btn-outline btn-sm">فتح الحجوزات</a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <aside>
        <div class="vd-card">
            <div class="vd-card-head"><h3>تنبيهات ذكية</h3></div>
            <div class="vd-card-body mini-list">
                @foreach($smartAlerts as $alert)
                    <a href="{{ $alert['url'] }}" style="display:flex;gap:10px;text-decoration:none;color:inherit">
                        <span class="action-icon {{ $alert['type'] }}" style="background:var(--cream)"><i data-lucide="{{ $alert['icon'] }}"></i></span>
                        <span>
                            <strong style="display:block;font-size:.86rem">{{ $alert['title'] }}</strong>
                            <span style="font-size:.77rem;color:var(--ink-muted);line-height:1.5">{{ $alert['body'] }}</span>
                        </span>
                    </a>
                @endforeach
            </div>
        </div>

        <div class="vd-card">
            <div class="vd-card-head"><h3>الأرباح باختصار</h3><a href="{{ route('vendor.reports.index') }}" style="font-size:.78rem;color:var(--rose-deep);font-weight:800;text-decoration:none">التقارير</a></div>
            <div class="vd-card-body">
                <div class="mini-row"><span>حجوزات Shine</span><strong>{{ $money($shineMonthEarnings) }}</strong></div>
                <div class="mini-row"><span>مواعيد خاصة</span><strong>{{ $money($walkinMonthEarnings) }}</strong></div>
                <div class="mini-row"><span>مصروفات</span><strong style="color:var(--rose-deep)">- {{ $money($monthExpenses) }}</strong></div>
                <div class="mini-row"><span>صافي الربح</span><strong style="color:{{ $netProfit >= 0 ? 'var(--success)' : 'var(--rose-deep)' }}">{{ $money($netProfit) }}</strong></div>
            </div>
        </div>

        <div class="vd-card">
            <div class="vd-card-head"><h3>مسار الحجوزات</h3></div>
            <div class="vd-card-body">
                @foreach($bookingFunnel as $item)
                    <div class="funnel-row">
                        <span style="font-size:.8rem;font-weight:800">{{ $item['label'] }}</span>
                        <div class="funnel-bar"><div class="funnel-fill" style="width:{{ $item['percent'] }}%;background:{{ $item['color'] }}"></div></div>
                        <strong style="font-size:.82rem">{{ $item['count'] }}</strong>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="vd-card">
            <div class="vd-card-head"><h3>قوة الملف العام</h3><a href="{{ route('experts.show', $expert) }}" style="font-size:.78rem;color:var(--rose-deep);font-weight:800;text-decoration:none">معاينة</a></div>
            <div class="vd-card-body" style="display:flex;gap:16px;align-items:flex-start">
                <div class="health-ring" style="--score:{{ $profileHealth }}"><span>{{ $profileHealth }}%</span></div>
                <div style="flex:1">
                    @foreach($profileChecks as $check)
                        <a class="check-row" href="{{ $check['url'] }}" style="text-decoration:none;color:inherit">
                            <span>{{ $check['label'] }}</span>
                            <span class="check-state {{ $check['done'] ? 'done' : 'todo' }}">{{ $check['done'] ? 'تم' : 'ناقص' }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="vd-card">
            <div class="vd-card-head"><h3>قائمة تجهيز الفندور</h3></div>
            <div class="vd-card-body">
                @foreach($onboardingItems as $item)
                    <a class="check-row" href="{{ $item['url'] }}" style="text-decoration:none;color:inherit">
                        <span>{{ $item['label'] }}</span>
                        <span class="check-state {{ $item['done'] ? 'done' : 'todo' }}">{{ $item['done'] ? 'مكتمل' : 'مطلوب' }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </aside>
</div>
@endsection
