@extends('layouts.vendor')
@section('title', 'مخزون الخدمات')
@section('page_title', 'مخزون الخدمات')

@section('content')
<div class="vd-page-head">
    <div><h1>مخزون الخدمات</h1><p>حددي المنتجات والكميات التي تستهلكها كل خدمة ليتم حساب التكلفة والخصم التلقائي عند التنفيذ أو البيع.</p></div>
</div>

<div class="vd-card">
    <div class="vd-card-head"><h3>إضافة وصفة خدمة</h3></div>
    <form method="POST" action="{{ route('vendor.inventory-recipes.store') }}" class="vd-card-body">@csrf
        <div class="form-row">
            <div class="form-group"><label class="form-label">الخدمة</label><select name="service_id" class="form-select">@foreach($services as $service)<option value="{{ $service->id }}">{{ $service->name_ar }}</option>@endforeach</select></div>
            <div class="form-group"><label class="form-label">المنتج</label><select name="vendor_inventory_id" class="form-select">@foreach($inventory as $item)<option value="{{ $item->id }}">{{ $item->name }}</option>@endforeach</select></div>
            <div class="form-group"><label class="form-label">الكمية المستخدمة</label><input type="number" step=".01" name="quantity_used" class="form-input" required></div>
            <div class="form-group"><label class="form-label">التكلفة التقديرية</label><input type="number" step=".01" name="estimated_cost" class="form-input"></div>
        </div>
        <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
            <label style="display:flex;gap:8px"><input type="checkbox" name="auto_deduct" value="1" checked> خصم تلقائي عند تنفيذ الخدمة</label>
            <button class="btn btn-primary btn-sm">حفظ الوصفة</button>
        </div>
    </form>
</div>

<div class="vd-card">
    <div class="vd-card-head"><h3>وصفات الخدمات الحالية</h3></div>
    @forelse($recipes as $recipe)
        <div class="vd-list-row">
            <div><strong>{{ $recipe->service->name_ar }}</strong><p>{{ $recipe->inventory->name }} · {{ $recipe->quantity_used }} وحدة · {{ $recipe->auto_deduct ? 'خصم تلقائي' : 'بدون خصم تلقائي' }}</p></div>
            <span class="vd-chip warning">{{ number_format($recipe->estimated_cost) }} جنيه</span>
        </div>
    @empty
        <div class="vd-empty"><i data-lucide="workflow"></i><h3>لا توجد وصفات مخزون</h3><p>اربطي المنتجات بالخدمات حتى يتم خصم المخزون وحساب تكلفة الخدمة.</p></div>
    @endforelse
</div>
@endsection
