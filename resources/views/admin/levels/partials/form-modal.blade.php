@php
    $isEdit = filled($level);
@endphp

<div class="admin-modal-backdrop" id="{{ $modalId }}">
    <div class="admin-modal">
        <div class="admin-modal-head">
            <h3>{{ $isEdit ? 'تعديل مستوى' : 'إضافة مستوى جديد' }}</h3>
            <button type="button" class="admin-close" data-admin-modal-close>×</button>
        </div>
        <div class="admin-modal-body">
            <form method="POST" action="{{ $isEdit ? route('admin.levels.update', $level) : route('admin.levels.store') }}">
                @csrf
                @if($isEdit)
                    @method('PATCH')
                @endif

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">اسم المستوى بالعربية</label>
                        <input name="name_ar" class="form-input" value="{{ old('name_ar', $level?->name_ar) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">اسم المستوى بالإنجليزية</label>
                        <input name="name_en" class="form-input" value="{{ old('name_en', $level?->name_en) }}" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">كود المستوى</label>
                        <input name="key" class="form-input" value="{{ old('key', $level?->key) }}" placeholder="مثال: elite-expert">
                    </div>
                    <div class="form-group">
                        <label class="form-label">شكل الشارة</label>
                        <select name="badge_class" class="form-select" required>
                            @foreach($badgeClasses as $class => $label)
                                <option value="{{ $class }}" @selected(old('badge_class', $level?->badge_class ?? 'level-pro') === $class)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">وصف المستوى</label>
                    <textarea name="description" class="form-input" rows="3">{{ old('description', $level?->description) }}</textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">مناسب لـ</label>
                    <textarea name="best_for" class="form-input" rows="2">{{ old('best_for', $level?->best_for) }}</textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">الحد الأدنى للحجوزات المكتملة</label>
                        <input type="number" min="0" name="min_completed_bookings" class="form-input" value="{{ old('min_completed_bookings', $level?->min_completed_bookings ?? 0) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">الحد الأدنى للتقييم</label>
                        <input type="number" min="0" max="5" step=".01" name="min_rating" class="form-input" value="{{ old('min_rating', $level?->min_rating ?? 0) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">ترتيب الظهور</label>
                        <input type="number" min="0" name="sort_order" class="form-input" value="{{ old('sort_order', $level?->sort_order ?? 0) }}" required>
                    </div>
                </div>

                <label style="display:flex;gap:8px;align-items:center;margin:4px 0 16px">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $level?->is_active ?? true))>
                    مستوى مفعل في الموقع والفلاتر
                </label>

                <button class="btn btn-primary">{{ $isEdit ? 'حفظ التعديلات' : 'إضافة المستوى' }}</button>
            </form>
        </div>
    </div>
</div>
