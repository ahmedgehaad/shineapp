@extends('layouts.vendor')

@section('title', 'تقويم الصالون')
@section('page_title', 'تقويم الصالون')

@php
    $statusClass = ['scheduled' => 'confirmed', 'completed' => 'completed', 'cancelled' => 'cancelled', 'no_show' => 'pending'];
    $statusText = ['new' => 'جديد', 'confirmed' => 'مؤكد', 'completed' => 'مكتمل', 'cancelled' => 'ملغى', 'scheduled' => 'مجدول', 'no_show' => 'لم تحضر'];
    $sourceText = ['walk_in' => 'زيارة مباشرة', 'phone' => 'هاتف', 'instagram' => 'Instagram', 'referral' => 'ترشيح'];
    $typeText = ['shine' => 'Shine', 'private' => 'خاص', 'available' => 'متاح', 'blocked' => 'مغلق'];
@endphp

@push('styles')
<style>
    .schedule-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 16px;
    }

    .schedule-stat {
        background: #fff;
        border: 1px solid rgba(122, 86, 55, .14);
        border-top: 3px solid #d5aa63;
        border-radius: 8px;
        padding: 14px;
    }

    .schedule-stat span {
        display: block;
        color: var(--muted);
        font-size: 12px;
        font-weight: 900;
        margin-bottom: 6px;
    }

    .schedule-stat strong {
        color: var(--ink);
        font-size: 23px;
        font-weight: 900;
    }

    .schedule-toolbar {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        align-items: center;
        margin-bottom: 16px;
        flex-wrap: wrap;
    }

    .schedule-nav,
    .schedule-actions,
    .schedule-filters {
        display: flex;
        gap: 8px;
        align-items: center;
        flex-wrap: wrap;
    }

    .week-board {
        display: grid;
        grid-template-columns: repeat(7, minmax(125px, 1fr));
        gap: 10px;
        overflow-x: auto;
        padding-bottom: 2px;
    }

    .day-column {
        min-width: 0;
        background: #fff;
        border: 1px solid rgba(122, 86, 55, .14);
        border-radius: 8px;
        overflow: hidden;
    }

    .day-column.today {
        border-color: #d5aa63;
        box-shadow: inset 0 3px 0 #d5aa63;
    }

    .day-head {
        padding: 10px;
        border-bottom: 1px solid rgba(122, 86, 55, .12);
        background: #fffaf2;
    }

    .day-head strong,
    .day-head span {
        display: block;
    }

    .day-head strong {
        color: var(--ink);
        font-weight: 900;
    }

    .day-head span {
        color: var(--muted);
        font-size: 12px;
        font-weight: 800;
        margin-top: 2px;
    }

    .day-events {
        display: grid;
        gap: 8px;
        padding: 10px;
        min-height: 210px;
        align-content: start;
    }

    .schedule-event {
        border: 1px solid rgba(122, 86, 55, .12);
        border-right-width: 4px;
        border-radius: 8px;
        padding: 9px;
        background: #fffdfa;
        color: var(--ink);
    }

    .schedule-event.shine { border-right-color: #d5aa63; }
    .schedule-event.private { border-right-color: #b76e6e; }
    .schedule-event.available { border-right-color: #287a3f; background: rgba(40, 122, 63, .05); }
    .schedule-event.blocked { border-right-color: #8b8177; background: #f3eee8; }

    .schedule-event-time {
        display: flex;
        justify-content: space-between;
        gap: 6px;
        align-items: center;
        color: #6f4a24;
        font-size: 12px;
        font-weight: 900;
        margin-bottom: 5px;
    }

    .schedule-event b {
        display: block;
        font-size: 13px;
        line-height: 1.45;
    }

    .schedule-event small {
        display: block;
        margin-top: 4px;
        color: var(--muted);
        line-height: 1.5;
    }

    .private-list {
        display: grid;
        gap: 12px;
        padding: 16px;
    }

    .private-row {
        display: grid;
        grid-template-columns: 160px 1fr 130px 220px;
        gap: 14px;
        align-items: center;
        padding: 14px;
        border: 1px solid rgba(122, 86, 55, .14);
        border-radius: 8px;
        background: #fffdfa;
    }

    .private-row small {
        display: block;
        color: var(--muted);
        margin-top: 5px;
    }

    .private-actions {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }

    .inline-check {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: 1px solid rgba(122, 86, 55, .14);
        background: #fffdfa;
        border-radius: 999px;
        padding: 7px 10px;
        font-size: 12px;
        font-weight: 900;
        color: var(--ink);
    }

    .month-board {
        display: grid;
        grid-template-columns: repeat(7, minmax(90px, 1fr));
        gap: 8px;
    }

    .month-day {
        min-height: 96px;
        border: 1px solid rgba(122, 86, 55, .14);
        border-radius: 8px;
        background: #fffdfa;
        padding: 10px;
    }

    .month-day strong {
        display: block;
        margin-bottom: 8px;
    }

    .drag-hint {
        font-size: 11px;
        color: var(--muted);
        margin-top: 5px;
    }

    .mini-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        border-radius: 999px;
        padding: 4px 8px;
        font-size: 11px;
        font-weight: 900;
        background: #f3eadf;
        color: #6f4a24;
        margin-inline-end: 4px;
    }

    .mini-pill.available { background: rgba(40, 122, 63, .09); color: #287a3f; }
    .mini-pill.reserved { background: rgba(213, 170, 99, .16); color: #7a5637; }

    @media (max-width: 1180px) {
        .schedule-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .private-row {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 680px) {
        .schedule-stats {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="vd-page-head">
    <div>
        <h1>تقويم الصالون</h1>
        <p>مساحة واحدة لمتابعة حجوزات Shine، المواعيد الخاصة، والأوقات المتاحة التي تظهر للعميلات أثناء الحجز.</p>
    </div>
    <div class="schedule-actions">
        <button class="btn btn-outline" data-modal-target="#availabilityModal">
            <i data-lucide="calendar-clock"></i>
            فتح مواعيد متاحة
        </button>
        <button class="btn btn-primary" data-modal-target="#appointmentModal">
            <i data-lucide="plus"></i>
            إضافة موعد خاص
        </button>
    </div>
</div>

<div class="schedule-stats">
    <div class="schedule-stat"><span>مواعيد اليوم</span><strong>{{ number_format($stats['today_total']) }}</strong></div>
    <div class="schedule-stat"><span>محجوز هذا الأسبوع</span><strong>{{ number_format($stats['week_booked']) }}</strong></div>
    <div class="schedule-stat"><span>متاح للعملاء</span><strong>{{ number_format($stats['week_available']) }}</strong></div>
    <div class="schedule-stat"><span>مغلق بسبب مواعيد خاصة</span><strong>{{ number_format($stats['week_blocked']) }}</strong></div>
</div>

<div class="schedule-toolbar">
    <div>
        <h2 style="font-size:1.05rem;font-weight:900;margin:0">الأسبوع التشغيلي</h2>
        <p class="vd-hint">الأحداث مرتبة حسب الوقت داخل كل يوم.</p>
    </div>
    <div class="schedule-nav">
        <a href="{{ route('vendor.appointments.index', ['week' => $weekStart->copy()->subWeek()->toDateString()]) }}" class="btn btn-outline btn-sm"><i data-lucide="chevron-right"></i> السابق</a>
        <a href="{{ route('vendor.appointments.index') }}" class="btn btn-outline btn-sm">هذا الأسبوع</a>
        <a href="{{ route('vendor.appointments.index', ['week' => $weekStart->copy()->addWeek()->toDateString()]) }}" class="btn btn-outline btn-sm">التالي <i data-lucide="chevron-left"></i></a>
    </div>
    <div class="schedule-filters">
        @foreach(['day' => 'يوم', 'week' => 'أسبوع', 'month' => 'شهر'] as $view => $label)
            <a href="{{ route('vendor.appointments.index', ['view' => $view, 'week' => $weekStart->toDateString(), 'staff_id' => $selectedStaffId]) }}" class="btn btn-sm {{ $calendarView === $view ? 'btn-primary' : 'btn-outline' }}">{{ $label }}</a>
        @endforeach
    </div>
    <form method="GET" action="{{ route('vendor.appointments.index') }}" class="schedule-filters">
        <input type="hidden" name="week" value="{{ $weekStart->toDateString() }}">
        <input type="hidden" name="view" value="{{ $calendarView }}">
        <select name="staff_id" class="form-select" onchange="this.form.submit()" style="min-width:190px">
            <option value="">كل الفنيين</option>
            @foreach($staff as $member)
                <option value="{{ $member->id }}" @selected($selectedStaffId === $member->id)>{{ $member->name }}</option>
            @endforeach
        </select>
    </form>
</div>

<div class="vd-card">
    <div class="vd-card-body">
        @if($calendarView === 'month')
            <div class="month-board">
                @foreach($monthDays as $day)
                    <div class="month-day">
                        <strong>{{ $day['date']->format('d') }}</strong>
                        <span class="mini-pill reserved">محجوز <b>{{ $day['booked'] }}</b></span>
                        <span class="mini-pill available" style="margin-top:6px">متاح <b>{{ $day['available'] }}</b></span>
                    </div>
                @endforeach
            </div>
        @else
        <div class="week-board">
            @foreach($calendarDays->filter(fn ($day) => $calendarView === 'week' || $day['date']->isToday()) as $day)
                <section class="day-column {{ $day['date']->isToday() ? 'today' : '' }}" data-drop-date="{{ $day['date']->toDateString() }}">
                    <div class="day-head">
                        <strong>{{ $day['date']->translatedFormat('l') }}</strong>
                        <span>{{ $day['date']->translatedFormat('j F') }}</span>
                    </div>
                    <div class="day-events">
                        @forelse($day['items'] as $item)
                            <div class="schedule-event {{ $item['type'] }}" @if($item['editable']) draggable="true" data-appointment-id="{{ $item['id'] }}" data-start-time="{{ $item['starts_at']->format('H:i') }}" data-end-time="{{ $item['ends_at']?->format('H:i') }}" @endif>
                                <div class="schedule-event-time">
                                    <span>{{ $item['starts_at']->format('H:i') }}{{ $item['ends_at'] ? ' - '.$item['ends_at']->format('H:i') : '' }}</span>
                                    <span>{{ $typeText[$item['type']] ?? '' }}</span>
                                </div>
                                <b>{{ $item['title'] }}</b>
                                <small>{{ $item['subtitle'] }} · {{ $statusText[$item['status']] ?? $item['status'] }}</small>
                                @if($item['editable'])
                                    <div class="drag-hint">اسحبي الموعد ليوم آخر لتغيير التاريخ</div>
                                @endif
                            </div>
                        @empty
                            <div class="vd-hint" style="text-align:center;padding:30px 8px">لا توجد أحداث</div>
                        @endforelse
                    </div>
                </section>
            @endforeach
        </div>
        @endif
    </div>
</div>

<div class="schedule-toolbar" style="margin-top:18px">
    <div class="schedule-filters">
        @foreach(['' => 'كل المواعيد', 'scheduled' => 'مجدولة', 'completed' => 'مكتملة', 'no_show' => 'لم تحضر', 'cancelled' => 'ملغاة'] as $value => $label)
            <a href="{{ route('vendor.appointments.index', array_filter(['status' => $value, 'week' => request('week')])) }}" class="btn btn-sm {{ request('status', '') === $value ? 'btn-primary' : 'btn-outline' }}">{{ $label }}</a>
        @endforeach
    </div>
</div>

<div class="vd-card">
    <div class="vd-card-head">
        <div>
            <h3>المواعيد الخاصة</h3>
            <p class="vd-hint">مواعيد الهاتف، الزيارة المباشرة، إنستجرام، أو الترشيحات. هذه المواعيد تغلق الوقت المقابل في المواعيد المتاحة.</p>
        </div>
    </div>
    <div class="private-list">
        @forelse($appointments as $appointment)
            <div class="private-row">
                <div>
                    <strong>{{ $appointment->starts_at->translatedFormat('j F') }}</strong>
                    <small>{{ $appointment->starts_at->format('H:i') }} - {{ $appointment->ends_at?->format('H:i') }}</small>
                </div>
                <div>
                    <strong>{{ $appointment->client_name }}</strong>
                    <small>{{ $appointment->service_name }} · {{ $appointment->client_phone ?: 'لا يوجد هاتف' }}</small>
                </div>
                <div>
                    <strong>{{ number_format($appointment->price) }} جنيه</strong>
                    <small>{{ $sourceText[$appointment->source] ?? $appointment->source }}</small>
                </div>
                <div>
                    <span class="status-chip {{ $statusClass[$appointment->status] ?? 'confirmed' }}">{{ $statusText[$appointment->status] ?? $appointment->status }}</span>
                    @if($appointment->status === 'scheduled')
                        <div class="private-actions" style="margin-top:8px">
                            <form method="POST" action="{{ route('vendor.appointments.complete', $appointment) }}">
                                @csrf
                                <button class="btn btn-sm" style="background:var(--success);color:#fff">تم التنفيذ</button>
                            </form>
                            <form method="POST" action="{{ route('vendor.appointments.no-show', $appointment) }}">
                                @csrf
                                <button class="btn btn-outline btn-sm">لم تحضر</button>
                            </form>
                            <form method="POST" action="{{ route('vendor.appointments.cancel', $appointment) }}">
                                @csrf
                                <button class="btn btn-outline btn-sm">إلغاء</button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="vd-empty">
                <i data-lucide="calendar-plus"></i>
                <h3>لا توجد مواعيد خاصة</h3>
                <p>أضيفي مواعيد الهاتف أو السوشيال حتى يظل تقويم الصالون دقيقًا ولا تظهر أوقات مشغولة للعميلات.</p>
                <button class="btn btn-primary" data-modal-target="#appointmentModal">إضافة موعد خاص</button>
            </div>
        @endforelse
    </div>
    <div style="padding:0 16px 16px">{{ $appointments->links() }}</div>
</div>

<div class="vd-modal-backdrop" id="availabilityModal">
    <div class="vd-modal" style="max-width:760px">
        <div class="vd-modal-head">
            <h3>فتح مواعيد متاحة</h3>
            <button type="button" class="vd-modal-close" data-modal-close><i data-lucide="x"></i></button>
        </div>
        <form method="POST" action="{{ route('vendor.availability.store') }}" class="vd-modal-body">
            @csrf
            <div class="vd-grid two">
                <div class="form-group">
                    <label class="form-label">اليوم</label>
                    <input type="date" name="date" class="form-input" min="{{ now()->addDay()->toDateString() }}" value="{{ now()->addDay()->toDateString() }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">عدد أسابيع التكرار</label>
                    <select name="repeat_weeks" class="form-select">
                        @foreach([1, 2, 3, 4, 6, 8] as $weeks)
                            <option value="{{ $weeks }}">{{ $weeks }} {{ $weeks === 1 ? 'أسبوع' : 'أسابيع' }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">أيام التكرار الأسبوعي</label>
                <div class="schedule-filters">
                    @foreach([0 => 'السبت', 1 => 'الأحد', 2 => 'الاثنين', 3 => 'الثلاثاء', 4 => 'الأربعاء', 5 => 'الخميس', 6 => 'الجمعة'] as $value => $label)
                        <label class="inline-check"><input type="checkbox" name="weekdays[]" value="{{ $value }}"> {{ $label }}</label>
                    @endforeach
                </div>
            </div>
            <div class="vd-grid two">
                <div class="form-group"><label class="form-label">من</label><input type="time" name="start_time" class="form-input" value="10:00" required></div>
                <div class="form-group"><label class="form-label">إلى</label><input type="time" name="end_time" class="form-input" value="20:00" required></div>
                <div class="form-group"><label class="form-label">مدة الخدمة الافتراضية</label><input type="number" name="slot_duration" class="form-input" min="15" step="15" value="60" required></div>
                <div class="form-group"><label class="form-label">فاصل بين المواعيد</label><input type="number" name="buffer_minutes" class="form-input" min="0" step="5" value="15" required></div>
            </div>
            <div class="form-group">
                <label class="form-label">نوع التوافر</label>
                <select name="delivery_method" class="form-select">
                    <option value="both">منزلي + داخل الصالون</option>
                    <option value="home">منزلي فقط</option>
                    <option value="salon">داخل الصالون فقط</option>
                </select>
            </div>
            <div class="vd-hint" style="margin-bottom:14px">أي وقت متعارض مع حجز Shine أو موعد خاص سيتم تجاهله تلقائيًا.</div>
            <button type="submit" class="btn btn-primary">فتح المواعيد</button>
        </form>
    </div>
</div>

<div class="vd-modal-backdrop" id="rescheduleModal">
    <div class="vd-modal" style="max-width:560px">
        <div class="vd-modal-head">
            <h3>تغيير موعد خاص</h3>
            <button type="button" class="vd-modal-close" data-modal-close><i data-lucide="x"></i></button>
        </div>
        <form method="POST" action="#" class="vd-modal-body" id="rescheduleForm" data-action-template="{{ route('vendor.appointments.update', ['appointment' => 0]) }}">
            @csrf
            @method('PATCH')
            <div class="vd-grid two">
                <div class="form-group">
                    <label class="form-label">بداية الموعد الجديدة</label>
                    <input type="datetime-local" name="starts_at" id="rescheduleStartsAt" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label">نهاية الموعد الجديدة</label>
                    <input type="datetime-local" name="ends_at" id="rescheduleEndsAt" class="form-input">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">الفني المسؤول</label>
                <select name="vendor_staff_id" class="form-select">
                    <option value="">بدون تغيير/بدون فني</option>
                    @foreach($staff as $member)
                        <option value="{{ $member->id }}">{{ $member->name }}</option>
                    @endforeach
                </select>
            </div>
            <textarea name="notes" class="form-input" rows="2" placeholder="ملاحظة عن سبب تغيير الموعد"></textarea>
            <button class="btn btn-primary" style="margin-top:12px">تأكيد التغيير</button>
        </form>
    </div>
</div>

<div class="vd-modal-backdrop" id="appointmentModal">
    <div class="vd-modal" style="max-width:820px">
        <div class="vd-modal-head">
            <h3>إضافة موعد خاص</h3>
            <button type="button" class="vd-modal-close" data-modal-close><i data-lucide="x"></i></button>
        </div>
        <form method="POST" action="{{ route('vendor.appointments.store') }}" class="vd-modal-body">
            @csrf
            <div class="vd-grid two">
                <div class="form-group">
                    <label class="form-label">ربط بعميلة مسجلة</label>
                    <select name="vendor_client_id" class="form-select">
                        <option value="">بدون ربط</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}">{{ $client->name }} {{ $client->phone ? '- '.$client->phone : '' }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">المصدر</label>
                    <select name="source" class="form-select">
                        <option value="walk_in">زيارة مباشرة</option>
                        <option value="phone">هاتف</option>
                        <option value="instagram">Instagram</option>
                        <option value="referral">ترشيح</option>
                    </select>
                </div>
            </div>
            <div class="vd-grid two">
                <div class="form-group">
                    <label class="form-label">اسم العميلة</label>
                    <input type="text" name="client_name" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label">رقم الهاتف</label>
                    <input type="tel" name="client_phone" class="form-input">
                </div>
            </div>
            <div class="vd-grid two">
                <div class="form-group">
                    <label class="form-label">الخدمة</label>
                    <select name="service_name" class="form-select" required>
                        <option value="">اختاري خدمة</option>
                        @foreach($services as $service)
                            <option value="{{ $service->name_ar }}">{{ $service->name_ar }} · {{ number_format($service->pivot->price) }} جنيه</option>
                        @endforeach
                        <option value="خدمة خاصة">خدمة خاصة غير موجودة في الكتالوج</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">المبلغ</label>
                    <input type="number" name="price" class="form-input" min="0" value="0" required>
                </div>
            </div>
            <div class="vd-grid two">
                <div class="form-group">
                    <label class="form-label">الفني المسؤول</label>
                    <select name="vendor_staff_id" class="form-select">
                        <option value="">بدون فني محدد</option>
                        @foreach($staff as $member)
                            <option value="{{ $member->id }}">{{ $member->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">استخدام عضوية</label>
                    <select name="vendor_client_membership_id" class="form-select">
                        <option value="">بدون عضوية</option>
                        @foreach($memberships as $membership)
                            <option value="{{ $membership->id }}">{{ $membership->client?->name }} - {{ $membership->package?->name }} ({{ $membership->remaining_sessions }} متبقي)</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="vd-grid two">
                <div class="form-group">
                    <label class="form-label">بداية الموعد</label>
                    <input type="datetime-local" name="starts_at" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label">نهاية الموعد</label>
                    <input type="datetime-local" name="ends_at" class="form-input">
                    <span class="vd-hint">لو اتركت فارغة سيتم احتساب ساعة واحدة تلقائيًا.</span>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">ملاحظات داخلية</label>
                <textarea name="notes" class="form-input" rows="2" placeholder="أي تفاصيل تخص العميلة أو تجهيزات الموعد"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">حفظ الموعد</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var dragged = null;
    document.querySelectorAll('[data-appointment-id]').forEach(function (eventCard) {
        eventCard.addEventListener('dragstart', function () {
            dragged = {
                id: eventCard.dataset.appointmentId,
                startTime: eventCard.dataset.startTime || '10:00',
                endTime: eventCard.dataset.endTime || ''
            };
        });
    });

    document.querySelectorAll('[data-drop-date]').forEach(function (dayColumn) {
        dayColumn.addEventListener('dragover', function (event) { event.preventDefault(); });
        dayColumn.addEventListener('drop', function (event) {
            event.preventDefault();
            if (! dragged) return;

            var form = document.getElementById('rescheduleForm');
            var modal = document.getElementById('rescheduleModal');
            var date = dayColumn.dataset.dropDate;
            form.action = form.dataset.actionTemplate.replace('/0', '/' + dragged.id);
            document.getElementById('rescheduleStartsAt').value = date + 'T' + dragged.startTime;
            document.getElementById('rescheduleEndsAt').value = dragged.endTime ? date + 'T' + dragged.endTime : '';
            modal.classList.add('open');
        });
    });
});
</script>
@endpush
