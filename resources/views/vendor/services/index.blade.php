@extends('layouts.vendor')

@section('title', 'الخدمات والأسعار')
@section('page_title', 'الخدمات والأسعار')

@push('styles')
<style>
    .services-toolbar{display:grid;grid-template-columns:1fr auto;gap:14px;align-items:end;margin-bottom:18px}
    .services-toolbar h1{font-size:1.55rem;font-weight:900;margin:0 0 5px}
    .services-toolbar p{margin:0;color:var(--ink-muted);font-size:.9rem;line-height:1.6}
    .vendor-service-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:14px}
    .vendor-service-card{background:#fff;border:1px solid var(--cream-deep);border-radius:8px;overflow:hidden;box-shadow:0 12px 26px rgba(47,34,25,.045)}
    .vendor-service-card-head{padding:15px 16px;border-bottom:1px solid var(--cream-deep);display:flex;justify-content:space-between;gap:12px;align-items:flex-start;background:#fffaf5}
    .service-title{font-size:1rem;font-weight:900;margin-bottom:5px;color:var(--ink)}
    .service-meta{font-size:.78rem;color:var(--ink-muted);line-height:1.5}
    .vendor-service-card-body{padding:15px 16px}
    .service-facts{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:12px}
    .service-fact{border:1px solid var(--cream-deep);border-radius:8px;background:#fbfaf7;padding:11px}
    .service-fact span{display:block;color:var(--ink-muted);font-size:.73rem;font-weight:800;margin-bottom:4px}
    .service-fact strong{display:block;color:var(--ink);font-size:1rem;font-weight:900}
    .service-channels{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px}
    .service-channel{display:inline-flex;align-items:center;gap:6px;background:var(--cream);border:1px solid var(--cream-deep);border-radius:999px;padding:6px 10px;font-size:.76rem;font-weight:900;color:var(--ink-muted)}
    .service-channel.on{background:rgba(42,123,46,.1);border-color:rgba(42,123,46,.18);color:var(--success)}
    .service-footer{display:flex;align-items:center;justify-content:space-between;gap:10px;border-top:1px solid var(--cream-deep);padding-top:12px}
    .service-footer small{color:var(--ink-muted);font-size:.76rem;line-height:1.5}
    .catalog-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px}
    .service-cover{height:132px;background:#f3eee8;border-bottom:1px solid var(--cream-deep);overflow:hidden}
    .service-cover img{width:100%;height:100%;object-fit:cover}
    .service-cover-empty{height:100%;display:grid;place-items:center;color:var(--ink-muted);font-weight:900;font-size:.82rem}
    .service-form-section{border:1px solid var(--cream-deep);border-radius:8px;padding:14px;margin-bottom:14px;background:#fffdfa}
    .service-form-section h4{margin:0 0 12px;font-size:.9rem;font-weight:900;color:var(--ink)}
    .vd-modal-backdrop:target{display:flex}
    @media(max-width:760px){.services-toolbar{grid-template-columns:1fr}.vendor-service-grid,.catalog-grid,.service-facts{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
<div class="services-toolbar">
    <div>
        <h1>الخدمات والأسعار</h1>
        <p>الخدمات المتضافة حاليًا في صالونك. اضغطي تعديل عند الحاجة لتغيير السعر، المدة، أو طريقة تقديم الخدمة.</p>
    </div>
    <a href="#serviceModal" class="btn btn-primary" data-modal-target="#serviceModal"><i data-lucide="plus"></i> إضافة خدمة</a>
</div>

<div class="vendor-service-grid">
    @forelse($expertServices as $service)
        @php
            $recipeItems = $serviceRecipes->get($service->id, collect());
            $assignedStaff = $serviceStaffIds->get($service->id, []);
            $actualCost = (float) ($service->pivot->actual_cost ?? $recipeItems->sum('estimated_cost'));
            $salePrice = (float) ($service->pivot->price ?? $service->starting_price);
            $profitMargin = $salePrice > 0 ? round((($salePrice - $actualCost) / $salePrice) * 100) : 0;
        @endphp
        <article class="vendor-service-card">
            <div class="service-cover">
                @if($service->pivot->image_path)
                    <img src="{{ asset('storage/'.$service->pivot->image_path) }}" alt="{{ $service->pivot->custom_name ?: $service->name_ar }}">
                @elseif($service->image_url)
                    <img src="{{ $service->image_url }}" alt="{{ $service->name_ar }}">
                @else
                    <div class="service-cover-empty"><i data-lucide="image"></i> لا توجد صورة</div>
                @endif
            </div>
            <div class="vendor-service-card-head">
                <div>
                    <div class="service-title">{{ $service->pivot->custom_name ?: $service->name_ar }}</div>
                    <div class="service-meta">{{ $service->category?->name_ar ?: 'خدمة' }} · السعر الأساسي {{ number_format($service->starting_price) }} جنيه</div>
                </div>
                <span class="vd-chip {{ $service->pivot->is_active ? 'success' : '' }}">{{ $service->pivot->is_active ? 'ظاهرة للعميلات' : 'مخفية' }}</span>
            </div>
            <div class="vendor-service-card-body">
                <div class="service-facts">
                    <div class="service-fact">
                        <span>سعر الصالون</span>
                        <strong>{{ number_format($service->pivot->price ?? $service->starting_price) }} جنيه</strong>
                    </div>
                    <div class="service-fact">
                        <span>سعر الزيارة المنزلية</span>
                        <strong>{{ $service->pivot->home_price ? number_format($service->pivot->home_price).' جنيه' : 'غير محدد' }}</strong>
                    </div>
                    <div class="service-fact">
                        <span>مدة التنفيذ</span>
                        <strong>{{ $service->pivot->duration_minutes ?? $service->duration_min_minutes ?? 60 }} دقيقة</strong>
                    </div>
                    <div class="service-fact">
                        <span>مقدم الحجز</span>
                        <strong>{{ $service->pivot->deposit_percent ?? 0 }}%</strong>
                    </div>
                    <div class="service-fact">
                        <span>التكلفة الفعلية</span>
                        <strong>{{ number_format($actualCost) }} جنيه</strong>
                    </div>
                    <div class="service-fact">
                        <span>هامش الربح التقريبي</span>
                        <strong>{{ $profitMargin }}%</strong>
                    </div>
                </div>
                @if($service->pivot->custom_description)
                    <p style="margin:0 0 12px;color:var(--ink-muted);font-size:.82rem;line-height:1.6">{{ $service->pivot->custom_description }}</p>
                @endif

                <div class="service-channels">
                    <span class="service-channel {{ $service->pivot->is_salon_available ? 'on' : '' }}"><i data-lucide="store"></i> داخل الصالون</span>
                    <span class="service-channel {{ $service->pivot->is_home_available ? 'on' : '' }}"><i data-lucide="home"></i> منزلي</span>
                    <span class="service-channel {{ $service->pivot->is_active ? 'on' : '' }}"><i data-lucide="eye"></i> ظاهرة</span>
                </div>

                <div class="service-footer">
                    <small>تستخدم في الحجز، نقطة البيع، التقارير، وربط مخزون الخدمات.</small>
                    <a href="#editService{{ $service->id }}" class="btn btn-outline btn-sm" data-modal-target="#editService{{ $service->id }}">
                        <i data-lucide="settings-2"></i>
                        تعديل
                    </a>
                </div>
            </div>
        </article>

        <div class="vd-modal-backdrop" id="editService{{ $service->id }}">
            <div class="vd-modal">
                <div class="vd-modal-head">
                    <h3>تعديل {{ $service->name_ar }}</h3>
                    <a href="#" class="vd-modal-close" data-modal-close><i data-lucide="x"></i></a>
                </div>
                <form method="POST" action="{{ route('vendor.services.update', $service) }}" class="vd-modal-body" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')
                    <div class="service-form-section">
                        <h4>بيانات الظهور للعميلة</h4>
                        <div class="catalog-grid">
                            <div class="form-group">
                                <label class="form-label">اسم الخدمة في صالونك</label>
                                <input type="text" name="custom_name" class="form-input" value="{{ $service->pivot->custom_name }}" placeholder="{{ $service->name_ar }}">
                            </div>
                            <div class="form-group">
                                <label class="form-label">ترتيب الظهور</label>
                                <input type="number" name="sort_order" class="form-input" value="{{ $service->pivot->sort_order ?? 0 }}" min="0">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">وصف الخدمة للعميلات</label>
                            <textarea name="custom_description" class="form-input" rows="3" placeholder="مثال: خدمة كاملة تشمل التحضير، التنفيذ، والتثبيت المناسب للمناسبة.">{{ $service->pivot->custom_description }}</textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">صورة الخدمة</label>
                            <input type="file" name="service_image" class="form-input" accept="image/*">
                            <div class="vd-hint" style="margin-top:8px">سيتم قص الصورة وتحسينها تلقائيًا لمقاس عرض الخدمات.</div>
                            @if($service->pivot->image_path)
                                <div class="vd-hint" style="margin-top:8px">تم رفع صورة حاليًا. اختيار صورة جديدة سيستبدلها.</div>
                            @endif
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
                        </div>
                    </div>

                    <div class="service-form-section">
                        <h4>السعر والوقت</h4>
                        <div class="catalog-grid">
                            <div class="form-group">
                                <label class="form-label">السعر داخل الصالون</label>
                                <input type="number" name="price" class="form-input" value="{{ $service->pivot->price ?? $service->starting_price }}" min="0">
                            </div>
                            <div class="form-group">
                                <label class="form-label">سعر الزيارة المنزلية</label>
                                <input type="number" name="home_price" class="form-input" value="{{ $service->pivot->home_price }}" min="0" placeholder="اتركيه فارغًا لو غير متاح">
                            </div>
                            <div class="form-group">
                                <label class="form-label">مدة التنفيذ بالدقائق</label>
                                <input type="number" name="duration_minutes" class="form-input" value="{{ $service->pivot->duration_minutes ?? $service->duration_min_minutes ?? 60 }}" min="15">
                            </div>
                            <div class="form-group">
                                <label class="form-label">وقت التحضير قبل الخدمة</label>
                                <input type="number" name="prep_minutes" class="form-input" value="{{ $service->pivot->prep_minutes ?? 0 }}" min="0">
                            </div>
                            <div class="form-group">
                                <label class="form-label">وقت التنظيف بعد الخدمة</label>
                                <input type="number" name="cleanup_minutes" class="form-input" value="{{ $service->pivot->cleanup_minutes ?? 0 }}" min="0">
                            </div>
                            <div class="form-group">
                                <label class="form-label">نسبة مقدم الحجز %</label>
                                <input type="number" name="deposit_percent" class="form-input" value="{{ $service->pivot->deposit_percent ?? 0 }}" min="0" max="100">
                            </div>
                            <div class="form-group">
                                <label class="form-label">التكلفة الفعلية التقريبية</label>
                                <input type="number" name="actual_cost" class="form-input" value="{{ $service->pivot->actual_cost ?? $recipeItems->sum('estimated_cost') }}" min="0">
                            </div>
                        </div>
                    </div>

                    <div class="service-form-section">
                        <h4>التفاصيل التشغيلية</h4>
                        <div class="form-group">
                            <label class="form-label">ما يشمله السعر</label>
                            <textarea name="included_items" class="form-input" rows="2" placeholder="مثال: تحضير البشرة، تنفيذ كامل، تثبيت، لمسات نهائية.">{{ $service->pivot->included_items }}</textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">سياسة إلغاء خاصة بالخدمة</label>
                            <textarea name="cancellation_policy" class="form-input" rows="2" placeholder="مثال: يمكن الإلغاء قبل 24 ساعة بدون رسوم.">{{ $service->pivot->cancellation_policy }}</textarea>
                        </div>
                        <div class="catalog-grid">
                            <div class="form-group">
                                <label class="form-label">تعليمات قبل الخدمة</label>
                                <textarea name="before_care_notes" class="form-input" rows="3" placeholder="مثال: يفضل عدم وضع منتجات قبل الموعد.">{{ $service->pivot->before_care_notes }}</textarea>
                            </div>
                            <div class="form-group">
                                <label class="form-label">تعليمات بعد الخدمة</label>
                                <textarea name="after_care_notes" class="form-input" rows="3" placeholder="مثال: تجنب الماء لمدة ساعتين.">{{ $service->pivot->after_care_notes }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="service-form-section">
                        <h4>الفنيون والمخزون</h4>
                        <div class="form-group">
                            <label class="form-label">الفنيون المؤهلون للخدمة</label>
                            <div class="service-channels">
                                @foreach($staff as $member)
                                    <label class="service-channel"><input type="checkbox" name="staff_ids[]" value="{{ $member->id }}" @checked(in_array($member->id, $assignedStaff, true))> {{ $member->name }}</label>
                                @endforeach
                            </div>
                        </div>
                        <div class="catalog-grid">
                            @for($i = 0; $i < 3; $i++)
                                @php($recipe = $recipeItems->values()->get($i))
                                <div class="form-group">
                                    <label class="form-label">منتج مستخدم</label>
                                    <select name="inventory_ids[]" class="form-select">
                                        <option value="">بدون منتج</option>
                                        @foreach($inventoryItems as $item)
                                            <option value="{{ $item->id }}" @selected($recipe?->vendor_inventory_id === $item->id)>{{ $item->name }} · {{ $item->quantity }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">الكمية المستخدمة</label>
                                    <input type="number" step="0.01" min="0" name="inventory_quantities[]" class="form-input" value="{{ $recipe?->quantity_used }}">
                                </div>
                            @endfor
                        </div>
                    </div>

                    <div class="service-form-section">
                        <h4>القنوات والحالة</h4>
                        <div class="service-channels">
                            <label class="service-channel"><input type="checkbox" name="is_salon_available" value="1" @checked($service->pivot->is_salon_available)> داخل الصالون</label>
                            <label class="service-channel"><input type="checkbox" name="is_home_available" value="1" @checked($service->pivot->is_home_available)> منزلي</label>
                            <label class="service-channel"><input type="checkbox" name="is_active" value="1" @checked($service->pivot->is_active)> ظاهرة للعميلات</label>
                        </div>
                    </div>
                    <button class="btn btn-primary">حفظ التعديلات</button>
                </form>
            </div>
        </div>
    @empty
        <div class="vd-card" style="grid-column:1/-1">
            <div class="vd-empty">
                <i data-lucide="sparkles"></i>
                <h3>لم تتم إضافة خدمات بعد</h3>
                <p>اختاري الخدمات التي يقدمها الصالون من الكتالوج، ثم حددي السعر والمدة وطريقة التقديم.</p>
                <a href="#serviceModal" data-modal-target="#serviceModal" class="btn btn-primary btn-sm">إضافة خدمة</a>
            </div>
        </div>
    @endforelse
</div>

<div class="vd-modal-backdrop" id="serviceModal">
    <div class="vd-modal">
        <div class="vd-modal-head">
            <h3>إضافة خدمة من الكتالوج</h3>
            <a href="#" class="vd-modal-close" data-modal-close><i data-lucide="x"></i></a>
        </div>
        <div class="vd-modal-body">
            @if($catalogServices->isNotEmpty())
                <form method="POST" action="{{ route('vendor.services.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="service-form-section">
                        <h4>اختيار الخدمة</h4>
                        <div class="form-group">
                            <label class="form-label">الخدمة</label>
                            <select name="service_id" class="form-select" required>
                                @foreach($catalogServices as $service)
                                    <option value="{{ $service->id }}">{{ $service->name_ar }} - {{ $service->category?->name_ar }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="catalog-grid">
                            <div class="form-group"><label class="form-label">اسم مخصص للظهور</label><input type="text" name="custom_name" class="form-input" placeholder="اختياري"></div>
                            <div class="form-group">
                                <label class="form-label">صورة الخدمة</label>
                                <input type="file" name="service_image" class="form-input" accept="image/*">
                                <div class="vd-hint" style="margin-top:8px">سيتم تجهيز الصورة تلقائيًا لمقاس العرض.</div>
                            </div>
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
                        </div>
                        <div class="form-group"><label class="form-label">وصف الخدمة</label><textarea name="custom_description" class="form-input" rows="3"></textarea></div>
                    </div>

                    <div class="service-form-section">
                        <h4>السعر والوقت</h4>
                        <div class="catalog-grid">
                            <div class="form-group"><label class="form-label">السعر داخل الصالون</label><input type="number" name="price" class="form-input" min="0" required></div>
                            <div class="form-group"><label class="form-label">سعر الزيارة المنزلية</label><input type="number" name="home_price" class="form-input" min="0"></div>
                            <div class="form-group"><label class="form-label">مدة التنفيذ بالدقائق</label><input type="number" name="duration_minutes" class="form-input" min="15" value="90" required></div>
                            <div class="form-group"><label class="form-label">نسبة مقدم الحجز %</label><input type="number" name="deposit_percent" class="form-input" min="0" max="100" value="0"></div>
                            <div class="form-group"><label class="form-label">التكلفة الفعلية التقريبية</label><input type="number" name="actual_cost" class="form-input" min="0" value="0"></div>
                        </div>
                    </div>

                    <div class="service-form-section">
                        <h4>الفنيون والمخزون</h4>
                        <div class="form-group">
                            <label class="form-label">الفنيون المؤهلون للخدمة</label>
                            <div class="service-channels">
                                @foreach($staff as $member)
                                    <label class="service-channel"><input type="checkbox" name="staff_ids[]" value="{{ $member->id }}"> {{ $member->name }}</label>
                                @endforeach
                            </div>
                        </div>
                        <div class="catalog-grid">
                            @for($i = 0; $i < 2; $i++)
                                <div class="form-group">
                                    <label class="form-label">منتج مستخدم</label>
                                    <select name="inventory_ids[]" class="form-select">
                                        <option value="">بدون منتج</option>
                                        @foreach($inventoryItems as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }} · {{ $item->quantity }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group"><label class="form-label">الكمية المستخدمة</label><input type="number" step="0.01" min="0" name="inventory_quantities[]" class="form-input"></div>
                            @endfor
                        </div>
                        <div class="form-group">
                            <label class="form-label">سياسة إلغاء خاصة بالخدمة</label>
                            <textarea name="cancellation_policy" class="form-input" rows="2"></textarea>
                        </div>
                    </div>

                    <div class="service-form-section">
                        <h4>القنوات والحالة</h4>
                        <div class="service-channels">
                            <label class="service-channel"><input type="checkbox" name="is_salon_available" value="1" checked> داخل الصالون</label>
                            <label class="service-channel"><input type="checkbox" name="is_home_available" value="1" checked> منزلي</label>
                            <label class="service-channel"><input type="checkbox" name="is_active" value="1" checked> ظاهرة للعميلات</label>
                        </div>
                    </div>
                    <button class="btn btn-primary">إضافة الخدمة</button>
                </form>
            @else
                <div class="vd-empty" style="padding:22px">
                    <i data-lucide="check-circle"></i>
                    <h3>كل خدمات الكتالوج مضافة بالفعل</h3>
                    <p>يمكنك تعديل أي خدمة من الكروت الحالية بدل إضافتها مرة أخرى.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
