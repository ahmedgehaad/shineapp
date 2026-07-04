@extends('layouts.app')
@section('title', 'انضمي كخبيرة | Shine Shop')

@push('styles')
<style>
.exp-hero{background:var(--ink);position:relative;overflow:hidden;padding:100px 0 80px;color:#fff}
.exp-hero::before{content:'';position:absolute;inset:0;background:radial-gradient(ellipse at 30% 50%,rgba(184,145,90,.12),transparent 55%)}
.exp-hero-img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:.2}
.exp-hero-inner{position:relative;z-index:2;display:grid;grid-template-columns:1.1fr 1fr;gap:48px;align-items:center}
.exp-hero h1{font-size:clamp(2rem,4vw,3.4rem);font-weight:800;line-height:1.08;margin-bottom:18px}
.exp-hero h1 span{color:var(--champagne)}
.exp-hero p{font-size:1.05rem;font-weight:300;opacity:.85;line-height:1.75;margin-bottom:28px}
.exp-stats{display:flex;gap:28px;flex-wrap:wrap;margin-bottom:28px}
.exp-stat strong{display:block;font-size:1.8rem;font-weight:800;color:var(--champagne)}
.exp-stat span{font-size:.8rem;color:rgba(255,255,255,.6)}
.exp-steps{display:grid;grid-template-columns:repeat(4,1fr);gap:20px}
.exp-step{text-align:center;padding:28px 16px;background:var(--white);border-radius:var(--radius);border:1px solid var(--cream-deep)}
.exp-step-num{width:50px;height:50px;border-radius:50%;background:linear-gradient(135deg,var(--gold),#9a7030);color:#fff;font-size:1.2rem;font-weight:800;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;box-shadow:0 8px 20px -8px rgba(184,145,90,.5)}
.exp-step h3{font-size:.92rem;font-weight:800;margin-bottom:8px}
.exp-step p{font-size:.82rem;color:var(--ink-soft);line-height:1.6}
.perks-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
.perk-card{background:var(--white);border-radius:var(--radius-sm);padding:24px;border:1px solid var(--cream-deep)}
.perk-icon{width:48px;height:48px;border-radius:14px;margin-bottom:14px;display:flex;align-items:center;justify-content:center;background:rgba(233,197,192,.3);color:var(--rose-deep)}
.perk-card h3{font-size:.95rem;font-weight:800;margin-bottom:8px}
.perk-card p{font-size:.84rem;color:var(--ink-soft);line-height:1.65}
.app-form{background:var(--white);border-radius:var(--radius-lg);box-shadow:var(--shadow-lift);padding:48px;max-width:780px;margin:0 auto}
.form-section-title{font-size:.78rem;font-weight:800;color:var(--ink-muted);text-transform:uppercase;border-bottom:1px solid var(--cream-deep);padding-bottom:8px;margin-bottom:16px;margin-top:8px}
.specialties{display:flex;flex-wrap:wrap;gap:8px}
.spec-check{display:none}
.spec-label{border:1.5px solid var(--cream-deep);border-radius:100px;padding:7px 16px;font-size:.82rem;font-weight:600;cursor:pointer;background:var(--cream);transition:border-color .2s,background .2s;display:inline-block}
.spec-check:checked + .spec-label{border-color:var(--rose);background:rgba(233,197,192,.2);color:var(--rose-deep)}
@media(max-width:1024px){.exp-hero-inner{grid-template-columns:1fr}.exp-steps{grid-template-columns:1fr 1fr}}
@media(max-width:760px){.perks-grid{grid-template-columns:1fr}.app-form{padding:28px 20px}}
@media(max-width:560px){.exp-steps{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
{{-- HERO --}}
<section class="exp-hero">
    <img class="exp-hero-img" src="https://images.unsplash.com/photo-1596755389378-c31d21fd1273?w=1600&h=700&fit=crop" alt="">
    <div class="wrap">
        <div class="exp-hero-inner">
            <div>
                <span class="eyebrow" style="color:var(--champagne);background:rgba(184,145,90,.12);border-color:rgba(184,145,90,.25)">للخبيرات فقط</span>
                <h1 style="margin-top:16px">خبرتك تستحق<br><span>جمهورًا يثق</span> فيها</h1>
                <p>انضمي لمنصة Shine Shop، حددي وقتك ومناطقك وأسعارك، وابدئي تلقّي حجوزات من عميلات يبحثن عن خبيرتهن المثالية.</p>
                <div class="exp-stats">
                    <div class="exp-stat"><strong>85%</strong><span>تحصلين منها</span></div>
                    <div class="exp-stat"><strong>3</strong><span>مستويات احترافية</span></div>
                </div>
                <a href="#apply" class="btn btn-gold btn-lg">قدّمي الآن مجانًا</a>
            </div>
            <div></div>
        </div>
    </div>
</section>

{{-- STEPS --}}
<section class="block" style="background:var(--cream-deep)">
    <div class="wrap">
        <x-section-head eyebrow="الخطوات" title="من التقديم<br>إلى أول حجز" />
        <div class="exp-steps">
            <div class="exp-step"><div class="exp-step-num">١</div><h3>قدّمي طلبك</h3><p>أكملي نموذج الانضمام وأرسلي بورتفوليو أعمالك. مجانًا وبدون التزامات.</p></div>
            <div class="exp-step"><div class="exp-step-num">٢</div><h3>مراجعة الملف</h3><p>الفريق يراجع طلبك ويردّ خلال ٣–٥ أيام عمل بالقبول أو ملاحظات التحسين.</p></div>
            <div class="exp-step"><div class="exp-step-num">٣</div><h3>إعداد الملف</h3><p>أضيفي خدماتك وأسعارك ومناطق عملك وصورك. ملفك يصبح مرئيًا للعميلات.</p></div>
            <div class="exp-step"><div class="exp-step-num" style="background:linear-gradient(135deg,#0F0D0C,#1A1510)">✦</div><h3>ابدئي تلقّي حجوزات</h3><p>العميلات يحجزن مباشرة في جدولك، أنت تختارين القبول أو الرفض.</p></div>
        </div>
    </div>
</section>

{{-- PERKS --}}
<section class="block">
    <div class="wrap">
        <x-section-head eyebrow="لماذا Shine Shop" title="ما يميّز المنصة للخبيرات" />
        <div class="perks-grid">
            <div class="perk-card"><div class="perk-icon"><i data-lucide="calendar" style="width:22px;height:22px;stroke:currentColor"></i></div><h3>جدولك، أنت تتحكمين</h3><p>حددي المواعيد المتاحة وأيام العمل والمناطق. حرية كاملة في إدارة وقتك.</p></div>
            <div class="perk-card"><div class="perk-icon"><i data-lucide="trending-up" style="width:22px;height:22px;stroke:currentColor"></i></div><h3>نظام تقدم شفاف</h3><p>ابدئي كخبيرة محترفة واصعدي للـ Elite وماستر أرتست تلقائيًا.</p></div>
            <div class="perk-card"><div class="perk-icon"><i data-lucide="percent" style="width:22px;height:22px;stroke:currentColor"></i></div><h3>٨٥٪ من كل حجز لك</h3><p>نأخذ ١٥٪ فقط، الباقي كله لك. لا رسوم اشتراك ولا رسوم خفية.</p></div>
            <div class="perk-card"><div class="perk-icon"><i data-lucide="star" style="width:22px;height:22px;stroke:currentColor"></i></div><h3>تقييمات تبني سمعتك</h3><p>التقييمات من عميلات حقيقيات تُبني ملفك وترفع ترتيبك في البحث.</p></div>
            <div class="perk-card"><div class="perk-icon"><i data-lucide="shield-check" style="width:22px;height:22px;stroke:currentColor"></i></div><h3>حجوزات مؤمّنة</h3><p>نظام المقدم يضمن جدية العميلة. الإلغاء المتأخر يُحوّل جزء لك.</p></div>
            <div class="perk-card"><div class="perk-icon"><i data-lucide="users" style="width:22px;height:22px;stroke:currentColor"></i></div><h3>مجتمع خبيرات نشط</h3><p>انضمي لمجموعة خاصة لخبيرات المنصة، تبادل خبرات وفرص تعاون.</p></div>
        </div>
        <div style="margin-top:22px;background:var(--white);border:1px solid var(--cream-deep);border-radius:var(--radius);padding:22px">
            <h3 style="font-size:1rem;font-weight:900;margin-bottom:12px">ما الذي نحتاجه لقبول الملف؟</h3>
            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px">
                <div style="background:var(--cream);border-radius:8px;padding:14px"><strong>بورتفوليو واضح</strong><p style="font-size:.82rem;color:var(--ink-soft);line-height:1.6;margin-top:6px">صور أعمال حقيقية أو رابط إنستجرام مهني.</p></div>
                <div style="background:var(--cream);border-radius:8px;padding:14px"><strong>بيانات تواصل دقيقة</strong><p style="font-size:.82rem;color:var(--ink-soft);line-height:1.6;margin-top:6px">رقم هاتف ومنطقة عمل لتفعيل الملف بسرعة.</p></div>
                <div style="background:var(--cream);border-radius:8px;padding:14px"><strong>تخصصات محددة</strong><p style="font-size:.82rem;color:var(--ink-soft);line-height:1.6;margin-top:6px">الخدمات والأسعار ومناطق الزيارة المنزلية.</p></div>
            </div>
        </div>
    </div>
</section>

{{-- APPLICATION FORM --}}
<section class="block" id="apply" style="background:var(--cream)">
    <div class="wrap">
        <x-section-head eyebrow="نموذج الانضمام" title="ابدئي رحلتك معنا اليوم" subtitle="التقديم مجاني، نردّ خلال ٣–٥ أيام عمل." />

        @if(session('success'))
            <div class="app-form" style="text-align:center;padding:60px 40px">
                <div style="width:72px;height:72px;border-radius:50%;background:var(--success-bg);border:2px solid rgba(42,123,46,.3);display:flex;align-items:center;justify-content:center;margin:0 auto 16px">
                    <i data-lucide="check" style="width:32px;height:32px;stroke:var(--success)"></i>
                </div>
                <h3 style="font-size:1.3rem;font-weight:800;margin-bottom:8px">وصلنا طلبك!</h3>
                <p style="color:var(--ink-soft);font-size:.92rem;margin-bottom:20px">{{ session('success') }}</p>
                <a href="{{ route('home') }}" class="btn btn-outline">العودة للرئيسية</a>
            </div>
        @else
            <div class="app-form">
                <h2 style="font-size:1.4rem;font-weight:800;margin-bottom:6px">نموذج طلب الانضمام</h2>
                <p style="color:var(--ink-soft);font-size:.92rem;margin-bottom:32px">أكملي المعلومات أدناه وسيتواصل معك الفريق قريبًا.</p>

                <form method="POST" action="{{ route('become-expert.store') }}">
                    @csrf
                    <div class="form-section-title">معلوماتك الشخصية</div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">الاسم الكامل</label>
                            <input type="text" name="name" class="form-input" value="{{ old('name') }}" placeholder="اسمك الكريم" required>
                            @error('name')<span class="form-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">رقم الهاتف</label>
                            <input type="tel" name="phone" class="form-input" value="{{ old('phone') }}" placeholder="010xxxxxxxx" required>
                            @error('phone')<span class="form-error">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">البريد الإلكتروني (اختياري)</label>
                        <input type="email" name="email" class="form-input" value="{{ old('email') }}" placeholder="example@email.com">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">المحافظة</label>
                            <select name="city" class="form-select" required>
                                <option value="">اختاري</option>
                                <option @selected(old('city')==='القاهرة')>القاهرة</option>
                                <option @selected(old('city')==='الجيزة')>الجيزة</option>
                                <option @selected(old('city')==='الإسكندرية')>الإسكندرية</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">المنطقة / الحي</label>
                            <input type="text" name="area" class="form-input" value="{{ old('area') }}" placeholder="مثال: مصر الجديدة">
                        </div>
                    </div>

                    <div class="form-section-title">خبرتك المهنية</div>
                    <div class="form-group">
                        <label class="form-label">سنوات الخبرة</label>
                        <select name="years_experience" class="form-select" required>
                            <option value="">اختاري</option>
                            <option>أقل من سنة</option>
                            <option>١–٢ سنة</option>
                            <option>٣–٥ سنوات</option>
                            <option>أكثر من ٥ سنوات</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">تخصصاتك (اختاري واحدة أو أكثر)</label>
                        <div class="specialties">
                            @foreach(['ميك أب عروسة','ميك أب مناسبات','ميك أب فني','تصفيف شعر','أظافر','عناية بالبشرة'] as $spec)
                                <input type="checkbox" name="specialties[]" value="{{ $spec }}" id="spec-{{ $loop->index }}" class="spec-check" {{ in_array($spec, old('specialties', [])) ? 'checked' : '' }}>
                                <label for="spec-{{ $loop->index }}" class="spec-label">{{ $spec }}</label>
                            @endforeach
                        </div>
                        @error('specialties')<span class="form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-section-title">بورتفوليو الأعمال</div>
                    <div class="form-group">
                        <label class="form-label">رابط بورتفوليو أعمالك (إنستجرام أو موقع)</label>
                        <input type="url" name="portfolio_url" class="form-input" value="{{ old('portfolio_url') }}" placeholder="instagram.com/yourname">
                    </div>
                    <div class="form-group">
                        <label class="form-label">أخبرينا عن نفسك (اختياري)</label>
                        <textarea name="bio" class="form-input" rows="4" style="resize:vertical" placeholder="نبذة عن خبرتك وما يميز أسلوبك...">{{ old('bio') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-gold btn-full btn-lg" style="margin-top:8px">إرسال طلب الانضمام</button>
                    <p style="text-align:center;font-size:.78rem;color:var(--ink-muted);margin-top:12px">طلبك سيُراجع ويُرد عليه خلال ٣–٥ أيام عمل</p>
                </form>
            </div>
        @endif
    </div>
</section>
@endsection
