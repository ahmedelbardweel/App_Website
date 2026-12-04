@extends('layouts.admin')

@php
    $isEn = app()->getLocale() === 'en';
@endphp

@section('title', $isEn ? 'App Stats' : 'إحصائيات التطبيق')

@section('content')
<div class="supabase-page" data-supabase-panel data-endpoint="{{ route('admin.supabase.data') }}">
    <div class="admin-hero-bar supabase-bar">
        <div class="supabase-bar-controls">
            <div class="segmented supabase-segmented" role="group" aria-label="{{ $isEn ? 'Recent period' : 'فترة السجلات الجديدة' }}">
                <button type="button" data-supabase-days-btn="7">{{ $isEn ? '7 days' : '٧ أيام' }}</button>
                <button type="button" class="selected" data-supabase-days-btn="30" aria-pressed="true">{{ $isEn ? '30 days' : '٣٠ يومًا' }}</button>
                <button type="button" data-supabase-days-btn="90">{{ $isEn ? '90 days' : '٩٠ يومًا' }}</button>
            </div>
            <input type="hidden" value="30" data-supabase-days>

            <div class="supabase-search-wrap">
                <x-icon name="search" variant="linear" size="15" />
                <input
                    id="table-search"
                    class="supabase-search-input"
                    type="search"
                    data-table-search
                    placeholder="{{ $isEn ? 'Search metrics...' : 'ابحث في الإحصائيات...' }}"
                    aria-label="{{ $isEn ? 'Search metrics' : 'ابحث في الإحصائيات' }}"
                >
            </div>
        </div>

        <div class="admin-hero-actions">
            <span class="subtle-tag" data-supabase-status>{{ $isEn ? 'Checking…' : 'جارٍ الفحص…' }}</span>
            <button type="button" class="ds-btn ds-btn--secondary ds-btn--compact" data-supabase-refresh>
                <x-icon name="database" size="15" />
                <span>{{ $isEn ? 'Refresh' : 'إعادة الفحص' }}</span>
            </button>
        </div>
    </div>

    <div class="supabase-cards-grid" data-supabase-cards aria-live="polite">
        @for($i = 0; $i < 8; $i++)
            <article class="metric-card metric-card--skeleton" aria-hidden="true">
                <div class="metric-card-top">
                    <span class="skeleton-line skeleton-line--sm"></span>
                    <span class="icon-box icon-box--xs"></span>
                </div>
                <div class="metric-card-bottom">
                    <span class="skeleton-line skeleton-line--lg"></span>
                    <span class="skeleton-line skeleton-line--md"></span>
                </div>
            </article>
        @endfor
    </div>

    <div class="supabase-footer-meta">
        <span class="muted" data-supabase-message>{{ $isEn ? 'Loading accessible table metrics…' : 'جارٍ تحميل إحصائيات الجداول المتاحة…' }}</span>
        <span class="muted" data-supabase-checked></span>
    </div>
</div>
@endsection
