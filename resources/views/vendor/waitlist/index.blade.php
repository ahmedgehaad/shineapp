@extends('layouts.vendor')

@section('title', 'قائمة الانتظار')
@section('page_title', 'قائمة الانتظار')

@push('styles')
<style>
    .waitlist-board {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 320px;
        gap: 16px;
        align-items: start;
    }

    .waitlist-list {
        display: grid;
        gap: 12px;
        padding: 16px;
    }

    .waitlist-item {
        display: grid;
        grid-template-columns: 1.2fr 1fr .8fr 180px;
        gap: 14px;
        align-items: center;
        padding: 14px;
        border: 1px solid rgba(122, 86, 55, .14);
        border-radius: 8px;
        background: #fffdfa;
    }

    .waitlist-item small {
        display: block;
        margin-top: 5px;
        color: var(--muted);
    }

    .waitlist-priority {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #f3eadf;
        color: #6f4a24;
        font-weight: 900;
    }

    .waitlist-actions {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 8px;
    }

    .waitlist-side {
        display: grid;
        gap: 12px;
    }

    .waitlist-tip {
        padding: 16px;
        border-radius: 8px;
        border: 1px solid rgba(213, 170, 99, .38);
        background: #fffaf2;
    }

    .waitlist-tip strong {
        display: block;
        margin-bottom: 6px;
    }

    @media (max-width: 1100px) {
        .waitlist-board,
        .waitlist-item {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
@php
    $statusLabels = [
        'waiting' => 'في الانتظار',
        'offered' => 'تم إرسال عرض',
        'booked' => 'تم الحجز',
        'expired' => 'انتهت المهلة',
        'cancelled' => 'ملغاة',
    ];
    $activeEntries = $entries->whereIn('status', ['waiting', 'offered'])->count();
@endphp

<div class="vd-page-head">
    <div>
        <h1>قائمة الانتظار</h1>
        <p>استخدميها لتعويض المواعيد الملغاة بسرعة، مع أولوية واضحة وتفضيلات وقت لكل عميلة.</p>
    </div>
    <button class="btn btn-primary" data-modal-target="#waitlistModal">
        <i data-lucide="list-plus"></i>
        إضافة عميلة
    </button>
</div>

<div class="waitlist-board">
    <div class="vd-card">
        <div class="vd-card-head">
            <div>
                <h3>العميلات المنتظرات</h3>
                <p class="vd-hint">عند توفر موعد، حددي الحالة إلى “تم إرسال عرض” ثم “تم الحجز” بعد التأكيد.</p>
            </div>
            <span class="vd-chip">{{ number_format($entries->total()) }} طلب</span>
        </div>

        <div class="waitlist-list">
            @forelse($entries as $entry)
                <div class="waitlist-item">
                    <div>
                        <strong>{{ $entry->customer_name }}</strong>
                        <small>{{ $entry->customer_phone }}</small>
                    </div>
                    <div>
                        <strong>{{ $entry->service?->name_ar ?: 'أي خدمة مناسبة' }}</strong>
                        <small>{{ $entry->preferred_date?->format('Y-m-d') ?: 'بدون تاريخ محدد' }} {{ $entry->preferred_from }}</small>
                    </div>
                    <div>
                        <span class="waitlist-priority">{{ $entry->priority }}</span>
                        <small>الأولوية</small>
                    </div>
                    <form method="POST" action="{{ route('vendor.waitlist.update', $entry) }}" class="waitlist-actions">
                        @csrf
                        @method('PATCH')
                        <select name="status" class="form-select">
                            @foreach($statusLabels as $value => $label)
                                <option value="{{ $value }}" @selected($entry->status === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <button class="btn btn-outline btn-sm">تحديث</button>
                    </form>
                </div>
            @empty
                <div class="vd-empty">
                    <i data-lucide="list-plus"></i>
                    <h3>لا توجد عميلات في قائمة الانتظار</h3>
                    <p>أضيفي عميلة مهتمة بموعد قريب ليقترحها النظام عند وجود إلغاء.</p>
                    <button class="btn btn-primary" data-modal-target="#waitlistModal">إضافة عميلة</button>
                </div>
            @endforelse
        </div>

        <div style="padding:14px">{{ $entries->links() }}</div>
    </div>

    <div class="waitlist-side">
        <div class="waitlist-tip">
            <strong>{{ number_format($activeEntries) }} طلب نشط</strong>
            <p class="vd-hint">الطلبات النشطة هي “في الانتظار” أو “تم إرسال عرض”. استخدميها أولًا عند إلغاء موعد اليوم.</p>
        </div>
        <div class="waitlist-tip">
            <strong>طريقة الاستخدام</strong>
            <p class="vd-hint">سجلي الخدمة المفضلة، تاريخ مناسب، وأولوية من 1 إلى 5. كلما قل الرقم زادت الأولوية التشغيلية.</p>
        </div>
    </div>
</div>

<div class="vd-modal-backdrop" id="waitlistModal">
    <div class="vd-modal">
        <div class="vd-modal-head">
            <h3>إضافة عميلة لقائمة الانتظار</h3>
            <button type="button" class="vd-modal-close" data-modal-close><i data-lucide="x"></i></button>
        </div>
        <form method="POST" action="{{ route('vendor.waitlist.store') }}" class="vd-modal-body">
            @csrf
            <div class="vd-grid two">
                <div class="form-group">
                    <label class="form-label">ملف العميلة</label>
                    <select name="vendor_client_id" class="form-select">
                        <option value="">بدون ملف سابق</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}">{{ $client->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">الخدمة المطلوبة</label>
                    <select name="service_id" class="form-select">
                        <option value="">أي خدمة مناسبة</option>
                        @foreach($services as $service)
                            <option value="{{ $service->id }}">{{ $service->name_ar }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="vd-grid two">
                <div class="form-group">
                    <label class="form-label">اسم العميلة</label>
                    <input name="customer_name" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label">رقم الهاتف</label>
                    <input name="customer_phone" class="form-input" required>
                </div>
            </div>

            <div class="vd-grid two">
                <div class="form-group">
                    <label class="form-label">تاريخ مناسب</label>
                    <input type="date" name="preferred_date" class="form-input">
                </div>
                <div class="form-group">
                    <label class="form-label">الأولوية</label>
                    <input type="number" name="priority" class="form-input" min="1" max="5" value="3">
                </div>
                <div class="form-group">
                    <label class="form-label">من</label>
                    <input type="time" name="preferred_from" class="form-input">
                </div>
                <div class="form-group">
                    <label class="form-label">إلى</label>
                    <input type="time" name="preferred_to" class="form-input">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">ملاحظات</label>
                <textarea name="notes" class="form-input" rows="2" placeholder="تفضيلات، مناسبة خاصة، أو بدائل مقبولة"></textarea>
            </div>

            <button class="btn btn-primary">إضافة لقائمة الانتظار</button>
        </form>
    </div>
</div>
@endsection
