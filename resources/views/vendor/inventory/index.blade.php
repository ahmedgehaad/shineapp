@extends('layouts.vendor')
@section('page_title', 'المخزون')

@section('content')
@if($lowStockItems->isNotEmpty())
<div style="background:rgba(199,123,123,.1);border:1px solid rgba(199,123,123,.25);border-radius:8px;padding:14px 18px;margin-bottom:18px;display:flex;align-items:center;gap:10px;flex-wrap:wrap">
    <i data-lucide="alert-triangle" style="width:20px;height:20px;stroke:var(--rose-deep)"></i>
    <span style="font-size:.88rem;color:var(--rose-deep);font-weight:800">{{ $lowStockItems->count() }} منتج يحتاج إعادة تعبئة</span>
    <span style="font-size:.78rem;color:var(--ink-muted)">{{ $lowStockItems->pluck('name')->take(3)->join('، ') }}</span>
</div>
@endif

<div style="display:flex;justify-content:flex-end;margin-bottom:14px">
    <a href="#" data-modal-target="#inventoryModal" class="btn btn-primary">إضافة منتج</a>
</div>

<div class="vd-card">
    <div class="vd-card-head"><h3>حالة المنتجات</h3></div>
    <div class="vd-card-body" style="padding:0">
        @if($items->isNotEmpty())
            <table class="vd-table">
                <thead><tr><th>المنتج</th><th>الفئة</th><th>الكمية</th><th>الحالة</th><th>تعديل الكمية</th><th></th></tr></thead>
                <tbody>
                    @foreach($items as $item)
                        <tr>
                            <td style="font-weight:800">{{ $item->name }}</td>
                            <td><span style="font-size:.72rem;background:var(--cream-deep);padding:2px 8px;border-radius:100px">{{ $item->category }}</span></td>
                            <td style="font-weight:900;font-size:1.05rem">{{ $item->quantity }}</td>
                            <td>
                                @if($item->quantity <= $item->low_stock_alert)
                                    <span class="status-chip low">منخفض</span>
                                @else
                                    <span class="status-chip ok">متوفر</span>
                                @endif
                            </td>
                            <td>
                                <form method="POST" action="{{ route('vendor.inventory.update', $item) }}" style="display:flex;gap:6px;align-items:center">@csrf @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" class="form-input" style="width:70px;padding:6px 10px;font-size:.85rem" min="0">
                                    <button type="submit" class="btn btn-sm btn-outline">حفظ</button>
                                </form>
                            </td>
                            <td><form method="POST" action="{{ route('vendor.inventory.destroy', $item) }}" onsubmit="return confirm('حذف؟')">@csrf @method('DELETE')<button style="background:none;border:none;color:var(--ink-muted);cursor:pointer;font-family:inherit;font-size:.8rem">حذف</button></form></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div style="padding:16px">{{ $items->links() }}</div>
        @else
            <div class="vd-empty">
                <i data-lucide="package-plus"></i>
                <h3>إضافة المخزون الأساسي</h3>
                <p>يمكن إضافة المنتجات المستخدمة يوميًا وتحديد حد التنبيه لكل منتج.</p>
            </div>
        @endif
    </div>
</div>

<div class="vd-modal-backdrop" id="inventoryModal">
    <div class="vd-modal">
        <div class="vd-modal-head"><h3>إضافة منتج للمخزون</h3><button type="button" class="vd-modal-close" data-modal-close><i data-lucide="x"></i></button></div>
        <div class="vd-modal-body">
            <form method="POST" action="{{ route('vendor.inventory.store') }}">
                @csrf
                <div class="form-group"><label class="form-label">اسم المنتج</label><input type="text" name="name" class="form-input" required></div>
                <div class="form-row">
                    <div class="form-group"><label class="form-label">الفئة</label><select name="category" class="form-select"><option value="makeup">ميك أب</option><option value="hair">شعر</option><option value="nails">أظافر</option><option value="skincare">بشرة</option><option value="tools">أدوات</option></select></div>
                    <div class="form-group"><label class="form-label">الكمية</label><input type="number" name="quantity" class="form-input" min="0" value="1" required></div>
                    <div class="form-group"><label class="form-label">تنبيه عند</label><input type="number" name="low_stock_alert" class="form-input" min="0" value="5"></div>
                </div>
                <button type="submit" class="btn btn-primary">حفظ المنتج</button>
            </form>
        </div>
    </div>
</div>
@endsection
