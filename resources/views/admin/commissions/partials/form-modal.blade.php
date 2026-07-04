<div class="admin-modal-backdrop" id="{{ $modalId }}">
    <div class="admin-modal">
        <div class="admin-modal-head"><h3>{{ $rule ? 'تعديل قاعدة العمولة' : 'إضافة قاعدة عمولة' }}</h3><button class="admin-close" data-admin-modal-close>×</button></div>
        <div class="admin-modal-body">
            <form method="POST" action="{{ $rule ? route('admin.commissions.update', $rule) : route('admin.commissions.store') }}">
                @csrf
                @if($rule) @method('PATCH') @endif
                <div class="form-row">
                    <div class="form-group"><label class="form-label">مقدم خدمة محدد</label><select name="expert_id" class="form-select"><option value="">كل مقدمي الخدمات أو حسب المستوى</option>@foreach($vendors as $vendor)<option value="{{ $vendor->id }}" @selected($rule?->expert_id === $vendor->id)>{{ $vendor->name }}</option>@endforeach</select></div>
                    <div class="form-group"><label class="form-label">مستوى محدد</label><select name="expert_level_id" class="form-select"><option value="">بدون مستوى محدد</option>@foreach($levels as $level)<option value="{{ $level->id }}" @selected($rule?->expert_level_id === $level->id)>{{ $level->name_ar }}</option>@endforeach</select></div>
                </div>
                <div class="form-group"><label class="form-label">نوع العمولة</label><select name="type" class="form-select"><option value="percentage" @selected($rule?->type === 'percentage')>نسبة من الحجز</option><option value="fixed_per_booking" @selected($rule?->type === 'fixed_per_booking')>مبلغ ثابت لكل حجز</option><option value="monthly_fixed" @selected($rule?->type === 'monthly_fixed')>اشتراك شهري ثابت</option><option value="mixed" @selected($rule?->type === 'mixed')>نسبة + ثابت</option></select></div>
                <div class="form-row">
                    <div class="form-group"><label class="form-label">النسبة %</label><input type="number" step="0.01" name="percentage_rate" class="form-input" min="0" max="100" value="{{ old('percentage_rate', $rule?->percentage_rate) }}"></div>
                    <div class="form-group"><label class="form-label">مبلغ ثابت لكل حجز</label><input type="number" name="fixed_amount" class="form-input" min="0" value="{{ old('fixed_amount', $rule?->fixed_amount) }}"></div>
                    <div class="form-group"><label class="form-label">مبلغ شهري</label><input type="number" name="monthly_amount" class="form-input" min="0" value="{{ old('monthly_amount', $rule?->monthly_amount) }}"></div>
                </div>
                <div class="form-group"><label class="form-label">ملاحظات داخلية</label><textarea name="notes" class="form-input" rows="3">{{ old('notes', $rule?->notes) }}</textarea></div>
                <label style="display:flex;gap:8px;align-items:center;margin-bottom:14px"><input type="checkbox" name="is_active" value="1" @checked($rule?->is_active ?? true)> قاعدة فعالة</label>
                <button class="btn btn-primary">حفظ قاعدة العمولة</button>
            </form>
        </div>
    </div>
</div>
