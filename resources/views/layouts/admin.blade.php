<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'لوحة الإدارة') | Shine Shop</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root{
            --admin-bg:#f7f3ee;
            --admin-panel:#ffffff;
            --admin-side:#2f251f;
            --admin-side-soft:#3d3028;
            --admin-line:#eadfd3;
            --admin-muted:#7c6f67;
            --admin-text:#231b17;
            --admin-accent:#b8915a;
            --admin-indigo:#6f5230;
            --admin-accent-soft:#f4eadb;
            --admin-green:#227a52;
            --admin-amber:#b8915a;
            --admin-red:#dc2626;
        }
        body{font-family:Tajawal,sans-serif;background:var(--admin-bg);color:var(--admin-text);margin:0;direction:rtl}
        .admin-wrap{display:grid;grid-template-columns:292px minmax(0,1fr);min-height:100vh}
        .admin-side{background:var(--admin-side);color:#fff;padding:20px 16px;position:sticky;top:0;height:100vh;overflow:auto;border-left:1px solid rgba(255,255,255,.08)}
        .admin-brand{font-weight:900;font-size:1.18rem;margin-bottom:20px;padding:15px 14px;border:1px solid rgba(255,255,255,.12);border-radius:8px;background:rgba(255,255,255,.04);letter-spacing:0;box-shadow:inset 0 1px 0 rgba(255,255,255,.08)}
        .admin-brand::after{content:'لوحة إدارة المنصة';display:block;font-size:.74rem;font-weight:700;color:rgba(255,255,255,.52);margin-top:5px}
        .admin-nav{display:flex;flex-direction:column;gap:5px}
        .admin-nav a{color:rgba(255,255,255,.72);text-decoration:none;padding:11px 12px;border-radius:8px;display:flex;gap:10px;align-items:center;font-weight:800;font-size:.92rem;position:relative;transition:background .16s ease,color .16s ease,transform .16s ease}
        .admin-nav a i{width:18px;height:18px;stroke-width:2;flex:none;color:rgba(255,255,255,.55)}
        .admin-nav a:hover{background:rgba(255,255,255,.08);color:#fff;transform:translateX(-2px)}
        .admin-nav a.active{background:var(--admin-accent);color:#211711;box-shadow:none}
        .admin-nav a.active i,.admin-nav a:hover i{color:#fff}
        .admin-nav a.active::before{content:'';position:absolute;right:-16px;top:10px;bottom:10px;width:3px;border-radius:3px;background:#ead2aa}
        .admin-nav-label{font-size:.68rem;font-weight:900;color:rgba(255,255,255,.38);margin:18px 12px 5px;letter-spacing:.04em}
        .admin-main{min-width:0}
        .admin-top{height:72px;background:rgba(255,255,255,.92);backdrop-filter:blur(14px);border-bottom:1px solid var(--admin-line);display:flex;align-items:center;justify-content:space-between;padding:0 28px;position:sticky;top:0;z-index:20;box-shadow:0 8px 22px rgba(47,37,31,.05)}
        .admin-top strong{font-size:1.05rem;font-weight:900}
        .admin-top-meta{display:flex;align-items:center;gap:10px;color:var(--admin-muted);font-size:.82rem}
        .admin-top-actions{display:flex;align-items:center;gap:10px}
        .admin-chip{display:inline-flex;align-items:center;gap:7px;border:1px solid var(--admin-line);background:#fff;border-radius:8px;padding:8px 10px;font-weight:900;color:var(--admin-text);font-size:.8rem}
        .admin-chip i{width:15px;height:15px;color:var(--admin-accent)}
        .admin-content{padding:28px;max-width:1280px;margin:0 auto}
        .admin-stats{display:grid;grid-template-columns:repeat(8,minmax(96px,1fr));gap:8px;margin-bottom:14px}
        .admin-card{background:#fff;border:1px solid var(--admin-line);border-radius:8px;overflow:hidden;margin-bottom:16px;box-shadow:0 10px 22px rgba(65,48,37,.055)}
        a.admin-card{transition:transform .16s ease,box-shadow .16s ease,border-color .16s ease}
        a.admin-card:hover{transform:translateY(-2px);border-color:#d6b783;box-shadow:0 18px 34px rgba(97,71,42,.11)}
        .admin-card-head{padding:16px 20px;border-bottom:1px solid var(--admin-line);display:flex;align-items:center;justify-content:space-between;background:#fffaf5}
        .admin-card-head h3{margin:0;font-size:1rem;font-weight:900}
        .admin-card-body{padding:20px}
        .admin-stat{background:#fff;border:1px solid var(--admin-line);border-right:3px solid #d8b978;border-radius:8px;padding:8px 10px;position:relative;overflow:hidden;box-shadow:0 6px 14px rgba(65,48,37,.04);display:grid;grid-template-columns:30px 1fr;gap:9px;align-items:center;min-height:52px}
        .admin-stat::before{display:none}
        .admin-stat .label{font-size:.66rem;color:var(--admin-muted);margin-bottom:2px;font-weight:800;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .admin-stat .value{font-size:1.05rem;font-weight:900;color:var(--admin-text);line-height:1}
        .admin-stat-icon{width:30px;height:30px;border-radius:8px;background:#fffaf2;border:1px solid #ead8bd;color:#8a6635;display:flex;align-items:center;justify-content:center;margin:0}
        .admin-stat-icon i{width:15px;height:15px;stroke-width:2.2}
        .admin-status{display:inline-flex;align-items:center;justify-content:center;border-radius:999px;padding:5px 9px;font-size:.74rem;font-weight:900;background:#eef2ff;color:#3730a3}
        .admin-status.success{background:#dcfce7;color:#166534}
        .admin-status.warn{background:#fef3c7;color:#92400e}
        .admin-status.danger{background:#fee2e2;color:#991b1b}
        .admin-status.muted{background:#f1f5f9;color:#475569}
        .admin-table{width:100%;border-collapse:separate;border-spacing:0}
        .admin-table th,.admin-table td{padding:13px 16px;border-bottom:1px solid var(--admin-line);text-align:right;font-size:.87rem;vertical-align:middle}
        .admin-table th{background:#f9fafb;color:var(--admin-muted);font-weight:900;font-size:.78rem}
        .admin-table tbody tr:hover{background:#f8fafc}
        .admin-table tbody tr:last-child td{border-bottom:0}
        .admin-wrap .btn{border-radius:8px;font-weight:900;box-shadow:none}
        .admin-wrap .btn-primary{background:var(--admin-accent);border-color:var(--admin-accent);color:#fff}
        .admin-wrap .btn-primary:hover{background:#0f5f59;border-color:#0f5f59}
        .admin-wrap .btn-outline{border-color:#d8c8b5;color:var(--admin-text);background:#fff}
        .admin-wrap .btn-outline:hover{border-color:var(--admin-accent);color:var(--admin-accent);background:var(--admin-accent-soft)}
        .admin-wrap .form-input,.admin-wrap .form-select{border:1px solid #d8c8b5;border-radius:8px;background:#fff;color:var(--admin-text)}
        .admin-wrap .form-input:focus,.admin-wrap .form-select:focus{border-color:var(--admin-accent);box-shadow:0 0 0 3px rgba(15,118,110,.12);outline:none}
        .admin-wrap .form-label{font-weight:900;color:#374151;font-size:.82rem}
        .admin-page-hero{background:#2f251f;color:#fff;border:1px solid #4a3a30;border-top:3px solid #d8b978;position:relative}
        .admin-page-hero::after{display:none}
        .admin-page-hero .admin-card-body{padding:28px;position:relative;z-index:1}
        .admin-page-hero p{color:rgba(255,255,255,.76)!important}
        .admin-eyebrow{color:#d8b978;font-weight:900;font-size:.78rem;margin-bottom:8px}
        .admin-action-card{border-color:#d8b978;background:#fffaf2;box-shadow:0 16px 34px rgba(97,71,42,.10)}
        .admin-action-card strong{font-size:1.02rem}
        .admin-shortcuts{align-items:start}
        .admin-shortcuts .admin-card{margin-bottom:0;align-self:start;border-right:3px solid #d8b978}
        .admin-shortcuts .admin-card-body{min-height:0;height:58px;box-sizing:border-box;padding:9px 10px;display:grid;grid-template-columns:30px 1fr 16px;gap:9px;align-items:center;overflow:hidden}
        .admin-shortcut-icon{width:30px;height:30px;border-radius:8px;background:#fffaf2;border:1px solid #ead8bd;color:#8a6635;display:flex;align-items:center;justify-content:center;margin:0}
        .admin-shortcut-icon i{width:15px;height:15px;stroke-width:2.2}
        .admin-shortcuts strong{font-size:.8rem;display:block;margin-bottom:1px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .admin-shortcuts p{line-height:1.25;margin:0!important;font-size:.68rem!important;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;display:block}
        .admin-shortcut-arrow{width:16px;height:16px;color:#b8915a;opacity:.75}
        .admin-modal-backdrop{position:fixed;inset:0;background:rgba(15,23,42,.62);z-index:90;display:none;align-items:center;justify-content:center;padding:18px;backdrop-filter:blur(4px)}
        .admin-modal-backdrop.open{display:flex}
        .admin-modal{background:#fff;border-radius:8px;width:min(760px,100%);max-height:92vh;overflow:auto;box-shadow:0 24px 70px rgba(15,23,42,.28)}
        .admin-modal-head{padding:16px 18px;border-bottom:1px solid var(--admin-line);display:flex;justify-content:space-between;align-items:center;background:#f9fafb}
        .admin-modal-head h3{margin:0;font-size:1rem;font-weight:900}
        .admin-modal-body{padding:20px}
        .admin-close{width:36px;height:36px;border:1px solid #cbd5e1;background:#fff;border-radius:8px;cursor:pointer;color:#475569;font-size:1.2rem}
        .admin-close:hover{background:#fee2e2;color:var(--admin-red);border-color:#fecaca}
        @media(max-width:1200px){.admin-stats{grid-template-columns:repeat(4,minmax(0,1fr))}}
        @media(max-width:1100px){.admin-shortcuts{grid-template-columns:repeat(2,minmax(0,1fr))!important}.admin-dashboard-tables{grid-template-columns:1fr!important}}
        @media(max-width:900px){.admin-wrap{grid-template-columns:1fr}.admin-side{position:static;height:auto}.admin-content{padding:18px}.admin-top{position:static;gap:12px;flex-wrap:wrap;height:auto;min-height:72px;padding-block:12px}.admin-top-actions{flex-wrap:wrap;justify-content:flex-end}.admin-stats{grid-template-columns:1fr 1fr}}
        @media(max-width:760px){.admin-dashboard-hero{grid-template-columns:1fr!important}.admin-shortcuts{grid-template-columns:1fr!important}}
        @media(max-width:640px){.admin-stats{grid-template-columns:repeat(2,minmax(0,1fr))}.admin-top{padding:12px 14px}.admin-table{min-width:760px}.admin-card:has(.admin-table),.admin-card-body{overflow:auto}.admin-card-head{gap:10px;flex-wrap:wrap}.admin-content{padding:14px}.admin-modal-body{padding:16px}}
    </style>
    @stack('styles')
</head>
<body>
<div class="admin-wrap">
    <aside class="admin-side">
        <div class="admin-brand">Shine Admin</div>
        <nav class="admin-nav">
            <a href="{{ route('admin.dashboard') }}" @class(['active' => request()->routeIs('admin.dashboard')])><i data-lucide="layout-dashboard"></i><span>نظرة عامة</span></a>
            <div class="admin-nav-label">العمليات</div>
            <a href="{{ route('admin.bookings.index') }}" @class(['active' => request()->routeIs('admin.bookings.*')])><i data-lucide="calendar-check"></i><span>الحجوزات</span></a>
            <a href="{{ route('admin.vendors.index') }}" @class(['active' => request()->routeIs('admin.vendors.*')])><i data-lucide="store"></i><span>مقدمو الخدمات</span></a>
            <a href="{{ route('admin.levels.index') }}" @class(['active' => request()->routeIs('admin.levels.*')])><i data-lucide="badge-check"></i><span>المستويات</span></a>
            <a href="{{ route('admin.users.index') }}" @class(['active' => request()->routeIs('admin.users.*')])><i data-lucide="users"></i><span>المستخدمون</span></a>
            <a href="{{ route('admin.approvals.index') }}" @class(['active' => request()->routeIs('admin.approvals.*')])><i data-lucide="inbox"></i><span>طلبات الموافقة</span></a>
            <a href="{{ route('admin.disputes.index') }}" @class(['active' => request()->routeIs('admin.disputes.*')])><i data-lucide="message-square-warning"></i><span>النزاعات</span></a>
            <div class="admin-nav-label">الموقع</div>
            <a href="{{ route('admin.content.index') }}" @class(['active' => request()->routeIs('admin.content.*')])><i data-lucide="file-text"></i><span>محتوى الصفحات</span></a>
            <a href="{{ route('admin.services.index') }}" @class(['active' => request()->routeIs('admin.services.*')])><i data-lucide="sparkles"></i><span>الخدمات</span></a>
            <a href="{{ route('admin.offers.index') }}" @class(['active' => request()->routeIs('admin.offers.*')])><i data-lucide="tags"></i><span>العروض</span></a>
            <div class="admin-nav-label">المالية</div>
            <a href="{{ route('admin.payment-requests.index') }}" @class(['active' => request()->routeIs('admin.payment-requests.*')])><i data-lucide="receipt-text"></i><span>طلبات الدفع</span></a>
            <a href="{{ route('admin.commissions.index') }}" @class(['active' => request()->routeIs('admin.commissions.*')])><i data-lucide="percent"></i><span>العمولات والتحصيل</span></a>
            <a href="{{ route('admin.payouts.index') }}" @class(['active' => request()->routeIs('admin.payouts.*')])><i data-lucide="wallet-cards"></i><span>التسويات المالية</span></a>
            <a href="{{ route('admin.analytics.index') }}" @class(['active' => request()->routeIs('admin.analytics.*')])><i data-lucide="chart-no-axes-combined"></i><span>التحليلات</span></a>
            <a href="{{ route('admin.settings.index') }}" @class(['active' => request()->routeIs('admin.settings.*')])><i data-lucide="sliders-horizontal"></i><span>إعدادات النظام</span></a>
            <a href="{{ route('admin.permissions.index') }}" @class(['active' => request()->routeIs('admin.permissions.*')])><i data-lucide="key-round"></i><span>الصلاحيات</span></a>
            <a href="{{ route('admin.audit.index') }}" @class(['active' => request()->routeIs('admin.audit.*')])><i data-lucide="history"></i><span>سجل العمليات</span></a>
            <a href="{{ route('home') }}"><i data-lucide="external-link"></i><span>عرض الموقع</span></a>
        </nav>
    </aside>
    <main class="admin-main">
        <div class="admin-top">
            <div>
                <strong>@yield('page_title', 'لوحة الإدارة')</strong>
                <div class="admin-top-meta"><span>Shine Operations Console</span></div>
            </div>
            <div class="admin-top-actions">
                <span class="admin-chip"><i data-lucide="shield-check"></i> Admin</span>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-outline btn-sm">تسجيل الخروج</button></form>
            </div>
        </div>
        <div class="admin-content">
            <x-flash-message />
            @yield('content')
        </div>
    </main>
</div>
<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function(){
    if(typeof lucide !== 'undefined') lucide.createIcons();
    document.querySelectorAll('[data-admin-modal-target]').forEach(function(btn){
        btn.addEventListener('click', function(event){
            event.preventDefault();
            document.querySelector(btn.getAttribute('data-admin-modal-target'))?.classList.add('open');
        });
    });
    document.querySelectorAll('[data-admin-modal-close]').forEach(function(btn){
        btn.addEventListener('click', function(){ btn.closest('.admin-modal-backdrop')?.classList.remove('open'); });
    });
    document.querySelectorAll('.admin-modal-backdrop').forEach(function(backdrop){
        backdrop.addEventListener('click', function(event){ if(event.target===backdrop) backdrop.classList.remove('open'); });
    });
});
</script>
@stack('scripts')
</body>
</html>
