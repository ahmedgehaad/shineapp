<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Shine Shop، احجزي خبيرة تجميل في مصر')</title>
    <meta name="description" content="@yield('meta_description', 'منصة متخصصة في حجز خبيرات التجميل في مصر، ميك أب، شعر، أظافر، عناية بالبشرة، وباقات العروسة.')">
    {{-- OG Tags --}}
    <meta property="og:title" content="@yield('title', 'Shine Shop')">
    <meta property="og:description" content="@yield('meta_description', 'منصة متخصصة في حجز خبيرات التجميل في مصر.')">
    <meta property="og:image" content="@yield('og_image', 'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?w=1200&h=630&fit=crop')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="ar_EG">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .account-menu{position:relative;display:flex;align-items:center}
        .account-trigger{height:40px;min-width:40px;border:1px solid rgba(122,86,55,.22);background:#fff;border-radius:999px;display:flex;align-items:center;gap:7px;padding:4px 8px 4px 5px;cursor:pointer;color:var(--ink);box-shadow:0 8px 18px rgba(47,34,25,.06)}
        .account-trigger span{width:30px;height:30px;border-radius:50%;display:grid;place-items:center;background:#2f251f;color:#f4d7a7;font-weight:900}
        .account-trigger i{width:15px;height:15px;stroke:currentColor}
        .account-dropdown{position:absolute;top:48px;left:0;width:240px;background:#fff;border:1px solid rgba(122,86,55,.16);border-radius:8px;box-shadow:0 20px 50px rgba(47,34,25,.16);padding:8px;z-index:80;display:none;text-align:right}
        .account-dropdown.open{display:block}
        .account-dropdown-head{padding:10px 10px 12px;border-bottom:1px solid #eadfd3;margin-bottom:6px}
        .account-dropdown-head strong,.account-dropdown-head small{display:block;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
        .account-dropdown-head strong{font-size:.9rem;font-weight:900;color:var(--ink)}
        .account-dropdown-head small{font-size:.74rem;color:var(--ink-muted);margin-top:3px}
        .account-dropdown a,.account-dropdown button{width:100%;display:flex;align-items:center;gap:9px;padding:10px;border:0;background:transparent;border-radius:8px;color:var(--ink);text-decoration:none;font-family:inherit;font-weight:800;font-size:.84rem;cursor:pointer;text-align:right}
        .account-dropdown a:hover,.account-dropdown button:hover{background:#fff4df;color:#7a5637}
        .account-dropdown i{width:16px;height:16px;stroke:currentColor}
    </style>
    @stack('styles')
</head>
<body>
    @unless(View::hasSection('no_header'))
        <x-site-header />
    @endunless

    <x-flash-message />

    <main>
        @yield('content')
    </main>

    @unless(View::hasSection('no_footer'))
        <x-site-footer />
    @endunless

    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
    @stack('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof lucide !== 'undefined') lucide.createIcons();
            var accountTrigger = document.getElementById('accountTrigger');
            var accountDropdown = document.getElementById('accountDropdown');
            if (accountTrigger && accountDropdown) {
                accountTrigger.addEventListener('click', function (event) {
                    event.stopPropagation();
                    accountDropdown.classList.toggle('open');
                });
                document.addEventListener('click', function () {
                    accountDropdown.classList.remove('open');
                });
                accountDropdown.addEventListener('click', function (event) {
                    event.stopPropagation();
                });
            }
            // Auto-hide flash after 5s
            var flash = document.getElementById('flashMsg');
            if (flash) setTimeout(function(){ flash.style.opacity='0'; setTimeout(function(){ flash.remove(); }, 400); }, 5000);
        });
    </script>
</body>
</html>
