@extends('layouts.app')

@section('title', $page->seo_title ?? 'Shine Shop، احجزي خبيرة تجميل في مصر')
@section('meta_description', $page->seo_description ?? 'احجزي خبيرة تجميل موثقة في مصر، في المنزل أو الصالون، مع أسعار ومواعيد واضحة.')

@push('styles')
<style>
.home-hero{
  position:relative;
  min-height:735px;
  display:flex;
  align-items:flex-end;
  overflow:hidden;
  background:#1f1a18;
  color:#fff;
  isolation:isolate;
}
.home-hero__bg{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;z-index:-3}
.home-hero::before{
  content:'';
  position:absolute;
  inset:0;
  z-index:-2;
  background:
    linear-gradient(90deg,rgba(31,26,24,.98) 0%,rgba(31,26,24,.84) 43%,rgba(31,26,24,.30) 100%),
    linear-gradient(0deg,rgba(31,26,24,.94) 0%,rgba(31,26,24,0) 40%);
}
.home-hero::after{
  content:'';
  position:absolute;
  inset:auto 0 0;
  height:150px;
  background:linear-gradient(0deg,var(--cream),rgba(247,241,234,0));
  z-index:-1;
}
.home-hero__inner{width:100%;padding:120px 0 34px}
.home-hero__layout{display:grid;grid-template-columns:minmax(0,1fr) 320px;gap:40px;align-items:end}
.home-hero__copy{max-width:820px}
.home-kicker{
  display:inline-flex;
  align-items:center;
  gap:9px;
  min-height:40px;
  padding:8px 15px;
  border:1px solid rgba(255,255,255,.18);
  border-radius:999px;
  background:rgba(255,255,255,.1);
  backdrop-filter:blur(14px);
  color:rgba(255,255,255,.86);
  font-size:.82rem;
  font-weight:900;
  margin-bottom:18px;
}
.home-kicker i{width:16px;height:16px;color:var(--champagne)}
.home-title{
  font-size:clamp(3.8rem,7.6vw,7.2rem);
  line-height:.88;
  font-weight:900;
  color:#fff;
  margin:0 0 18px;
}
.home-title span{
  display:block;
  margin-top:15px;
  color:var(--champagne);
  font-size:clamp(1.5rem,3vw,2.7rem);
  line-height:1.18;
}
.home-copy{
  max-width:680px;
  color:rgba(255,255,255,.82);
  font-size:1.1rem;
  line-height:1.85;
  margin:0 0 24px;
}
.home-actions{display:flex;flex-wrap:wrap;gap:12px;margin-bottom:22px}
.home-actions .btn-ghost{background:rgba(255,255,255,.1);color:#fff;border-color:rgba(255,255,255,.24)}
.home-proof{display:flex;flex-wrap:wrap;gap:10px;max-width:720px}
.home-proof__item{
  display:flex;
  align-items:center;
  gap:9px;
  min-height:48px;
  padding:10px 14px;
  border-radius:999px;
  background:rgba(255,255,255,.11);
  border:1px solid rgba(255,255,255,.18);
  color:rgba(255,255,255,.9);
  font-size:.84rem;
  font-weight:900;
}
.home-proof__item i{width:18px;height:18px;color:var(--champagne);flex:none}
.home-spotlight{
  border:1px solid rgba(255,255,255,.16);
  background:rgba(255,253,251,.9);
  color:var(--ink);
  border-radius:16px;
  padding:14px;
  transform:translateY(10px);
  box-shadow:0 22px 58px -38px rgba(0,0,0,.9);
}
.home-spotlight__img{height:170px;border-radius:12px;overflow:hidden;margin-bottom:14px}
.home-spotlight__img img{width:100%;height:100%;object-fit:cover}
.home-spotlight strong{display:block;font-size:.98rem;font-weight:900;margin-bottom:5px}
.home-spotlight p{color:var(--ink-soft);font-size:.82rem;line-height:1.6;margin:0 0 12px}
.home-quick{
  margin-top:28px;
  position:relative;
  z-index:3;
  background:rgba(255,253,251,.96);
  border:1px solid rgba(255,255,255,.72);
  border-radius:16px;
  padding:12px;
  box-shadow:0 26px 80px -44px rgba(0,0,0,.9);
}
.home-quick form{display:grid;grid-template-columns:1.2fr 1fr 1fr .9fr auto;gap:10px;align-items:end}
.home-field{
  min-width:0;
  background:#fff;
  border:1px solid rgba(31,26,24,.1);
  border-radius:12px;
  padding:9px 12px;
}
.home-field label{display:block;color:var(--rose-deep);font-size:.72rem;font-weight:900;margin-bottom:4px}
.home-field select,.home-field input{
  width:100%;
  border:0;
  outline:0;
  background:transparent;
  color:var(--ink);
  font-weight:800;
  min-height:28px;
}
.home-strip{background:var(--ink);color:#fff}
.home-strip__grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:1px;background:rgba(255,255,255,.08)}
.home-strip__item{background:var(--ink);padding:24px 22px}
.home-strip__item i{width:22px;height:22px;color:var(--champagne);margin-bottom:10px}
.home-strip__item b{display:block;font-size:.98rem;font-weight:900;margin-bottom:4px}
.home-strip__item span{display:block;color:rgba(247,241,234,.6);font-size:.8rem;line-height:1.55}
.home-intro{
  padding:84px 0;
  background:
    linear-gradient(180deg,var(--cream),rgba(255,253,251,.82)),
    radial-gradient(ellipse at 18% 10%,rgba(199,123,123,.12),transparent 45%);
}
.home-intro__layout{
  display:grid;
  grid-template-columns:380px minmax(0,1fr);
  gap:34px;
  align-items:stretch;
}
.home-intro__copy{
  background:var(--ink);
  color:#fff;
  border-radius:18px;
  padding:34px 30px;
  min-height:100%;
  display:flex;
  flex-direction:column;
  justify-content:space-between;
  overflow:hidden;
  position:relative;
  box-shadow:0 24px 70px -44px rgba(31,26,24,.7);
}
.home-intro__copy::after{
  content:'';
  position:absolute;
  width:220px;
  height:220px;
  border-radius:50%;
  left:-80px;
  bottom:-90px;
  background:radial-gradient(circle,rgba(217,185,140,.24),transparent 68%);
}
.home-intro__copy > *{position:relative;z-index:1}
.home-intro__copy h2{
  font-size:clamp(2rem,3vw,2.8rem);
  line-height:1.08;
  font-weight:900;
  margin:10px 0 14px;
  color:#fff;
}
.home-intro__copy p{
  color:rgba(247,241,234,.72);
  font-size:1rem;
  line-height:1.8;
  margin:0;
}
.home-intro__note{
  margin-top:28px;
  display:grid;
  gap:10px;
  color:rgba(247,241,234,.82);
  font-size:.86rem;
  font-weight:800;
}
.home-intro__note span{
  display:flex;
  align-items:center;
  gap:8px;
}
.home-intro__note span::before{
  content:'';
  width:8px;
  height:8px;
  border-radius:50%;
  background:var(--champagne);
  box-shadow:0 0 0 5px rgba(217,185,140,.12);
  flex:none;
}
.home-intro__flow{
  position:relative;
  display:grid;
  gap:14px;
  padding:18px;
  border-radius:22px;
  background:rgba(255,253,251,.72);
  border:1px solid rgba(184,145,90,.16);
  box-shadow:0 24px 70px -52px rgba(63,40,35,.45);
}
.home-intro__flow::before{
  content:'';
  position:absolute;
  top:52px;
  bottom:52px;
  right:61px;
  width:2px;
  border-radius:999px;
  background:linear-gradient(180deg,var(--gold),rgba(199,123,123,.38),rgba(184,145,90,.16));
}
.home-step{
  position:relative;
  background:var(--white);
  display:grid;
  grid-template-columns:96px minmax(0,1fr);
  gap:18px;
  align-items:center;
  border:1px solid rgba(184,145,90,.18);
  border-radius:16px;
  padding:18px 20px;
  box-shadow:0 18px 46px -38px rgba(63,40,35,.42);
  overflow:hidden;
  min-height:142px;
  transition:transform .24s ease,box-shadow .24s ease,border-color .24s ease;
}
.home-step::before{
  display:none;
}
.home-step:hover{transform:translateY(-3px);border-color:rgba(184,145,90,.38);box-shadow:0 28px 64px -42px rgba(63,40,35,.52)}
.home-step::after{
  content:'';
  position:absolute;
  width:150px;
  height:150px;
  border-radius:50%;
  top:-46px;
  left:-42px;
  background:radial-gradient(circle,rgba(233,197,192,.26),rgba(217,185,140,.08) 54%,transparent 70%);
  pointer-events:none;
}
.home-step__graphic{
  position:relative;
  z-index:1;
  display:grid;
  place-items:center;
  gap:10px;
  margin-bottom:0;
}
.home-step__num{
  width:44px;
  height:44px;
  display:grid;
  place-items:center;
  border-radius:50%;
  background:#fff8ef;
  border:1px solid rgba(184,145,90,.26);
  color:var(--gold);
  font-size:.82rem;
  font-weight:900;
  margin-bottom:0;
  box-shadow:0 10px 28px -20px rgba(184,145,90,.75);
}
.home-step__art{
  position:relative;
  width:82px;
  height:64px;
  border-radius:20px;
  background:linear-gradient(145deg,#fffaf5,#ead9c7);
  border:1px solid rgba(184,145,90,.26);
  box-shadow:0 20px 42px -30px rgba(63,40,35,.75);
  overflow:hidden;
  transform:rotate(-2deg);
}
.home-step:nth-child(2) .home-step__art{transform:rotate(2deg);background:linear-gradient(145deg,#fffaf5,#e7ded4)}
.home-step:nth-child(3) .home-step__art{transform:rotate(-1deg);background:linear-gradient(145deg,#fff7f4,#e6d3cd)}
.home-step__art::before{
  content:'';
  position:absolute;
  inset:10px;
  border-radius:15px;
  border:1px solid rgba(31,26,24,.08);
}
.home-step__art span{position:absolute;display:block}
.art-service .swatch-a{width:26px;height:26px;border-radius:50%;background:var(--rose);right:15px;top:15px}
.art-service .swatch-b{width:22px;height:22px;border-radius:50%;background:var(--gold);right:37px;top:27px}
.art-service .swatch-c{width:18px;height:18px;border-radius:50%;background:#2f251f;left:17px;bottom:16px}
.art-service .brush{width:44px;height:5px;border-radius:999px;background:#2f251f;left:14px;top:18px;transform:rotate(-18deg)}
.art-service .brush::after{content:'';position:absolute;left:-7px;top:-4px;width:12px;height:13px;border-radius:8px;background:var(--rose-deep)}
.art-calendar .cal-top{height:12px;left:14px;right:14px;top:15px;border-radius:7px;background:linear-gradient(90deg,var(--rose),var(--gold))}
.art-calendar .cal-line-a,.art-calendar .cal-line-b{height:6px;right:16px;left:16px;border-radius:999px;background:rgba(31,26,24,.18)}
.art-calendar .cal-line-a{top:34px}
.art-calendar .cal-line-b{top:46px;left:31px}
.art-calendar .dot{width:10px;height:10px;border-radius:50%;left:17px;top:35px;background:var(--rose-deep)}
.art-ready .card{inset:11px 16px 10px 16px;border-radius:13px;background:#fff;box-shadow:0 8px 20px -16px rgba(31,26,24,.7)}
.art-ready .spark-a{width:18px;height:18px;right:24px;top:20px;background:var(--gold);clip-path:polygon(50% 0,62% 36%,100% 50%,62% 64%,50% 100%,38% 64%,0 50%,38% 36%)}
.art-ready .spark-b{width:12px;height:12px;right:43px;top:37px;background:var(--rose);clip-path:polygon(50% 0,62% 36%,100% 50%,62% 64%,50% 100%,38% 64%,0 50%,38% 36%)}
.art-ready .line-a,.art-ready .line-b{height:6px;left:24px;right:50px;border-radius:999px;background:rgba(31,26,24,.16)}
.art-ready .line-a{top:24px}
.art-ready .line-b{top:39px;left:35px}
.home-step__content{position:relative;z-index:1;min-width:0}
.home-step h3{font-size:1.18rem;font-weight:900;margin-bottom:8px;color:var(--ink)}
.home-step h3,.home-step p{position:relative;z-index:1}
.home-step p{color:var(--ink-soft);font-size:.93rem;line-height:1.75;margin:0;max-width:640px}
.home-services{padding:74px 0;background:linear-gradient(180deg,var(--cream),rgba(255,253,251,.65))}
.home-head{display:flex;align-items:end;justify-content:space-between;gap:24px;margin-bottom:30px}
.home-head__text{max-width:680px}
.home-head h2{font-size:clamp(2rem,4vw,3.2rem);font-weight:900;line-height:1.08;margin:8px 0 10px}
.home-head p{color:var(--ink-soft);font-size:1rem;line-height:1.75;margin:0}
.home-service-grid{display:grid;grid-template-columns:1.12fr 1fr 1fr;gap:16px}
.home-service-card{
  position:relative;
  min-height:260px;
  display:block;
  overflow:hidden;
  border-radius:16px;
  color:#fff;
  background:var(--ink);
  box-shadow:0 18px 44px -32px rgba(31,26,24,.55);
}
.home-service-card:first-child{grid-row:span 2;min-height:536px}
.home-service-card img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform .8s ease}
.home-service-card::after{content:'';position:absolute;inset:0;background:linear-gradient(0deg,rgba(31,26,24,.9),rgba(31,26,24,.08) 70%)}
.home-service-card:hover img{transform:scale(1.06)}
.home-service-card__body{position:absolute;inset:auto 0 0;padding:22px;z-index:2}
.home-service-card__tag{display:inline-flex;margin-bottom:10px;padding:5px 11px;border-radius:999px;background:rgba(255,255,255,.88);color:var(--rose-deep);font-size:.73rem;font-weight:900}
.home-service-card h3{font-size:1.28rem;font-weight:900;margin:0 0 5px}
.home-service-card p{max-width:420px;color:rgba(255,255,255,.78);font-size:.88rem;line-height:1.65;margin:0 0 10px}
.home-service-card small{color:var(--champagne);font-weight:900}
.home-experts{padding:78px 0;background:var(--cream-deep)}
.home-experts__grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:18px}
.home-feature{
  background:var(--ink);
  color:#fff;
  padding:76px 0;
  overflow:hidden;
}
.home-feature__grid{display:grid;grid-template-columns:1fr 1fr;gap:46px;align-items:center}
.home-feature__media{height:520px;border-radius:18px;overflow:hidden;box-shadow:0 28px 76px -42px rgba(0,0,0,.88)}
.home-feature__media img{width:100%;height:100%;object-fit:cover}
.home-feature h2{font-size:clamp(2.1rem,4vw,3.4rem);font-weight:900;line-height:1.08;margin:10px 0 16px}
.home-feature p{color:rgba(247,241,234,.72);font-size:1rem;line-height:1.8;margin:0 0 24px}
.home-feature__list{display:grid;gap:12px;margin-bottom:26px}
.home-feature__list div{display:flex;gap:12px;align-items:flex-start;color:rgba(247,241,234,.88);font-weight:800}
.home-feature__list i{width:20px;height:20px;color:var(--champagne);flex:none;margin-top:3px}
.home-offers{padding:76px 0;background:var(--cream)}
.home-bridal{
  position:relative;
  min-height:560px;
  display:flex;
  align-items:center;
  overflow:hidden;
  color:#fff;
  background:#1f1a18;
}
.home-bridal img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
.home-bridal::after{content:'';position:absolute;inset:0;background:linear-gradient(90deg,rgba(31,26,24,.94),rgba(31,26,24,.52),rgba(31,26,24,.08))}
.home-bridal__content{position:relative;z-index:2;max-width:620px}
.home-bridal h2{font-size:clamp(2.2rem,4vw,3.6rem);font-weight:900;line-height:1.08;margin:10px 0 14px}
.home-bridal p{color:rgba(255,255,255,.78);font-size:1rem;line-height:1.8;margin:0 0 22px}
.home-bridal__chips{display:flex;flex-wrap:wrap;gap:9px;margin-bottom:26px}
.home-bridal__chips span{padding:8px 12px;border-radius:999px;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.16);font-size:.8rem;font-weight:900}
@media(max-width:1100px){
  .home-hero__layout{grid-template-columns:1fr}
  .home-spotlight{display:none}
  .home-quick form{grid-template-columns:1fr 1fr}
  .home-quick .btn{grid-column:1/-1}
  .home-service-grid{grid-template-columns:1fr 1fr}
  .home-service-card:first-child{grid-row:auto;min-height:320px}
  .home-experts__grid{grid-template-columns:1fr 1fr}
}
@media(max-width:760px){
  .home-hero{min-height:auto}
  .home-hero__inner{padding:86px 0 18px}
  .home-title{font-size:2.55rem;margin-bottom:12px}
  .home-title span{font-size:1.12rem;margin-top:9px}
  .home-kicker{font-size:.74rem;min-height:34px;padding:7px 11px;margin-bottom:12px}
  .home-copy{font-size:.94rem;line-height:1.65}
  .home-actions{gap:8px;margin-bottom:14px}
  .home-actions .btn{width:100%;min-height:46px;padding:12px 18px}
  .home-proof{display:none}
  .home-quick{margin-top:14px;padding:9px;border-radius:14px}
  .home-quick form{grid-template-columns:1fr 1fr;gap:8px}
  .home-quick .btn{grid-column:1/-1;min-height:46px}
  .home-field{padding:8px 9px;border-radius:10px}
  .home-field label{font-size:.68rem}
  .home-field select,.home-field input{font-size:.82rem;min-height:26px}
  .home-strip__grid{grid-template-columns:1fr 1fr}
  .home-strip__item{padding:16px 14px}
  .home-strip__item b{font-size:.88rem}
  .home-strip__item span{font-size:.74rem}
  .home-intro{padding:48px 0 34px}
  .home-intro__layout,.home-service-grid,.home-feature__grid{grid-template-columns:1fr}
  .home-intro__copy{padding:24px 22px}
  .home-intro__flow{padding:12px}
  .home-intro__flow::before{display:none}
  .home-step{grid-template-columns:78px minmax(0,1fr);gap:12px;padding:14px;min-height:0}
  .home-step__graphic{margin-bottom:0}
  .home-step__num{width:34px;height:34px;font-size:.76rem}
  .home-step__art{width:72px;height:56px;border-radius:18px}
  .home-services,.home-experts,.home-feature,.home-offers{padding:52px 0}
  .home-head{display:block}
  .home-head .btn{margin-top:16px;width:100%}
  .home-head h2{font-size:1.9rem}
  .home-service-card,.home-service-card:first-child{min-height:240px}
  .home-experts__grid{grid-template-columns:1fr}
  .home-feature__media{height:340px}
  .home-bridal{min-height:460px}
  .home-bridal::after{background:linear-gradient(0deg,rgba(31,26,24,.94),rgba(31,26,24,.46))}
}
</style>
@endpush

@section('content')
<section class="home-hero">
  <img class="home-hero__bg" src="https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?w=1900&h=1200&fit=crop" alt="Shine Shop">
  <div class="wrap home-hero__inner">
    <div class="home-hero__layout">
      <div class="home-hero__copy">
        <div class="home-kicker"><i data-lucide="sparkles"></i> حجز تجميل موثوق للمنزل والصالون</div>
        <h1 class="home-title">Shine Shop<span>إطلالتك تبدأ من اختيار مطمئن</span></h1>
        <p class="home-copy">اختاري الخدمة، قارني الخبيرات بالصور والتقييمات والأسعار، واحجزي موعدك بخطوات واضحة من غير مكالمات ولا تفاصيل ناقصة.</p>
        <div class="home-actions">
          <a href="{{ route('experts.index') }}" class="btn btn-gold btn-lg">ابدئي الحجز الآن</a>
          <a href="{{ route('booking.lookup') }}" class="btn btn-ghost btn-lg">إدارة حجز سابق</a>
        </div>
        <div class="home-proof">
          <div class="home-proof__item"><i data-lucide="images"></i> أعمال حقيقية قبل الاختيار</div>
          <div class="home-proof__item"><i data-lucide="star"></i> تقييمات تساعدك تقرري</div>
          <div class="home-proof__item"><i data-lucide="calendar-heart"></i> موعد يناسب يومك</div>
        </div>
      </div>
      <aside class="home-spotlight">
        <div class="home-spotlight__img">
          <img src="https://images.unsplash.com/photo-1487412947147-5cebf100ffc2?w=700&h=520&fit=crop" alt="خبيرة تجميل">
        </div>
        <strong>جاهزة لمناسبتك القادمة</strong>
        <p>اختاري الخدمة والمنطقة والموعد، وسنعرض لك خبيرات مناسبات مع تفاصيل السعر والتقييم.</p>
        <a href="{{ route('experts.index') }}" class="btn btn-primary btn-full">عرض الخبيرات</a>
      </aside>
    </div>

    <div class="home-quick">
      <form action="{{ route('experts.index') }}" method="GET">
        <div class="home-field">
          <label>الخدمة</label>
          <select name="service">
            <option value="">كل الخدمات</option>
            @foreach($services as $service)
              <option value="{{ $service->slug }}">{{ $service->name_ar }}</option>
            @endforeach
          </select>
        </div>
        <div class="home-field">
          <label>المنطقة</label>
          <select name="location">
            <option value="">كل المناطق</option>
            @foreach($locations as $loc)
              <option value="{{ $loc->slug }}">{{ $loc->name_ar }}</option>
            @endforeach
          </select>
        </div>
        <div class="home-field">
          <label>مكان الجلسة</label>
          <select name="delivery_method">
            <option value="">حسب المتاح</option>
            <option value="home">منزلي</option>
            <option value="salon">داخل الصالون</option>
          </select>
        </div>
        <div class="home-field">
          <label>اليوم</label>
          <input type="date" name="date" min="{{ date('Y-m-d') }}">
        </div>
        <button class="btn btn-primary" type="submit">اعرضي الاختيارات</button>
      </form>
    </div>
  </div>
</section>

<section class="home-strip">
  <div class="wrap">
    <div class="home-strip__grid">
      <div class="home-strip__item"><i data-lucide="search-check"></i><b>قارني براحتك</b><span>صور، أسعار، تقييمات ومواعيد في مكان واحد.</span></div>
      <div class="home-strip__item"><i data-lucide="calendar-heart"></i><b>اختاري الموعد</b><span>مواعيد متاحة مباشرة بدون مكالمات انتظار.</span></div>
      <div class="home-strip__item"><i data-lucide="shield-check"></i><b>احجزي بثقة</b><span>رقم حجز واضح وإدارة سهلة للضيفة.</span></div>
      <div class="home-strip__item"><i data-lucide="sparkles"></i><b>إطلالة على ذوقك</b><span>اختاري خبيرة قريبة من الستايل اللي بتحبيه.</span></div>
    </div>
  </div>
</section>

<section class="home-intro">
  <div class="wrap">
    <div class="home-intro__layout">
      <div class="home-intro__copy">
        <div>
          <span class="eyebrow">رحلة الحجز</span>
          <h2>من اختيار الستايل لحد تأكيد الموعد</h2>
          <p>الصفحة مش بتدخلك في تفاصيل كتير من البداية. اختاري اللي يناسبك، قارني بهدوء، وبعدها كملي الحجز بخطوات واضحة.</p>
        </div>
        <div class="home-intro__note">
          <span>اختيارات مبنية على الخدمة والمنطقة</span>
          <span>صور وتقييمات تساعدك تختاري بثقة</span>
          <span>ملخص واضح قبل إرسال الطلب</span>
        </div>
      </div>

      <div class="home-intro__flow">
        <div class="home-step">
          <div class="home-step__graphic">
            <div class="home-step__num">01</div>
            <div class="home-step__art art-service">
              <span class="swatch-a"></span>
              <span class="swatch-b"></span>
              <span class="swatch-c"></span>
              <span class="brush"></span>
            </div>
          </div>
          <div class="home-step__content">
            <h3>اختاري الخدمة والستايل</h3>
            <p>ابدئي من نوع المناسبة والخدمة المطلوبة، وشوفي اختيارات قريبة من اللوك اللي في بالك.</p>
          </div>
        </div>

        <div class="home-step">
          <div class="home-step__graphic">
            <div class="home-step__num">02</div>
            <div class="home-step__art art-calendar">
              <span class="cal-top"></span>
              <span class="cal-line-a"></span>
              <span class="cal-line-b"></span>
              <span class="dot"></span>
            </div>
          </div>
          <div class="home-step__content">
            <h3>قارني الخبيرات والمواعيد</h3>
            <p>راجعي الأعمال والتقييمات والمستوى، ثم اختاري موعدًا ومكان جلسة مناسبين ليومك.</p>
          </div>
        </div>

        <div class="home-step">
          <div class="home-step__graphic">
            <div class="home-step__num">03</div>
            <div class="home-step__art art-ready">
              <span class="card"></span>
              <span class="spark-a"></span>
              <span class="spark-b"></span>
              <span class="line-a"></span>
              <span class="line-b"></span>
            </div>
          </div>
          <div class="home-step__content">
            <h3>استعدي لموعدك</h3>
            <p>يصلك ملخص الحجز، وتقدري ترجعي له أو تديري الموعد بسهولة لو احتجتي.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="home-services">
  <div class="wrap">
    <div class="home-head">
      <div class="home-head__text">
        <span class="eyebrow">خدمات Shine Shop</span>
        <h2>خدمات تجميل مختارة لكل مناسبة</h2>
        <p>استعرضي الخدمة المناسبة، شاهدي سعر البداية بوضوح، ثم اختاري خبيرة متاحة للحجز في المنزل أو داخل الصالون.</p>
      </div>
      <a href="{{ route('services.index') }}" class="btn btn-outline">كل الخدمات</a>
    </div>

    <div class="home-service-grid">
      @foreach($services->take(5) as $service)
        <a href="{{ route('services.show', $service) }}" class="home-service-card">
          @if($service->image_url)
            <img src="{{ $service->image_url }}" alt="{{ $service->name_ar }}" loading="lazy">
          @endif
          <div class="home-service-card__body">
            @if($loop->first)<span class="home-service-card__tag">الأكثر طلبًا</span>@endif
            <h3>{{ $service->name_ar }}</h3>
            <p>{{ $service->short_description }}</p>
            <small>يبدأ من {{ number_format($service->starting_price) }} جنيه</small>
          </div>
        </a>
      @endforeach
    </div>
  </div>
</section>

<section class="home-experts">
  <div class="wrap">
    <div class="home-head">
      <div class="home-head__text">
        <span class="eyebrow">خبيرات مختارات</span>
        <h2>جاهزات للحجز</h2>
        <p>ابدئي من ملفات خبيرة فيها أعمال حقيقية، تقييمات، مستويات خبرة، وأقرب مواعيد متاحة.</p>
      </div>
      <a href="{{ route('experts.index') }}" class="btn btn-primary">كل الخبيرات</a>
    </div>

    <div class="home-experts__grid">
      @foreach($experts as $expert)
        <x-expert-card :expert="$expert" />
      @endforeach
    </div>
  </div>
</section>

<section class="home-feature">
  <div class="wrap">
    <div class="home-feature__grid">
      <div class="home-feature__media">
        <img src="https://images.unsplash.com/photo-1522338242992-e1a54906a8da?w=850&h=1000&fit=crop" alt="جلسة منزلية" loading="lazy">
      </div>
      <div>
        <span class="eyebrow">منزلي أو صالون</span>
        <h2>جلسة تجميل من غير مشاوير</h2>
        <p>لو عندك مناسبة أو يوم طويل، اختاري خبيرة تيجي لعنوانك ومعاها أدواتها، أو احجزي داخل الصالون حسب المتاح.</p>
        <div class="home-feature__list">
          <div><i data-lucide="map-pin"></i><span>تغطية في مناطق مختارة داخل القاهرة والجيزة.</span></div>
          <div><i data-lucide="badge-check"></i><span>مستوى الخبيرة والتقييمات ظاهرين قبل الحجز.</span></div>
          <div><i data-lucide="sparkles"></i><span>اختيارات مناسبة للمناسبات، الزيارات المنزلية، وباقات العروسة.</span></div>
        </div>
        <a href="{{ route('experts.index', ['delivery_method' => 'home']) }}" class="btn btn-gold btn-lg">خبيرات للمنزل</a>
      </div>
    </div>
  </div>
</section>

@if($offers->isNotEmpty())
<section class="home-offers">
  <div class="wrap">
    <div class="home-head">
      <div class="home-head__text">
        <span class="eyebrow">عروض محدودة</span>
        <h2>اختيارات بسعر أفضل</h2>
        <p>عروض موسمية ومخفضات على خدمات مختارة، متجددة بشكل دوري.</p>
      </div>
      <a href="{{ route('offers.index') }}" class="btn btn-outline">كل العروض</a>
    </div>
    <div class="grid-3">
      @foreach($offers as $offer)
        <a href="{{ route('offers.show', $offer) }}" class="offer-card">
          <div class="offer-photo">
            <img src="{{ $offer->image_url }}" alt="{{ $offer->title }}" loading="lazy">
            @if($offer->discount_label)<span class="offer-badge">{{ $offer->discount_label }}</span>@endif
          </div>
          <div class="offer-body">
            <h3>{{ $offer->title }}</h3>
            <p>{{ Str::limit($offer->short_description, 70) }}</p>
            <div class="offer-foot">
              <div class="offer-price">
                <span class="offer-now">{{ number_format($offer->offer_price) }}</span>
                @if($offer->original_price)<span class="offer-was">{{ number_format($offer->original_price) }} جنيه</span>@endif
              </div>
              <span class="btn btn-rose btn-sm">احجزي</span>
            </div>
          </div>
        </a>
      @endforeach
    </div>
  </div>
</section>
@endif

<section class="home-bridal">
  <img src="https://images.unsplash.com/photo-1519741497674-611481863552?w=1700&h=900&fit=crop" alt="باقات العروسة" loading="lazy">
  <div class="wrap">
    <div class="home-bridal__content">
      <span class="eyebrow">باقات العروسة</span>
      <h2>إطلالة يوم الفرح بتنسيق واحد</h2>
      <p>ميك أب، شعر، جلسة تجربة، وخيارات للعائلة حسب الباقة. راجعي التفاصيل واختاري الخبيرة المناسبة.</p>
      <div class="home-bridal__chips">
        <span>Bridal Makeup</span>
        <span>Hair Styling</span>
        <span>Trial Session</span>
        <span>Home / Hotel</span>
      </div>
      <a href="{{ route('bridal-packages.index') }}" class="btn btn-gold btn-lg">تصفحي باقات العروسة</a>
    </div>
  </div>
</section>
@endsection
