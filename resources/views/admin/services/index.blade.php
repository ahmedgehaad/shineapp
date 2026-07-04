@extends('layouts.admin')
@section('page_title', 'الخدمات والأسعار')
@section('content')
<div style="display:flex;justify-content:flex-end;margin-bottom:14px"><a href="#" data-admin-modal-target="#serviceCreateModal" class="btn btn-primary">إضافة خدمة</a></div>
<div class="admin-card"><div class="admin-card-head"><h3>الخدمات</h3></div><div class="admin-card-body" style="padding:0"><table class="admin-table"><thead><tr><th>الخدمة</th><th>الفئة</th><th>السعر</th><th>المدة</th><th>الحالة</th><th></th></tr></thead><tbody>
@foreach($services as $service)
<tr><td><strong>{{ $service->name_ar }}</strong><br><span style="color:var(--ink-muted);font-size:.78rem">{{ $service->slug }}</span></td><td>{{ $service->category?->name_ar }}</td><td>{{ number_format($service->starting_price) }}</td><td>{{ $service->duration_min_minutes }}-{{ $service->duration_max_minutes }}</td><td>{{ $service->is_active ? 'نشطة' : 'متوقفة' }}{{ $service->is_featured ? ' · مميزة' : '' }}</td><td><a href="#" data-admin-modal-target="#serviceModal{{ $service->id }}" class="btn btn-outline btn-sm">تعديل</a></td></tr>
@endforeach
</tbody></table><div style="padding:16px">{{ $services->links() }}</div></div></div>
@include('admin.services.partials.form-modal',['modalId'=>'serviceCreateModal','service'=>null,'categories'=>$categories])
@foreach($services as $service)
@include('admin.services.partials.form-modal',['modalId'=>'serviceModal'.$service->id,'service'=>$service,'categories'=>$categories])
@endforeach
@endsection
