@extends('layouts.app')
@section('title', 'تفاصيل الحجز | Shine Shop')

@push('styles')
<style>
@media(max-width:900px){.guest-booking-layout{grid-template-columns:1fr!important}.guest-booking-layout aside{position:static!important}}
</style>
@endpush

@section('content')
<section class="block" style="padding-top:40px">
    <div class="wrap">
        <x-breadcrumb :items="['إدارة حجزك' => route('booking.lookup'), 'تفاصيل الحجز' => '']" />

        @if(session('success'))
            <div style="background:var(--success-bg);border:1px solid rgba(42,123,46,.2);border-radius:var(--radius-sm);padding:14px 18px;color:var(--success);font-weight:800;margin:20px 0">
                {{ session('success') }}
            </div>
        @endif

        <div style="display:flex;align-items:center;gap:16px;margin:20px 0 28px;flex-wrap:wrap">
            <h1 style="font-size:1.4rem;font-weight:800">{{ $booking->service->name_ar }}</h1>
            <span style="font-size:.82rem;font-weight:800;padding:5px 14px;border-radius:100px;
                {{ match($booking->status) {
                    'pending_confirmation' => 'background:rgba(199,123,123,.15);color:var(--rose-deep)',
                    'confirmed' => 'background:rgba(42,123,46,.1);color:var(--success)',
                    'cancelled' => 'background:var(--cream-deep);color:var(--ink-muted)',
                    'completed' => 'background:var(--success-bg);color:var(--success)',
                    default => 'background:var(--cream);color:var(--ink-soft)',
                } }}">{{ match($booking->status) { 'pending_confirmation' => 'قيد التأكيد', 'confirmed' => 'مؤكد', 'cancelled' => 'ملغى', 'completed' => 'مكتمل', default => $booking->status } }}</span>
            <span style="font-size:.82rem;color:var(--ink-muted);margin-right:auto">{{ $booking->booking_reference }}</span>
        </div>

        <div style="display:grid;grid-template-columns:1fr 320px;gap:22px;align-items:start" class="guest-booking-layout">
            <div>
                <div style="background:var(--white);border:1px solid var(--cream-deep);border-radius:var(--radius);overflow:hidden;margin-bottom:16px">
                    <div style="padding:14px 20px;border-bottom:1px solid var(--cream-deep);background:var(--cream);font-weight:800;font-size:.9rem;display:flex;justify-content:space-between">
                        <span>الخبيرة</span>
                        <a href="{{ route('experts.show', $booking->expert) }}" style="font-size:.8rem;color:var(--rose-deep);font-weight:700">عرض الملف</a>
                    </div>
                    <div style="padding:18px 20px;display:flex;align-items:center;gap:14px">
                        <img src="{{ $booking->expert->profile_image_url }}" style="width:56px;height:56px;border-radius:50%;object-fit:cover;border:2px solid var(--gold)" alt="">
                        <div><div style="font-weight:800">{{ $booking->expert->name }}</div><div style="font-size:.8rem;color:var(--ink-soft)"><x-level-badge :level="$booking->expert->level" /> · ★ {{ number_format($booking->expert->rating_average, 1) }}</div></div>
                    </div>
                </div>

                <div style="background:var(--white);border:1px solid var(--cream-deep);border-radius:var(--radius);overflow:hidden;margin-bottom:16px">
                    <div style="padding:14px 20px;border-bottom:1px solid var(--cream-deep);background:var(--cream);font-weight:800;font-size:.9rem">تفاصيل الجلسة</div>
                    <div style="padding:18px 20px">
                        @foreach([
                            ['sparkles', 'الخدمة', $booking->service->name_ar],
                            ['calendar', 'الموعد', $booking->appointment_starts_at->translatedFormat('l j F Y') . ' · ' . $booking->appointment_starts_at->format('H:i')],
                            ['home', 'المكان', ($booking->delivery_method === 'home' ? 'زيارة منزلية' : 'صالون الخبيرة') . ($booking->location ? '، ' . $booking->location->name_ar : '')],
                            ['phone', 'رقم الهاتف', $booking->customer_phone],
                        ] as [$icon, $label, $value])
                            <div style="display:flex;align-items:flex-start;gap:14px;padding:10px 0;border-bottom:1px solid var(--cream-deep)">
                                <div style="width:36px;height:36px;border-radius:10px;background:var(--cream-deep);display:flex;align-items:center;justify-content:center;color:var(--rose-deep);flex:none"><i data-lucide="{{ $icon }}" style="width:16px;height:16px;stroke:currentColor"></i></div>
                                <div><div style="font-size:.75rem;color:var(--ink-muted)">{{ $label }}</div><div style="font-weight:700;font-size:.9rem">{{ $value }}</div></div>
                            </div>
                        @endforeach
                        @if($booking->address_line)
                            <div style="font-size:.86rem;color:var(--ink-soft);line-height:1.7;padding-top:10px">العنوان: {{ $booking->address_line }}</div>
                        @endif
                    </div>
                </div>

                <div style="background:var(--white);border:1px solid var(--cream-deep);border-radius:var(--radius);overflow:hidden;margin-bottom:16px">
                    <div style="padding:14px 20px;border-bottom:1px solid var(--cream-deep);background:var(--cream);font-weight:800;font-size:.9rem">تفاصيل الدفع</div>
                    <div style="padding:18px 20px">
                        <div style="display:flex;justify-content:space-between;padding:8px 0;font-size:.9rem;border-bottom:1px solid var(--cream-deep)"><span>{{ $booking->service->name_ar }}</span><span>{{ number_format($booking->service_price) }} جنيه</span></div>
                        @if($booking->discount_amount > 0)
                            <div style="display:flex;justify-content:space-between;padding:8px 0;font-size:.9rem;color:var(--success);font-weight:800"><span>خصم</span><span>- {{ number_format($booking->discount_amount) }} جنيه</span></div>
                        @endif
                        <div style="display:flex;justify-content:space-between;padding:8px 0;font-size:.95rem;font-weight:900"><span>الإجمالي</span><span>{{ number_format($booking->total_amount) }} جنيه</span></div>
                        <div style="display:flex;justify-content:space-between;padding-top:14px;font-size:.85rem">
                            <div><div style="color:var(--ink-muted);font-size:.75rem">المقدم</div><div style="font-weight:800;color:var(--success)">{{ number_format($booking->deposit_amount) }} جنيه</div></div>
                            <div style="text-align:left"><div style="color:var(--ink-muted);font-size:.75rem">الباقي</div><div style="font-weight:800">{{ number_format($booking->remaining_amount) }} جنيه</div></div>
                        </div>
                    </div>
                </div>
            </div>

            <aside style="background:var(--white);border:1px solid var(--cream-deep);border-radius:var(--radius);padding:24px;position:sticky;top:86px">
                <h3 style="font-size:.95rem;font-weight:900;margin-bottom:14px">إجراءات الحجز</h3>
                <div style="display:flex;flex-direction:column;gap:10px">
                    <a href="{{ route('booking.service', ['expert' => $booking->expert_id, 'service' => $booking->service_id]) }}" class="btn btn-gold btn-full btn-sm">إعادة حجز نفس الخدمة</a>
                    <button type="button" class="btn btn-outline btn-full btn-sm" onclick="window.print()">طباعة الملخص</button>

                    @if(in_array($booking->status, ['pending_confirmation', 'confirmed'], true))
                        @if($availableSlots->isNotEmpty())
                            <details style="border:1px solid var(--cream-deep);border-radius:var(--radius-sm);overflow:hidden">
                                <summary style="padding:10px 14px;font-size:.85rem;font-weight:800;cursor:pointer;background:var(--cream)">تعديل الموعد</summary>
                                <form method="POST" action="{{ route('booking.guest.reschedule', $booking) }}" style="padding:14px">
                                    @csrf
                                    <div class="form-group">
                                        <select name="slot_id" class="form-select" required>
                                            @foreach($availableSlots as $slot)
                                                <option value="{{ $slot->id }}">{{ $slot->starts_at->translatedFormat('l j F') }} · {{ $slot->starts_at->format('H:i') }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <button type="submit" class="btn btn-outline btn-full btn-sm">تأكيد الموعد الجديد</button>
                                </form>
                            </details>
                        @endif

                        <details style="border:1px solid rgba(168,92,92,.2);border-radius:var(--radius-sm);overflow:hidden">
                            <summary style="padding:10px 14px;font-size:.85rem;font-weight:800;cursor:pointer;color:var(--rose-deep)">إلغاء الحجز</summary>
                            <form method="POST" action="{{ route('booking.guest.cancel', $booking) }}" style="padding:14px">
                                @csrf
                                <div class="form-group">
                                    <textarea name="reason" class="form-input" rows="2" placeholder="سبب الإلغاء (اختياري)" style="resize:vertical"></textarea>
                                </div>
                                <button type="submit" class="btn btn-full btn-sm" style="background:var(--rose-deep);color:#fff" onclick="return confirm('هل أنت متأكدة من إلغاء الحجز؟')">تأكيد الإلغاء</button>
                            </form>
                        </details>
                    @endif

                    <a href="{{ route('booking.lookup') }}" class="btn btn-outline btn-full btn-sm">بحث عن حجز آخر</a>
                </div>
            </aside>
        </div>
    </div>
</section>

@endsection
