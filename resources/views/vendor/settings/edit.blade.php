@extends('layouts.vendor')
@section('page_title', 'إعدادات الصالون')

@php
    $days = [
        'saturday' => 'السبت',
        'sunday' => 'الأحد',
        'monday' => 'الإثنين',
        'tuesday' => 'الثلاثاء',
        'wednesday' => 'الأربعاء',
        'thursday' => 'الخميس',
        'friday' => 'الجمعة',
    ];
    $hours = $settings->working_hours ?? [];
    $channels = $settings->booking_channels ?? [];
    $selectedGovernorate = old('governorate', $settings->governorate ?: optional($settings->location)->governorate);
    $selectedCity = old('city', $settings->city ?: optional($settings->location)->city);
    $selectedLocationId = old('location_id', $settings->location_id);
@endphp

@section('content')
<form method="POST" action="{{ route('vendor.settings.update') }}">
    @csrf
    @method('PUT')

    <div class="vd-page-head">
        <div>
            <h1>إعدادات الصالون</h1>
            <p>مركز ضبط التشغيل: الحجز، الدفع، الفواتير، المخزون، الرسائل، والملف العام.</p>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
            <a href="{{ route('experts.show', $expert) }}" target="_blank" class="btn btn-outline"><i data-lucide="external-link"></i> معاينة الملف العام</a>
            <button type="submit" class="btn btn-primary"><i data-lucide="save"></i> حفظ كل الإعدادات</button>
        </div>
    </div>

    <div class="vd-grid two">
        <div class="vd-card">
            <div class="vd-card-head"><h3>بيانات الصالون الأساسية</h3></div>
            <div class="vd-card-body">
                <div class="form-row">
                    <div class="form-group"><label class="form-label">اسم الصالون التجاري</label><input type="text" name="salon_name" class="form-input" value="{{ old('salon_name', $settings->salon_name) }}"></div>
                    <div class="form-group"><label class="form-label">الاسم القانوني</label><input type="text" name="legal_business_name" class="form-input" value="{{ old('legal_business_name', $settings->legal_business_name) }}"></div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label class="form-label">رقم التواصل العام</label><input type="text" name="public_phone" class="form-input" value="{{ old('public_phone', $settings->public_phone) }}"></div>
                    <div class="form-group"><label class="form-label">رقم واتساب</label><input type="text" name="whatsapp_number" class="form-input" value="{{ old('whatsapp_number', $settings->whatsapp_number) }}"></div>
                </div>
                <div class="form-group"><label class="form-label">البريد التجاري</label><input type="email" name="business_email" class="form-input" value="{{ old('business_email', $settings->business_email) }}"></div>
            </div>
        </div>

        <div class="vd-card">
            <div class="vd-card-head"><h3>الموقع ونطاق الخدمة</h3></div>
            <div class="vd-card-body">
                <div class="form-group"><label class="form-label">العنوان</label><input type="text" name="address_line" class="form-input" value="{{ old('address_line', $settings->address_line) }}"></div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">المحافظة</label>
                        <select name="governorate" id="governorateSelect" class="form-select">
                            <option value="">اختاري المحافظة</option>
                            @foreach($governorates as $governorate)
                                <option value="{{ $governorate }}" @selected($selectedGovernorate === $governorate)>{{ $governorate }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">المدينة</label>
                        <select name="city" id="citySelect" class="form-select">
                            <option value="">اختاري المدينة</option>
                            @foreach($cities as $city)
                                <option value="{{ $city['city'] }}" data-governorate="{{ $city['governorate'] }}" @selected($selectedCity === $city['city'])>{{ $city['city'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">المنطقة</label>
                        <select name="location_id" id="locationSelect" class="form-select">
                            <option value="">اختاري المنطقة</option>
                            @foreach($locations as $location)
                                <option
                                    value="{{ $location->id }}"
                                    data-governorate="{{ $location->governorate }}"
                                    data-city="{{ $location->city }}"
                                    @selected((string) $selectedLocationId === (string) $location->id)
                                >{{ $location->name_ar }}</option>
                            @endforeach
                        </select>
                        <input type="hidden" name="area" id="areaInput" value="{{ old('area', $settings->area) }}">
                    </div>
                </div>
                <label style="display:flex;gap:8px;align-items:center;margin-bottom:8px"><input type="checkbox" name="accepts_home_visits" value="1" @checked($settings->accepts_home_visits)> قبول الزيارات المنزلية</label>
                <label style="display:flex;gap:8px;align-items:center"><input type="checkbox" name="accepts_salon_visits" value="1" @checked($settings->accepts_salon_visits)> قبول الحجز داخل الصالون</label>
            </div>
        </div>
    </div>

    <div class="vd-card">
        <div class="vd-card-head"><h3>ساعات العمل</h3></div>
        <div class="vd-card-body">
            <div style="display:grid;grid-template-columns:repeat(7,minmax(0,1fr));gap:10px">
                @foreach($days as $key => $label)
                    @php($day = $hours[$key] ?? ['open' => '10:00', 'close' => '20:00', 'closed' => false])
                    <div style="border:1px solid var(--cream-deep);border-radius:8px;padding:10px;background:#fff">
                        <strong style="display:block;margin-bottom:8px">{{ $label }}</strong>
                        <input type="time" name="working_hours[{{ $key }}][open]" class="form-input" value="{{ $day['open'] ?? '10:00' }}" style="margin-bottom:6px">
                        <input type="time" name="working_hours[{{ $key }}][close]" class="form-input" value="{{ $day['close'] ?? '20:00' }}" style="margin-bottom:8px">
                        <label style="display:flex;gap:6px;font-size:.82rem"><input type="checkbox" name="working_hours[{{ $key }}][closed]" value="1" @checked($day['closed'] ?? false)> مغلق</label>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="vd-grid two">
        <div class="vd-card">
            <div class="vd-card-head"><h3>إعدادات الحجز</h3></div>
            <div class="vd-card-body">
                <div class="form-row">
                    <div class="form-group"><label class="form-label">مدة الخدمة الافتراضية بالدقائق</label><input type="number" name="default_service_duration" class="form-input" min="15" value="{{ old('default_service_duration', $settings->default_service_duration ?? 90) }}"></div>
                    <div class="form-group"><label class="form-label">فاصل بين المواعيد بالدقائق</label><input type="number" name="booking_buffer_minutes" class="form-input" min="0" value="{{ old('booking_buffer_minutes', $settings->booking_buffer_minutes ?? 15) }}"></div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label class="form-label">أقصى حجز مسبق بالأيام</label><input type="number" name="max_advance_booking_days" class="form-input" min="1" value="{{ old('max_advance_booking_days', $settings->max_advance_booking_days ?? 45) }}"></div>
                    <div class="form-group"><label class="form-label">أقل مهلة قبل الحجز بالساعات</label><input type="number" name="min_notice_hours" class="form-input" min="0" value="{{ old('min_notice_hours', $settings->min_notice_hours ?? 4) }}"></div>
                </div>
                <div class="form-group"><label class="form-label">سياسة الحجز المختصرة</label><input type="text" name="booking_policy" class="form-input" value="{{ old('booking_policy', $settings->booking_policy) }}"></div>
                <div class="form-group">
                    <label class="form-label">قنوات استقبال الحجز</label>
                    <div style="display:flex;gap:14px;flex-wrap:wrap">
                        @foreach(['shine' => 'Shine', 'phone' => 'الهاتف', 'whatsapp' => 'واتساب', 'instagram' => 'Instagram', 'walk_in' => 'داخل الصالون'] as $key => $label)
                            <label><input type="checkbox" name="booking_channels[]" value="{{ $key }}" @checked(in_array($key, $channels, true))> {{ $label }}</label>
                        @endforeach
                    </div>
                </div>
                <label style="display:flex;gap:8px;align-items:center"><input type="checkbox" name="auto_confirm_bookings" value="1" @checked($settings->auto_confirm_bookings)> تأكيد الحجوزات تلقائيًا</label>
            </div>
        </div>

        <div class="vd-card">
            <div class="vd-card-head"><h3>الإلغاء وNo-show</h3></div>
            <div class="vd-card-body">
                <div class="form-row">
                    <div class="form-group"><label class="form-label">إلغاء مجاني قبل كام ساعة</label><input type="number" name="free_cancel_hours" class="form-input" value="{{ old('free_cancel_hours', $cancellationPolicy->free_cancel_hours ?? 24) }}"></div>
                    <div class="form-group"><label class="form-label">إعادة الجدولة قبل كام ساعة</label><input type="number" name="reschedule_hours" class="form-input" value="{{ old('reschedule_hours', $cancellationPolicy->reschedule_hours ?? 12) }}"></div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label class="form-label">غرامة الإلغاء المتأخر</label><input type="number" name="late_cancel_fee" class="form-input" value="{{ old('late_cancel_fee', $cancellationPolicy->late_cancel_fee ?? 0) }}"></div>
                    <div class="form-group"><label class="form-label">غرامة عدم الحضور</label><input type="number" name="no_show_fee" class="form-input" value="{{ old('no_show_fee', $cancellationPolicy->no_show_fee ?? 0) }}"></div>
                </div>
                <label style="display:flex;gap:8px;align-items:center;margin-bottom:10px"><input type="checkbox" name="allow_reschedule" value="1" @checked($cancellationPolicy->allow_reschedule ?? true)> السماح بإعادة الجدولة</label>
                <div class="form-group"><label class="form-label">نص سياسة الإلغاء العام</label><textarea name="cancellation_policy" class="form-input" rows="3">{{ old('cancellation_policy', $settings->cancellation_policy) }}</textarea></div>
            </div>
        </div>
    </div>

    <div class="vd-grid two">
        <div class="vd-card">
            <div class="vd-card-head"><h3>الدفع والفواتير</h3></div>
            <div class="vd-card-body">
                <div class="form-row">
                    <div class="form-group"><label class="form-label">نسبة المقدم الافتراضية</label><input type="number" step=".01" name="default_deposit_percent" class="form-input" value="{{ old('default_deposit_percent', $settings->default_deposit_percent ?? 0) }}"></div>
                    <div class="form-group"><label class="form-label">نسبة الضريبة</label><input type="number" step=".01" name="tax_percent" class="form-input" value="{{ old('tax_percent', $settings->tax_percent ?? 0) }}"></div>
                    <div class="form-group"><label class="form-label">بادئة الفاتورة</label><input type="text" name="receipt_prefix" class="form-input" value="{{ old('receipt_prefix', $settings->receipt_prefix ?? 'INV') }}"></div>
                </div>
                <label style="display:flex;gap:8px;margin-bottom:8px"><input type="checkbox" name="require_deposit" value="1" @checked($settings->require_deposit)> طلب مقدم عند الحجز</label>
                <label style="display:flex;gap:8px;margin-bottom:8px"><input type="checkbox" name="allow_online_payment" value="1" @checked($settings->allow_online_payment)> قبول الدفع الإلكتروني</label>
                <label style="display:flex;gap:8px"><input type="checkbox" name="allow_cash_payment" value="1" @checked($settings->allow_cash_payment ?? true)> قبول الدفع النقدي</label>
            </div>
        </div>

        <div class="vd-card">
            <div class="vd-card-head"><h3>POS والمخزون</h3></div>
            <div class="vd-card-body">
                <label style="display:flex;gap:8px;margin-bottom:8px"><input type="checkbox" name="auto_deduct_inventory" value="1" @checked($settings->auto_deduct_inventory ?? true)> خصم المخزون تلقائيًا من الفواتير والخدمات</label>
                <label style="display:flex;gap:8px;margin-bottom:8px"><input type="checkbox" name="low_stock_notifications" value="1" @checked($settings->low_stock_notifications ?? true)> تنبيه المنتجات منخفضة المخزون</label>
                <div class="vd-hint">يرتبط هذا بإعدادات “مخزون الخدمات” ونقطة البيع. أي خدمة مربوطة بمنتجات يمكن خصمها تلقائيًا عند إصدار الفاتورة.</div>
            </div>
        </div>
    </div>

    <div class="vd-grid two">
        <div class="vd-card">
            <div class="vd-card-head"><h3>الرسائل والتذكيرات</h3></div>
            <div class="vd-card-body">
                <div class="form-group"><label class="form-label">إرسال التذكير قبل الموعد بساعات</label><input type="number" name="reminder_hours_before" class="form-input" value="{{ old('reminder_hours_before', $settings->reminder_hours_before ?? 24) }}"></div>
                <label style="display:flex;gap:8px;margin-bottom:8px"><input type="checkbox" name="send_booking_reminders" value="1" @checked($settings->send_booking_reminders ?? true)> إرسال تذكير قبل الموعد</label>
                <label style="display:flex;gap:8px;margin-bottom:8px"><input type="checkbox" name="send_follow_up_messages" value="1" @checked($settings->send_follow_up_messages ?? true)> إرسال متابعة بعد الخدمة</label>
                <label style="display:flex;gap:8px"><input type="checkbox" name="send_review_requests" value="1" @checked($settings->send_review_requests ?? true)> طلب تقييم بعد الخدمة</label>
            </div>
        </div>

        <div class="vd-card">
            <div class="vd-card-head"><h3>ظهور الملف العام</h3></div>
            <div class="vd-card-body">
                <label style="display:flex;gap:8px;margin-bottom:8px"><input type="checkbox" name="show_staff_on_profile" value="1" @checked($settings->show_staff_on_profile)> عرض الفريق في الملف العام</label>
                <label style="display:flex;gap:8px;margin-bottom:8px"><input type="checkbox" name="show_prices_on_profile" value="1" @checked($settings->show_prices_on_profile ?? true)> عرض الأسعار</label>
                <label style="display:flex;gap:8px;margin-bottom:8px"><input type="checkbox" name="show_social_links_on_profile" value="1" @checked($settings->show_social_links_on_profile ?? true)> عرض روابط السوشيال</label>
                <label style="display:flex;gap:8px;margin-bottom:8px"><input type="checkbox" name="show_reviews_on_profile" value="1" @checked($settings->show_reviews_on_profile ?? true)> عرض التقييمات</label>
                <label style="display:flex;gap:8px;margin-bottom:12px"><input type="checkbox" name="show_portfolio_on_profile" value="1" @checked($settings->show_portfolio_on_profile ?? true)> عرض البورتفوليو</label>
                <textarea name="public_profile_note" class="form-input" rows="3" placeholder="رسالة قصيرة تظهر في الملف العام">{{ old('public_profile_note', $settings->public_profile_note) }}</textarea>
            </div>
        </div>
    </div>

    <div style="display:flex;justify-content:flex-end;margin:18px 0">
        <button type="submit" class="btn btn-primary"><i data-lucide="save"></i> حفظ كل الإعدادات</button>
    </div>
</form>

<div class="vd-card">
    <div class="vd-card-head"><h3>قنوات التواصل والسوشيال ميديا</h3><a href="#" data-modal-target="#socialModal" class="btn btn-outline btn-sm">ربط قناة</a></div>
    <div class="vd-card-body" style="padding:0">
        @if($socialLinks->isNotEmpty())
            <table class="vd-table">
                <thead><tr><th>المنصة</th><th>الرابط</th><th>الحالة</th><th></th></tr></thead>
                <tbody>
                    @foreach($socialLinks as $link)
                        <tr>
                            <td style="font-weight:800">{{ $link->platform }}</td>
                            <td style="direction:ltr;text-align:left"><a href="{{ $link->url }}" target="_blank" style="color:var(--rose-deep);text-decoration:none">{{ $link->url }}</a></td>
                            <td><span class="status-chip {{ $link->is_public ? 'ok' : 'cancelled' }}">{{ $link->is_public ? 'ظاهر' : 'داخلي' }}</span></td>
                            <td><form method="POST" action="{{ route('vendor.settings.social.destroy', $link) }}" onsubmit="return confirm('حذف قناة التواصل؟')">@csrf @method('DELETE')<button style="background:none;border:none;color:var(--ink-muted);cursor:pointer;font-family:inherit">حذف</button></form></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="vd-empty">
                <i data-lucide="share-2"></i>
                <h3>لا توجد قنوات مرتبطة</h3>
                <p>اربطي Instagram أو Facebook أو TikTok أو WhatsApp ليظهروا في الملف العام.</p>
                <a href="#" data-modal-target="#socialModal" class="btn btn-primary btn-sm">ربط أول قناة</a>
            </div>
        @endif
    </div>
</div>

<div class="vd-modal-backdrop" id="socialModal">
    <div class="vd-modal">
        <div class="vd-modal-head"><h3>ربط قناة تواصل</h3><button type="button" class="vd-modal-close" data-modal-close><i data-lucide="x"></i></button></div>
        <div class="vd-modal-body">
            <form method="POST" action="{{ route('vendor.settings.social.store') }}">
                @csrf
                <div class="form-row">
                    <div class="form-group"><label class="form-label">المنصة</label><select name="platform" class="form-select"><option>Instagram</option><option>Facebook</option><option>TikTok</option><option>WhatsApp</option><option>YouTube</option><option>Website</option></select></div>
                    <div class="form-group"><label class="form-label">الرابط</label><input type="url" name="url" class="form-input" placeholder="https://..." required></div>
                </div>
                <label style="display:flex;gap:8px;align-items:center;margin-bottom:14px"><input type="checkbox" name="is_public" value="1" checked> إظهار في الملف العام</label>
                <button type="submit" class="btn btn-primary">حفظ القناة</button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var governorateSelect = document.getElementById('governorateSelect');
        var citySelect = document.getElementById('citySelect');
        var locationSelect = document.getElementById('locationSelect');
        var areaInput = document.getElementById('areaInput');

        if (! governorateSelect || ! citySelect || ! locationSelect) {
            return;
        }

        function filterOptions() {
            var governorate = governorateSelect.value;
            var city = citySelect.value;

            Array.from(citySelect.options).forEach(function (option) {
                if (! option.value) {
                    option.hidden = false;
                    return;
                }

                option.hidden = governorate && option.dataset.governorate !== governorate;
            });

            if (citySelect.selectedOptions[0] && citySelect.selectedOptions[0].hidden) {
                citySelect.value = '';
                city = '';
            }

            Array.from(locationSelect.options).forEach(function (option) {
                if (! option.value) {
                    option.hidden = false;
                    return;
                }

                option.hidden = (governorate && option.dataset.governorate !== governorate)
                    || (city && option.dataset.city !== city);
            });

            if (locationSelect.selectedOptions[0] && locationSelect.selectedOptions[0].hidden) {
                locationSelect.value = '';
            }

            areaInput.value = locationSelect.selectedOptions[0] && locationSelect.value
                ? locationSelect.selectedOptions[0].textContent.trim()
                : '';
        }

        governorateSelect.addEventListener('change', filterOptions);
        citySelect.addEventListener('change', filterOptions);
        locationSelect.addEventListener('change', filterOptions);
        filterOptions();
    });
</script>
@endpush
