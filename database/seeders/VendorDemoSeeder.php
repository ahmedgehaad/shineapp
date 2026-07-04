<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Expert;
use App\Models\Location;
use App\Models\Service;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class VendorDemoSeeder extends Seeder
{
    public function run(): void
    {
        $expert = Expert::where('slug', 'dina-mostafa')->first() ?? Expert::first();

        if (! $expert) {
            return;
        }

        $user = User::updateOrCreate(
            ['email' => 'vendor@shine.test'],
            ['name' => 'دينا مصطفى', 'phone' => '01000000000', 'password' => Hash::make('password'), 'role' => 'expert']
        );

        User::updateOrCreate(
            ['email' => 'admin@shine.test'],
            ['name' => 'Shine Admin', 'phone' => '01099990000', 'password' => Hash::make('password'), 'role' => 'admin']
        );

        $expert->forceFill(['user_id' => $user->id])->save();

        $service = $expert->services()->first() ?? Service::first();
        $location = Location::where('slug', 'new-cairo')->first() ?? Location::first();

        if (! $service) {
            return;
        }

        $clients = collect([
            ['name' => 'مريم عادل', 'phone' => '01011112222', 'source' => 'shine', 'notes' => 'تفضل لوك ناعم ومواعيد صباحية.'],
            ['name' => 'هنا سمير', 'phone' => '01033334444', 'source' => 'walk_in', 'notes' => 'عميلة متكررة، مهتمة بخدمات الشعر.'],
            ['name' => 'يارا خالد', 'phone' => '01055556666', 'source' => 'instagram', 'notes' => 'سألت عن باقة عروسة الشهر القادم.'],
            ['name' => 'سلمى نادر', 'phone' => '01077778888', 'source' => 'manual', 'notes' => 'تحتاج تذكير قبل الموعد بيوم.'],
        ])->map(fn ($client) => $expert->vendorClients()->updateOrCreate(
            ['phone' => $client['phone']],
            $client + ['total_visits' => 2, 'total_spent' => 1800, 'last_visit_at' => now()->subDays(8)]
        ));

        $bookings = [
            ['SS-DEMO-001', 'مريم عادل', '01011112222', now()->addHours(3), 'pending_confirmation', 950, 'home', 'تفضل إطلالة هادئة للمناسبة.'],
            ['SS-DEMO-002', 'هبة علي', '01022223333', now()->addDay()->setTime(12, 0), 'confirmed', 1200, 'salon', 'تأكيد الوصول قبل الموعد.'],
            ['SS-DEMO-003', 'نورهان شريف', '01044445555', now()->addDays(3)->setTime(18, 0), 'pending_confirmation', 800, 'home', null],
            ['SS-DEMO-004', 'داليا فؤاد', '01066667777', now()->subDays(3)->setTime(15, 0), 'completed', 1500, 'salon', 'تمت الخدمة بنجاح.'],
            ['SS-DEMO-005', 'بسمة طارق', '01088889999', now()->subDays(8)->setTime(17, 0), 'cancelled', 700, 'home', 'العميلة اعتذرت.'],
        ];

        foreach ($bookings as [$ref, $name, $phone, $startsAt, $status, $amount, $delivery, $notes]) {
            Booking::updateOrCreate(
                ['booking_reference' => $ref],
                [
                    'expert_id' => $expert->id,
                    'service_id' => $service->id,
                    'customer_name' => $name,
                    'customer_phone' => $phone,
                    'customer_email' => null,
                    'appointment_starts_at' => $startsAt,
                    'appointment_ends_at' => Carbon::parse($startsAt)->copy()->addMinutes(90),
                    'delivery_method' => $delivery,
                    'location_id' => $location?->id,
                    'address_line' => $delivery === 'home' ? 'القاهرة الجديدة' : null,
                    'notes' => $notes,
                    'service_price' => $amount,
                    'home_visit_fee' => $delivery === 'home' ? 100 : 0,
                    'discount_amount' => 0,
                    'total_amount' => $amount + ($delivery === 'home' ? 100 : 0),
                    'payment_method' => 'cash',
                    'payment_status' => $status === 'completed' ? 'paid' : 'pending',
                    'status' => $status,
                ]
            );
        }

        $appointments = [
            [$clients[1]->id, 'هنا سمير', '01033334444', 'Blow dry', now()->setTime(16, 30), 450, 'scheduled', 'phone'],
            [$clients[2]->id, 'يارا خالد', '01055556666', 'استشارة عروسة', now()->addDays(2)->setTime(14, 0), 300, 'scheduled', 'instagram'],
            [$clients[3]->id, 'سلمى نادر', '01077778888', 'Nails refill', now()->subDays(2)->setTime(13, 0), 550, 'completed', 'walk_in'],
        ];

        foreach ($appointments as [$clientId, $name, $phone, $serviceName, $startsAt, $price, $status, $source]) {
            $expert->vendorAppointments()->updateOrCreate(
                ['client_phone' => $phone, 'starts_at' => $startsAt],
                [
                    'vendor_client_id' => $clientId,
                    'client_name' => $name,
                    'service_name' => $serviceName,
                    'ends_at' => Carbon::parse($startsAt)->copy()->addHour(),
                    'price' => $price,
                    'status' => $status,
                    'source' => $source,
                    'notes' => 'Demo appointment',
                ]
            );
        }

        foreach ([
            ['كريم أساس N7', 'makeup', 2, 4, 680, now()->addMonths(7), 'الدرجة الأكثر طلبًا.'],
            ['مثبت ميك أب', 'makeup', 1, 3, 420, now()->addMonths(5), 'اطلبي عبوة جديدة هذا الأسبوع.'],
            ['شامبو علاج بروتين', 'hair', 8, 4, 250, now()->addYear(), null],
            ['جل أظافر Nude', 'nails', 12, 5, 180, now()->addMonths(10), null],
        ] as [$name, $category, $quantity, $alert, $cost, $expiresAt, $notes]) {
            $expert->vendorInventory()->updateOrCreate(
                ['name' => $name],
                compact('category', 'quantity') + ['low_stock_alert' => $alert, 'unit_cost' => $cost, 'expires_at' => $expiresAt, 'notes' => $notes]
            );
        }

        foreach ([
            ['شراء منتجات ميك أب', 'supplies', 1850, now()->subDays(4)],
            ['إعلانات إنستجرام', 'marketing', 600, now()->subDays(9)],
            ['مواصلات لمواعيد منزلية', 'transport', 320, now()->subDays(2)],
        ] as [$title, $category, $amount, $date]) {
            $expert->vendorExpenses()->updateOrCreate(
                ['title' => $title, 'expense_date' => $date->toDateString()],
                ['category' => $category, 'amount' => $amount, 'notes' => 'Demo expense']
            );
        }

        foreach ([
            ['تجهيز موعد مريم', 'يرجى مراجعة تفاصيل الإطلالة وتحضير المنتجات المناسبة للبشرة الحساسة.'],
            ['متابعة المخزون', 'مثبت الميك أب وكريم أساس N7 ضمن المنتجات منخفضة الكمية.'],
        ] as [$title, $body]) {
            $expert->vendorNotes()->updateOrCreate(
                ['title' => $title],
                ['body' => $body, 'is_pinned' => true]
            );
        }

        $expert->vendorSetting()->updateOrCreate([], [
            'salon_name' => 'Dina Beauty Studio',
            'public_phone' => '01000000000',
            'whatsapp_number' => '01000000000',
            'booking_policy' => 'يتم تأكيد الحجز خلال ساعتين عمل.',
            'cancellation_policy' => 'يمكن تعديل أو إلغاء الموعد قبل 24 ساعة من وقت الحجز.',
            'default_service_duration' => 90,
            'booking_buffer_minutes' => 15,
            'accepts_home_visits' => true,
            'accepts_salon_visits' => true,
            'show_staff_on_profile' => true,
        ]);

        $expert->vendorSetting()->first()?->forceFill([
            'legal_business_name' => 'Dina Mostafa Beauty Studio',
            'business_email' => 'studio@shine.test',
            'address_line' => 'التجمع الخامس، القاهرة',
            'governorate' => $location?->governorate,
            'city' => $location?->city,
            'area' => $location?->name_ar,
            'location_id' => $location?->id,
            'working_hours' => [
                'saturday' => ['open' => '10:00', 'close' => '20:00', 'closed' => false],
                'sunday' => ['open' => '10:00', 'close' => '20:00', 'closed' => false],
                'monday' => ['open' => '10:00', 'close' => '20:00', 'closed' => false],
                'tuesday' => ['open' => '10:00', 'close' => '20:00', 'closed' => false],
                'wednesday' => ['open' => '10:00', 'close' => '20:00', 'closed' => false],
                'thursday' => ['open' => '12:00', 'close' => '22:00', 'closed' => false],
                'friday' => ['open' => null, 'close' => null, 'closed' => true],
            ],
            'booking_channels' => ['shine', 'whatsapp', 'instagram', 'walk_in'],
            'max_advance_booking_days' => 45,
            'min_notice_hours' => 4,
            'require_deposit' => true,
            'default_deposit_percent' => 20,
            'allow_online_payment' => false,
            'allow_cash_payment' => true,
            'tax_percent' => 0,
            'receipt_prefix' => 'DINA',
            'auto_deduct_inventory' => true,
            'low_stock_notifications' => true,
            'auto_confirm_bookings' => false,
            'send_booking_reminders' => true,
            'send_follow_up_messages' => true,
            'send_review_requests' => true,
            'reminder_hours_before' => 24,
            'show_prices_on_profile' => true,
            'show_social_links_on_profile' => true,
            'show_reviews_on_profile' => true,
            'show_portfolio_on_profile' => true,
            'public_profile_note' => 'Appointments are confirmed after reviewing availability and deposit status.',
        ])->save();

        foreach ([
            ['Instagram', 'https://instagram.com/shine.demo'],
            ['Facebook', 'https://facebook.com/shine.demo'],
            ['WhatsApp', 'https://wa.me/201000000000'],
        ] as $index => [$platform, $url]) {
            $expert->socialLinks()->updateOrCreate(
                ['platform' => $platform],
                ['url' => $url, 'is_public' => true, 'sort_order' => $index + 1]
            );
        }

        foreach ([
            ['بسنت عادل', 'فنية شعر', 'Blow dry, Hair treatment', 'part_time', 'mixed', 2500, 12],
            ['ندى سمير', 'فنية أظافر', 'Gel nails, Manicure', 'full_time', 'fixed', 4500, null],
        ] as [$name, $role, $specialties, $employment, $payType, $salary, $rate]) {
            $expert->staff()->updateOrCreate(
                ['name' => $name],
                [
                    'role_title' => $role,
                    'phone' => '01012345678',
                    'bio' => 'عضو فريق متخصص في تقديم تجربة منظمة واحترافية للعميلات.',
                    'specialties' => collect(explode(',', $specialties))->map(fn ($item) => trim($item))->all(),
                    'employment_type' => $employment,
                    'pay_type' => $payType,
                    'fixed_salary' => $salary,
                    'commission_rate' => $rate,
                    'is_active' => true,
                    'show_on_profile' => true,
                ]
            );
        }

        $firstClient = $expert->vendorClients()->first();
        $firstInventory = $expert->vendorInventory()->first();
        $firstStaff = $expert->staff()->first();

        $expert->cancellationPolicy()->updateOrCreate([], [
            'free_cancel_hours' => 24,
            'deposit_percent' => 20,
            'late_cancel_fee' => 150,
            'no_show_fee' => 250,
            'allow_reschedule' => true,
            'reschedule_hours' => 12,
            'policy_text' => 'Cancellation and no-show policy for demo salon operations.',
        ]);

        if ($firstClient) {
            $firstClient->profile()->updateOrCreate([], [
                'allergies' => 'Sensitive skin, avoid strong fragrance.',
                'preferences' => 'Soft glam, natural finish.',
                'skin_hair_notes' => 'Dry skin, prefers hydrating prep.',
                'source' => 'shine',
                'lifetime_value' => $firstClient->total_spent,
                'last_visit_at' => now()->subDays(8),
            ]);
            $firstClient->media()->updateOrCreate(
                ['title' => 'Before reference'],
                ['type' => 'before', 'image_url' => 'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?w=600', 'notes' => 'Demo before reference.']
            );
        }

        $package = \App\Models\VendorPackage::updateOrCreate(
            ['expert_id' => $expert->id, 'name' => 'Bridal Care Plan'],
            ['type' => 'bridal', 'description' => 'Trial session, event makeup, and follow-up.', 'session_count' => 3, 'validity_days' => 60, 'price' => 3200, 'deposit_amount' => 800, 'is_active' => true]
        );
        $package->services()->syncWithoutDetaching([$service->id => ['quantity' => 1]]);

        if ($firstClient) {
            \App\Models\VendorClientMembership::updateOrCreate(
                ['expert_id' => $expert->id, 'vendor_client_id' => $firstClient->id, 'vendor_package_id' => $package->id],
                ['code' => 'MEM-DEMO-001', 'status' => 'active', 'sessions_total' => 3, 'sessions_used' => 1, 'starts_on' => now()->subDays(10), 'expires_on' => now()->addDays(50), 'paid_amount' => 3200]
            );
        }

        if ($firstInventory) {
            \App\Models\VendorServiceInventoryUsage::updateOrCreate(
                ['expert_id' => $expert->id, 'service_id' => $service->id, 'vendor_inventory_id' => $firstInventory->id],
                ['quantity_used' => 1, 'estimated_cost' => $firstInventory->unit_cost, 'auto_deduct' => true]
            );
        }

        $sale = \App\Models\VendorPosSale::updateOrCreate(
            ['invoice_number' => 'INV-DEMO-001'],
            ['expert_id' => $expert->id, 'vendor_client_id' => $firstClient?->id, 'customer_name' => $firstClient?->name, 'customer_phone' => $firstClient?->phone, 'subtotal' => 1500, 'discount_amount' => 100, 'total_amount' => 1400, 'paid_amount' => 1400, 'payment_method' => 'cash', 'payment_status' => 'paid', 'status' => 'completed', 'sold_at' => now()->subDay()]
        );
        \App\Models\VendorPosSaleItem::updateOrCreate(
            ['vendor_pos_sale_id' => $sale->id, 'name' => $service->name_ar],
            ['service_id' => $service->id, 'vendor_staff_id' => $firstStaff?->id, 'type' => 'service', 'quantity' => 1, 'unit_price' => 1500, 'line_total' => 1500, 'staff_commission_amount' => $firstStaff ? 180 : 0]
        );

        foreach ([
            ['booking_reminder', 'whatsapp', 'booking_reminder', 'Appointment reminder', 'Hello {client_name}, this is a reminder for your appointment on {date}.'],
            ['review_request', 'whatsapp', 'review_request', 'Review request', 'Thank you {client_name}. Please share your review for today service.'],
        ] as [$key, $channel, $trigger, $title, $body]) {
            \App\Models\VendorMessageTemplate::updateOrCreate(
                ['expert_id' => $expert->id, 'key' => $key],
                compact('channel', 'trigger', 'title', 'body') + ['is_active' => true]
            );
        }

        \App\Models\VendorWaitlistEntry::updateOrCreate(
            ['expert_id' => $expert->id, 'customer_phone' => '01012121212'],
            ['service_id' => $service->id, 'customer_name' => 'Waitlist Client', 'preferred_date' => now()->addDays(2), 'preferred_from' => '14:00', 'preferred_to' => '18:00', 'status' => 'waiting', 'priority' => 2, 'notes' => 'Can replace cancelled appointments.']
        );

        \App\Models\AdminApprovalItem::updateOrCreate(
            ['type' => 'portfolio', 'title' => 'New portfolio images review'],
            ['expert_id' => $expert->id, 'payload' => ['count' => 3], 'status' => 'pending']
        );

        \App\Models\VendorPayout::updateOrCreate(
            ['reference' => 'PAY-DEMO-001'],
            ['expert_id' => $expert->id, 'period_from' => now()->startOfMonth(), 'period_to' => now()->endOfMonth(), 'gross_amount' => 6500, 'commission_amount' => 780, 'adjustments_amount' => 0, 'net_amount' => 5720, 'status' => 'pending', 'payment_method' => 'bank_transfer']
        );

        $demoBooking = Booking::where('booking_reference', 'SS-DEMO-005')->first();
        if ($demoBooking) {
            \App\Models\BookingDispute::updateOrCreate(
                ['booking_id' => $demoBooking->id],
                ['opened_by' => User::where('role', 'admin')->value('id'), 'type' => 'cancellation', 'status' => 'open', 'customer_message' => 'Customer asks for refund review.', 'refund_amount' => 0]
            );
        }

        foreach (['finance_admin' => 'finance.manage', 'content_admin' => 'content.manage', 'support_admin' => 'bookings.manage', 'super_admin' => 'settings.manage'] as $role => $permission) {
            \App\Models\RolePermission::updateOrCreate(compact('role', 'permission'), ['allowed' => true]);
        }

        \App\Models\CommissionRule::updateOrCreate(
            ['expert_id' => $expert->id],
            ['type' => 'mixed', 'percentage_rate' => 12, 'fixed_amount' => 25, 'monthly_amount' => null, 'is_active' => true, 'notes' => 'قاعدة تجريبية قابلة للتعديل من لوحة الأدمن.']
        );
    }
}
