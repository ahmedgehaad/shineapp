@extends('layouts.app')

@section('title', 'حسابي | Shine Shop')

@push('styles')
<style>
    .account-shell{padding:42px 0 64px;background:#f7f3ee;min-height:70vh}
    .account-hero{display:grid;grid-template-columns:1fr auto;gap:18px;align-items:center;background:#fff;border:1px solid #eadfd3;border-radius:8px;padding:22px;margin-bottom:18px;box-shadow:0 14px 32px rgba(47,34,25,.055)}
    .account-identity{display:flex;align-items:center;gap:14px}
    .account-avatar{width:64px;height:64px;border-radius:50%;display:grid;place-items:center;background:#2f251f;color:#f4d7a7;font-size:1.6rem;font-weight:900}
    .account-identity h1{margin:0 0 5px;font-size:1.45rem;font-weight:900;color:var(--ink)}
    .account-identity p{margin:0;color:var(--ink-muted);font-size:.88rem}
    .account-stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;margin-bottom:18px}
    .account-stat{background:#fff;border:1px solid #eadfd3;border-top:3px solid #d5aa63;border-radius:8px;padding:13px}
    .account-stat span{display:block;color:var(--ink-muted);font-size:.74rem;font-weight:900;margin-bottom:6px}
    .account-stat strong{font-size:1.25rem;font-weight:900;color:var(--ink)}
    .account-tabs{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px}
    .account-tab{border:1px solid #d8c8b5;background:#fff;border-radius:999px;padding:9px 14px;font-family:inherit;font-weight:900;color:var(--ink-muted);cursor:pointer}
    .account-tab.active{background:#2f251f;color:#fff;border-color:#2f251f}
    .account-panel{display:none}
    .account-panel.active{display:block}
    .account-card{background:#fff;border:1px solid #eadfd3;border-radius:8px;overflow:hidden;margin-bottom:14px}
    .account-card-head{padding:15px 18px;border-bottom:1px solid #eadfd3;background:#fffaf5;display:flex;justify-content:space-between;gap:12px;align-items:center}
    .account-card-head h3{margin:0;font-size:1rem;font-weight:900}
    .account-card-body{padding:18px}
    .account-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
    .favorite-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px}
    .review-row{padding:13px 0;border-bottom:1px solid #eadfd3}
    .review-row:last-child{border-bottom:0}
    .referral-box{display:grid;grid-template-columns:1fr auto;gap:12px;align-items:center;border:1px dashed #d5aa63;background:#fffaf2;border-radius:8px;padding:14px}
    .referral-code{font-size:1.2rem;font-weight:900;color:#6f4a24;direction:ltr;text-align:left}
    @media(max-width:900px){.account-hero,.account-grid,.favorite-grid{grid-template-columns:1fr}.account-stats{grid-template-columns:repeat(2,minmax(0,1fr))}}
    @media(max-width:520px){.account-stats{grid-template-columns:1fr}.account-identity{align-items:flex-start;flex-direction:column}}
</style>
@endpush

@section('content')
<section class="account-shell">
    <div class="wrap">
        <div class="account-hero">
            <div class="account-identity">
                <div class="account-avatar">{{ mb_substr($user->name ?? 'U', 0, 1) }}</div>
                <div>
                    <h1>حسابي</h1>
                    <p>{{ $user->name }} · {{ $user->email }}</p>
                </div>
            </div>
            <a href="{{ route('experts.index') }}" class="btn btn-primary">حجز جديد</a>
        </div>

        <div class="account-stats">
            <div class="account-stat"><span>حجوزات قادمة</span><strong>{{ $upcoming->count() }}</strong></div>
            <div class="account-stat"><span>حجوزات مكتملة</span><strong>{{ $completed->count() }}</strong></div>
            <div class="account-stat"><span>خبيرات مفضلات</span><strong>{{ $favorites->count() }}</strong></div>
            <div class="account-stat"><span>تقييماتي</span><strong>{{ $reviews->count() }}</strong></div>
        </div>

        <div class="account-tabs" data-account-tabs>
            <button class="account-tab active" data-account-tab="overview">نظرة عامة</button>
            <button class="account-tab" data-account-tab="profile">بياناتي</button>
            <button class="account-tab" data-account-tab="bookings">الحجوزات</button>
            <button class="account-tab" data-account-tab="favorites">المفضلة</button>
            <button class="account-tab" data-account-tab="reviews">التقييمات</button>
            <button class="account-tab" data-account-tab="referrals">الإحالات</button>
        </div>

        <div class="account-panel active" data-account-panel="overview">
            <div class="account-grid">
                <div class="account-card">
                    <div class="account-card-head"><h3>الموعد القادم</h3><a href="{{ route('account.bookings') }}" class="btn-link">كل الحجوزات</a></div>
                    <div class="account-card-body">
                        @if($upcoming->isNotEmpty())
                            @include('account.bookings._card', ['booking' => $upcoming->first(), 'statusClass' => 'upcoming', 'statusLabel' => 'قادم'])
                        @else
                            <x-empty-state icon="calendar" title="لا توجد حجوزات قادمة" message="اختاري خبيرة واحجزي موعدك القادم." :action-url="route('experts.index')" action-label="تصفحي الخبيرات" />
                        @endif
                    </div>
                </div>
                <div class="account-card">
                    <div class="account-card-head"><h3>آخر المفضلة</h3><a href="{{ route('account.favorites') }}" class="btn-link">عرض الكل</a></div>
                    <div class="account-card-body">
                        @forelse($favorites->take(3) as $expert)
                            <div class="review-row">
                                <strong>{{ $expert->name }}</strong>
                                <div style="color:var(--ink-muted);font-size:.82rem;margin-top:4px">{{ $expert->level?->name_ar }} · {{ number_format($expert->rating_average, 1) }} تقييم</div>
                            </div>
                        @empty
                            <x-empty-state icon="heart" title="لا توجد مفضلة" message="احفظي الخبيرات المفضلات للوصول السريع." :action-url="route('experts.index')" action-label="تصفحي الخبيرات" />
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="account-panel" data-account-panel="profile">
            <div class="account-card">
                <div class="account-card-head"><h3>بيانات الحساب</h3></div>
                <div class="account-card-body">
                    <form method="POST" action="{{ route('account.update') }}" class="account-grid">
                        @csrf
                        @method('PATCH')
                        <div class="form-group">
                            <label class="form-label">الاسم</label>
                            <input class="form-input" name="name" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">رقم الهاتف</label>
                            <input class="form-input" name="phone" value="{{ old('phone', $user->phone) }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">البريد الإلكتروني</label>
                            <input class="form-input" value="{{ $user->email }}" disabled>
                        </div>
                        <div class="form-group">
                            <label class="form-label">كود الإحالة</label>
                            <input class="form-input" value="{{ $user->referral_code }}" disabled>
                        </div>
                        <div class="form-group">
                            <label class="form-label">مناطق مفضلة</label>
                            <input class="form-input" name="preferred_locations" value="{{ old('preferred_locations', collect($user->preferred_locations ?? [])->join(', ')) }}" placeholder="مثال: التجمع، زايد">
                        </div>
                        <div class="form-group">
                            <label class="form-label">خدمات مفضلة</label>
                            <input class="form-input" name="preferred_services" value="{{ old('preferred_services', collect($user->preferred_services ?? [])->join(', ')) }}" placeholder="مثال: ميك أب، شعر">
                        </div>
                        <label style="grid-column:1/-1;display:flex;gap:8px;align-items:center"><input type="checkbox" name="booking_reminders_enabled" value="1" @checked($user->booking_reminders_enabled ?? true)> أريد استقبال تذكيرات الحجوزات والعروض المهمة</label>
                        <div style="grid-column:1/-1">
                            <button class="btn btn-primary">حفظ البيانات</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="account-panel" data-account-panel="bookings">
            <div class="account-card">
                <div class="account-card-head"><h3>حجوزاتي</h3><a href="{{ route('account.bookings') }}" class="btn btn-outline btn-sm">صفحة الحجوزات الكاملة</a></div>
                <div class="account-card-body">
                    @forelse($upcoming->merge($completed)->take(5) as $booking)
                        @include('account.bookings._card', ['booking' => $booking, 'statusClass' => $booking->status === 'completed' ? 'completed' : 'upcoming', 'statusLabel' => $booking->status === 'completed' ? 'مكتمل' : 'قادم'])
                    @empty
                        <x-empty-state icon="calendar" title="لا توجد حجوزات" message="ابدئي بحجز أول موعد من صفحة الخبيرات." :action-url="route('experts.index')" action-label="تصفحي الخبيرات" />
                    @endforelse
                </div>
            </div>
        </div>

        <div class="account-panel" data-account-panel="favorites">
            @if($favorites->isNotEmpty())
                <div class="favorite-grid">
                    @foreach($favorites as $expert)
                        <x-expert-card :expert="$expert" />
                    @endforeach
                </div>
            @else
                <x-empty-state icon="heart" title="لا توجد خبيرات في المفضلة" message="اضغطي على القلب في كارت الخبيرة لحفظها هنا." :action-url="route('experts.index')" action-label="تصفحي الخبيرات" />
            @endif
        </div>

        <div class="account-panel" data-account-panel="reviews">
            <div class="account-card">
                <div class="account-card-head"><h3>تقييماتي</h3></div>
                <div class="account-card-body">
                    @forelse($reviews as $review)
                        <div class="review-row">
                            <strong>{{ $review->expert?->name }}</strong>
                            <div style="color:#b8915a;font-weight:900;margin:5px 0">{{ number_format($review->rating, 1) }} / 5</div>
                            <p style="margin:0;color:var(--ink-muted);line-height:1.7">{{ $review->comment ?: 'بدون تعليق' }}</p>
                        </div>
                    @empty
                        <x-empty-state icon="star" title="لا توجد تقييمات" message="بعد اكتمال الحجز يمكنك تقييم الخدمة من صفحة تفاصيل الحجز." />
                    @endforelse
                </div>
            </div>
        </div>

        <div class="account-panel" data-account-panel="referrals">
            <div class="account-card">
                <div class="account-card-head"><h3>الإحالات</h3></div>
                <div class="account-card-body">
                    <div class="referral-box">
                        <div>
                            <strong>كود الإحالة الخاص بك</strong>
                            <p style="margin:5px 0 0;color:var(--ink-muted);line-height:1.6">استخدمي هذا الكود لاحقًا في عروض الدعوة والمكافآت.</p>
                        </div>
                        <div class="referral-code">{{ $user->referral_code }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-account-tab]').forEach(function (button) {
        button.addEventListener('click', function () {
            var target = button.getAttribute('data-account-tab');
            document.querySelectorAll('[data-account-tab]').forEach(function (tab) { tab.classList.toggle('active', tab === button); });
            document.querySelectorAll('[data-account-panel]').forEach(function (panel) { panel.classList.toggle('active', panel.getAttribute('data-account-panel') === target); });
        });
    });
});
</script>
@endpush
