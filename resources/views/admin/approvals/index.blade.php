@extends('layouts.admin')
@section('page_title', 'طلبات الموافقة')
@section('content')
<div class="admin-card"><div class="admin-card-head"><h3>Approval Queue</h3></div><div class="admin-card-body" style="padding:0"><table class="admin-table"><thead><tr><th>الطلب</th><th>مقدم الخدمة</th><th>النوع</th><th>الحالة</th><th>قرار</th></tr></thead><tbody>
@foreach($items as $item)
<tr><td><strong>{{ $item->title }}</strong><br><span style="color:var(--admin-muted)">{{ $item->created_at->format('Y-m-d H:i') }}</span></td><td>{{ $item->expert?->name ?: '-' }}</td><td>{{ $item->type }}</td><td>{{ $item->status }}</td><td><form method="POST" action="{{ route('admin.approvals.update',$item) }}" style="display:flex;gap:6px">@csrf @method('PATCH')<select name="status" class="form-select"><option value="approved">قبول</option><option value="rejected">رفض</option><option value="needs_changes">تعديلات</option></select><input name="review_notes" class="form-input" placeholder="ملاحظات"><button class="btn btn-primary btn-sm">حفظ</button></form></td></tr>
@endforeach
</tbody></table><div style="padding:14px">{{ $items->links() }}</div></div></div>
<div class="admin-card"><div class="admin-card-head"><h3>طلبات انضمام مقدمي الخدمات</h3></div><div class="admin-card-body" style="padding:0"><table class="admin-table"><thead><tr><th>الاسم</th><th>الهاتف</th><th>الخدمة</th><th>الحالة</th></tr></thead><tbody>@foreach($applications as $app)<tr><td>{{ $app->name }}</td><td>{{ $app->phone }}</td><td>{{ $app->service_type }}</td><td>{{ $app->status ?? 'pending' }}</td></tr>@endforeach</tbody></table></div></div>
@endsection
