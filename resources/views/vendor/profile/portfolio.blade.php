@extends('layouts.vendor')
@section('page_title', 'البورتفوليو')

@push('styles')
<style>
    .portfolio-manager{display:grid;grid-template-columns:360px 1fr;gap:18px;align-items:start}
    .portfolio-upload-card{position:sticky;top:18px}
    .portfolio-grid-admin{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:14px}
    .portfolio-admin-card{background:#fff;border:1px solid var(--cream-deep);border-radius:8px;overflow:hidden;box-shadow:0 12px 26px rgba(47,34,25,.045)}
    .portfolio-admin-img{position:relative;background:#f3eee8}
    .portfolio-admin-img img{width:100%;aspect-ratio:1;object-fit:cover;display:block}
    .portfolio-admin-badges{position:absolute;top:10px;right:10px;left:10px;display:flex;gap:6px;justify-content:space-between;align-items:flex-start}
    .portfolio-admin-body{padding:12px 13px}
    .portfolio-admin-body h3{font-size:.95rem;font-weight:900;margin:0 0 6px;color:var(--ink)}
    .portfolio-admin-body p{font-size:.76rem;color:var(--ink-muted);margin:0;line-height:1.5}
    .portfolio-actions{display:flex;gap:8px;align-items:center;justify-content:space-between;margin-top:12px}
    .catalog-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px}
    .service-form-section{border:1px solid var(--cream-deep);border-radius:8px;padding:14px;margin-bottom:14px;background:#fffdfa}
    .service-form-section h4{margin:0 0 12px;font-size:.9rem;font-weight:900;color:var(--ink)}
    .service-channels{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px}
    .service-channel{display:inline-flex;align-items:center;gap:6px;background:var(--cream);border:1px solid var(--cream-deep);border-radius:999px;padding:6px 10px;font-size:.76rem;font-weight:900;color:var(--ink-muted)}
    .image-effect-preview{display:grid;grid-template-columns:repeat(5,1fr);gap:6px;margin-top:8px}
    .image-effect-preview span{border:1px solid var(--cream-deep);border-radius:999px;padding:6px 8px;text-align:center;font-size:.72rem;font-weight:800;color:var(--ink-muted);background:#fffdfa}
    .vd-modal-backdrop:target{display:flex}
    @media(max-width:900px){.portfolio-manager{grid-template-columns:1fr}.portfolio-upload-card{position:static}.portfolio-grid-admin{grid-template-columns:repeat(2,1fr)}.catalog-grid{grid-template-columns:1fr}}
    @media(max-width:560px){.portfolio-grid-admin{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
<div class="portfolio-manager">
    <div class="vd-card portfolio-upload-card">
        <div class="vd-card-head">
            <h3>إضافة صورة جديدة</h3>
        </div>
        <div class="vd-card-body">
            <form method="POST" action="{{ route('vendor.portfolio.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label class="form-label">عنوان الصورة</label>
                    <input type="text" name="title" class="form-input" placeholder="مثال: إطلالة عروسة ناعمة" required>
                </div>
                <div class="form-group">
                    <label class="form-label">رفع الصورة</label>
                    <input type="file" name="portfolio_image" class="form-input" accept="image/*" required>
                    <div class="vd-hint" style="margin-top:8px">سيتم قص الصورة إلى مربع مناسب للبورتفوليو وتحسينها تلقائيًا.</div>
                </div>
                <div class="form-group">
                    <label class="form-label">تحسين الصورة</label>
                    <select name="image_effect" class="form-select">
                        <option value="balanced">طبيعي موحد</option>
                        <option value="bright">إضاءة أعلى</option>
                        <option value="warm">دفء ذهبي خفيف</option>
                        <option value="soft">نعومة للبشرة</option>
                        <option value="clean">كونتراست نظيف</option>
                    </select>
                    <div class="image-effect-preview">
                        <span>طبيعي</span>
                        <span>فاتح</span>
                        <span>دافئ</span>
                        <span>ناعم</span>
                        <span>نظيف</span>
                    </div>
                </div>
                <label class="service-channel" style="margin-bottom:10px"><input type="checkbox" name="is_featured" value="1"> صورة مميزة</label>
                <label class="service-channel" style="margin-bottom:14px"><input type="checkbox" name="is_active" value="1" checked> ظاهرة في الملف العام</label>
                <button type="submit" class="btn btn-primary" style="width:100%"><i data-lucide="upload"></i> رفع وتجهيز الصورة</button>
            </form>
        </div>
    </div>

    <div>
        @if($items->isNotEmpty())
            <div class="portfolio-grid-admin">
                @foreach($items as $item)
                    <article class="portfolio-admin-card">
                        <div class="portfolio-admin-img">
                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy">
                            <div class="portfolio-admin-badges">
                                <span class="vd-chip {{ $item->is_active ? 'success' : '' }}">{{ $item->is_active ? 'ظاهرة' : 'مخفية' }}</span>
                                @if($item->is_featured)
                                    <span class="vd-chip">مميزة</span>
                                @endif
                            </div>
                        </div>
                        <div class="portfolio-admin-body">
                            <h3>{{ $item->title }}</h3>
                            <p>ترتيب الظهور: {{ $item->sort_order }}</p>
                            <div class="portfolio-actions">
                                <a href="#editPortfolio{{ $item->id }}" class="btn btn-outline btn-sm" data-modal-target="#editPortfolio{{ $item->id }}"><i data-lucide="sliders-horizontal"></i> تعديل</a>
                                <form method="POST" action="{{ route('vendor.portfolio.destroy', $item) }}" onsubmit="return confirm('حذف الصورة من البورتفوليو؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-outline btn-sm" type="submit"><i data-lucide="trash-2"></i> حذف</button>
                                </form>
                            </div>
                        </div>
                    </article>

                    <div class="vd-modal-backdrop" id="editPortfolio{{ $item->id }}">
                        <div class="vd-modal">
                            <div class="vd-modal-head">
                                <h3>تعديل صورة البورتفوليو</h3>
                                <a href="#" class="vd-modal-close" data-modal-close><i data-lucide="x"></i></a>
                            </div>
                            <form method="POST" action="{{ route('vendor.portfolio.update', $item) }}" class="vd-modal-body" enctype="multipart/form-data">
                                @csrf
                                @method('PATCH')
                                <div class="service-form-section">
                                    <h4>الصورة الحالية</h4>
                                    <img src="{{ $item->image_url }}" style="width:100%;max-height:260px;object-fit:cover;border-radius:8px;border:1px solid var(--cream-deep)" alt="{{ $item->title }}">
                                </div>
                                <div class="service-form-section">
                                    <h4>بيانات الصورة</h4>
                                    <div class="catalog-grid">
                                        <div class="form-group">
                                            <label class="form-label">العنوان</label>
                                            <input type="text" name="title" class="form-input" value="{{ $item->title }}" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">ترتيب الظهور</label>
                                            <input type="number" name="sort_order" class="form-input" value="{{ $item->sort_order }}" min="0">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">استبدال الصورة</label>
                                        <input type="file" name="portfolio_image" class="form-input" accept="image/*">
                                        <div class="vd-hint" style="margin-top:8px">اختيار صورة جديدة سيستبدل الحالية بعد قصها وتحسينها.</div>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">تحسين الصورة عند الاستبدال</label>
                                        <select name="image_effect" class="form-select">
                                            <option value="balanced">طبيعي موحد</option>
                                            <option value="bright">إضاءة أعلى</option>
                                            <option value="warm">دفء ذهبي خفيف</option>
                                            <option value="soft">نعومة للبشرة</option>
                                            <option value="clean">كونتراست نظيف</option>
                                        </select>
                                    </div>
                                    <div class="service-channels">
                                        <label class="service-channel"><input type="checkbox" name="is_featured" value="1" @checked($item->is_featured)> صورة مميزة</label>
                                        <label class="service-channel"><input type="checkbox" name="is_active" value="1" @checked($item->is_active)> ظاهرة في الملف العام</label>
                                    </div>
                                </div>
                                <button class="btn btn-primary">حفظ التعديلات</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="vd-card">
                <div class="vd-empty">
                    <i data-lucide="image"></i>
                    <h3>لا توجد صور في البورتفوليو</h3>
                    <p>ارفعي أول صورة وسيتم تجهيزها تلقائيًا لتظهر بمقاس موحد في الملف العام.</p>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
