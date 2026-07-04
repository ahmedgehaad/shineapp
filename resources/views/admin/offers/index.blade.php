@extends('layouts.admin')
@section('page_title', 'إدارة العروض')
@section('content')
<div style="display:flex;justify-content:flex-end;margin-bottom:14px"><a href="#" data-admin-modal-target="#offerCreateModal" class="btn btn-primary">إضافة عرض</a></div>
<div class="admin-card"><div class="admin-card-head"><h3>العروض</h3></div><div class="admin-card-body" style="padding:0"><table class="admin-table"><thead><tr><th>العرض</th><th>الخصم</th><th>السعر</th><th>المدة</th><th>الحالة</th><th></th></tr></thead><tbody>
@foreach($offers as $offer)
<tr><td><strong>{{ $offer->title }}</strong><br><span style="color:var(--ink-muted);font-size:.78rem">{{ $offer->slug }}</span></td><td>{{ $offer->discount_label }}</td><td>{{ number_format($offer->offer_price) }} / {{ number_format($offer->original_price) }}</td><td>{{ $offer->starts_at?->format('Y-m-d') }} - {{ $offer->ends_at?->format('Y-m-d') }}</td><td>{{ $offer->is_active ? 'نشط' : 'متوقف' }}{{ $offer->is_featured ? ' · مميز' : '' }}</td><td><a href="#" data-admin-modal-target="#offerModal{{ $offer->id }}" class="btn btn-outline btn-sm">تعديل</a></td></tr>
@endforeach
</tbody></table><div style="padding:16px">{{ $offers->links() }}</div></div></div>
@include('admin.offers.partials.form-modal',['modalId'=>'offerCreateModal','offer'=>null])
@foreach($offers as $offer)
@include('admin.offers.partials.form-modal',['modalId'=>'offerModal'.$offer->id,'offer'=>$offer])
@endforeach
@endsection
