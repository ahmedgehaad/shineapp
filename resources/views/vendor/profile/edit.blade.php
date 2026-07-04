@extends('layouts.vendor')
@section('page_title', 'الملف الشخصي')

@section('content')
<div class="vd-card" style="max-width:700px">
    <div class="vd-card-head"><h3>تعديل الملف الشخصي</h3></div>
    <div class="vd-card-body">
        <form method="POST" action="{{ route('vendor.profile.update') }}">
            @csrf @method('PUT')
            <div style="display:flex;align-items:center;gap:18px;margin-bottom:24px">
                <img src="{{ $expert->profile_image_url }}" style="width:80px;height:80px;border-radius:50%;object-fit:cover;border:3px solid var(--gold)" alt="">
                <div><div style="font-weight:800;font-size:1.1rem">{{ $expert->name }}</div><x-level-badge :level="$expert->level" /></div>
            </div>
            <div class="form-group"><label class="form-label">الاسم</label><input type="text" name="name" class="form-input" value="{{ old('name', $expert->name) }}" required></div>
            <div class="form-group"><label class="form-label">التخصص</label><input type="text" name="headline" class="form-input" value="{{ old('headline', $expert->headline) }}"></div>
            <div class="form-group"><label class="form-label">نبذة عنك</label><textarea name="bio" class="form-input" rows="4" style="resize:vertical">{{ old('bio', $expert->bio) }}</textarea></div>
            <div class="form-group"><label class="form-label">رابط صورة البروفايل</label><input type="url" name="profile_image_url" class="form-input" value="{{ old('profile_image_url', $expert->profile_image_url) }}"></div>
            <div class="form-row">
                <div class="form-group"><label style="display:flex;align-items:center;gap:8px;font-size:.88rem;cursor:pointer"><input type="checkbox" name="is_home_available" value="1" {{ $expert->is_home_available ? 'checked' : '' }}>أقدم خدمة زيارة منزلية</label></div>
                <div class="form-group"><label style="display:flex;align-items:center;gap:8px;font-size:.88rem;cursor:pointer"><input type="checkbox" name="is_salon_available" value="1" {{ $expert->is_salon_available ? 'checked' : '' }}>أقدم خدمة في الصالون</label></div>
            </div>
            <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
        </form>
    </div>
</div>
@endsection
