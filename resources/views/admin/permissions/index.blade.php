@extends('layouts.admin')
@section('page_title', 'الصلاحيات')
@section('content')
<div class="admin-card"><div class="admin-card-head"><h3>إضافة أو تعديل صلاحية</h3></div><div class="admin-card-body"><form method="POST" action="{{ route('admin.permissions.store') }}">@csrf<div class="form-row"><select name="role" class="form-select">@foreach($roles as $role)<option value="{{ $role }}">{{ $role }}</option>@endforeach</select><select name="permission" class="form-select">@foreach($availablePermissions as $permission)<option value="{{ $permission }}">{{ $permission }}</option>@endforeach</select><label><input type="checkbox" name="allowed" value="1" checked> مسموح</label><button class="btn btn-primary">حفظ</button></div></form></div></div>
<div class="admin-card"><div class="admin-card-head"><h3>الصلاحيات الحالية</h3></div><table class="admin-table"><thead><tr><th>الدور</th><th>الصلاحية</th><th>الحالة</th></tr></thead><tbody>@foreach($permissions as $permission)<tr><td>{{ $permission->role }}</td><td>{{ $permission->permission }}</td><td>{{ $permission->allowed ? 'مسموح' : 'ممنوع' }}</td></tr>@endforeach</tbody></table></div>
@endsection
