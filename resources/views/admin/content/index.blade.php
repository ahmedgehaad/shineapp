@extends('layouts.admin')
@section('page_title', 'محتوى الصفحات')
@section('content')
<div class="admin-card"><div class="admin-card-head"><h3>صفحات الموقع</h3></div><div class="admin-card-body" style="padding:0"><table class="admin-table"><thead><tr><th>الصفحة</th><th>Slug</th><th>الأقسام</th><th>الحالة</th><th></th></tr></thead><tbody>
@foreach($pages as $page)
<tr><td><strong>{{ $page->title }}</strong><br><span style="color:var(--ink-muted);font-size:.78rem">{{ $page->key }}</span></td><td>{{ $page->slug ?: '/' }}</td><td>{{ $page->sections_count }}</td><td>{{ $page->is_active ? 'منشورة' : 'متوقفة' }}</td><td><a href="#" data-admin-modal-target="#pageModal{{ $page->id }}" class="btn btn-outline btn-sm">تعديل</a></td></tr>
@endforeach
</tbody></table><div style="padding:16px">{{ $pages->links() }}</div></div></div>
@foreach($pages as $page)
<div class="admin-modal-backdrop" id="pageModal{{ $page->id }}"><div class="admin-modal"><div class="admin-modal-head"><h3>تعديل الصفحة</h3><button class="admin-close" data-admin-modal-close>×</button></div><div class="admin-modal-body"><form method="POST" action="{{ route('admin.content.update',$page) }}">@csrf @method('PATCH')<div class="form-group"><label class="form-label">العنوان</label><input name="title" class="form-input" value="{{ $page->title }}" required></div><div class="form-group"><label class="form-label">SEO Title</label><input name="seo_title" class="form-input" value="{{ $page->seo_title }}"></div><div class="form-group"><label class="form-label">SEO Description</label><textarea name="seo_description" class="form-input" rows="2">{{ $page->seo_description }}</textarea></div><div class="form-group"><label class="form-label">Hero Title</label><input name="hero_title" class="form-input" value="{{ $page->hero_title }}"></div><div class="form-group"><label class="form-label">Hero Subtitle</label><textarea name="hero_subtitle" class="form-input" rows="3">{{ $page->hero_subtitle }}</textarea></div><label style="display:flex;gap:8px;margin-bottom:14px"><input type="checkbox" name="is_active" value="1" @checked($page->is_active)> منشورة</label><button class="btn btn-primary">حفظ</button></form></div></div></div>
@endforeach
@endsection
