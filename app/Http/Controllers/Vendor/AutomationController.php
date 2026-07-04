<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\VendorMessageLog;
use App\Models\VendorMessageTemplate;
use Illuminate\Http\Request;

class AutomationController extends Controller
{
    public function index(Request $request)
    {
        $expert = $request->user()->expert;
        $recommendedTemplates = collect([
            ['title' => 'تأكيد حجز', 'trigger' => 'booking_confirmation', 'body' => 'مرحبًا {client_name}، تم تأكيد حجزك في Shine يوم {date} الساعة {time}.'],
            ['title' => 'تذكير قبل الموعد', 'trigger' => 'booking_reminder', 'body' => 'مرحبًا {client_name}، نذكرك بموعدك غدًا الساعة {time}.'],
            ['title' => 'متابعة بعد الخدمة', 'trigger' => 'after_service', 'body' => 'مرحبًا {client_name}، نتمنى أن تكون الخدمة أعجبتك. يسعدنا استقبال ملاحظاتك.'],
            ['title' => 'طلب تقييم', 'trigger' => 'review_request', 'body' => 'رأيك يهمنا. يمكنك تقييم تجربتك الأخيرة مع Shine من الرابط: {review_link}.'],
            ['title' => 'تهنئة عيد ميلاد', 'trigger' => 'birthday', 'body' => 'كل سنة وأنتِ طيبة يا {client_name}. لكِ هدية خاصة من Shine خلال أسبوع عيد ميلادك.'],
            ['title' => 'عميلة لم تزر منذ فترة', 'trigger' => 'inactive_customer', 'body' => 'اشتقنا لك في Shine. يسعدنا حجز موعد جديد يناسبك هذا الأسبوع.'],
        ]);

        return view('vendor.automations.index', [
            'templates' => VendorMessageTemplate::where('expert_id', $expert->id)->latest()->get(),
            'logs' => VendorMessageLog::where('expert_id', $expert->id)->latest()->limit(30)->get(),
            'recommendedTemplates' => $recommendedTemplates,
        ]);
    }

    public function storeTemplate(Request $request)
    {
        $expert = $request->user()->expert;
        $validated = $request->validate([
            'key' => 'required|string|max:80',
            'channel' => 'required|in:whatsapp,sms,email',
            'trigger' => 'required|in:booking_confirmation,booking_reminder,after_service,review_request,no_show_recovery,inactive_customer,birthday',
            'title' => 'required|string|max:160',
            'body' => 'required|string|max:1000',
        ]);

        VendorMessageTemplate::create($validated + ['expert_id' => $expert->id, 'is_active' => $request->boolean('is_active', true)]);

        return back()->with('success', 'تم حفظ قالب الرسالة.');
    }
}
