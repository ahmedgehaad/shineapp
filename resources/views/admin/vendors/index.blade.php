@extends('layouts.admin')
@section('page_title', 'مقدمو الخدمات')

@section('content')
<form method="GET" action="{{ route('admin.vendors.index') }}" style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap">
    <input type="text" name="q" class="form-input" value="{{ request('q') }}" placeholder="بحث باسم مقدم الخدمة..." style="width:280px">
    <button class="btn btn-primary btn-sm">بحث</button>
</form>

<div class="admin-card">
    <div class="admin-card-head"><h3>إدارة مقدمي الخدمات</h3></div>
    <div class="admin-card-body" style="padding:0">
        <table class="admin-table">
            <thead><tr><th>مقدم الخدمة</th><th>الحساب</th><th>المستوى</th><th>السعر يبدأ من</th><th>الحالة</th><th></th></tr></thead>
            <tbody>
                @foreach($vendors as $vendor)
                    <tr>
                        <td><strong>{{ $vendor->name }}</strong><br><span style="color:var(--ink-muted);font-size:.78rem">{{ $vendor->slug }}</span></td>
                        <td>{{ $vendor->user?->email ?: '-' }}</td>
                        <td>{{ $vendor->level?->name_ar }}</td>
                        <td>{{ number_format($vendor->starting_price) }} جنيه</td>
                        <td>{{ $vendor->is_active ? 'نشط' : 'غير نشط' }}{{ $vendor->is_featured ? ' · مميز' : '' }}</td>
                        <td><a href="#" data-admin-modal-target="#vendorModal{{ $vendor->id }}" class="btn btn-outline btn-sm">تحكم</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div style="padding:16px">{{ $vendors->links() }}</div>
    </div>
</div>

@foreach($vendors as $vendor)
<div class="admin-modal-backdrop" id="vendorModal{{ $vendor->id }}">
    <div class="admin-modal">
        <div class="admin-modal-head"><h3>تعديل إعدادات مقدم الخدمة</h3><button class="admin-close" data-admin-modal-close>×</button></div>
        <div class="admin-modal-body">
            <form method="POST" action="{{ route('admin.vendors.update', $vendor) }}">
                @csrf
                @method('PATCH')
                <div class="form-group"><label class="form-label">مقدم الخدمة</label><input class="form-input" value="{{ $vendor->name }}" disabled></div>
                <div class="form-row">
                    <div class="form-group"><label class="form-label">المستوى</label><select name="expert_level_id" class="form-select">@foreach($levels as $level)<option value="{{ $level->id }}" @selected($vendor->expert_level_id === $level->id)>{{ $level->name_ar }}</option>@endforeach</select></div>
                    <div class="form-group"><label class="form-label">السعر يبدأ من</label><input type="number" name="starting_price" class="form-input" min="0" value="{{ $vendor->starting_price }}"></div>
                </div>
                <label style="display:flex;gap:8px;align-items:center;margin-bottom:8px"><input type="checkbox" name="is_active" value="1" @checked($vendor->is_active)> نشط على الموقع</label>
                <label style="display:flex;gap:8px;align-items:center;margin-bottom:14px"><input type="checkbox" name="is_featured" value="1" @checked($vendor->is_featured)> مقدم خدمة مميز</label>
                <button class="btn btn-primary">حفظ التغييرات</button>
            </form>
        </div>
    </div>
</div>
@endforeach
@endsection
