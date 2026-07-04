@extends('layouts.admin')
@section('page_title', 'إدارة المستخدمين')
@section('content')
<form method="GET" style="display:flex;gap:8px;margin-bottom:14px;flex-wrap:wrap"><input name="q" class="form-input" value="{{ request('q') }}" placeholder="بحث بالاسم أو البريد أو الهاتف" style="width:300px"><select name="role" class="form-select" style="width:160px"><option value="">كل الأدوار</option><option value="customer" @selected(request('role')==='customer')>عميل</option><option value="expert" @selected(request('role')==='expert')>مقدم خدمة</option><option value="admin" @selected(request('role')==='admin')>أدمن</option></select><button class="btn btn-primary btn-sm">بحث</button></form>
<div class="admin-card"><div class="admin-card-head"><h3>المستخدمون</h3></div><div class="admin-card-body" style="padding:0"><table class="admin-table"><thead><tr><th>الاسم</th><th>البريد</th><th>الهاتف</th><th>الدور</th><th></th></tr></thead><tbody>
@foreach($users as $user)
<tr><td>{{ $user->name }}</td><td>{{ $user->email }}</td><td>{{ $user->phone ?: '-' }}</td><td>{{ $user->role }}</td><td><a href="#" data-admin-modal-target="#userModal{{ $user->id }}" class="btn btn-outline btn-sm">تعديل</a></td></tr>
@endforeach
</tbody></table><div style="padding:16px">{{ $users->links() }}</div></div></div>
@foreach($users as $user)
<div class="admin-modal-backdrop" id="userModal{{ $user->id }}"><div class="admin-modal"><div class="admin-modal-head"><h3>تعديل مستخدم</h3><button class="admin-close" data-admin-modal-close>×</button></div><div class="admin-modal-body"><form method="POST" action="{{ route('admin.users.update',$user) }}">@csrf @method('PATCH')<div class="form-row"><div class="form-group"><label class="form-label">الاسم</label><input name="name" class="form-input" value="{{ $user->name }}" required></div><div class="form-group"><label class="form-label">البريد</label><input name="email" type="email" class="form-input" value="{{ $user->email }}" required></div></div><div class="form-row"><div class="form-group"><label class="form-label">الهاتف</label><input name="phone" class="form-input" value="{{ $user->phone }}"></div><div class="form-group"><label class="form-label">الدور</label><select name="role" class="form-select"><option value="customer" @selected($user->role==='customer')>عميل</option><option value="expert" @selected($user->role==='expert')>مقدم خدمة</option><option value="admin" @selected($user->role==='admin')>أدمن</option></select></div></div><button class="btn btn-primary">حفظ</button></form></div></div></div>
@endforeach
@endsection
