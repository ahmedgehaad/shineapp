@extends('layouts.vendor')

@section('title', 'نقطة البيع والتحصيل')
@section('page_title', 'نقطة البيع والتحصيل')

@push('styles')
<style>
    .pos-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 18px;
    }

    .pos-summary-card {
        background: #fff;
        border: 1px solid rgba(122, 86, 55, .14);
        border-top: 3px solid #d5aa63;
        border-radius: 8px;
        padding: 16px;
        box-shadow: 0 12px 24px rgba(47, 34, 25, .04);
    }

    .pos-summary-card span {
        color: var(--muted);
        font-size: 13px;
        font-weight: 800;
    }

    .pos-summary-card strong {
        display: block;
        margin-top: 8px;
        font-size: 24px;
        color: var(--ink);
    }

    .pos-invoice-list {
        display: grid;
        gap: 12px;
        padding: 16px;
    }

    .pos-invoice {
        display: grid;
        grid-template-columns: 1.1fr .9fr .8fr .9fr;
        gap: 14px;
        align-items: center;
        border: 1px solid rgba(122, 86, 55, .14);
        border-radius: 8px;
        padding: 14px;
        background: #fffdfa;
    }

    .pos-invoice small,
    .pos-line small {
        display: block;
        margin-top: 5px;
        color: var(--muted);
    }

    .pos-amount {
        font-size: 18px;
        font-weight: 900;
        color: #6f4a24;
    }

    .pos-lines {
        display: grid;
        gap: 10px;
    }

    .pos-line {
        display: grid;
        grid-template-columns: 120px 1fr 1fr 1fr 1fr 90px 110px;
        gap: 10px;
        align-items: end;
        padding: 12px;
        border: 1px solid rgba(122, 86, 55, .12);
        border-radius: 8px;
        background: #fffdfa;
    }

    .pos-line-index {
        align-self: center;
        justify-self: center;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        display: grid;
        place-items: center;
        background: #f3eadf;
        color: #7a5637;
        font-weight: 900;
    }

    @media (max-width: 1100px) {
        .pos-summary,
        .pos-invoice,
        .pos-line {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
@php
    $salesCount = $sales->total();
    $pageRevenue = $sales->sum('total_amount');
    $paidCount = $sales->where('payment_status', 'paid')->count();
@endphp

<div class="vd-page-head">
    <div>
        <h1>نقطة البيع والتحصيل</h1>
        <p>إصدار فواتير الخدمات والمنتجات، تسجيل الخصومات، اختيار طريقة الدفع، وخصم المخزون تلقائيًا عند البيع.</p>
    </div>
    <button class="btn btn-primary" data-modal-target="#posSaleModal">
        <i data-lucide="receipt"></i>
        فاتورة جديدة
    </button>
</div>

<div class="pos-summary">
    <div class="pos-summary-card">
        <span>فواتير مسجلة</span>
        <strong>{{ number_format($salesCount) }}</strong>
    </div>
    <div class="pos-summary-card">
        <span>إجمالي الصفحة الحالية</span>
        <strong>{{ number_format($pageRevenue) }} جنيه</strong>
    </div>
    <div class="pos-summary-card">
        <span>فواتير مدفوعة</span>
        <strong>{{ number_format($paidCount) }}</strong>
    </div>
</div>

<div class="vd-card">
    <div class="vd-card-head">
        <div>
            <h3>آخر الفواتير</h3>
            <p class="vd-hint">كل فاتورة مرتبطة بالعميلة، طريقة الدفع، بنود البيع، وتأثيرها على المخزون.</p>
        </div>
    </div>

    <div class="pos-invoice-list">
        @forelse($sales as $sale)
            <div class="pos-invoice">
                <div>
                    <strong>{{ $sale->invoice_number }}</strong>
                    <small>{{ $sale->sold_at?->format('Y-m-d H:i') }}</small>
                </div>
                <div>
                    <strong>{{ $sale->client?->name ?? $sale->customer_name ?? 'عميلة بدون ملف' }}</strong>
                    <small>{{ $sale->customer_phone ?: 'لا يوجد هاتف' }}</small>
                </div>
                <div>
                    <span class="pos-amount">{{ number_format($sale->total_amount) }} جنيه</span>
                    <small>{{ $sale->payment_method }}{{ $sale->secondary_payment_method ? ' + '.$sale->secondary_payment_method.' ('.number_format($sale->secondary_paid_amount).' جنيه)' : '' }} · {{ $sale->payment_status }}</small>
                    <small>ضريبة {{ number_format($sale->tax_amount) }} · مسترد {{ number_format($sale->refund_amount) }}</small>
                </div>
                <div>
                    <strong>البنود</strong>
                    <small>{{ $sale->items->pluck('name')->take(3)->join('، ') ?: 'لا توجد بنود' }}</small>
                    @if($sale->payment_status !== 'refunded')
                        <button class="btn btn-outline btn-sm" data-modal-target="#refundModal{{ $sale->id }}" style="margin-top:8px">Refund</button>
                    @endif
                </div>
            </div>
            <div class="vd-modal-backdrop" id="refundModal{{ $sale->id }}">
                <div class="vd-modal" style="max-width:520px">
                    <div class="vd-modal-head"><h3>تسجيل استرداد</h3><button type="button" class="vd-modal-close" data-modal-close><i data-lucide="x"></i></button></div>
                    <form method="POST" action="{{ route('vendor.pos.refund', $sale) }}" class="vd-modal-body">
                        @csrf
                        <div class="form-group"><label class="form-label">مبلغ الاسترداد</label><input type="number" name="refund_amount" class="form-input" min="1" max="{{ $sale->total_amount }}" value="{{ $sale->total_amount }}" required></div>
                        <div class="form-group"><label class="form-label">سبب الاسترداد</label><textarea name="refund_reason" class="form-input" rows="2"></textarea></div>
                        <button class="btn btn-primary">حفظ الاسترداد</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="vd-empty">
                <i data-lucide="receipt-text"></i>
                <h3>لا توجد فواتير بعد</h3>
                <p>ابدئي بإصدار أول فاتورة لخدمة أو منتج من داخل الصالون.</p>
                <button class="btn btn-primary" data-modal-target="#posSaleModal">إصدار فاتورة</button>
            </div>
        @endforelse
    </div>

    <div style="padding:14px">{{ $sales->links() }}</div>
</div>

<div class="vd-modal-backdrop" id="posSaleModal">
    <div class="vd-modal" style="max-width:980px">
        <div class="vd-modal-head">
            <h3>فاتورة جديدة</h3>
            <button type="button" class="vd-modal-close" data-modal-close><i data-lucide="x"></i></button>
        </div>
        <form method="POST" action="{{ route('vendor.pos.store') }}" class="vd-modal-body">
            @csrf
            <div class="vd-grid three">
                <div class="form-group">
                    <label class="form-label">العميلة</label>
                    <select name="vendor_client_id" class="form-select">
                        <option value="">عميلة بدون ملف</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}">{{ $client->name }} - {{ $client->phone }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">اسم مؤقت</label>
                    <input name="customer_name" class="form-input" placeholder="استخدميه لو العميلة غير مسجلة">
                </div>
                <div class="form-group">
                    <label class="form-label">هاتف مؤقت</label>
                    <input name="customer_phone" class="form-input" placeholder="رقم التواصل">
                </div>
            </div>

            <div class="vd-grid two">
                <div class="form-group">
                    <label class="form-label">طريقة الدفع</label>
                    <select name="payment_method" class="form-select">
                        <option value="cash">كاش</option>
                        <option value="card">بطاقة</option>
                        <option value="wallet">محفظة</option>
                        <option value="instapay">InstaPay</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">قيمة الخصم</label>
                    <input type="number" name="discount_amount" class="form-input" min="0" value="0">
                </div>
                <div class="form-group">
                    <label class="form-label">طريقة دفع ثانية</label>
                    <select name="secondary_payment_method" class="form-select">
                        <option value="">بدون تقسيم دفع</option>
                        <option value="cash">كاش</option>
                        <option value="card">بطاقة</option>
                        <option value="wallet">محفظة</option>
                        <option value="instapay">InstaPay</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">المبلغ على الطريقة الثانية</label>
                    <input type="number" name="secondary_paid_amount" class="form-input" min="0" value="0">
                </div>
            </div>

            <div class="vd-card-head" style="padding-inline:0">
                <div>
                    <h3>بنود الفاتورة</h3>
                    <p class="vd-hint">اختاري خدمة أو منتج، وحددي الفني عند الحاجة لحساب الأداء والعمولة.</p>
                </div>
            </div>

            <div class="pos-lines">
                @for($i = 0; $i < 4; $i++)
                    <div class="pos-line">
                        <div class="pos-line-index">{{ $i + 1 }}</div>
                        <div class="form-group">
                            <label class="form-label">النوع</label>
                            <select name="items[{{ $i }}][type]" class="form-select">
                                <option value="service">خدمة</option>
                                <option value="product">منتج</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">الخدمة</label>
                            <select name="items[{{ $i }}][service_id]" class="form-select">
                                <option value="">بدون خدمة</option>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}">{{ $service->name_ar }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">المنتج</label>
                            <select name="items[{{ $i }}][vendor_inventory_id]" class="form-select">
                                <option value="">بدون منتج</option>
                                @foreach($inventory as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }} ({{ $item->quantity }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">الفني</label>
                            <select name="items[{{ $i }}][vendor_staff_id]" class="form-select">
                                <option value="">بدون فني</option>
                                @foreach($staff as $member)
                                    <option value="{{ $member->id }}">{{ $member->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">الكمية</label>
                            <input type="number" name="items[{{ $i }}][quantity]" class="form-input" min="1" value="{{ $i === 0 ? 1 : '' }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">السعر</label>
                            <input type="number" name="items[{{ $i }}][unit_price]" class="form-input" min="0" value="{{ $i === 0 ? 0 : '' }}">
                        </div>
                        <div class="form-group" style="grid-column: 2 / -1">
                            <label class="form-label">اسم البند عند الحاجة</label>
                            <input name="items[{{ $i }}][name]" class="form-input" placeholder="مثال: خدمة إضافية أو منتج غير مسجل">
                        </div>
                    </div>
                @endfor
            </div>

            <div class="form-group">
                <label class="form-label">ملاحظات داخلية</label>
                <textarea name="notes" class="form-input" rows="2" placeholder="أي تفاصيل تخص الفاتورة أو طريقة التحصيل"></textarea>
            </div>

            <button class="btn btn-primary">إصدار الفاتورة</button>
        </form>
    </div>
</div>
@endsection
