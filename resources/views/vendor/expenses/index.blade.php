@extends('layouts.vendor')
@section('page_title', 'المصروفات')

@section('content')
<div class="vd-stats" style="grid-template-columns:1fr">
    <div class="vd-stat accent"><div class="label">إجمالي مصروفات الشهر</div><div class="value">{{ number_format($monthlyTotal) }} جنيه</div></div>
</div>

<div style="display:flex;justify-content:flex-end;margin-bottom:14px">
    <a href="#" data-modal-target="#expenseModal" class="btn btn-primary">إضافة مصروف</a>
</div>

<div class="vd-card">
    <div class="vd-card-head"><h3>سجل المصروفات</h3></div>
    <div class="vd-card-body" style="padding:0">
        @if($expenses->isNotEmpty())
            <table class="vd-table">
                <thead><tr><th>التاريخ</th><th>الوصف</th><th>الفئة</th><th>المبلغ</th><th></th></tr></thead>
                <tbody>
                    @foreach($expenses as $e)
                        <tr>
                            <td>{{ $e->expense_date->translatedFormat('j F Y') }}</td>
                            <td style="font-weight:700">{{ $e->title }}</td>
                            <td><span style="font-size:.72rem;background:var(--cream-deep);padding:2px 8px;border-radius:100px">{{ $e->category }}</span></td>
                            <td style="font-weight:700;color:var(--rose-deep)">{{ number_format($e->amount) }} جنيه</td>
                            <td><form method="POST" action="{{ route('vendor.expenses.destroy', $e) }}" onsubmit="return confirm('حذف؟')">@csrf @method('DELETE')<button style="background:none;border:none;color:var(--ink-muted);cursor:pointer;font-family:inherit;font-size:.8rem">حذف</button></form></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div style="padding:16px">{{ $expenses->links() }}</div>
        @else
            <div style="text-align:center;padding:40px;color:var(--ink-muted)"><p>لا مصروفات مسجلة</p></div>
        @endif
    </div>
</div>

<div class="vd-modal-backdrop" id="expenseModal">
    <div class="vd-modal">
        <div class="vd-modal-head"><h3>إضافة مصروف</h3><button type="button" class="vd-modal-close" data-modal-close><i data-lucide="x"></i></button></div>
        <div class="vd-modal-body">
            <form method="POST" action="{{ route('vendor.expenses.store') }}">
                @csrf
                <div class="form-group"><label class="form-label">الوصف</label><input type="text" name="title" class="form-input" placeholder="مثال: مستلزمات ميك أب" required></div>
                <div class="form-row">
                    <div class="form-group"><label class="form-label">الفئة</label><select name="category" class="form-select"><option value="supplies">مستلزمات</option><option value="rent">إيجار</option><option value="transport">مواصلات</option><option value="marketing">تسويق</option><option value="other">أخرى</option></select></div>
                    <div class="form-group"><label class="form-label">المبلغ</label><input type="number" name="amount" class="form-input" min="0" required></div>
                    <div class="form-group"><label class="form-label">التاريخ</label><input type="date" name="expense_date" class="form-input" value="{{ date('Y-m-d') }}" required></div>
                </div>
                <button type="submit" class="btn btn-primary">حفظ المصروف</button>
            </form>
        </div>
    </div>
</div>
@endsection
