<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        foreach ($this->settingSchema() as $group) {
            foreach ($group['settings'] as $key => $setting) {
                AppSetting::firstOrCreate(
                    ['key' => $key],
                    ['value' => $setting['default'] ?? null, 'group' => $group['key']]
                );
            }
        }

        $values = AppSetting::pluck('value', 'key');

        return view('admin.settings.index', [
            'schema' => $this->settingSchema(),
            'values' => $values,
        ]);
    }

    public function update(Request $request)
    {
        $schema = collect($this->settingSchema())
            ->flatMap(fn ($group) => collect($group['settings'])->mapWithKeys(fn ($setting, $key) => [$key => $group['key']]));

        foreach ($schema as $key => $group) {
            $value = $request->input("settings.{$key}");
            $definition = collect($this->settingSchema())->pluck('settings')->flatMap(fn ($settings) => $settings)->get($key);

            if (($definition['type'] ?? 'text') === 'boolean') {
                $value = $request->boolean("settings.{$key}") ? '1' : '0';
            }

            AppSetting::updateOrCreate(['key' => $key], ['value' => $value, 'group' => $group]);
        }

        return back()->with('success', 'تم تحديث إعدادات النظام.');
    }

    private function settingSchema(): array
    {
        return [
            [
                'key' => 'platform',
                'title' => 'تشغيل المنصة',
                'description' => 'إعدادات عامة تؤثر على تجربة الحجز وتشغيل السوق.',
                'icon' => 'sliders-horizontal',
                'settings' => [
                    'platform_name' => ['label' => 'اسم المنصة', 'type' => 'text', 'default' => 'Shine Shop', 'help' => 'يظهر في لوحة الإدارة والإشعارات.'],
                    'support_phone' => ['label' => 'رقم الدعم', 'type' => 'text', 'default' => '01000000000', 'help' => 'رقم التواصل الرسمي مع العملاء ومقدمي الخدمات.'],
                    'support_email' => ['label' => 'بريد الدعم', 'type' => 'email', 'default' => 'support@shine.test', 'help' => 'يستخدم في الرسائل الرسمية والتنبيهات.'],
                    'default_city_scope' => ['label' => 'نطاق التشغيل الافتراضي', 'type' => 'select', 'default' => 'cairo_giza', 'options' => ['cairo_giza' => 'القاهرة والجيزة', 'all_egypt' => 'كل مصر', 'manual' => 'حسب المدن المفعلة'], 'help' => 'يحدد نطاق ظهور مقدمي الخدمات افتراضيًا.'],
                    'maintenance_mode' => ['label' => 'وضع الصيانة', 'type' => 'boolean', 'default' => '0', 'help' => 'إيقاف استقبال حجوزات جديدة مؤقتًا عند الحاجة.'],
                ],
            ],
            [
                'key' => 'booking',
                'title' => 'الحجوزات والسياسات',
                'description' => 'قواعد الحجز، الإلغاء، إعادة الجدولة، والـ no-show.',
                'icon' => 'calendar-check',
                'settings' => [
                    'booking_min_notice_hours' => ['label' => 'أقل مدة قبل الحجز بالساعات', 'type' => 'number', 'default' => '4', 'help' => 'يمنع الحجز قبل الموعد بفترة قصيرة جدًا.'],
                    'booking_max_days_ahead' => ['label' => 'أقصى عدد أيام للحجز مقدمًا', 'type' => 'number', 'default' => '30', 'help' => 'كم يوم للأمام يمكن للعميلة رؤية المواعيد.'],
                    'reschedule_cutoff_hours' => ['label' => 'آخر وقت لإعادة الجدولة', 'type' => 'number', 'default' => '12', 'help' => 'عدد الساعات قبل الموعد المسموح فيها بإعادة الجدولة.'],
                    'late_cancel_fee_percent' => ['label' => 'غرامة الإلغاء المتأخر %', 'type' => 'number', 'default' => '20', 'help' => 'نسبة يتم احتسابها عند الإلغاء بعد المهلة.'],
                    'no_show_penalty_percent' => ['label' => 'غرامة عدم الحضور %', 'type' => 'number', 'default' => '30', 'help' => 'تستخدم في النزاعات أو قواعد الحجز المدفوع.'],
                    'require_deposit' => ['label' => 'طلب مقدم حجز', 'type' => 'boolean', 'default' => '0', 'help' => 'تفعيل مقدم الحجز على المنصة بالكامل.'],
                    'default_deposit_percent' => ['label' => 'نسبة مقدم الحجز %', 'type' => 'number', 'default' => '25', 'help' => 'النسبة الافتراضية عند تفعيل مقدم الحجز.'],
                ],
            ],
            [
                'key' => 'billing',
                'title' => 'العمولات والتحصيل',
                'description' => 'القواعد الافتراضية للعمولة، الرسوم، الضريبة، ودورة التسوية.',
                'icon' => 'percent',
                'settings' => [
                    'platform_commission_default' => ['label' => 'نسبة العمولة الافتراضية %', 'type' => 'number', 'default' => '12', 'help' => 'تطبق عند عدم وجود قاعدة خاصة لمقدم الخدمة أو المستوى.'],
                    'booking_fixed_fee_default' => ['label' => 'رسوم ثابتة لكل حجز', 'type' => 'number', 'default' => '25', 'help' => 'مبلغ ثابت يضاف على قاعدة العمولة عند الحاجة.'],
                    'monthly_fixed_fee_default' => ['label' => 'اشتراك شهري افتراضي', 'type' => 'number', 'default' => '0', 'help' => 'رسوم شهرية يمكن استخدامها مع مقدمي الخدمات.'],
                    'tax_percent' => ['label' => 'نسبة الضريبة %', 'type' => 'number', 'default' => '14', 'help' => 'تستخدم في التقارير والفواتير.'],
                    'payout_cycle' => ['label' => 'دورة التسوية', 'type' => 'select', 'default' => 'weekly', 'options' => ['weekly' => 'أسبوعية', 'biweekly' => 'كل أسبوعين', 'monthly' => 'شهرية'], 'help' => 'متى يتم تجهيز مستحقات مقدمي الخدمات.'],
                    'minimum_payout_amount' => ['label' => 'أقل مبلغ للتسوية', 'type' => 'number', 'default' => '500', 'help' => 'لا يتم إنشاء تسوية أقل من هذا الرقم.'],
                ],
            ],
            [
                'key' => 'approvals',
                'title' => 'الموافقات والمحتوى',
                'description' => 'تحكم في ما يحتاج مراجعة قبل الظهور على الموقع.',
                'icon' => 'inbox',
                'settings' => [
                    'auto_approve_vendors' => ['label' => 'قبول مقدمي الخدمات تلقائيًا', 'type' => 'boolean', 'default' => '0', 'help' => 'يفضل إيقافه عند وجود مراجعة جودة.'],
                    'require_kyc_documents' => ['label' => 'طلب مستندات تحقق', 'type' => 'boolean', 'default' => '1', 'help' => 'يظهر ضمن طلبات الانضمام.'],
                    'require_portfolio_approval' => ['label' => 'مراجعة صور البورتفوليو', 'type' => 'boolean', 'default' => '1', 'help' => 'أي صورة جديدة تحتاج موافقة الأدمن.'],
                    'require_price_change_approval' => ['label' => 'مراجعة تعديل الأسعار', 'type' => 'boolean', 'default' => '1', 'help' => 'يمنع تغير الأسعار على الموقع قبل الموافقة.'],
                    'featured_vendor_limit' => ['label' => 'عدد مقدمي الخدمات المميزين', 'type' => 'number', 'default' => '8', 'help' => 'الحد الأقصى للظهور في الأقسام المميزة.'],
                ],
            ],
            [
                'key' => 'growth',
                'title' => 'التسويق وظهور الموقع',
                'description' => 'SEO، بانرات، عروض، وروابط التواصل.',
                'icon' => 'megaphone',
                'settings' => [
                    'homepage_hero_title' => ['label' => 'عنوان الصفحة الرئيسية', 'type' => 'text', 'default' => 'احجزي أفضل خبراء الجمال', 'help' => 'العنوان الرئيسي في الموقع.'],
                    'homepage_featured_section_enabled' => ['label' => 'إظهار قسم المميزين', 'type' => 'boolean', 'default' => '1', 'help' => 'تشغيل أو إخفاء مقدمي الخدمات المميزين.'],
                    'seo_default_title' => ['label' => 'عنوان SEO افتراضي', 'type' => 'text', 'default' => 'Shine Shop', 'help' => 'يستخدم عندما لا توجد صفحة مخصصة.'],
                    'seo_default_description' => ['label' => 'وصف SEO افتراضي', 'type' => 'textarea', 'default' => 'منصة حجز خدمات الجمال ومقدمي الخدمات.', 'help' => 'وصف قصير لمحركات البحث.'],
                    'instagram_url' => ['label' => 'رابط Instagram الرسمي', 'type' => 'url', 'default' => '', 'help' => 'يظهر في الفوتر أو صفحات التواصل.'],
                    'tiktok_url' => ['label' => 'رابط TikTok الرسمي', 'type' => 'url', 'default' => '', 'help' => 'يستخدم في قنوات السوشيال.'],
                ],
            ],
            [
                'key' => 'notifications',
                'title' => 'الإشعارات والأمان',
                'description' => 'تنبيهات التشغيل، مزود الرسائل، وحماية الحسابات.',
                'icon' => 'bell-ring',
                'settings' => [
                    'notify_admin_new_booking' => ['label' => 'تنبيه الأدمن عند حجز جديد', 'type' => 'boolean', 'default' => '1', 'help' => 'يظهر في مركز الإشعارات أو البريد.'],
                    'notify_vendor_low_stock' => ['label' => 'تنبيه المخزون المنخفض للفندور', 'type' => 'boolean', 'default' => '1', 'help' => 'مرتبط بمخزون الخدمات ونقطة البيع.'],
                    'message_provider' => ['label' => 'مزود الرسائل', 'type' => 'select', 'default' => 'manual', 'options' => ['manual' => 'يدوي', 'whatsapp_cloud' => 'WhatsApp Cloud', 'twilio' => 'Twilio', 'smsmisr' => 'SMS Misr'], 'help' => 'المزود الذي سيتم ربطه لاحقًا للإرسال الفعلي.'],
                    'otp_required_for_admins' => ['label' => 'طلب OTP للأدمن', 'type' => 'boolean', 'default' => '0', 'help' => 'طبقة أمان إضافية لحسابات الإدارة.'],
                    'admin_session_timeout_minutes' => ['label' => 'انتهاء جلسة الأدمن بالدقائق', 'type' => 'number', 'default' => '120', 'help' => 'مدة بقاء جلسة الأدمن نشطة بدون استخدام.'],
                ],
            ],
        ];
    }
}
