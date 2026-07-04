@extends('layouts.vendor')
@section('page_title', 'الإشعارات')

@php
    $priorityClass = ['high' => 'pending', 'normal' => 'confirmed', 'low' => 'ok'];
@endphp

@section('content')
<div class="vd-page-head">
    <div>
        <h1>مركز الإشعارات</h1>
        <p>تنبيهات التشغيل المهمة: حجوزات، مخزون، عضويات، وفريق العمل.</p>
    </div>
    @if($unreadCount)
        <form method="POST" action="{{ route('vendor.notifications.read-all') }}">@csrf<button class="btn btn-outline"><i data-lucide="check-check"></i> تعليم الكل كمقروء</button></form>
    @endif
</div>

<div class="vd-card">
    <div class="vd-card-body" style="padding:0">
        @forelse($notifications as $notification)
            <div class="vd-list-row" style="{{ $notification->read_at ? '' : 'background:#fffaf1' }}">
                <div style="display:flex;gap:12px;align-items:flex-start">
                    <div style="width:38px;height:38px;border-radius:8px;background:var(--cream);display:grid;place-items:center;color:var(--gold)"><i data-lucide="bell" style="width:18px;height:18px"></i></div>
                    <div>
                        <strong>{{ $notification->title }}</strong>
                        <p>{{ $notification->body }}</p>
                        <div style="font-size:.72rem;color:var(--ink-muted)">{{ $notification->created_at->diffForHumans() }}</div>
                    </div>
                </div>
                <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
                    <span class="status-chip {{ $priorityClass[$notification->priority] ?? 'confirmed' }}">{{ $notification->priority === 'high' ? 'مهم' : 'تنبيه' }}</span>
                    @if($notification->action_url)
                        <a href="{{ $notification->action_url }}" class="btn btn-outline btn-sm">فتح</a>
                    @endif
                    @unless($notification->read_at)
                        <form method="POST" action="{{ route('vendor.notifications.read', $notification) }}">@csrf<button class="btn btn-sm" style="background:var(--success);color:#fff">تم</button></form>
                    @endunless
                </div>
            </div>
        @empty
            <div class="vd-empty">
                <i data-lucide="bell-off"></i>
                <h3>لا توجد إشعارات</h3>
                <p>عند وجود حجز يحتاج إجراء، مخزون منخفض، أو عضوية تحتاج متابعة سيظهر التنبيه هنا.</p>
            </div>
        @endforelse
    </div>
    <div style="padding:14px">{{ $notifications->links() }}</div>
</div>
@endsection
