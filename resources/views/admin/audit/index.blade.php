@extends('layouts.admin')
@section('page_title', 'سجل العمليات')
@section('content')
<div class="admin-card"><div class="admin-card-head"><h3>Audit Log</h3></div><table class="admin-table"><thead><tr><th>المستخدم</th><th>الإجراء</th><th>العنصر</th><th>الوقت</th></tr></thead><tbody>@foreach($logs as $log)<tr><td>{{ $log->user?->name ?: '-' }}</td><td>{{ $log->action }}</td><td>{{ class_basename($log->subject_type) }} #{{ $log->subject_id }}</td><td>{{ $log->created_at->format('Y-m-d H:i') }}</td></tr>@endforeach</tbody></table><div style="padding:14px">{{ $logs->links() }}</div></div>
@endsection
