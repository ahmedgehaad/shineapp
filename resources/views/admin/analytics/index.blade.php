@extends('layouts.admin')
@section('page_title', 'التحليلات')
@section('content')
<div class="admin-stats">
<div class="admin-stat"><div class="admin-stat-icon"><i data-lucide="banknote"></i></div><div><div class="label">GMV</div><div class="value">{{ number_format($gmv) }}</div></div></div>
<div class="admin-stat"><div class="admin-stat-icon"><i data-lucide="percent"></i></div><div><div class="label">عمولة تقديرية</div><div class="value">{{ number_format($estimatedCommission) }}</div></div></div>
<div class="admin-stat"><div class="admin-stat-icon"><i data-lucide="wallet"></i></div><div><div class="label">تسويات معلقة</div><div class="value">{{ number_format($pendingPayouts) }}</div></div></div>
<div class="admin-stat"><div class="admin-stat-icon"><i data-lucide="chart-line"></i></div><div><div class="label">Conversion</div><div class="value">{{ $conversionRate }}%</div></div></div>
<div class="admin-stat"><div class="admin-stat-icon"><i data-lucide="ban"></i></div><div><div class="label">Cancellation</div><div class="value">{{ $cancellationRate }}%</div></div></div>
</div>
<div class="admin-card"><div class="admin-card-head"><h3>أفضل مقدمي الخدمات</h3></div><table class="admin-table"><thead><tr><th>مقدم الخدمة</th><th>حجوزات مكتملة</th><th>إيراد</th></tr></thead><tbody>@foreach($topProviders as $provider)<tr><td>{{ $provider->name }}</td><td>{{ $provider->completed_bookings }}</td><td>{{ number_format($provider->revenue) }}</td></tr>@endforeach</tbody></table></div>
@endsection
