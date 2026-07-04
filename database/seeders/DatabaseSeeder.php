<?php

namespace Database\Seeders;

use App\Models\{Page, PageSection, ContentBlock, Location, ServiceCategory, Service, ServiceOption, ExpertLevel, Expert, ExpertPortfolioItem, ExpertReview, ExpertAvailabilitySlot, BridalPackage, BridalPackageItem, Offer, FAQ, User};
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedUser();
        $this->seedPages();
        $this->seedLocations();
        $this->seedServiceCategories();
        $this->seedExpertLevels();
        $this->seedExperts();
        $this->seedBridalPackages();
        $this->seedOffers();
        $this->seedFaqs();
        $this->call(VendorDemoSeeder::class);
    }

    private function seedUser(): void
    {
        User::create(['name' => 'سارة أحمد', 'email' => 'sara@example.com', 'password' => Hash::make('password'), 'role' => 'customer']);
        User::create(['name' => 'دينا مصطفى', 'email' => 'dina@example.com', 'password' => Hash::make('password'), 'role' => 'expert']);
    }

    private function seedPages(): void
    {
        $home = Page::create(['key' => 'home', 'title' => 'الرئيسية', 'slug' => '/', 'seo_title' => 'Shine Shop، احجزي خبيرة تجميل في مصر', 'seo_description' => 'منصة متخصصة في حجز خبيرات التجميل في مصر.', 'hero_title' => 'خبيرات التجميل<br>في متناول يدك', 'hero_subtitle' => 'اكتشفي خبيرات موثقات بمستويات واضحة، قارني بالبورتفوليو والتقييمات واحجزي في دقائق.']);

        $hero = PageSection::create(['page_id' => $home->id, 'key' => 'hero', 'eyebrow' => 'احجزي خبيرتك', 'title' => 'خبيرات التجميل، في متناول يدك', 'subtitle' => 'اكتشفي خبيرات موثقات بمستويات واضحة، قارني بالبورتفوليو والتقييمات واحجزي في دقائق.', 'image_url' => 'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?w=1600&h=900&fit=crop', 'cta_label' => 'تصفحي الخبيرات', 'cta_url' => '/experts', 'sort_order' => 1]);

        $trust = PageSection::create(['page_id' => $home->id, 'key' => 'trust', 'title' => 'لماذا Shine Shop؟', 'sort_order' => 2]);
        foreach ([['بورتفوليو واضح', 'صور الأعمال الفعلية لكل خبيرة قبل الحجز', 'image'], ['تقييمات موثقة', 'آراء حقيقية تساعدك على اتخاذ القرار', 'star'], ['6 مستويات خبرة', 'من خبيرة موثقة إلى Master Artist', 'layers'], ['تفاصيل قبل التأكيد', 'كل تفاصيل الحجز واضحة قبل الدفع', 'calendar-check']] as $i => $b) {
            ContentBlock::create(['page_section_id' => $trust->id, 'type' => 'trust_card', 'title' => $b[0], 'subtitle' => $b[1], 'icon' => $b[2], 'sort_order' => $i]);
        }

        PageSection::create(['page_id' => $home->id, 'key' => 'services', 'eyebrow' => 'الخدمات', 'title' => 'خدمات متنوعة<br>لكل مناسبة', 'sort_order' => 3]);
        PageSection::create(['page_id' => $home->id, 'key' => 'experts', 'eyebrow' => 'الخبيرات', 'title' => 'خبيرات مختارات<br>بمستويات واضحة', 'sort_order' => 4]);
        PageSection::create(['page_id' => $home->id, 'key' => 'levels', 'eyebrow' => 'نظام المستويات', 'title' => '٦ مستويات، معيار واحد للجودة', 'sort_order' => 5]);
        PageSection::create(['page_id' => $home->id, 'key' => 'bridal', 'eyebrow' => 'باقات العروسة', 'title' => 'يوم زفافك يستحق الأفضل', 'sort_order' => 7]);
        PageSection::create(['page_id' => $home->id, 'key' => 'offers', 'eyebrow' => 'عروض مختارة', 'title' => 'عروض لفترة محدودة', 'sort_order' => 8]);

        $safety = PageSection::create(['page_id' => $home->id, 'key' => 'safety', 'title' => 'حجز بثقة', 'sort_order' => 9]);
        foreach ([['خبيرات مراجعة يدويًا', 'كل ملف يمر بمراجعة بورتفوليو وخبرة', 'shield-check'], ['أسعار شفافة', 'السعر واضح قبل الحجز', 'credit-card'], ['دعم متاح', 'فريق الدعم متاح عند الحاجة', 'headphones']] as $i => $b) {
            ContentBlock::create(['page_section_id' => $safety->id, 'type' => 'safety_point', 'title' => $b[0], 'subtitle' => $b[1], 'icon' => $b[2], 'sort_order' => $i]);
        }

        PageSection::create(['page_id' => $home->id, 'key' => 'vendor_cta', 'title' => 'خبيرة تجميل؟', 'subtitle' => 'وسّعي نطاق عملك واستقبلي حجوزات من عميلات جدد.', 'cta_label' => 'انضمي كخبيرة', 'cta_url' => '#', 'sort_order' => 10]);

        $hiw = Page::create(['key' => 'how-it-works', 'title' => 'كيف يعمل', 'slug' => 'how-it-works', 'seo_title' => 'كيف يعمل Shine Shop', 'hero_title' => 'حجز تجميل<br>بدون تعقيد', 'hero_subtitle' => 'في Shine Shop، تجدين خبيرتك المثالية وتحجزين في دقائق.']);
        PageSection::create(['page_id' => $hiw->id, 'key' => 'hero', 'title' => 'حجز تجميل بدون تعقيد', 'subtitle' => 'في Shine Shop، تجدين خبيرتك المثالية وتحجزين في دقائق.', 'sort_order' => 1]);
        $steps = PageSection::create(['page_id' => $hiw->id, 'key' => 'steps', 'title' => 'أربع خطوات بسيطة', 'sort_order' => 2]);
        foreach ([['ابحثي عن خبيرتك', 'فلتري حسب الخدمة والمنطقة والمستوى والسعر.', 'search'], ['اختاري الموعد', 'اختاري اليوم والوقت من جدول خبيرتك.', 'calendar-check'], ['حددي المكان', 'زيارة منزلية أو صالون، حسب ما يناسبك.', 'map-pin'], ['استمتعي بإطلالتك', 'الخبيرة تحضر بأدواتها، أنت تستمتعين.', 'sparkles']] as $i => $s) {
            ContentBlock::create(['page_section_id' => $steps->id, 'type' => 'step', 'title' => $s[0], 'subtitle' => $s[1], 'icon' => $s[2], 'sort_order' => $i]);
        }
        $features = PageSection::create(['page_id' => $hiw->id, 'key' => 'features', 'title' => 'لماذا Shine Shop؟', 'sort_order' => 3]);
        foreach ([['خبيرات موثقات فقط', 'كل خبيرة تمر بمراجعة دقيقة قبل الانضمام.', 'badge-check'], ['٦ مستويات احترافية', 'من الخبيرة الموثقة إلى الماستر أرتست.', 'layers'], ['خدمة في منزلك', 'الخبيرة تصلك بأدواتها ومستلزماتها.', 'home'], ['تقييمات حقيقية', 'من عميلات حجزن بالفعل عبر المنصة.', 'star'], ['دفع آمن ومنظم', 'مقدم ٢٠٪، الباقي بعد الانتهاء.', 'credit-card'], ['إلغاء مرن', 'إلغاء مجاني قبل ٤٨ ساعة.', 'rotate-ccw']] as $i => $f) {
            ContentBlock::create(['page_section_id' => $features->id, 'type' => 'feature', 'title' => $f[0], 'subtitle' => $f[1], 'icon' => $f[2], 'sort_order' => $i]);
        }

        Page::create(['key' => 'help', 'title' => 'مركز المساعدة', 'slug' => 'help', 'seo_title' => 'مركز المساعدة | Shine Shop']);
        Page::create(['key' => 'contact', 'title' => 'تواصلي معنا', 'slug' => 'contact', 'seo_title' => 'تواصلي معنا | Shine Shop']);
    }

    private function seedLocations(): void
    {
        foreach ([['مصر الجديدة','Heliopolis','heliopolis','القاهرة'],['مدينة نصر','Nasr City','nasr-city','القاهرة'],['التجمع الخامس','New Cairo','new-cairo','القاهرة'],['الزمالك','Zamalek','zamalek','القاهرة'],['المعادي','Maadi','maadi','القاهرة'],['الشيخ زايد','Sheikh Zayed','sheikh-zayed','الجيزة'],['6 أكتوبر','6th October','6-october','الجيزة'],['الإسكندرية','Alexandria','alexandria','الإسكندرية']] as $i => $l) {
            Location::create(['name_ar' => $l[0], 'name_en' => $l[1], 'slug' => $l[2], 'governorate' => $l[3], 'city' => $l[3], 'sort_order' => $i]);
        }
    }

    private function seedServiceCategories(): void
    {
        foreach ([['ميك أب','Makeup','makeup','خدمات ميك أب احترافية.','https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?w=500&h=350&fit=crop'],['شعر','Hair','hair','تصفيف شعر وعلاجات.','https://images.unsplash.com/photo-1562322140-8baeececf3df?w=500&h=350&fit=crop'],['أظافر','Nails','nails','جلسات أظافر احترافية.','https://images.unsplash.com/photo-1604654894610-df63bc536371?w=500&h=350&fit=crop'],['عناية بالبشرة','Skincare','skincare','جلسات عناية بالبشرة.','https://images.unsplash.com/photo-1576426863848-c21f53c60b19?w=500&h=350&fit=crop'],['عروسة','Bridal','bridal','باقات إطلالة يوم الزفاف.','https://images.unsplash.com/photo-1519741497674-611481863552?w=500&h=350&fit=crop'],['جلسات منزلية','Home Sessions','home-sessions','جلسات تجميل في منزلك.','https://images.unsplash.com/photo-1596462502278-27bfdc403348?w=500&h=350&fit=crop']] as $i => $c) {
            ServiceCategory::create(['name_ar' => $c[0], 'name_en' => $c[1], 'slug' => $c[2], 'description' => $c[3], 'image_url' => $c[4], 'sort_order' => $i]);
        }

        $catId = fn($slug) => ServiceCategory::where('slug', $slug)->value('id');

        $svcs = [
            [$catId('makeup'), 'ميك أب للمناسبات', 'makeup-events', 'إطلالة مصممة لكل مناسبة بأيدي خبيرات موثقات', 600, 60, 90, true, 'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?w=600&h=400&fit=crop'],
            [$catId('bridal'), 'باقات العروسة', 'bridal-packages-svc', 'ميك أب، شعر، جلسة تجربة، يوم زفافك يستحق الأفضل', 1200, 120, 150, false, 'https://images.unsplash.com/photo-1519741497674-611481863552?w=600&h=400&fit=crop'],
            [$catId('hair'), 'تصفيف الشعر', 'hair-styling', 'بلوآوت، كيرلي، تسريحات مناسبات وجلسات عناية', 400, 45, 75, false, 'https://images.unsplash.com/photo-1560066984-138dadb4c035?w=600&h=400&fit=crop'],
            [$catId('nails'), 'الأظافر', 'gel-nails', 'جل، أكريليك، نانوجل وتصاميم فنية متخصصة', 300, 60, 90, false, 'https://images.unsplash.com/photo-1604654894610-df63bc536371?w=600&h=400&fit=crop'],
            [$catId('skincare'), 'عناية بالبشرة', 'skincare-facial', 'جلسات فيشيال، تنظيف عميق، وبروتوكولات متخصصة', 500, 60, 90, false, 'https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?w=600&h=400&fit=crop'],
            [$catId('makeup'), 'ميك أب عروسة كامل', 'bridal-makeup', 'ميك أب يوم الزفاف مع تجهيز البشرة والتثبيت', 1200, 120, 150, false, 'https://images.unsplash.com/photo-1519741497674-611481863552?w=600&h=400&fit=crop'],
            [$catId('hair'), 'علاجات الشعر', 'hair-treatments', 'بروتين، كيراتين، وحمامات كريم متخصصة', 500, 60, 120, false, 'https://images.unsplash.com/photo-1560869713-7d0a29430803?w=600&h=400&fit=crop'],
            [$catId('nails'), 'مانيكير وبديكير', 'manicure-pedicure', 'عناية متكاملة باليدين والقدمين', 250, 60, 90, false, 'https://images.unsplash.com/photo-1519014816548-bf5fe059798b?w=600&h=400&fit=crop'],
        ];
        foreach ($svcs as $i => $s) {
            $svc = Service::create(['service_category_id' => $s[0], 'name_ar' => $s[1], 'slug' => $s[2], 'short_description' => $s[3], 'description' => $s[3], 'starting_price' => $s[4], 'duration_min_minutes' => $s[5], 'duration_max_minutes' => $s[6], 'is_featured' => $s[7], 'image_url' => $s[8], 'is_home_available' => true, 'is_salon_available' => true, 'sort_order' => $i]);
            if ($svc->slug === 'makeup-events') {
                ServiceOption::create(['service_id' => $svc->id, 'name_ar' => 'إطلالة كلاسيكية', 'price' => 600, 'duration_minutes' => 60, 'sort_order' => 1]);
                ServiceOption::create(['service_id' => $svc->id, 'name_ar' => 'إطلالة سموكي', 'price' => 750, 'duration_minutes' => 75, 'sort_order' => 2]);
            }
            if ($svc->slug === 'gel-nails') {
                ServiceOption::create(['service_id' => $svc->id, 'name_ar' => 'جيل لون واحد', 'price' => 300, 'duration_minutes' => 60, 'sort_order' => 1]);
                ServiceOption::create(['service_id' => $svc->id, 'name_ar' => 'جيل مع تزيين', 'price' => 400, 'duration_minutes' => 90, 'sort_order' => 2]);
            }
        }
    }

    private function seedExpertLevels(): void
    {
        foreach ([
            ['professional','خبيرة محترفة','Professional','خبيرة ذات خبرة واسعة وأداء متميز','للمناسبات المهمة والإطلالات الاحترافية',30,4.70,'level-pro'],
            ['elite-expert','Elite Expert','Elite Expert','خبيرة نخبة بأعلى معايير الجودة والالتزام','لمن تبحث عن التميز والخبرة العالية',120,4.90,'level-elite'],
            ['master-artist','ماستر أرتست','Master Artist','أعلى مستوى في المنصة، خبرة استثنائية وإبداع مُثبَت','لإطلالة لا تُنسى في أهم المناسبات',250,5.00,'level-master'],
        ] as $i => $l) {
            ExpertLevel::create(['key' => $l[0], 'name_ar' => $l[1], 'name_en' => $l[2], 'description' => $l[3], 'best_for' => $l[4], 'min_completed_bookings' => $l[5], 'min_rating' => $l[6], 'badge_class' => $l[7], 'sort_order' => $i]);
        }
    }

    private function seedExperts(): void
    {
        $level = fn($k) => ExpertLevel::where('key', $k)->value('id');
        $locations = Location::all();
        $services = Service::all();

        $imgs = ['photo-1596755389378-c31d21fd1273','photo-1531746020798-e6953c6e8e04','photo-1508214751196-bcfd4ca60f91','photo-1544005313-94ddf0286df2','photo-1531123897727-8f129e1688ce','photo-1494790108377-be9c29b29330','photo-1438761681033-6461ffad8d80','photo-1488426862026-3ee34a7d66df','photo-1524504388940-b1c1722653e1','photo-1517841905240-472988babdf9','photo-1534528741775-53994a69daeb','photo-1507003211169-0a1dd7228f2d'];

        $data = [
            ['دينا مصطفى','dina-mostafa','master-artist','ميك أب عروسة · إطلالات فنية',5.00,356,204,1500,true,[0,1],[0,1,5]],
            ['نور الهدى','noor-elhoda','elite-expert','ميك أب عروسة · شعر',4.92,218,176,1200,true,[3,4],[0,1,2]],
            ['إيمان حسن','eman-hassan','elite-expert','ميك أب عروسة · مناسبات',4.90,168,118,800,true,[5],[0,2]],
            ['مروة حسين','marwa-hussein','elite-expert','تصفيف شعر · بلو دراي',4.91,145,94,650,false,[5,6],[2,3]],
            ['رنا الشريف','rana-elsherif','professional','أظافر · جيل وتزيين',4.78,82,61,350,false,[3],[3,4]],
            ['لميس الحداد','lamis-elhaddad','professional','عناية بالبشرة · أظافر',4.75,75,53,380,false,[1],[4,6]],
            ['هبة عادل','heba-adel','professional','ميك أب مناسبات',4.72,58,42,450,false,[0,1],[0]],
            ['سلمى خالد','salma-khaled','professional','شعر · علاجات',4.70,48,35,400,false,[2],[2,3]],
            ['ياسمين فؤاد','yasmin-fouad','professional','ميك أب · بشرة',4.71,44,30,350,false,[4],[0,6]],
            ['فرح محمود','farah-mahmoud','professional','أظافر · مانيكير',4.73,38,28,280,false,[1,6],[3,7]],
            ['نادية إبراهيم','nadia-ibrahim','master-artist','ميك أب عروسة · فني',4.98,310,198,1400,true,[0,2],[0,1]],
            ['ريم خالد','reem-khaled','elite-expert','ميك أب · بشرة',4.90,155,105,550,false,[5,6],[0,6]],
        ];

        $portfolioImgs = ['photo-1522337360788-8b13dee7a37e','photo-1519741497674-611481863552','photo-1522337660859-02fbefca4702','photo-1596462502278-27bfdc403348','photo-1562322140-8baeececf3df'];
        $titles = ['إطلالة عروسة كلاسيكية','سموكي آيز','إطلالة طبيعية','ميك أب مناسبات','إطلالة فنية'];
        $reviewers = ['سارة أحمد','نادية إبراهيم','مروة حسين','ريم خالد'];
        $comments = ['تجربة ممتازة، الخبيرة محترفة جدًا والإطلالة كانت أفضل مما توقعت.','وصلت في موعدها بالضبط. النتيجة رائعة.','أسلوبها هادئ ومريح والنتيجة أنيقة. أنصح بها.'];

        foreach ($data as $i => $e) {
            $expert = Expert::create([
                'expert_level_id' => $level($e[2]), 'name' => $e[0], 'slug' => $e[1], 'headline' => $e[3],
                'bio' => 'خبيرة تجميل بأسلوب احترافي ومميز. تقدم خدماتها بأعلى معايير الجودة والاهتمام بالتفاصيل.',
                'profile_image_url' => "https://images.unsplash.com/{$imgs[$i]}?w=400&h=400&fit=crop&face",
                'rating_average' => $e[4], 'reviews_count' => $e[6], 'completed_bookings_count' => $e[5],
                'starting_price' => $e[7], 'is_home_available' => true, 'is_salon_available' => true, 'is_featured' => $e[8],
            ]);

            foreach ($e[9] as $li) { if (isset($locations[$li])) $expert->locations()->attach($locations[$li]->id); }
            foreach ($e[10] as $si) {
                if (isset($services[$si])) $expert->services()->attach($services[$si]->id, [
                    'price' => $services[$si]->starting_price + rand(0, 200),
                    'duration_minutes' => $services[$si]->duration_min_minutes ?? 60,
                ]);
            }

            foreach (array_slice($portfolioImgs, 0, rand(3, 5)) as $pi => $img) {
                ExpertPortfolioItem::create(['expert_id' => $expert->id, 'title' => $titles[$pi], 'image_url' => "https://images.unsplash.com/{$img}?w=400&h=400&fit=crop", 'sort_order' => $pi, 'is_featured' => $pi < 2]);
            }

            foreach (array_slice($reviewers, 0, rand(2, 4)) as $ri => $name) {
                ExpertReview::create(['expert_id' => $expert->id, 'customer_name' => $name, 'rating' => $e[4] - ($ri * 0.05), 'comment' => $comments[$ri % 3], 'is_verified' => true, 'reviewed_at' => now()->subDays(rand(5, 60))]);
            }

            for ($d = 1; $d <= 14; $d++) {
                $date = Carbon::now()->addDays($d)->startOfDay();
                if ($date->isFriday()) continue;
                foreach ([9, 11, 14, 16] as $h) {
                    if (rand(0, 10) > 2) {
                        ExpertAvailabilitySlot::create(['expert_id' => $expert->id, 'starts_at' => $date->copy()->setHour($h), 'ends_at' => $date->copy()->setHour($h + 2), 'status' => 'available', 'delivery_method' => 'both']);
                    }
                }
            }
        }
    }

    private function seedBridalPackages(): void
    {
        $lvl = ExpertLevel::where('key', 'top-expert')->value('id');
        foreach ([
            ['الباقة الأساسية','basic-bridal','ميك أب عروسة كامل، مثالية للميزانيات المدروسة.',1200,false,false,[['ميك أب عروسة كامل (١٢٠ دقيقة)'],['تجهيز وتنظيف البشرة'],['لك ثابت طوال اليوم']]],
            ['الباقة المميزة','premium-bridal','ميك أب + تصفيف شعر مع جلسة تجربة مسبقة.',2200,true,true,[['جلسة تجربة الإطلالة'],['ميك أب عروسة كامل'],['تصفيف شعر العروسة'],['لمسات تثبيت وصيانة']]],
            ['باقة العائلة الشاملة','family-bridal','ميك أب العروسة + ٣ أفراد من العائلة.',3800,false,false,[['كل ما في الباقة المميزة'],['ميك أب ٣ أفراد'],['تصفيف شعر ٢ أفراد'],['تنسيق المواعيد']]],
        ] as $i => $p) {
            $pkg = BridalPackage::create(['name_ar'=>$p[0],'slug'=>$p[1],'short_description'=>$p[2],'description'=>'باقة مصممة لتناسب احتياجات العروسة.','image_url'=>'https://images.unsplash.com/photo-1519741497674-611481863552?w=600&h=350&fit=crop','starting_price'=>$p[3],'includes_trial_session'=>$p[4],'is_featured'=>$p[5],'recommended_expert_level_id'=>$lvl,'sort_order'=>$i]);
            foreach ($p[6] as $ii => $item) { BridalPackageItem::create(['bridal_package_id'=>$pkg->id,'title'=>$item[0],'sort_order'=>$ii]); }
        }
    }

    private function seedOffers(): void
    {
        $svcIds = Service::pluck('id');
        foreach ([
            ['باقة العروسة، خصم يونيو','bridal-june','ميك أب عروسة + شعر + تجربة بخصم حصري.','وفري ٣٠٪',2500,1750,true,'photo-1519741497674-611481863552'],
            ['جلسة ميك أب مناسبات','makeup-offer','ميك أب مناسبات مع خبيرة Elite.','وفري ٢٥٪',600,450,false,'photo-1522337360788-8b13dee7a37e'],
            ['جلسة أظافر شاملة','nails-offer','جيل + تزيين فني.','وفري ٣٥٪',400,260,false,'photo-1604654894610-df63bc536371'],
            ['جلسة هيدرا فيشيال','hydra-offer','عناية بالبشرة، هيدرا ديب.','وفري ٢٠٪',600,480,false,'photo-1576426863848-c21f53c60b19'],
        ] as $o) {
            $offer = Offer::create(['title'=>$o[0],'slug'=>$o[1],'short_description'=>$o[2],'description'=>'عرض محدود، احجزي قبل انتهاء المدة.','image_url'=>"https://images.unsplash.com/{$o[7]}?w=600&h=350&fit=crop",'discount_label'=>$o[3],'original_price'=>$o[4],'offer_price'=>$o[5],'starts_at'=>now()->subDays(10),'ends_at'=>now()->addDays(20),'terms'=>'العرض سارٍ حتى انتهاء المدة. الأسعار داخل القاهرة الكبرى.','is_featured'=>$o[6]]);
            $offer->services()->attach($svcIds->random(min(2, $svcIds->count())));
        }
    }

    private function seedFaqs(): void
    {
        foreach ([
            ['help','الحجز والمواعيد','كيف أحجز جلسة؟','تصفحي الخبيرات، اختاري الخبيرة، حددي الموعد والمكان، ثم أكدي بدفع المقدم.'],
            ['help','الحجز والمواعيد','هل أحتاج حسابًا للحجز؟','نعم، تحتاجين لحساب مجاني لإتمام الحجز وتتبع مواعيدك.'],
            ['help','الدفع والمقدم','كيف يعمل نظام الدفع؟','مقدم ٢٠٪ عند تأكيد الحجز. الباقي يُسدد للخبيرة بعد الانتهاء.'],
            ['help','الدفع والمقدم','ما طرق الدفع المتاحة؟','بطاقات Visa و Mastercard، وVodafone Cash، وInstaPay.'],
            ['help','الإلغاء والاسترداد','ما سياسة الإلغاء؟','الإلغاء قبل ٤٨ ساعة: استرداد كامل. بين ٢٤–٤٨ ساعة: ٥٠٪. أقل من ٢٤ ساعة: لا استرداد.'],
            ['help','الإلغاء والاسترداد','ماذا لو ألغت الخبيرة؟','يُسترد المقدم كاملًا فورًا مع خيار إعادة الحجز.'],
            ['help','الخبيرات والجودة','كيف يتم التحقق من الخبيرات؟','مراجعة يدوية لبورتفوليو الأعمال والخبرة قبل القبول.'],
            ['help','الخبيرات والجودة','ماذا أفعل إذا لم أكن راضية؟','أبلغي خلال ٢٤ ساعة من انتهاء الجلسة وفريق الدعم يتواصل معك.'],
            ['help','الحساب','كيف أحذف حسابي؟','تواصلي مع الدعم وسنساعدك خلال ٣ أيام عمل.'],
            ['how-it-works','عام','هل يمكنني الحجز بدون حساب؟','لا، تحتاجين لحساب مجاني لإتمام الحجز.'],
            ['how-it-works','عام','هل يمكنني إلغاء الحجز؟','نعم. الإلغاء قبل ٤٨ ساعة مسترد كامل.'],
            ['how-it-works','عام','كيف تُحدد مناطق التغطية؟','كل خبيرة تحدد مناطقها. فعّلي فلتر المنطقة في البحث.'],
            ['bridal-packages','باقات العروسة','هل جلسة التجربة ضرورية؟','اختيارية لكن ننصح بها، تحددي الإطلالة قبل يوم الزفاف.'],
            ['bridal-packages','باقات العروسة','متى أدفع المقدم؟','مقدم ٢٠٪ عند التأكيد. الباقي بعد الانتهاء.'],
            ['bridal-packages','باقات العروسة','هل تحضر الخبيرة للفندق؟','نعم، بكل أدواتها لأي مكان داخل نطاق المدينة.'],
            ['service-detail','عام','كيف أختار الخبيرة المناسبة؟','قارني بالبورتفوليو والتقييمات والمستوى.'],
            ['service-detail','عام','هل الأسعار ثابتة؟','محددة في ملف كل خبيرة ولا تتغير بعد الحجز.'],
        ] as $i => $f) {
            FAQ::create(['page_key'=>$f[0],'category'=>$f[1],'question'=>$f[2],'answer'=>$f[3],'sort_order'=>$i]);
        }
    }
}
