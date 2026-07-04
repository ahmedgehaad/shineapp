@extends('layouts.vendor')
@section('page_title', 'ملاحظاتي')

@section('content')
<div class="vd-card" style="margin-bottom:20px">
    <div class="vd-card-head"><h3>ملاحظة جديدة</h3></div>
    <div class="vd-card-body">
        <form method="POST" action="{{ route('vendor.notes.store') }}">
            @csrf
            <div class="form-group"><input type="text" name="title" class="form-input" placeholder="عنوان الملاحظة..." required></div>
            <div class="form-group"><textarea name="body" class="form-input" rows="3" placeholder="المحتوى..." style="resize:vertical"></textarea></div>
            <button type="submit" class="btn btn-primary btn-sm">إضافة</button>
        </form>
    </div>
</div>

@if($notes->isNotEmpty())
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:14px">
        @foreach($notes as $note)
            <div class="vd-card" style="margin-bottom:0;{{ $note->is_pinned ? 'border-color:var(--gold);' : '' }}">
                <div class="vd-card-head">
                    <h3 style="font-size:.88rem">{{ $note->is_pinned ? '📌 ' : '' }}{{ $note->title }}</h3>
                    <span style="font-size:.7rem;color:var(--ink-muted)">{{ $note->created_at->diffForHumans() }}</span>
                </div>
                <div class="vd-card-body" style="padding:14px 20px">
                    @if($note->body)<p style="font-size:.85rem;color:var(--ink-soft);line-height:1.6;white-space:pre-line">{{ $note->body }}</p>@endif
                    <div style="display:flex;gap:8px;margin-top:10px">
                        <form method="POST" action="{{ route('vendor.notes.pin', $note) }}">@csrf<button style="background:none;border:none;color:var(--gold);cursor:pointer;font-size:.78rem;font-family:inherit">{{ $note->is_pinned ? 'إزالة التثبيت' : 'تثبيت' }}</button></form>
                        <form method="POST" action="{{ route('vendor.notes.destroy', $note) }}" onsubmit="return confirm('حذف؟')">@csrf @method('DELETE')<button style="background:none;border:none;color:var(--ink-muted);cursor:pointer;font-size:.78rem;font-family:inherit">حذف</button></form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div style="margin-top:16px">{{ $notes->links() }}</div>
@else
    <div class="vd-card"><div class="vd-card-body" style="text-align:center;padding:40px;color:var(--ink-muted)"><p>لا توجد ملاحظات مسجلة حاليًا.</p></div></div>
@endif
@endsection
