@extends('layouts.vendor')
@section('title', 'الباقات والعضويات')
@section('page_title', 'الباقات والعضويات')

@section('content')
<div class="vd-page-head">
    <div><h1>الباقات والعضويات</h1><p>باقات عروسة، جلسات شهرية، كروت هدايا، واشتراكات للعميلات.</p></div>
    <button class="btn btn-primary" data-modal-target="#packageModal"><i data-lucide="badge-plus"></i> إضافة باقة</button>
</div>

<div class="vd-grid two">
    <div class="vd-card">
        <div class="vd-card-head"><h3>الباقات</h3></div>
        @foreach($packages as $package)
            <div class="vd-list-row">
                <div><strong>{{ $package->name }}</strong><p>{{ $package->type }} · {{ $package->session_count ?? 0 }} جلسة · {{ number_format($package->price) }} جنيه</p></div>
                <span class="vd-chip {{ $package->is_active ? 'success' : '' }}">{{ $package->is_active ? 'نشطة' : 'متوقفة' }}</span>
            </div>
        @endforeach
    </div>
    <div class="vd-card">
        <div class="vd-card-head"><h3>عضويات العملاء</h3><button class="btn btn-outline btn-sm" data-modal-target="#membershipModal">بيع باقة</button></div>
        @foreach($memberships as $membership)
            <div class="vd-list-row">
                <div>
                    <strong>{{ $membership->client->name }}</strong>
                    <p>{{ $membership->package->name }} · مستخدم {{ $membership->sessions_used }}/{{ $membership->sessions_total }} · متبقي {{ $membership->remaining_sessions }}</p>
                </div>
                <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
                    <span class="vd-chip">{{ $membership->status }}</span>
                    @if($membership->status === 'active' && $membership->remaining_sessions > 0)
                        <form method="POST" action="{{ route('vendor.packages.memberships.use', $membership) }}" style="display:flex;gap:6px;align-items:center">
                            @csrf
                            <input type="number" name="sessions_used" value="1" min="1" max="{{ $membership->remaining_sessions }}" class="form-input" style="width:72px;height:34px">
                            <button class="btn btn-outline btn-sm">استخدام</button>
                        </form>
                    @endif
                </div>
            </div>
        @endforeach
        <div style="padding:12px">{{ $memberships->links() }}</div>
    </div>
</div>

<div class="vd-modal-backdrop" id="packageModal"><div class="vd-modal"><div class="vd-modal-head"><h3>إضافة باقة</h3><button type="button" class="vd-modal-close" data-modal-close><i data-lucide="x"></i></button></div>
<form method="POST" action="{{ route('vendor.packages.store') }}" class="vd-modal-body">@csrf
    <div class="form-row"><div class="form-group"><label class="form-label">الاسم</label><input name="name" class="form-input" required></div><div class="form-group"><label class="form-label">النوع</label><select name="type" class="form-select"><option value="package">باقة</option><option value="membership">عضوية</option><option value="gift_card">كارت هدايا</option><option value="bridal">باقة عروسة</option></select></div></div>
    <div class="form-row"><div class="form-group"><label class="form-label">عدد الجلسات</label><input type="number" name="session_count" class="form-input" min="0"></div><div class="form-group"><label class="form-label">الصلاحية بالأيام</label><input type="number" name="validity_days" class="form-input" min="0"></div></div>
    <div class="form-row"><div class="form-group"><label class="form-label">السعر</label><input type="number" name="price" class="form-input" min="0" required></div><div class="form-group"><label class="form-label">المقدم</label><input type="number" name="deposit_amount" class="form-input" min="0"></div></div>
    <div class="form-group"><label class="form-label">الخدمات داخل الباقة</label><select name="services[]" class="form-select" multiple>@foreach($services as $service)<option value="{{ $service->id }}">{{ $service->name_ar }}</option>@endforeach</select></div>
    <div class="form-group"><label class="form-label">الوصف</label><textarea name="description" class="form-input" rows="3"></textarea></div>
    <label style="display:flex;gap:8px;margin-bottom:14px"><input type="checkbox" name="is_active" value="1" checked> نشطة</label>
    <button class="btn btn-primary">حفظ الباقة</button>
</form></div></div>

<div class="vd-modal-backdrop" id="membershipModal"><div class="vd-modal"><div class="vd-modal-head"><h3>بيع باقة</h3><button type="button" class="vd-modal-close" data-modal-close><i data-lucide="x"></i></button></div>
<form method="POST" action="{{ route('vendor.packages.sell') }}" class="vd-modal-body">@csrf
    <div class="form-group"><label class="form-label">العميلة</label><select name="vendor_client_id" class="form-select" required>@foreach($clients as $client)<option value="{{ $client->id }}">{{ $client->name }}</option>@endforeach</select></div>
    <div class="form-group"><label class="form-label">الباقة</label><select name="vendor_package_id" class="form-select" required>@foreach($packages as $package)<option value="{{ $package->id }}">{{ $package->name }}</option>@endforeach</select></div>
    <div class="form-group"><label class="form-label">المبلغ المدفوع</label><input type="number" name="paid_amount" class="form-input" min="0"></div>
    <button class="btn btn-primary">تسجيل البيع</button>
</form></div></div>
@endsection
