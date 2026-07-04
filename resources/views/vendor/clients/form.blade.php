@extends('layouts.vendor')
@section('page_title', $client ? 'تعديل عميلة' : 'إضافة عميلة')

@section('content')
<div class="vd-card" style="max-width:600px">
    <div class="vd-card-head"><h3>{{ $client ? 'تعديل بيانات العميلة' : 'إضافة عميلة جديدة' }}</h3></div>
    <div class="vd-card-body">
        <form method="POST" action="{{ $client ? route('vendor.clients.update', $client) : route('vendor.clients.store') }}">
            @csrf
            @if($client) @method('PUT') @endif
            <div class="form-group"><label class="form-label">الاسم</label><input type="text" name="name" class="form-input" value="{{ old('name', $client?->name) }}" required>@error('name')<span class="form-error">{{ $message }}</span>@enderror</div>
            <div class="form-row">
                <div class="form-group"><label class="form-label">الهاتف</label><input type="tel" name="phone" class="form-input" value="{{ old('phone', $client?->phone) }}"></div>
                <div class="form-group"><label class="form-label">البريد</label><input type="email" name="email" class="form-input" value="{{ old('email', $client?->email) }}"></div>
            </div>
            @if(!$client)
                <div class="form-group"><label class="form-label">المصدر</label><select name="source" class="form-select"><option value="manual">إضافة يدوية</option><option value="walk_in">Walk-in</option><option value="instagram">Instagram</option><option value="referral">توصية</option></select></div>
            @endif
            <div class="form-group"><label class="form-label">ملاحظات</label><textarea name="notes" class="form-input" rows="3" style="resize:vertical">{{ old('notes', $client?->notes) }}</textarea></div>
            <div style="display:flex;gap:10px"><button type="submit" class="btn btn-primary">{{ $client ? 'حفظ التعديلات' : 'إضافة العميلة' }}</button><a href="{{ route('vendor.clients.index') }}" class="btn btn-outline">إلغاء</a></div>
        </form>
    </div>
</div>
@endsection
