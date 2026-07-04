@extends('layouts.vendor')
@section('page_title', 'إضافة موعد جديد')

@section('content')
<div class="vd-card" style="max-width:600px">
    <div class="vd-card-head"><h3>موعد جديد</h3></div>
    <div class="vd-card-body">
        <form method="POST" action="{{ route('vendor.appointments.store') }}">
            @csrf
            <div class="form-row">
                <div class="form-group"><label class="form-label">اسم العميلة</label><input type="text" name="client_name" class="form-input" value="{{ old('client_name') }}" required>@error('client_name')<span class="form-error">{{ $message }}</span>@enderror</div>
                <div class="form-group"><label class="form-label">الهاتف</label><input type="tel" name="client_phone" class="form-input" value="{{ old('client_phone') }}"></div>
            </div>
            @if($clients->isNotEmpty())
                <div class="form-group"><label class="form-label">ربط بعميلة موجودة (اختياري)</label><select name="vendor_client_id" class="form-select"><option value="">بدون ربط</option>@foreach($clients as $c)<option value="{{ $c->id }}">{{ $c->name }} {{ $c->phone ? "{$c->phone}" : '' }}</option>@endforeach</select></div>
            @endif
            <div class="form-group"><label class="form-label">الخدمة</label><input type="text" name="service_name" class="form-input" value="{{ old('service_name') }}" placeholder="مثال: ميك أب مناسبات" required></div>
            <div class="form-row">
                <div class="form-group"><label class="form-label">التاريخ والوقت</label><input type="datetime-local" name="starts_at" class="form-input" value="{{ old('starts_at') }}" required></div>
                <div class="form-group"><label class="form-label">الانتهاء (اختياري)</label><input type="datetime-local" name="ends_at" class="form-input" value="{{ old('ends_at') }}"></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label class="form-label">المبلغ (جنيه)</label><input type="number" name="price" class="form-input" value="{{ old('price', 0) }}" min="0" required></div>
                <div class="form-group"><label class="form-label">المصدر</label><select name="source" class="form-select"><option value="walk_in">Walk-in</option><option value="phone">تليفون</option><option value="instagram">Instagram</option><option value="referral">توصية</option></select></div>
            </div>
            <div class="form-group"><label class="form-label">ملاحظات</label><textarea name="notes" class="form-input" rows="2" style="resize:vertical">{{ old('notes') }}</textarea></div>
            <div style="display:flex;gap:10px"><button type="submit" class="btn btn-primary">إضافة الموعد</button><a href="{{ route('vendor.appointments.index') }}" class="btn btn-outline">إلغاء</a></div>
        </form>
    </div>
</div>
@endsection
