<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'لوحة التحكم') | Shine Shop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
    *{letter-spacing:0}
    body{font-family:'Tajawal',sans-serif;background:#F7F3EE;color:var(--ink);margin:0;direction:rtl;scrollbar-width:thin;scrollbar-color:#D7C9BD #F7F3EE}
    ::-webkit-scrollbar{width:8px;height:8px}
    ::-webkit-scrollbar-track{background:#F7F3EE}
    ::-webkit-scrollbar-thumb{background:#D7C9BD;border-radius:999px;border:2px solid #F7F3EE}
    ::-webkit-scrollbar-thumb:hover{background:#C5B3A5}
    .vd-wrap{display:flex;min-height:100vh;width:100%;overflow-x:hidden}
    /* Sidebar */
    .vd-sidebar{width:260px;background:#3A2C27;color:#fff;display:flex;flex-direction:column;position:fixed;top:0;bottom:0;right:0;z-index:50;transition:transform .3s}
    .vd-sidebar-logo{padding:24px 22px;border-bottom:1px solid rgba(255,255,255,.1)}
    .vd-sidebar-logo a{color:#fff;text-decoration:none;font-size:1.2rem;font-weight:800}
    .vd-sidebar-logo a em{color:var(--champagne);font-style:normal}
    .vd-sidebar-logo small{display:block;font-size:.72rem;color:rgba(255,255,255,.56);margin-top:4px}
    .vd-nav{flex:1;padding:16px 0;overflow-y:auto;scrollbar-width:thin;scrollbar-color:rgba(217,185,140,.36) transparent}
    .vd-nav::-webkit-scrollbar{width:6px}
    .vd-nav::-webkit-scrollbar-track{background:transparent}
    .vd-nav::-webkit-scrollbar-thumb{background:rgba(217,185,140,.34);border-radius:999px;border:1px solid transparent;background-clip:padding-box}
    .vd-nav::-webkit-scrollbar-thumb:hover{background:rgba(217,185,140,.5)}
    .vd-nav-label{font-size:.68rem;font-weight:800;color:rgba(255,255,255,.44);text-transform:uppercase;padding:16px 22px 6px}
    .vd-nav a{display:flex;align-items:center;gap:12px;margin:2px 12px;padding:10px 12px;font-size:.88rem;color:rgba(255,255,255,.74);text-decoration:none;transition:all .2s;border-radius:8px;border:1px solid transparent}
    .vd-nav a:hover{color:#fff;background:rgba(255,255,255,.08)}
    .vd-nav a.active{color:#fff;background:rgba(184,145,90,.22);border-color:rgba(217,185,140,.34);font-weight:800;box-shadow:inset 3px 0 0 var(--champagne)}
    .vd-nav a svg,.vd-nav a i{width:18px;height:18px;stroke:currentColor;fill:none;flex:none}
    .vd-nav .badge{margin-right:auto;background:var(--rose);color:#fff;font-size:.65rem;font-weight:700;padding:2px 7px;border-radius:100px}
    .vd-sidebar-user{padding:18px 22px;border-top:1px solid rgba(255,255,255,.1);display:flex;align-items:center;gap:12px}
    .vd-sidebar-user img{width:36px;height:36px;border-radius:50%;object-fit:cover;border:2px solid var(--gold)}
    .vd-sidebar-user .name{font-size:.85rem;font-weight:700}
    .vd-sidebar-user .sub{font-size:.7rem;color:rgba(255,255,255,.56)}
    /* Main */
    .vd-main{flex:none;margin-right:260px;width:calc(100% - 260px);min-width:0;min-height:100vh}
    .vd-topbar{background:rgba(255,255,255,.94);border-bottom:1px solid var(--cream-deep);padding:13px 28px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:40;backdrop-filter:blur(10px);min-width:0}
    .vd-topbar h1{font-size:1.05rem;font-weight:900}
    .vd-topbar-actions{display:flex;align-items:center;gap:12px}
    .vd-bell{position:relative}
    .vd-bell-menu{position:absolute;top:34px;left:0;width:320px;background:#fff;border:1px solid var(--cream-deep);border-radius:8px;box-shadow:0 18px 48px rgba(31,26,24,.16);display:none;z-index:80;overflow:hidden}
    .vd-bell:hover .vd-bell-menu{display:block}
    .vd-bell-item{display:block;padding:11px 13px;border-bottom:1px solid var(--cream-deep);text-decoration:none;color:var(--ink)}
    .vd-bell-item:last-child{border-bottom:0}
    .vd-bell-item strong{display:block;font-size:.82rem}
    .vd-bell-item span{display:block;font-size:.74rem;color:var(--ink-muted);line-height:1.5;margin-top:3px}
    .vd-content{padding:24px;min-width:0}
    /* Cards */
    .vd-stats{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:16px}
    .vd-stat{background:#fff;border-radius:8px;padding:18px;border:1px solid var(--cream-deep)}
    .vd-stat .label{font-size:.78rem;color:var(--ink-muted);margin-bottom:6px}
    .vd-stat .value{font-size:1.42rem;font-weight:900}
    .vd-stat .sub{font-size:.72rem;color:var(--ink-muted);margin-top:4px}
    .vd-stat.accent{background:linear-gradient(135deg,var(--ink),#2E2420);color:#fff}
    .vd-stat.accent .label{color:rgba(255,255,255,.6)}
    .vd-stat.accent .value{color:var(--champagne)}
    .vd-stat.accent .sub{color:rgba(255,255,255,.5)}
    .vd-card{background:#fff;border-radius:8px;border:1px solid var(--cream-deep);overflow:hidden;margin-bottom:14px}
    .vd-card-head{padding:14px 18px;border-bottom:1px solid var(--cream-deep);display:flex;align-items:center;justify-content:space-between}
    .vd-card-head h3{font-size:.95rem;font-weight:800}
    .vd-card-body{padding:18px}
    .vd-page-head{display:flex;align-items:flex-end;justify-content:space-between;gap:16px;margin-bottom:18px}
    .vd-page-head h1{font-size:1.55rem;font-weight:900;margin:0 0 5px;color:var(--ink)}
    .vd-page-head p{margin:0;color:var(--ink-muted);font-size:.9rem;line-height:1.6;max-width:720px}
    .vd-grid{display:grid;gap:14px;margin-bottom:14px}
    .vd-grid.two{grid-template-columns:repeat(2,minmax(0,1fr))}
    .vd-grid.three{grid-template-columns:repeat(3,minmax(0,1fr))}
    .vd-list-row{display:flex;align-items:center;justify-content:space-between;gap:14px;padding:14px 18px;border-bottom:1px solid var(--cream-deep);background:#fff}
    .vd-list-row:last-child{border-bottom:0}
    .vd-list-row strong{font-size:.92rem;font-weight:900;color:var(--ink)}
    .vd-list-row p{margin:4px 0 0;color:var(--ink-muted);font-size:.8rem;line-height:1.45}
    .vd-list-row:hover{background:#fbfaf7}
    .vd-chip{display:inline-flex;align-items:center;justify-content:center;min-height:28px;padding:4px 10px;border-radius:999px;background:var(--cream);color:var(--ink-muted);font-size:.72rem;font-weight:900;white-space:nowrap}
    .vd-chip.success{background:rgba(42,123,46,.1);color:var(--success)}
    .vd-chip.warning{background:rgba(184,145,90,.16);color:var(--gold)}
    .vd-hint{background:#fbfaf7;border:1px solid var(--cream-deep);border-radius:8px;padding:10px 12px;color:var(--ink-muted);font-size:.8rem;line-height:1.6}
    /* Table */
    .vd-table{width:100%;border-collapse:collapse}
    .vd-table th{text-align:right;font-size:.75rem;font-weight:700;color:var(--ink-muted);padding:10px 14px;border-bottom:1px solid var(--cream-deep);background:var(--cream)}
    .vd-table td{padding:12px 14px;border-bottom:1px solid var(--cream-deep);font-size:.88rem;vertical-align:middle}
    .vd-table tr:hover{background:rgba(247,241,234,.5)}
    .vd-table .status{font-size:.72rem;font-weight:700;padding:3px 10px;border-radius:100px}
    .vd-table .status-pending{background:rgba(199,123,123,.15);color:var(--rose-deep)}
    .vd-table .status-confirmed{background:rgba(42,123,46,.1);color:var(--success)}
    .vd-table .status-completed{background:var(--success-bg);color:var(--success)}
    .vd-table .status-cancelled{background:var(--cream-deep);color:var(--ink-muted)}
    .status-chip{display:inline-flex;align-items:center;gap:5px;font-size:.72rem;font-weight:800;padding:4px 10px;border-radius:999px;white-space:nowrap}
    .status-chip::before{content:"";width:6px;height:6px;border-radius:50%;background:currentColor}
    .status-chip.pending{background:rgba(199,123,123,.14);color:var(--rose-deep)}
    .status-chip.confirmed{background:rgba(184,145,90,.16);color:var(--gold)}
    .status-chip.completed{background:rgba(42,123,46,.1);color:var(--success)}
    .status-chip.cancelled{background:var(--cream-deep);color:var(--ink-muted)}
    .status-chip.low{background:rgba(199,123,123,.14);color:var(--rose-deep)}
    .status-chip.ok{background:rgba(42,123,46,.1);color:var(--success)}
    .vd-empty{display:grid;place-items:center;text-align:center;padding:42px 18px;color:var(--ink-muted)}
    .vd-empty i,.vd-empty svg{width:38px;height:38px;stroke:var(--gold);margin-bottom:10px}
    .vd-empty h3{font-size:1rem;color:var(--ink);margin:0 0 6px;font-weight:900}
    .vd-empty p{margin:0 0 14px;line-height:1.6;font-size:.86rem;max-width:360px}
    .vd-modal-backdrop{position:fixed;inset:0;background:rgba(31,26,24,.52);z-index:90;display:none;align-items:center;justify-content:center;padding:18px}
    .vd-modal-backdrop.open{display:flex}
    .vd-modal{background:#fff;border-radius:8px;border:1px solid var(--cream-deep);width:min(680px,100%);max-height:92vh;overflow:auto;box-shadow:0 24px 70px rgba(31,26,24,.22)}
    .vd-modal-head{padding:14px 18px;border-bottom:1px solid var(--cream-deep);display:flex;align-items:center;justify-content:space-between}
    .vd-modal-head h3{font-size:.98rem;font-weight:900}
    .vd-modal-body{padding:18px}
    .vd-modal-close{width:34px;height:34px;border:1px solid var(--cream-deep);border-radius:8px;background:#fff;cursor:pointer;display:grid;place-items:center}
    /* Quick form */
    .vd-quick-form{display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end}
    .vd-quick-form .form-group{margin-bottom:0;flex:1;min-width:140px}
    /* Mobile */
    .vd-burger{display:none;width:40px;height:40px;border:1px solid var(--cream-deep);border-radius:10px;background:#fff;cursor:pointer;align-items:center;justify-content:center}
    .vd-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:45}
    @media(max-width:900px){
        .vd-sidebar{transform:translateX(100%)}
        .vd-sidebar.open{transform:translateX(0)}
        .vd-overlay.open{display:block}
        .vd-main{margin-right:0;width:100%}
        .vd-burger{display:flex}
        .vd-stats{grid-template-columns:1fr 1fr}
        .vd-page-head{align-items:stretch;flex-direction:column}
        .vd-grid.two,.vd-grid.three{grid-template-columns:1fr}
        .vd-content{padding:16px}
    }
    @media(max-width:480px){
        .vd-stats{grid-template-columns:1fr}
        .vd-quick-form{flex-direction:column}
        .vd-quick-form .form-group{min-width:100%}
    }
    </style>
    @stack('styles')
</head>
<body>
    <div class="vd-overlay" id="vdOverlay" onclick="document.querySelector('.vd-sidebar').classList.remove('open');this.classList.remove('open')"></div>

    <div class="vd-wrap">
        {{-- SIDEBAR --}}
        <aside class="vd-sidebar" id="vdSidebar">
            <div class="vd-sidebar-logo">
                <a href="{{ route('vendor.dashboard') }}">Shine <em>Shop</em></a>
                <small>لوحة تحكم الخبيرة</small>
            </div>
            <nav class="vd-nav">
                <div class="vd-nav-label">الرئيسية</div>
                <a href="{{ route('vendor.dashboard') }}" @class(['active' => request()->routeIs('vendor.dashboard')])><i data-lucide="layout-dashboard"></i>نظرة عامة</a>

                <div class="vd-nav-label">Shine Shop</div>
                <a href="{{ route('vendor.bookings.index') }}" @class(['active' => request()->routeIs('vendor.bookings.*')])><i data-lucide="calendar-check"></i>الحجوزات</a>

                <div class="vd-nav-label">إدارة العمل</div>
                <a href="{{ route('vendor.appointments.index') }}" @class(['active' => request()->routeIs('vendor.appointments.*')])><i data-lucide="calendar-plus"></i>المواعيد الخاصة</a>
                <a href="{{ route('vendor.services.index') }}" @class(['active' => request()->routeIs('vendor.services.*')])><i data-lucide="sparkles"></i>الخدمات والأسعار</a>
                <a href="{{ route('vendor.clients.index') }}" @class(['active' => request()->routeIs('vendor.clients.*')])><i data-lucide="users"></i>العميلات</a>
                <a href="{{ route('vendor.waitlist.index') }}" @class(['active' => request()->routeIs('vendor.waitlist.*')])><i data-lucide="list-plus"></i>قائمة الانتظار</a>
                <a href="{{ route('vendor.staff.index') }}" @class(['active' => request()->routeIs('vendor.staff.*')])><i data-lucide="scissors"></i>الفريق والفنيون</a>
                <a href="{{ route('vendor.team-ops.index') }}" @class(['active' => request()->routeIs('vendor.team-ops.*')])><i data-lucide="clipboard-check"></i>تشغيل الفريق</a>
                <a href="{{ route('vendor.settings.edit') }}" @class(['active' => request()->routeIs('vendor.settings.*')])><i data-lucide="settings"></i>إعدادات الصالون</a>

                <div class="vd-nav-label">المالية</div>
                <a href="{{ route('vendor.pos.index') }}" @class(['active' => request()->routeIs('vendor.pos.*')])><i data-lucide="receipt-text"></i>نقطة البيع</a>
                <a href="{{ route('vendor.packages.index') }}" @class(['active' => request()->routeIs('vendor.packages.*')])><i data-lucide="badge-percent"></i>الباقات والعضويات</a>
                <a href="{{ route('vendor.reports.index') }}" @class(['active' => request()->routeIs('vendor.reports.*')])><i data-lucide="bar-chart-3"></i>التقارير والأرباح</a>
                <a href="{{ route('vendor.expenses.index') }}" @class(['active' => request()->routeIs('vendor.expenses.*')])><i data-lucide="receipt"></i>المصروفات</a>
                <a href="{{ route('vendor.inventory.index') }}" @class(['active' => request()->routeIs('vendor.inventory.*')])><i data-lucide="package"></i>المخزون</a>
                <a href="{{ route('vendor.inventory-recipes.index') }}" @class(['active' => request()->routeIs('vendor.inventory-recipes.*')])><i data-lucide="workflow"></i>مخزون الخدمات</a>
                <a href="{{ route('vendor.automations.index') }}" @class(['active' => request()->routeIs('vendor.automations.*')])><i data-lucide="message-circle"></i>الرسائل التلقائية</a>

                <div class="vd-nav-label">الملف الشخصي</div>
                <a href="{{ route('vendor.profile.edit') }}" @class(['active' => request()->routeIs('vendor.profile.*')])><i data-lucide="user"></i>الملف الشخصي</a>
                <a href="{{ route('vendor.availability') }}" @class(['active' => request()->routeIs('vendor.availability*')])><i data-lucide="clock"></i>المواعيد المتاحة</a>
                <a href="{{ route('vendor.portfolio') }}" @class(['active' => request()->routeIs('vendor.portfolio*')])><i data-lucide="image"></i>البورتفوليو</a>
                <a href="{{ route('vendor.notes.index') }}" @class(['active' => request()->routeIs('vendor.notes.*')])><i data-lucide="sticky-note"></i>ملاحظاتي</a>

                <div class="vd-nav-label">&nbsp;</div>
                <a href="{{ route('home') }}"><i data-lucide="external-link"></i>عرض الموقع</a>
            </nav>
            <div class="vd-sidebar-user">
                <img src="{{ $currentExpert->profile_image_url ?? '' }}" alt="">
                <div><div class="name">{{ $currentExpert->name ?? '' }}</div><div class="sub">{{ $currentExpert->level?->name_ar ?? '' }}</div></div>
            </div>
        </aside>

        {{-- MAIN --}}
        <div class="vd-main">
            <div class="vd-topbar">
                <div style="display:flex;align-items:center;gap:12px">
                    <button class="vd-burger" onclick="document.getElementById('vdSidebar').classList.add('open');document.getElementById('vdOverlay').classList.add('open')">
                        <i data-lucide="menu" style="width:20px;height:20px;stroke:var(--ink)"></i>
                    </button>
                    <h1>@yield('page_title', 'لوحة التحكم')</h1>
                </div>
                <div class="vd-topbar-actions">
                    @php($unreadVendorNotifications = isset($currentExpert) ? $currentExpert->notifications()->unread()->count() : 0)
                    @php($latestVendorNotifications = isset($currentExpert) ? $currentExpert->notifications()->latest()->limit(5)->get() : collect())
                    <div class="vd-bell">
                        <a href="{{ route('vendor.notifications.index') }}" style="font-size:.82rem;color:{{ $unreadVendorNotifications ? 'var(--rose-deep)' : 'var(--ink-soft)' }};text-decoration:none;display:flex;align-items:center;gap:6px;font-weight:800">
                            <i data-lucide="bell" style="width:16px;height:16px"></i>
                            الإشعارات
                            @if($unreadVendorNotifications)
                                <span style="background:var(--rose-deep);color:#fff;border-radius:999px;padding:1px 7px;font-size:.68rem">{{ $unreadVendorNotifications }}</span>
                            @endif
                        </a>
                        <div class="vd-bell-menu">
                            @forelse($latestVendorNotifications as $notification)
                                <a class="vd-bell-item" href="{{ $notification->action_url ?: route('vendor.notifications.index') }}">
                                    <strong>{{ $notification->title }}</strong>
                                    <span>{{ $notification->body ?: 'إشعار جديد' }}</span>
                                </a>
                            @empty
                                <a class="vd-bell-item" href="{{ route('vendor.notifications.index') }}"><strong>لا توجد إشعارات</strong><span>ستظهر هنا التنبيهات المهمة عند حدوثها.</span></a>
                            @endforelse
                        </div>
                    </div>
                    <a href="{{ route('experts.show', $currentExpert) }}" style="font-size:.82rem;color:var(--ink-soft);text-decoration:none">عرض ملفي العام</a>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline">@csrf<button type="submit" style="background:none;border:none;cursor:pointer;font-size:.82rem;color:var(--rose-deep);font-family:inherit">خروج</button></form>
                </div>
            </div>

            <div class="vd-content">
                <x-flash-message />
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
    @stack('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function(){
            if(typeof lucide!=='undefined') lucide.createIcons();
            var flash=document.getElementById('flashMsg');
            if(flash) setTimeout(function(){flash.style.opacity='0';setTimeout(function(){flash.remove()},400)},5000);
            document.querySelectorAll('[data-modal-target]').forEach(function(btn){
                btn.addEventListener('click', function(event){
                    event.preventDefault();
                    var modal=document.querySelector(btn.getAttribute('data-modal-target'));
                    if(modal) modal.classList.add('open');
                });
            });
            document.querySelectorAll('[data-modal-close]').forEach(function(btn){
                btn.addEventListener('click', function(){ btn.closest('.vd-modal-backdrop')?.classList.remove('open'); });
            });
            document.querySelectorAll('.vd-modal-backdrop').forEach(function(backdrop){
                backdrop.addEventListener('click', function(event){
                    if(event.target===backdrop) backdrop.classList.remove('open');
                });
            });
        });
    </script>
</body>
</html>
