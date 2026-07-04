@extends('layouts.vendor')
@section('page_title', 'التقارير والأرباح')

@php($money = fn ($value) => number_format((float) $value).' جنيه')

@push('styles')
<style>
    .report-toolbar{display:flex;gap:10px;margin-bottom:18px;align-items:flex-end;flex-wrap:wrap;background:#fff;border:1px solid var(--cream-deep);border-radius:8px;padding:14px}
    .report-grid{display:grid;grid-template-columns:1.15fr .85fr;gap:18px}
    .bar-row{display:grid;grid-template-columns:110px 1fr 100px;gap:12px;align-items:center;margin-bottom:16px}
    .bar-track{height:13px;background:var(--cream-deep);border-radius:99px;overflow:hidden}
    .bar-fill{height:100%;border-radius:99px;min-width:6px}
    .expense-row{display:flex;justify-content:space-between;gap:14px;padding:12px 0;border-bottom:1px solid var(--cream-deep)}
    .expense-row:last-child{border-bottom:0}
    @media(max-width:900px){.report-grid{grid-template-columns:1fr}.bar-row{grid-template-columns:90px 1fr}.bar-row strong{grid-column:2}}
</style>
@endpush

@section('content')
<form action="{{ route('vendor.reports.index') }}" method="GET" class="report-toolbar">
    <div class="form-group" style="margin-bottom:0">
        <label class="form-label">الشهر</label>
        <select name="month" class="form-select" style="width:150px">
            @for($m=1;$m<=12;$m++)
                <option value="{{ $m }}" @selected($month == $m)>{{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}</option>
            @endfor
        </select>
    </div>
    <div class="form-group" style="margin-bottom:0">
        <label class="form-label">السنة</label>
        <select name="year" class="form-select" style="width:110px">
            @for($y=2025;$y<=2027;$y++)
                <option value="{{ $y }}" @selected($year == $y)>{{ $y }}</option>
            @endfor
        </select>
    </div>
    <button type="submit" class="btn btn-primary btn-sm">عرض التقرير</button>
    <button type="button" class="btn btn-outline btn-sm" disabled title="قريبًا">تصدير قريبًا</button>
</form>

<div class="vd-stats">
    <div class="vd-stat accent"><div class="label">إجمالي الدخل</div><div class="value">{{ number_format($totalEarnings) }}</div><div class="sub">قبل المصروفات</div></div>
    <div class="vd-stat"><div class="label">حجوزات Shine</div><div class="value" style="color:var(--gold)">{{ number_format($shineEarnings) }}</div><div class="sub">{{ $shineBookingsCount }} حجز مكتمل</div></div>
    <div class="vd-stat"><div class="label">المواعيد الخاصة</div><div class="value">{{ number_format($walkinEarnings) }}</div><div class="sub">{{ $walkinCount }} موعد مكتمل</div></div>
    <div class="vd-stat"><div class="label">نقطة البيع</div><div class="value">{{ number_format($posEarnings) }}</div><div class="sub">خدمات ومنتجات داخل الصالون</div></div>
    <div class="vd-stat"><div class="label">صافي الربح</div><div class="value" style="color:{{ $netProfit >= 0 ? 'var(--success)' : 'var(--rose-deep)' }}">{{ number_format($netProfit) }}</div><div class="sub">بعد المصروفات والتكلفة والعمولات</div></div>
</div>

<div class="vd-stats">
    <div class="vd-stat"><div class="label">تكلفة المنتجات</div><div class="value">{{ number_format($productCost) }}</div><div class="sub">خصم مخزون الخدمات والبيع</div></div>
    <div class="vd-stat"><div class="label">عمولات الفنيين</div><div class="value">{{ number_format($staffCommissions) }}</div><div class="sub">{{ $bestStaff['name'] ?? 'لا يوجد فني بارز' }}</div></div>
    <div class="vd-stat"><div class="label">مستحقات المنصة</div><div class="value">{{ number_format($platformDues) }}</div><div class="sub">من التسويات المسجلة</div></div>
    <div class="vd-stat"><div class="label">متوسط قيمة الحجز</div><div class="value">{{ number_format($averageBookingValue) }}</div><div class="sub">{{ $returningCustomers }} عميلة عائدة</div></div>
</div>

<div class="vd-stats">
    <div class="vd-stat"><div class="label">معدل الإلغاء</div><div class="value">{{ $cancellationRate }}%</div><div class="sub">من حجوزات Shine في الفترة</div></div>
</div>

<div class="report-grid">
    <div class="vd-card">
        <div class="vd-card-head"><h3>تفصيل الشهر</h3></div>
        <div class="vd-card-body">
            @foreach($breakdownChart as $item)
                <div class="bar-row">
                    <span style="font-size:.84rem;font-weight:800">{{ $item['label'] }}</span>
                    <div class="bar-track"><div class="bar-fill" style="width:{{ $item['percent'] }}%;background:{{ $item['color'] }}"></div></div>
                    <strong style="font-size:.84rem;text-align:left">{{ $money($item['value']) }}</strong>
                </div>
            @endforeach
        </div>
    </div>

    <div class="vd-card">
        <div class="vd-card-head"><h3>المصروفات حسب الفئة</h3><a href="{{ route('vendor.expenses.index') }}" style="font-size:.78rem;color:var(--rose-deep);font-weight:800;text-decoration:none">إضافة مصروف</a></div>
        <div class="vd-card-body">
            <div class="expense-row">
                <span style="font-weight:800">أفضل خدمة</span>
                <strong>{{ $bestService['name'] ?? 'لا توجد بيانات' }}{{ $bestService ? ' · '.$money($bestService['total']) : '' }}</strong>
            </div>
            <div class="expense-row">
                <span style="font-weight:800">أفضل فني</span>
                <strong>{{ $bestStaff['name'] ?? 'لا توجد بيانات' }}{{ $bestStaff ? ' · '.$money($bestStaff['total']) : '' }}</strong>
            </div>
            @forelse($expensesByCategory as $cat => $total)
                <div class="expense-row">
                    <span style="font-weight:800">{{ $cat }}</span>
                    <strong style="color:var(--rose-deep)">{{ $money($total) }}</strong>
                </div>
            @empty
                <div class="vd-empty" style="padding:28px 12px">
                    <i data-lucide="receipt"></i>
                    <h3>لا توجد مصروفات مسجلة</h3>
                    <p>تسجيل المصروفات يساعدك تشوفي صافي الربح الحقيقي.</p>
                    <a href="{{ route('vendor.expenses.index') }}" class="btn btn-primary btn-sm">إضافة مصروف</a>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
