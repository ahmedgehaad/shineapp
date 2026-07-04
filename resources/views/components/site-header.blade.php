<header class="site-header" id="site-header">
    <div class="wrap nav-wrap">
        <a href="{{ route('home') }}" class="logo">Shine <em>Shop</em><span class="logo-dot"></span></a>
        <nav><ul class="nav-menu">
            <li><a href="{{ route('home') }}" @class(['active' => request()->routeIs('home')])>الرئيسية</a></li>
            <li><a href="{{ route('services.index') }}" @class(['active' => request()->routeIs('services.*')])>الخدمات</a></li>
            <li><a href="{{ route('experts.index') }}" @class(['active' => request()->routeIs('experts.*')])>الخبيرات</a></li>
            <li><a href="{{ route('bridal-packages.index') }}" @class(['active' => request()->routeIs('bridal-packages.*')])>باقات العروسة</a></li>
            <li><a href="{{ route('offers.index') }}" @class(['active' => request()->routeIs('offers.*')])>العروض</a></li>
            <li><a href="{{ route('how-it-works') }}" @class(['active' => request()->routeIs('how-it-works')])>كيف يعمل</a></li>
        </ul></nav>
        <div class="nav-actions">
            <div class="account-menu">
                <button type="button" class="account-trigger" id="accountTrigger" aria-label="قائمة الحساب">
                    <span>@auth{{ mb_substr(auth()->user()->name ?? 'U', 0, 1) }}@else<i data-lucide="user"></i>@endauth</span>
                    <i data-lucide="chevron-down"></i>
                </button>
                <div class="account-dropdown" id="accountDropdown">
                    @auth
                        <div class="account-dropdown-head">
                            <strong>{{ auth()->user()->name }}</strong>
                            <small>{{ auth()->user()->email }}</small>
                        </div>
                        <a href="{{ route('account.show') }}"><i data-lucide="user-circle"></i> حسابي</a>
                        <a href="{{ route('account.bookings') }}"><i data-lucide="calendar-check"></i> حجوزاتي</a>
                        <a href="{{ route('account.favorites') }}"><i data-lucide="heart"></i> المفضلة</a>
                        <a href="{{ route('experts.index') }}"><i data-lucide="search"></i> حجز جديد</a>
                    @else
                        <div class="account-dropdown-head">
                            <strong>حساب Shine Shop</strong>
                            <small>سجلي الدخول أو تابعي حجزك</small>
                        </div>
                        <a href="{{ route('login') }}"><i data-lucide="log-in"></i> تسجيل الدخول</a>
                        <a href="{{ route('register') }}"><i data-lucide="user-plus"></i> إنشاء حساب</a>
                    @endauth
                    <a href="{{ route('booking.lookup') }}"><i data-lucide="search-check"></i> إدارة حجز</a>
                    <button type="button"><i data-lucide="languages"></i> تغيير اللغة</button>
                    @auth
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"><i data-lucide="log-out"></i> تسجيل الخروج</button>
                        </form>
                    @endauth
                </div>
            </div>
            <a href="{{ route('become-expert') }}" class="btn btn-ghost btn-sm">انضمي كخبيرة</a>
            <button class="burger" id="burger" aria-label="القائمة"><span></span><span></span><span></span></button>
        </div>
    </div>
</header>
<div class="mobile-menu" id="mobileMenu">
    <button class="mclose" id="mclose">&times;</button>
    <a href="{{ route('home') }}">الرئيسية</a>
    <a href="{{ route('services.index') }}">الخدمات</a>
    <a href="{{ route('experts.index') }}">الخبيرات</a>
    <a href="{{ route('bridal-packages.index') }}">باقات العروسة</a>
    <a href="{{ route('offers.index') }}">العروض</a>
    <a href="{{ route('how-it-works') }}">كيف يعمل</a>
    <div class="mob-actions">
        @auth
            <a href="{{ route('account.show') }}" class="btn btn-primary btn-full">حسابي</a>
            <a href="{{ route('account.bookings') }}" class="btn btn-outline btn-full">حجوزاتي</a>
            <a href="{{ route('account.favorites') }}" class="btn btn-outline btn-full">المفضلة</a>
        @else
            <a href="{{ route('login') }}" class="btn btn-outline btn-full">تسجيل الدخول</a>
            <a href="{{ route('become-expert') }}" class="btn btn-rose btn-full">انضمي كخبيرة</a>
        @endauth
        <a href="{{ route('booking.lookup') }}" class="btn btn-outline btn-full">إدارة حجز</a>
        <button type="button" class="btn btn-outline btn-full">تغيير اللغة</button>
    </div>
</div>
