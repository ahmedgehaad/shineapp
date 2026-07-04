<div class="vd-modal-backdrop" id="{{ $modalId }}">
    <div class="vd-modal">
        <div class="vd-modal-head">
            <h3>{{ $member ? 'تعديل عضو الفريق' : 'إضافة عضو فريق' }}</h3>
            <button type="button" class="vd-modal-close" data-modal-close><i data-lucide="x"></i></button>
        </div>
        <div class="vd-modal-body">
            <form method="POST" action="{{ $member ? route('vendor.staff.update', $member) : route('vendor.staff.store') }}">
                @csrf
                @if($member) @method('PATCH') @endif
                <div class="form-row">
                    <div class="form-group"><label class="form-label">الاسم</label><input type="text" name="name" class="form-input" value="{{ old('name', $member?->name) }}" required></div>
                    <div class="form-group"><label class="form-label">المسمى الوظيفي</label><input type="text" name="role_title" class="form-input" value="{{ old('role_title', $member?->role_title) }}" placeholder="مثال: فنية أظافر" required></div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label class="form-label">الهاتف</label><input type="tel" name="phone" class="form-input" value="{{ old('phone', $member?->phone) }}"></div>
                    <div class="form-group"><label class="form-label">البريد الإلكتروني</label><input type="email" name="email" class="form-input" value="{{ old('email', $member?->email) }}"></div>
                </div>
                <div class="form-group"><label class="form-label">التخصصات</label><input type="text" name="specialties_text" class="form-input" value="{{ old('specialties_text', collect($member?->specialties ?? [])->join(', ')) }}" placeholder="ميك أب، شعر، أظافر"></div>
                <div class="form-row">
                    <div class="form-group"><label class="form-label">نوع التعاقد</label><select name="employment_type" class="form-select"><option value="full_time" @selected($member?->employment_type === 'full_time')>دوام كامل</option><option value="part_time" @selected($member?->employment_type === 'part_time')>دوام جزئي</option><option value="freelance" @selected($member?->employment_type === 'freelance')>تعاون حر</option></select></div>
                    <div class="form-group"><label class="form-label">نظام أجر عضو الفريق</label><select name="pay_type" class="form-select"><option value="fixed" @selected($member?->pay_type === 'fixed')>راتب ثابت</option><option value="commission" @selected($member?->pay_type === 'commission')>مكافأة فني من الخدمة</option><option value="mixed" @selected($member?->pay_type === 'mixed')>راتب + مكافأة فني</option></select></div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label class="form-label">الراتب الثابت</label><input type="number" name="fixed_salary" class="form-input" min="0" value="{{ old('fixed_salary', $member?->fixed_salary) }}"></div>
                    <div class="form-group"><label class="form-label">نسبة مكافأة الفني %</label><input type="number" step="0.01" name="commission_rate" class="form-input" min="0" max="100" value="{{ old('commission_rate', $member?->commission_rate) }}"><small style="color:var(--ink-muted)">هذه النسبة تخص أجر الفني فقط وليست عمولة Shine.</small></div>
                </div>
                <div class="form-group"><label class="form-label">نبذة مختصرة</label><textarea name="bio" class="form-input" rows="3">{{ old('bio', $member?->bio) }}</textarea></div>
                <label style="display:flex;gap:8px;align-items:center;margin-bottom:8px"><input type="checkbox" name="is_active" value="1" @checked($member?->is_active ?? true)> نشط داخل الصالون</label>
                <label style="display:flex;gap:8px;align-items:center;margin-bottom:14px"><input type="checkbox" name="show_on_profile" value="1" @checked($member?->show_on_profile ?? true)> إظهار في الملف العام</label>
                <button type="submit" class="btn btn-primary">حفظ البيانات</button>
            </form>
        </div>
    </div>
</div>
