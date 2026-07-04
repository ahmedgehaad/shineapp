@extends('layouts.vendor')
@section('page_title', 'العميلات')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;flex-wrap:wrap;gap:12px">
    <form action="{{ route('vendor.clients.index') }}" method="GET" style="display:flex;gap:8px;flex-wrap:wrap">
        <input type="text" name="q" class="form-input" value="{{ request('q') }}" placeholder="بحث بالاسم أو الهاتف..." style="width:260px;padding:10px 14px;font-size:.85rem">
        <button type="submit" class="btn btn-primary btn-sm">بحث</button>
    </form>
    <a href="#" data-modal-target="#clientCreateModal" class="btn btn-primary">إضافة عميلة</a>
</div>

<div class="vd-card">
    <div class="vd-card-head"><h3>قاعدة العميلات</h3><a href="{{ route('vendor.notes.index') }}" style="font-size:.78rem;color:var(--rose-deep);font-weight:800;text-decoration:none">ملاحظاتي</a></div>
    <div class="vd-card-body" style="padding:0">
        @if($clients->isNotEmpty())
            <table class="vd-table">
                <thead><tr><th>الاسم</th><th>الهاتف</th><th>المصدر</th><th>الزيارات</th><th>إجمالي الإنفاق</th><th>آخر زيارة</th><th>ملاحظة</th><th></th></tr></thead>
                <tbody>
                    @foreach($clients as $c)
                        <tr>
                            <td style="font-weight:800">{{ $c->name }}</td>
                            <td>{{ $c->phone ?: '-' }}</td>
                            <td><span style="font-size:.72rem;background:var(--cream-deep);padding:2px 8px;border-radius:100px">{{ $c->source }}</span></td>
                            <td>{{ $c->total_visits }}</td>
                            <td>{{ number_format($c->total_spent) }} جنيه</td>
                            <td>{{ $c->last_visit_at?->translatedFormat('j F Y') ?: '-' }}</td>
                            <td style="max-width:220px;color:var(--ink-muted);font-size:.8rem">{{ $c->notes ? Str::limit($c->notes, 55) : 'لا توجد ملاحظة' }}</td>
                            <td style="white-space:nowrap">
                                <a href="#" data-modal-target="#clientEditModal{{ $c->id }}" style="color:var(--rose-deep);font-size:.82rem;text-decoration:none;font-weight:800">تعديل</a>
                                <form method="POST" action="{{ route('vendor.clients.destroy', $c) }}" style="display:inline" onsubmit="return confirm('حذف العميلة؟')">@csrf @method('DELETE')<button style="background:none;border:none;color:var(--ink-muted);font-size:.82rem;cursor:pointer;font-family:inherit">حذف</button></form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div style="padding:16px">{{ $clients->links() }}</div>
        @else
            <div class="vd-empty">
                <i data-lucide="users"></i>
                <h3>إنشاء قاعدة العميلات</h3>
                <p>يمكن تسجيل عميلات المواعيد الخاصة وإضافة الملاحظات المهمة لتسهيل المتابعة.</p>
                <a href="#" data-modal-target="#clientCreateModal" class="btn btn-primary btn-sm">إضافة أول عميلة</a>
            </div>
        @endif
    </div>
</div>

<div class="vd-modal-backdrop" id="clientCreateModal">
    <div class="vd-modal">
        <div class="vd-modal-head"><h3>إضافة عميلة</h3><button type="button" class="vd-modal-close" data-modal-close><i data-lucide="x"></i></button></div>
        <div class="vd-modal-body">
            <form method="POST" action="{{ route('vendor.clients.store') }}">
                @csrf
                <div class="form-group"><label class="form-label">الاسم</label><input type="text" name="name" class="form-input" required></div>
                <div class="form-row">
                    <div class="form-group"><label class="form-label">الهاتف</label><input type="tel" name="phone" class="form-input"></div>
                    <div class="form-group"><label class="form-label">البريد الإلكتروني</label><input type="email" name="email" class="form-input"></div>
                </div>
                <div class="form-group"><label class="form-label">المصدر</label><select name="source" class="form-select"><option value="manual">إضافة يدوية</option><option value="walk_in">زيارة مباشرة</option><option value="instagram">Instagram</option><option value="referral">ترشيح</option></select></div>
                <div class="form-group"><label class="form-label">ملاحظات</label><textarea name="notes" class="form-input" rows="3"></textarea></div>
                <button type="submit" class="btn btn-primary">حفظ العميلة</button>
            </form>
        </div>
    </div>
</div>

@foreach($clients as $c)
    <div class="vd-modal-backdrop" id="clientEditModal{{ $c->id }}">
        <div class="vd-modal">
            <div class="vd-modal-head"><h3>تعديل بيانات العميلة</h3><button type="button" class="vd-modal-close" data-modal-close><i data-lucide="x"></i></button></div>
            <div class="vd-modal-body">
                <form method="POST" action="{{ route('vendor.clients.update', $c) }}">
                    @csrf
                    @method('PUT')
                    <div class="form-group"><label class="form-label">الاسم</label><input type="text" name="name" class="form-input" value="{{ $c->name }}" required></div>
                    <div class="form-row">
                        <div class="form-group"><label class="form-label">الهاتف</label><input type="tel" name="phone" class="form-input" value="{{ $c->phone }}"></div>
                        <div class="form-group"><label class="form-label">البريد الإلكتروني</label><input type="email" name="email" class="form-input" value="{{ $c->email }}"></div>
                    </div>
                    <div class="form-group"><label class="form-label">ملاحظات</label><textarea name="notes" class="form-input" rows="3">{{ $c->notes }}</textarea></div>
                    <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
                </form>
            </div>
        </div>
    </div>
@endforeach
@endsection
