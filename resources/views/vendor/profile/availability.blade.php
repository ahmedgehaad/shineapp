@extends('layouts.vendor')
@section('page_title', 'المواعيد المتاحة')

@push('styles')
<style>
    .availability-shell{display:grid;grid-template-columns:360px 1fr;gap:18px;align-items:start}
    .availability-form{position:sticky;top:86px}
    .availability-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:14px}
    .availability-stat{background:#fff;border:1px solid var(--cream-deep);border-radius:8px;padding:13px}
    .availability-stat span{display:block;font-size:.72rem;color:var(--ink-muted);font-weight:800;margin-bottom:4px}
    .availability-stat strong{font-size:1.15rem;font-weight:900}
    .mini-calendar{display:grid;grid-template-columns:repeat(7,1fr);gap:8px}
    .mini-day{border:1px solid var(--cream-deep);border-radius:8px;background:#fff;padding:10px;min-height:112px}
    .mini-day.today{border-color:var(--gold);background:#fffaf1}
    .mini-day-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:8px}
    .mini-day-name{font-size:.72rem;color:var(--ink-muted);font-weight:900}
    .mini-day-date{font-size:1.05rem;font-weight:900}
    .mini-day-metrics{display:grid;gap:5px}
    .mini-pill{display:flex;align-items:center;justify-content:space-between;gap:6px;border-radius:7px;padding:5px 7px;font-size:.72rem;font-weight:800}
    .mini-pill.available{background:rgba(42,123,46,.1);color:var(--success)}
    .mini-pill.reserved{background:rgba(184,145,90,.15);color:var(--gold)}
    .mini-pill.private{background:rgba(199,123,123,.12);color:var(--rose-deep)}
    .slot-day{display:grid;grid-template-columns:180px 1fr;gap:14px;border-bottom:1px solid var(--cream-deep);padding:16px 18px}
    .slot-day:last-child{border-bottom:0}
    .slot-date strong{display:block;font-size:.98rem;font-weight:900}
    .slot-date span{font-size:.78rem;color:var(--ink-muted)}
    .slot-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:10px}
    .slot-card{border:1px solid var(--cream-deep);border-radius:8px;background:#fff;padding:11px;display:flex;align-items:center;justify-content:space-between;gap:8px}
    .slot-card.available{background:#fbfaf7}
    .slot-card.reserved{background:rgba(184,145,90,.08);border-color:rgba(184,145,90,.28)}
    .slot-card.blocked{background:var(--cream-deep)}
    .slot-time{font-size:.92rem;font-weight:900}
    .slot-meta{font-size:.72rem;color:var(--ink-muted);margin-top:2px}
    .slot-remove{width:28px;height:28px;border:1px solid var(--cream-deep);border-radius:8px;background:#fff;cursor:pointer;display:grid;place-items:center;color:var(--ink-muted)}
    .weekday-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:8px;margin-top:8px}
    .weekday-option{border:1px solid var(--cream-deep);border-radius:8px;background:#fff;padding:9px;text-align:center;font-size:.78rem;font-weight:900;color:var(--ink);cursor:pointer}
    .weekday-option input{display:none}
    .weekday-option:has(input:checked){background:#fff4df;border-color:var(--gold);color:#6f4a24;box-shadow:inset 0 0 0 1px rgba(213,170,99,.35)}
    @media(max-width:1100px){.availability-shell{grid-template-columns:1fr}.availability-form{position:static}.mini-calendar{grid-template-columns:repeat(2,1fr)}}
    @media(max-width:640px){.availability-stats,.mini-calendar,.slot-day,.weekday-grid{grid-template-columns:1fr}.slot-day{gap:8px}.slot-grid{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
<div class="availability-stats">
    <div class="availability-stat"><span>المواعيد المفتوحة</span><strong>{{ $stats['available'] }}</strong></div>
    <div class="availability-stat"><span>مواعيد محجوزة من العملاء</span><strong>{{ $stats['reserved'] }}</strong></div>
    <div class="availability-stat"><span>أقرب موعد متاح</span><strong>{{ $stats['next']?->starts_at->translatedFormat('j F H:i') ?? 'لا يوجد' }}</strong></div>
</div>

<div class="availability-shell">
    <div class="availability-form">
        <div class="vd-card">
            <div class="vd-card-head">
                <div>
                    <h3>فتح مواعيد للعملاء</h3>
                    <p class="vd-hint">هذه الأوقات ستظهر للعميلات أثناء الحجز على الموقع.</p>
                </div>
                <i data-lucide="calendar-plus" style="width:19px;height:19px;stroke:var(--gold)"></i>
            </div>
            <div class="vd-card-body">
                <form method="POST" action="{{ route('vendor.availability.store') }}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">اليوم</label>
                        <input type="date" name="date" class="form-input" min="{{ now()->addDay()->toDateString() }}" value="{{ old('date', now()->addDay()->toDateString()) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">أيام التكرار الأسبوعي</label>
                        <div class="weekday-grid">
                            @foreach([0 => 'السبت', 1 => 'الأحد', 2 => 'الاثنين', 3 => 'الثلاثاء', 4 => 'الأربعاء', 5 => 'الخميس', 6 => 'الجمعة'] as $value => $label)
                                <label class="weekday-option">
                                    <input type="checkbox" name="weekdays[]" value="{{ $value }}" @checked(in_array($value, old('weekdays', [])))>
                                    {{ $label }}
                                </label>
                            @endforeach
                        </div>
                        <div class="vd-hint" style="margin-top:8px">اتركيها فارغة لو عايزة تفتحي اليوم المحدد فقط.</div>
                    </div>
                    <div class="form-row">
                        <div class="form-group"><label class="form-label">من</label><input type="time" name="start_time" class="form-input" value="{{ old('start_time', '10:00') }}" required></div>
                        <div class="form-group"><label class="form-label">إلى</label><input type="time" name="end_time" class="form-input" value="{{ old('end_time', '20:00') }}" required></div>
                    </div>
                    <div class="form-row">
                        <div class="form-group"><label class="form-label">مدة الموعد بالدقائق</label><input type="number" name="slot_duration" class="form-input" min="15" step="15" value="{{ old('slot_duration', $defaultDuration) }}" required></div>
                        <div class="form-group"><label class="form-label">فاصل بين المواعيد</label><input type="number" name="buffer_minutes" class="form-input" min="0" step="5" value="{{ old('buffer_minutes', $defaultBuffer) }}" required></div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">عدد أسابيع التكرار</label>
                        <select name="repeat_weeks" class="form-select">
                            @foreach([1, 2, 3, 4, 6, 8] as $weeks)
                                <option value="{{ $weeks }}" @selected((int) old('repeat_weeks', 1) === $weeks)>{{ $weeks }} {{ $weeks === 1 ? 'أسبوع' : 'أسابيع' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">نوع الموعد</label>
                        <select name="delivery_method" class="form-select">
                            <option value="both" @selected(old('delivery_method') === 'both')>منزلي + داخل الصالون</option>
                            <option value="home" @selected(old('delivery_method') === 'home')>منزلي فقط</option>
                            <option value="salon" @selected(old('delivery_method') === 'salon')>داخل الصالون فقط</option>
                        </select>
                    </div>
                    <div class="vd-hint" style="margin-bottom:14px">سيتم تقسيم النافذة الزمنية إلى مواعيد منفصلة، وأي وقت متداخل مع حجز Shine أو موعد خاص سيتم تجاهله تلقائيًا.</div>
                    <button type="submit" class="btn btn-primary btn-full"><i data-lucide="plus"></i> فتح المواعيد</button>
                </form>
            </div>
        </div>
    </div>

    <div>
        <div class="vd-card">
            <div class="vd-card-head"><h3>تقويم التشغيل خلال 14 يوم</h3><span style="font-size:.78rem;color:var(--ink-muted)">متاح، محجوز، وخاص</span></div>
            <div class="vd-card-body">
                <div class="mini-calendar">
                    @foreach($calendarDays as $day)
                        <div class="mini-day {{ $day['date']->isToday() ? 'today' : '' }}">
                            <div class="mini-day-head">
                                <span class="mini-day-name">{{ $day['date']->translatedFormat('D') }}</span>
                                <span class="mini-day-date">{{ $day['date']->format('d') }}</span>
                            </div>
                            <div class="mini-day-metrics">
                                <span class="mini-pill available">متاح <b>{{ $day['available'] }}</b></span>
                                <span class="mini-pill reserved">Shine <b>{{ $day['reserved'] }}</b></span>
                                <span class="mini-pill private">خاص <b>{{ $day['private'] }}</b></span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="vd-card">
            <div class="vd-card-head"><h3>قائمة المواعيد</h3><span style="font-size:.78rem;color:var(--ink-muted)">يمكن حذف الموعد طالما لم يتم حجزه</span></div>
            <div style="padding:0">
                @forelse($slots as $date => $daySlots)
                    <div class="slot-day">
                        <div class="slot-date">
                            <strong>{{ \Carbon\Carbon::parse($date)->translatedFormat('l') }}</strong>
                            <span>{{ \Carbon\Carbon::parse($date)->translatedFormat('j F Y') }} · {{ $daySlots->count() }} موعد</span>
                        </div>
                        <div class="slot-grid">
                            @foreach($daySlots as $slot)
                                <div class="slot-card {{ $slot->status }}">
                                    <div>
                                        <div class="slot-time">{{ $slot->starts_at->format('H:i') }} - {{ $slot->ends_at->format('H:i') }}</div>
                                        <div class="slot-meta">
                                            {{ match($slot->delivery_method) { 'home' => 'منزلي فقط', 'salon' => 'داخل الصالون فقط', default => 'منزلي + صالون' } }}
                                            · {{ match($slot->status) { 'reserved' => 'محجوز', 'blocked' => 'محظور', default => 'متاح' } }}
                                        </div>
                                    </div>
                                    @if($slot->status === 'available')
                                        <form method="POST" action="{{ route('vendor.availability.destroy', $slot) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="slot-remove" title="حذف الموعد"><i data-lucide="x" style="width:15px;height:15px"></i></button>
                                        </form>
                                    @else
                                        <span class="status-chip {{ $slot->status === 'reserved' ? 'confirmed' : 'cancelled' }}">{{ $slot->status === 'reserved' ? 'محجوز' : 'مغلق' }}</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <div class="vd-empty">
                        <i data-lucide="calendar-clock"></i>
                        <h3>لا توجد مواعيد مفتوحة</h3>
                        <p>افتحي مواعيد الأسبوع القادم حتى تظهر للعميلات أثناء الحجز.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
