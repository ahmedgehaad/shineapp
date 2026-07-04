@extends('layouts.admin')

@section('title', 'إعدادات النظام')
@section('page_title', 'إعدادات النظام')

@push('styles')
<style>
    .settings-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 16px;
        margin-bottom: 18px;
    }

    .settings-head h1 {
        margin: 0 0 6px;
        font-size: 1.55rem;
        font-weight: 900;
    }

    .settings-head p {
        margin: 0;
        color: var(--admin-muted);
        line-height: 1.7;
        max-width: 760px;
    }

    .settings-summary {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 16px;
    }

    .settings-summary-card {
        background: #fff;
        border: 1px solid var(--admin-line);
        border-top: 3px solid var(--admin-accent);
        border-radius: 8px;
        padding: 14px;
        box-shadow: 0 10px 22px rgba(65,48,37,.045);
    }

    .settings-summary-card span {
        display: block;
        color: var(--admin-muted);
        font-size: .75rem;
        font-weight: 900;
        margin-bottom: 6px;
    }

    .settings-summary-card strong {
        font-size: 1.35rem;
        font-weight: 900;
    }

    .settings-layout {
        display: grid;
        grid-template-columns: 260px minmax(0, 1fr);
        gap: 16px;
        align-items: start;
    }

    .settings-index {
        position: sticky;
        top: 92px;
        background: #fff;
        border: 1px solid var(--admin-line);
        border-radius: 8px;
        overflow: hidden;
    }

    .settings-index a {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 14px;
        color: var(--admin-text);
        text-decoration: none;
        border-bottom: 1px solid var(--admin-line);
        font-weight: 900;
        font-size: .86rem;
    }

    .settings-index a:last-child {
        border-bottom: 0;
    }

    .settings-index a:hover {
        background: #fffaf2;
        color: #7a5637;
    }

    .settings-index i {
        width: 17px;
        height: 17px;
        color: var(--admin-accent);
    }

    .setting-group {
        margin-bottom: 16px;
    }

    .setting-group-head {
        display: flex;
        justify-content: space-between;
        gap: 14px;
        align-items: center;
        padding: 16px 18px;
        background: #fffaf5;
        border-bottom: 1px solid var(--admin-line);
    }

    .setting-group-title {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .setting-group-title i {
        width: 34px;
        height: 34px;
        padding: 8px;
        border-radius: 8px;
        background: #f4eadb;
        color: #8a6635;
        border: 1px solid #ead8bd;
    }

    .setting-group-title h3 {
        margin: 0 0 4px;
        font-size: 1rem;
        font-weight: 900;
    }

    .setting-group-title p {
        margin: 0;
        color: var(--admin-muted);
        font-size: .82rem;
        line-height: 1.5;
    }

    .setting-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
        padding: 18px;
    }

    .setting-field {
        border: 1px solid var(--admin-line);
        border-radius: 8px;
        padding: 13px;
        background: #fff;
    }

    .setting-field.full {
        grid-column: 1 / -1;
    }

    .setting-field .form-label {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 8px;
    }

    .setting-help {
        margin: 8px 0 0;
        color: var(--admin-muted);
        font-size: .76rem;
        line-height: 1.55;
    }

    .setting-switch {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        min-height: 46px;
    }

    .setting-switch input {
        width: 44px;
        height: 24px;
        accent-color: var(--admin-accent);
    }

    .settings-actions {
        position: sticky;
        bottom: 0;
        z-index: 10;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding: 14px;
        background: rgba(247, 243, 238, .92);
        border-top: 1px solid var(--admin-line);
        backdrop-filter: blur(10px);
    }

    @media (max-width: 1100px) {
        .settings-layout {
            grid-template-columns: 1fr;
        }

        .settings-index {
            position: static;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .settings-summary {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 720px) {
        .settings-head,
        .setting-group-head {
            align-items: stretch;
            flex-direction: column;
        }

        .setting-grid,
        .settings-index,
        .settings-summary {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
@php
    $settingsCount = collect($schema)->sum(fn ($group) => count($group['settings']));
    $enabledCount = collect($schema)->flatMap(fn ($group) => $group['settings'])
        ->filter(fn ($setting, $key) => ($setting['type'] ?? 'text') === 'boolean' && ($values[$key] ?? $setting['default'] ?? '0') === '1')
        ->count();
@endphp

<div class="settings-head">
    <div>
        <h1>إعدادات النظام</h1>
        <p>تحكم مركزي في قواعد تشغيل المنصة: الحجز، العمولة، التسويات، الموافقات، التسويق، الإشعارات، والأمان.</p>
    </div>
    <button class="btn btn-primary" form="adminSettingsForm">
        <i data-lucide="save"></i>
        حفظ الإعدادات
    </button>
</div>

<div class="settings-summary">
    <div class="settings-summary-card"><span>مجموع الإعدادات</span><strong>{{ $settingsCount }}</strong></div>
    <div class="settings-summary-card"><span>أقسام التحكم</span><strong>{{ count($schema) }}</strong></div>
    <div class="settings-summary-card"><span>ميزات مفعلة</span><strong>{{ $enabledCount }}</strong></div>
    <div class="settings-summary-card"><span>آخر تحديث</span><strong>{{ now()->format('H:i') }}</strong></div>
</div>

<form method="POST" action="{{ route('admin.settings.update') }}" id="adminSettingsForm">
    @csrf
    @method('PUT')

    <div class="settings-layout">
        <aside class="settings-index">
            @foreach($schema as $group)
                <a href="#settings-{{ $group['key'] }}">
                    <i data-lucide="{{ $group['icon'] }}"></i>
                    {{ $group['title'] }}
                </a>
            @endforeach
        </aside>

        <div>
            @foreach($schema as $group)
                <section class="admin-card setting-group" id="settings-{{ $group['key'] }}">
                    <div class="setting-group-head">
                        <div class="setting-group-title">
                            <i data-lucide="{{ $group['icon'] }}"></i>
                            <div>
                                <h3>{{ $group['title'] }}</h3>
                                <p>{{ $group['description'] }}</p>
                            </div>
                        </div>
                        <span class="admin-status muted">{{ count($group['settings']) }} إعدادات</span>
                    </div>

                    <div class="setting-grid">
                        @foreach($group['settings'] as $key => $setting)
                            @php
                                $type = $setting['type'] ?? 'text';
                                $value = old("settings.$key", $values[$key] ?? $setting['default'] ?? '');
                                $isFull = in_array($type, ['textarea'], true);
                            @endphp

                            <div class="setting-field {{ $isFull ? 'full' : '' }}">
                                @if($type === 'boolean')
                                    <label class="setting-switch">
                                        <span>
                                            <strong>{{ $setting['label'] }}</strong>
                                            @if(! empty($setting['help']))
                                                <p class="setting-help">{{ $setting['help'] }}</p>
                                            @endif
                                        </span>
                                        <input type="checkbox" name="settings[{{ $key }}]" value="1" @checked((string) $value === '1')>
                                    </label>
                                @else
                                    <label class="form-label" for="setting-{{ $key }}">{{ $setting['label'] }}</label>

                                    @if($type === 'select')
                                        <select class="form-select" id="setting-{{ $key }}" name="settings[{{ $key }}]">
                                            @foreach($setting['options'] as $optionValue => $optionLabel)
                                                <option value="{{ $optionValue }}" @selected((string) $value === (string) $optionValue)>{{ $optionLabel }}</option>
                                            @endforeach
                                        </select>
                                    @elseif($type === 'textarea')
                                        <textarea class="form-input" id="setting-{{ $key }}" name="settings[{{ $key }}]" rows="3">{{ $value }}</textarea>
                                    @else
                                        <input class="form-input" id="setting-{{ $key }}" type="{{ $type }}" name="settings[{{ $key }}]" value="{{ $value }}">
                                    @endif

                                    @if(! empty($setting['help']))
                                        <p class="setting-help">{{ $setting['help'] }}</p>
                                    @endif
                                @endif
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>
    </div>

    <div class="settings-actions">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline">العودة للوحة الإدارة</a>
        <button class="btn btn-primary">
            <i data-lucide="save"></i>
            حفظ كل الإعدادات
        </button>
    </div>
</form>
@endsection
