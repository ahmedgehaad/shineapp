@extends('layouts.app')
@section('title', 'تفاصيل الحجز | Shine Shop')

@section('content')
<section class="block" style="padding-top:40px">
    <div class="wrap">
        <x-breadcrumb :items="['حجوزاتي' => route('account.bookings'), 'تفاصيل الحجز' => '']" />

        <div style="display:flex;align-items:center;gap:16px;margin:20px 0 28px;flex-wrap:wrap">
            <h1 style="font-size:1.4rem;font-weight:800">{{ $booking->service->name_ar }}</h1>
            <span style="font-size:.82rem;font-weight:700;padding:5px 14px;border-radius:100px;
                {{ match($booking->status) {
                    'pending_confirmation' => 'background:rgba(199,123,123,.15);color:var(--rose-deep)',
                    'confirmed' => 'background:rgba(42,123,46,.1);color:var(--success)',
                    'cancelled' => 'background:var(--cream-deep);color:var(--ink-muted)',
                    'completed' => 'background:var(--success-bg);color:var(--success)',
                } }}">{{ match($booking->status) { 'pending_confirmation' => 'قيد التأكيد', 'confirmed' => 'مؤكد', 'cancelled' => 'ملغى', 'completed' => 'مكتمل' } }}</span>
            <span style="font-size:.82rem;color:var(--ink-muted);margin-right:auto">{{ $booking->booking_reference }}</span>
        </div>

        <div class="account-booking-detail-layout" style="display:grid;grid-template-columns:1fr 300px;gap:20px;align-items:start">
            <div>
                {{-- Expert --}}
                <div style="background:var(--white);border:1px solid var(--cream-deep);border-radius:var(--radius);overflow:hidden;margin-bottom:16px">
                    <div style="padding:14px 20px;border-bottom:1px solid var(--cream-deep);background:var(--cream);font-weight:800;font-size:.9rem;display:flex;justify-content:space-between"><span>الخبيرة</span><a href="{{ route('experts.show', $booking->expert) }}" style="font-size:.8rem;color:var(--rose-deep);font-weight:600;text-decoration:none">عرض الملف</a></div>
                    <div style="padding:18px 20px;display:flex;align-items:center;gap:14px">
                        <img src="{{ $booking->expert->profile_image_url }}" style="width:56px;height:56px;border-radius:50%;object-fit:cover;border:2px solid var(--gold)" alt="">
                        <div><div style="font-weight:800">{{ $booking->expert->name }}</div><div style="font-size:.8rem;color:var(--ink-soft)"><x-level-badge :level="$booking->expert->level" /> &middot; ★ {{ number_format($booking->expert->rating_average, 1) }}</div></div>
                    </div>
                </div>

                {{-- Details --}}
                <div style="background:var(--white);border:1px solid var(--cream-deep);border-radius:var(--radius);overflow:hidden;margin-bottom:16px">
                    <div style="padding:14px 20px;border-bottom:1px solid var(--cream-deep);background:var(--cream);font-weight:800;font-size:.9rem">تفاصيل الجلسة</div>
                    <div style="padding:18px 20px">
                        @foreach([
                            ['sparkles', 'الخدمة', $booking->service->name_ar],
                            ['calendar', 'الموعد', $booking->appointment_starts_at->translatedFormat('l j F Y') . ' · ' . $booking->appointment_starts_at->format('H:i')],
                            ['home', 'المكان', ($booking->delivery_method === 'home' ? 'زيارة منزلية' : 'صالون الخبيرة') . ($booking->location ? '، ' . $booking->location->name_ar : '')],
                        ] as [$icon, $label, $value])
                            <div style="display:flex;align-items:flex-start;gap:14px;padding:10px 0;border-bottom:1px solid var(--cream-deep)">
                                <div style="width:36px;height:36px;border-radius:10px;background:var(--cream-deep);display:flex;align-items:center;justify-content:center;color:var(--rose-deep);flex:none"><i data-lucide="{{ $icon }}" style="width:16px;height:16px;stroke:currentColor"></i></div>
                                <div><div style="font-size:.75rem;color:var(--ink-muted)">{{ $label }}</div><div style="font-weight:700;font-size:.9rem">{{ $value }}</div></div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Payment --}}
                <div style="background:var(--white);border:1px solid var(--cream-deep);border-radius:var(--radius);overflow:hidden;margin-bottom:16px">
                    <div style="padding:14px 20px;border-bottom:1px solid var(--cream-deep);background:var(--cream);font-weight:800;font-size:.9rem">تفاصيل الدفع</div>
                    <div style="padding:18px 20px">
                        <div style="display:flex;justify-content:space-between;padding:8px 0;font-size:.9rem;border-bottom:1px solid var(--cream-deep)"><span>{{ $booking->service->name_ar }}</span><span>{{ number_format($booking->service_price) }} جنيه</span></div>
                        <div style="display:flex;justify-content:space-between;padding:8px 0;font-size:.95rem;font-weight:800"><span>الإجمالي</span><span>{{ number_format($booking->total_amount) }} جنيه</span></div>
                        <div style="display:flex;justify-content:space-between;padding-top:14px;font-size:.85rem">
                            <div><div style="color:var(--ink-muted);font-size:.75rem">مدفوع (مقدم)</div><div style="font-weight:700;color:var(--success)">{{ number_format($booking->deposit_amount) }} جنيه</div></div>
                            <div style="text-align:left"><div style="color:var(--ink-muted);font-size:.75rem">الباقي</div><div style="font-weight:700">{{ number_format($booking->remaining_amount) }} جنيه</div></div>
                        </div>
                    </div>
                </div>

                {{-- Review form for completed bookings --}}
                @if($booking->status === 'completed' && !$booking->review)
                    <div style="background:var(--white);border:1px solid var(--cream-deep);border-radius:var(--radius);overflow:hidden;margin-bottom:16px">
                        <div style="padding:14px 20px;border-bottom:1px solid var(--cream-deep);background:var(--cream);font-weight:800;font-size:.9rem">قيّمي التجربة</div>
                        <div style="padding:20px">
                            <form method="POST" action="{{ route('account.bookings.review', $booking) }}">
                                @csrf
                                <div class="form-group">
                                    <label class="form-label">التقييم العام</label>
                                    <div class="star-rating">
                                        @for($i = 5; $i >= 1; $i--)
                                            <input type="radio" name="rating" value="{{ $i }}" id="star{{ $i }}" {{ $i === 5 ? 'checked' : '' }}>
                                            <label for="star{{ $i }}">★</label>
                                        @endfor
                                    </div>
                                    @error('rating')<span class="form-error">{{ $message }}</span>@enderror
                                </div>
                                <div class="review-ratings-grid" style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px">
                                    <div class="form-group"><label class="form-label">جودة الخدمة</label><input type="number" name="service_rating" class="form-input" min="1" max="5" step=".5" value="5"></div>
                                    <div class="form-group"><label class="form-label">الالتزام بالموعد</label><input type="number" name="punctuality_rating" class="form-input" min="1" max="5" step=".5" value="5"></div>
                                    <div class="form-group"><label class="form-label">النظافة والتجهيز</label><input type="number" name="cleanliness_rating" class="form-input" min="1" max="5" step=".5" value="5"></div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">تعليقك</label>
                                    <textarea name="comment" class="form-input" rows="3" placeholder="أخبرينا عن تجربتك مع الخبيرة..." required style="resize:vertical">{{ old('comment') }}</textarea>
                                    @error('comment')<span class="form-error">{{ $message }}</span>@enderror
                                </div>
                                <button type="submit" class="btn btn-primary btn-sm">إرسال التقييم</button>
                            </form>
                        </div>
                    </div>
                @elseif($booking->review)
                    <div style="background:var(--white);border:1px solid var(--cream-deep);border-radius:var(--radius);overflow:hidden;margin-bottom:16px">
                        <div style="padding:14px 20px;border-bottom:1px solid var(--cream-deep);background:var(--cream);font-weight:800;font-size:.9rem">تقييمك</div>
                        <div style="padding:18px 20px">
                            <div style="color:#FFB800;font-size:1.1rem;margin-bottom:8px">@for($i = 0; $i < floor($booking->review->rating); $i++) ★ @endfor</div>
                            <p style="font-size:.9rem;color:var(--ink-soft);line-height:1.7">{{ $booking->review->comment }}</p>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Actions panel --}}
            <div>
                <div style="background:var(--white);border:1px solid var(--cream-deep);border-radius:var(--radius);padding:24px;margin-bottom:16px">
                    <h3 style="font-size:.9rem;font-weight:800;margin-bottom:14px">إجراءات</h3>
                    <div style="display:flex;flex-direction:column;gap:10px">
                        <form method="POST" action="{{ route('account.bookings.rebook', $booking) }}">
                            @csrf
                            <button class="btn btn-gold btn-full btn-sm">إعادة حجز نفس الخدمة</button>
                        </form>
                        <button type="button" class="btn btn-outline btn-full btn-sm" onclick="window.print()">طباعة ملخص الحجز / الفاتورة</button>
                        <a href="{{ route('booking.service', ['expert' => $booking->expert_id]) }}" class="btn btn-outline btn-full btn-sm">حجز خدمة أخرى مع {{ $booking->expert->name }}</a>

                        @if(in_array($booking->status, ['pending_confirmation', 'confirmed']))
                            {{-- Reschedule --}}
                            @if($availableSlots->isNotEmpty())
                                <details style="border:1px solid var(--cream-deep);border-radius:var(--radius-sm);overflow:hidden">
                                    <summary style="padding:10px 14px;font-size:.85rem;font-weight:700;cursor:pointer;background:var(--cream)">تعديل الموعد</summary>
                                    <form method="POST" action="{{ route('account.bookings.reschedule', $booking) }}" style="padding:14px">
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

                            {{-- Cancel --}}
                            <details style="border:1px solid rgba(168,92,92,.2);border-radius:var(--radius-sm);overflow:hidden">
                                <summary style="padding:10px 14px;font-size:.85rem;font-weight:700;cursor:pointer;color:var(--rose-deep)">إلغاء الحجز</summary>
                                <form method="POST" action="{{ route('account.bookings.cancel', $booking) }}" style="padding:14px">
                                    @csrf
                                    <div class="form-group">
                                        <textarea name="reason" class="form-input" rows="2" placeholder="سبب الإلغاء (اختياري)" style="resize:vertical"></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-full btn-sm" style="background:var(--rose-deep);color:#fff" onclick="return confirm('هل أنت متأكدة من إلغاء الحجز؟')">تأكيد الإلغاء</button>
                                </form>
                            </details>

                            <div style="padding:10px;background:var(--cream);border-radius:var(--radius-sm);font-size:.78rem;color:var(--ink-muted);line-height:1.65">
                                الإلغاء متاح مجانًا حتى ٤٨ ساعة قبل الموعد.
                            </div>
                        @endif
                    </div>
                </div>

                <a href="{{ route('account.bookings') }}" class="btn btn-outline btn-full btn-sm">العودة لحجوزاتي</a>
            </div>
        </div>
    </div>
</section>
@endsection
