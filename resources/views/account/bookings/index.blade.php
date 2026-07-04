@extends('layouts.app')
@section('title', 'حجوزاتي | Shine Shop')

@section('content')
<section class="block" style="padding-top:40px">
    <div class="wrap">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px">
            <h1 style="font-size:1.4rem;font-weight:800">حجوزاتي</h1>
            <a href="{{ route('experts.index') }}" class="btn btn-primary btn-sm">حجز جديد</a>
        </div>

        <div class="tabs-nav" data-tabs="bk" style="margin-bottom:24px">
            <button class="tab-btn active" data-tab="upcoming">القادمة ({{ $upcoming->count() }})</button>
            <button class="tab-btn" data-tab="completed">المكتملة ({{ $completed->count() }})</button>
            <button class="tab-btn" data-tab="cancelled">الملغاة ({{ $cancelled->count() }})</button>
        </div>

        <div class="tab-panel active" data-panel="upcoming">
            @forelse($upcoming as $booking)
                @include('account.bookings._card', ['booking' => $booking, 'statusClass' => 'upcoming', 'statusLabel' => 'قادم'])
            @empty
                <x-empty-state icon="calendar" title="لا توجد حجوزات قادمة" message="ابحثي عن خبيرة واحجزي جلستك الأولى." :action-url="route('experts.index')" action-label="تصفحي الخبيرات" />
            @endforelse
        </div>

        <div class="tab-panel" data-panel="completed">
            @forelse($completed as $booking)
                @include('account.bookings._card', ['booking' => $booking, 'statusClass' => 'completed', 'statusLabel' => 'مكتمل'])
            @empty
                <x-empty-state icon="check-circle" title="لا توجد حجوزات مكتملة" />
            @endforelse
        </div>

        <div class="tab-panel" data-panel="cancelled">
            @forelse($cancelled as $booking)
                @include('account.bookings._card', ['booking' => $booking, 'statusClass' => 'cancelled', 'statusLabel' => 'ملغى'])
            @empty
                <x-empty-state icon="calendar-x" title="لا توجد حجوزات ملغاة" />
            @endforelse
        </div>
    </div>
</section>
@endsection
