<footer class="site-footer">
    <div class="wrap">
        <div class="foot-grid">
            <div class="foot-brand">
                <a href="{{ route('home') }}" class="logo">Shine <em>Shop</em><span class="logo-dot"></span></a>
                <p>منصة متخصصة في حجز خبيرات التجميل في مصر، قارني البورتفوليو والتقييمات والمستويات، واحجزي جلسة منزلية أو موعدًا داخل الصالون.</p>
                <div class="foot-socials">
                    <a href="#" aria-label="Instagram">IG</a><a href="#" aria-label="TikTok">TT</a>
                    <a href="#" aria-label="Facebook">FB</a><a href="#" aria-label="X">X</a>
                </div>
            </div>
            <div class="foot-col"><h4>روابط سريعة</h4><ul>
                <li><a href="{{ route('home') }}">الرئيسية</a></li>
                <li><a href="{{ route('services.index') }}">الخدمات</a></li>
                <li><a href="{{ route('experts.index') }}">الخبيرات</a></li>
                <li><a href="{{ route('bridal-packages.index') }}">باقات العروسة</a></li>
                <li><a href="{{ route('offers.index') }}">العروض</a></li>
                <li><a href="{{ route('how-it-works') }}">كيف يعمل</a></li>
            </ul></div>
            <div class="foot-col"><h4>الخدمات</h4><ul>
                @foreach(\App\Models\Service::active()->orderBy('sort_order')->limit(6)->get() as $svc)
                    <li><a href="{{ route('services.show', $svc) }}">{{ $svc->name_ar }}</a></li>
                @endforeach
            </ul></div>
            <div class="foot-col"><h4>الدعم</h4><ul>
                <li><a href="{{ route('help') }}">مركز المساعدة</a></li>
                <li><a href="{{ route('contact') }}">تواصلي معنا</a></li>
                <li><a href="{{ route('help') }}">سياسة الإلغاء</a></li>
                <li><a href="{{ route('help') }}">الخصوصية</a></li>
                <li><a href="{{ route('help') }}">الشروط والأحكام</a></li>
            </ul></div>
            <div class="foot-col"><h4>الحساب</h4><ul>
                <li><a href="{{ route('login') }}">تسجيل الدخول</a></li>
                <li><a href="{{ route('register') }}">إنشاء حساب</a></li>
                @auth
                    <li><a href="{{ route('account.bookings') }}">حجوزاتي</a></li>
                @endauth
            </ul></div>
        </div>
        <div class="foot-bottom">
            <span>&copy; {{ date('Y') }} Shine Shop، جميع الحقوق محفوظة &middot; صُنعت في مصر</span>
            <span>تجربة حجز راقية، اختيار أدق، إطلالة أجمل</span>
        </div>
    </div>
</footer>
