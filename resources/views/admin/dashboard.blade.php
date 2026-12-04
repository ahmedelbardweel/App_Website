@extends('layouts.admin')

@php
    $isEn = app()->getLocale() === 'en';
    $periods = $isEn
        ? [7 => '7 days', 30 => '30 days', 90 => '90 days']
        : [7 => '٧ أيام', 30 => '٣٠ يومًا', 90 => '٩٠ يومًا'];

    $metrics = [
        [
            'label' => $isEn ? 'Unique Visitors' : 'الزوار الفريدون',
            'value' => number_format($stats['visitors']),
            'icon' => 'users',
            'note' => $isEn ? 'Distinct browsers in period' : 'متصفحات مميزة خلال الفترة',
        ],
        [
            'label' => $isEn ? 'Page Views' : 'مشاهدات الصفحة',
            'value' => number_format($stats['views']),
            'icon' => 'eye',
            'note' => $isEn ? 'Includes repeat visits' : 'تشمل الزيارات المتكررة',
        ],
        [
            'label' => $isEn ? 'Download Clicks' : 'نقرات التنزيل',
            'value' => number_format($stats['clicks']),
            'icon' => 'download',
            'note' => $isEn ? 'Store redirects from website' : 'انتقالات إلى صفحات المتاجر',
        ],
        [
            'label' => $isEn ? 'Conversion Rate' : 'معدل التحويل',
            'value' => $stats['conversion'].'%',
            'icon' => 'chart',
            'note' => $isEn ? 'Visitors who clicked download' : 'زوار نقروا على رابط التنزيل',
        ],
    ];

    $max = max(1, collect($stats['series'])->max('views'), collect($stats['series'])->max('clicks'));
    $divisor = max(1, $days - 1);
    $points = collect($stats['series'])->map(fn ($r, $i) => round($i * 700 / $divisor, 2).','.round(190 - $r['views'] / $max * 170, 2))->implode(' ');
    $clickPoints = collect($stats['series'])->map(fn ($r, $i) => round($i * 700 / $divisor, 2).','.round(190 - $r['clicks'] / $max * 170, 2))->implode(' ');

    $deviceLabels = $isEn
        ? ['mobile' => 'Mobile', 'desktop' => 'Desktop', 'tablet' => 'Tablet']
        : ['mobile' => 'هاتف محمول', 'desktop' => 'حاسوب', 'tablet' => 'جهاز لوحي'];
@endphp

@section('title', $isEn ? 'Overview' : 'نظرة عامة')
@section('body_class', 'admin-body--dashboard')

@section('content')
<div class="dashboard-bento">
    <div class="admin-hero-bar dashboard-hero">
        <div class="segmented" aria-label="{{ $isEn ? 'Time range' : 'الفترة الزمنية' }}">
            @foreach($periods as $value => $label)
                <a href="{{ route('admin.dashboard', ['days' => $value]) }}" @class(['selected' => $days === $value]) @if($days === $value) aria-current="true" @endif>
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <a class="ds-btn ds-btn--secondary ds-btn--compact" href="{{ route('admin.export', ['days' => $days]) }}">
            <x-icon name="download" size="15" />
            <span>{{ $isEn ? 'Export CSV' : 'تصدير CSV' }}</span>
        </a>
    </div>

    <div class="metric-grid dashboard-metrics">
        @foreach($metrics as $metric)
            <article class="metric-card">
                <div class="metric-card-top">
                    <span class="metric-label">{{ $metric['label'] }}</span>
                    <span class="icon-box icon-box--xs">
                        <x-icon :name="$metric['icon']" variant="linear" size="16" />
                    </span>
                </div>
                <div class="metric-card-bottom">
                    <strong class="metric-value"><span dir="ltr">{{ $metric['value'] }}</span></strong>
                    <small class="metric-note">{{ $metric['note'] }}</small>
                </div>
            </article>
        @endforeach
    </div>

    <div class="dashboard-main-grid">
        <section class="panel bento-card traffic-panel" data-traffic-card>
            <div class="panel-heading">
                <div>
                    <h2>{{ $isEn ? 'Website Traffic' : 'حركة الزيارات' }}</h2>
                    <p>{{ $isEn ? 'Daily views and download clicks' : 'المشاهدات ونقرات التنزيل يوميًا' }} · <span dir="ltr">{{ config('app.timezone') }}</span></p>
                </div>

                <div class="panel-heading-actions">
                    <span class="subtle-tag">
                        {{ number_format($stats['sessions']) }} {{ $isEn ? 'sessions' : 'جلسة' }}
                    </span>
                    <div class="mini-tabs" role="tablist" aria-label="{{ $isEn ? 'Traffic view' : 'طريقة العرض' }}">
                        <button type="button" class="is-active" data-traffic-tab="chart" role="tab" aria-selected="true">
                            {{ $isEn ? 'Chart' : 'الرسم' }}
                        </button>
                        <button type="button" data-traffic-tab="table" role="tab" aria-selected="false">
                            {{ $isEn ? 'Daily' : 'يومي' }}
                        </button>
                    </div>
                </div>
            </div>

            <div class="traffic-view" data-traffic-pane="chart">
                <div class="chart-legend">
                    <span><i class="legend-views"></i>{{ $isEn ? 'Page views' : 'المشاهدات' }}</span>
                    <span><i class="legend-clicks"></i>{{ $isEn ? 'Download clicks' : 'نقرات التنزيل' }}</span>
                </div>

                <div class="traffic-chart" role="img" aria-label="{{ $isEn ? 'Traffic chart of daily views and clicks' : 'رسم بياني للمشاهدات ونقرات التنزيل اليومية' }}">
                    <div class="chart-grid-lines" dir="ltr">
                        <span>{{ number_format($max) }}</span>
                        <span>{{ number_format((int) ceil($max / 2)) }}</span>
                        <span>0</span>
                    </div>
                    <svg viewBox="0 0 700 200" preserveAspectRatio="none" aria-hidden="true">
                        <defs>
                            <linearGradient id="chart-fill" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" style="stop-color:var(--primary);stop-opacity:0.20" />
                                <stop offset="100%" style="stop-color:var(--primary);stop-opacity:0" />
                            </linearGradient>
                        </defs>
                        <line x1="0" y1="20" x2="700" y2="20" stroke="var(--divider)" stroke-width="1" vector-effect="non-scaling-stroke" />
                        <line x1="0" y1="105" x2="700" y2="105" stroke="var(--divider)" stroke-width="1" stroke-dasharray="4 4" vector-effect="non-scaling-stroke" />
                        <line x1="0" y1="190" x2="700" y2="190" stroke="var(--divider)" stroke-width="1" vector-effect="non-scaling-stroke" />
                        <polygon points="0,190 {{ $points }} 700,190" fill="url(#chart-fill)" />
                        <polyline points="{{ $points }}" fill="none" stroke="var(--primary)" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round" vector-effect="non-scaling-stroke" />
                        <polyline points="{{ $clickPoints }}" fill="none" stroke="var(--text-muted)" stroke-width="2" stroke-dasharray="6 5" vector-effect="non-scaling-stroke" />
                    </svg>
                    @if(! $stats['views'] && ! $stats['clicks'])
                        <div class="chart-empty">
                            <span>{{ $isEn ? 'Waiting for first visit' : 'بانتظار أول زيارة' }}</span>
                            <small>{{ $isEn ? 'Traffic data appears here automatically.' : 'ستظهر البيانات هنا تلقائيًا عند وصول الزوار.' }}</small>
                        </div>
                    @endif
                </div>

                <div class="chart-dates" dir="ltr">
                    <span>{{ $stats['series'][0]['date'] }}</span>
                    <span>{{ end($stats['series'])['date'] }}</span>
                </div>
            </div>

            <div class="traffic-table-pane bento-scroll" data-traffic-pane="table" hidden>
                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th>{{ $isEn ? 'Date' : 'التاريخ' }}</th>
                                <th>{{ $isEn ? 'Views' : 'المشاهدات' }}</th>
                                <th>{{ $isEn ? 'Clicks' : 'النقرات' }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(array_reverse($stats['series']) as $row)
                                <tr>
                                    <td dir="ltr">{{ $row['date'] }}</td>
                                    <td dir="ltr"><strong>{{ number_format($row['views']) }}</strong></td>
                                    <td dir="ltr">{{ number_format($row['clicks']) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <section class="panel bento-card platforms-panel">
            <div class="panel-heading">
                <div>
                    <h2>{{ $isEn ? 'Download Destinations' : 'وجهات التنزيل' }}</h2>
                    <p>{{ $isEn ? 'Store clicks in period' : 'نقرات المتاجر خلال الفترة' }}</p>
                </div>
                <a href="{{ route('admin.content') }}#section-downloads" class="text-link">
                    <span>{{ $isEn ? 'Manage' : 'إدارة الروابط' }}</span>
                    <x-icon name="external" size="13" />
                </a>
            </div>

            <div class="platform-list">
                @foreach([['apple', 'App Store', 'apple'], ['google', 'Google Play', 'google-play'], ['android_apk', $isEn ? 'Android APK' : 'أندرويد مباشر APK', 'android']] as [$platform, $label, $iconName])
                    @php
                        $count = $stats[$platform] ?? 0;
                        $pct = $stats['clicks'] ? round(($count / $stats['clicks']) * 100) : 0;
                    @endphp
                    <div class="platform-row">
                        <div class="platform-row-head">
                            <span class="platform-label" lang="en">
                                <x-icon :name="$iconName" variant="brand" size="15" />
                                <span>{{ $label }}</span>
                            </span>
                            <span class="platform-count" dir="ltr">
                                <strong>{{ number_format($count) }}</strong>
                                <small>({{ $pct }}%)</small>
                            </span>
                        </div>
                        <div class="progress-track">
                            <span style="width: {{ $pct }}%"></span>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="info-box info-box--compact">
                <x-icon name="info" size="15" />
                <p>{{ $isEn ? 'Outbound store clicks only; excludes admin sessions and bots.' : 'نقرات انتقال للمتجر فقط، مع استبعاد جلسات الإدارة والروبوتات.' }}</p>
            </div>
        </section>
    </div>

    <div class="dashboard-bottom-grid">
        <section class="panel bento-card">
            <div class="panel-heading">
                <div>
                    <h2>{{ $isEn ? 'Visitor Devices' : 'أجهزة الزوار' }}</h2>
                    <p>{{ $isEn ? 'By device category' : 'حسب نوع الجهاز' }}</p>
                </div>
                <span class="icon-box icon-box--xs">
                    <x-icon name="phone" variant="linear" size="16" />
                </span>
            </div>

            <div class="bento-scroll">
                @forelse($stats['devices'] as $device)
                    <div class="stat-list-row">
                        <span>{{ $deviceLabels[$device->device] ?? $device->device }}</span>
                        <span class="stat-pill" dir="ltr">{{ number_format($device->total) }}</span>
                    </div>
                @empty
                    <p class="empty-state">{{ $isEn ? 'Appears after first visit.' : 'تظهر أنواع الأجهزة بعد أول زيارة.' }}</p>
                @endforelse
            </div>
        </section>

        <section class="panel bento-card">
            <div class="panel-heading">
                <div>
                    <h2>{{ $isEn ? 'Traffic Sources' : 'مصادر الزيارات' }}</h2>
                    <p>{{ $isEn ? 'Top referrers' : 'أبرز المصادر المحيلة' }}</p>
                </div>
                <span class="icon-box icon-box--xs">
                    <x-icon name="external" variant="linear" size="16" />
                </span>
            </div>

            <div class="bento-scroll">
                @forelse($stats['referrers'] as $source)
                    <div class="stat-list-row">
                        <span dir="auto">{{ $source->referrer ?: ($isEn ? 'Direct / Unknown' : 'مباشر / غير معروف') }}</span>
                        <span class="stat-pill" dir="ltr">{{ number_format($source->total) }}</span>
                    </div>
                @empty
                    <p class="empty-state">{{ $isEn ? 'No referring sources yet.' : 'لم تُسجّل مصادر زيارات بعد.' }}</p>
                @endforelse
            </div>
        </section>

        <section class="panel bento-card campaign-panel">
            <div class="panel-heading">
                <div>
                    <h2>{{ $isEn ? 'Marketing Campaigns' : 'الحملات التسويقية' }}</h2>
                    <p>{{ $isEn ? 'Auto-captured UTM visits' : 'زيارات UTM الملتقطة تلقائيًا' }}</p>
                </div>
                <span class="icon-box icon-box--xs">
                    <x-icon name="chart" variant="linear" size="16" />
                </span>
            </div>

            <div class="bento-scroll">
                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th>{{ $isEn ? 'Source' : 'المصدر' }}</th>
                                <th>{{ $isEn ? 'Medium' : 'الوسيط' }}</th>
                                <th>{{ $isEn ? 'Campaign' : 'الحملة' }}</th>
                                <th>{{ $isEn ? 'Views' : 'المشاهدات' }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($stats['campaigns'] as $campaign)
                                <tr>
                                    <td dir="ltr">{{ $campaign->utm_source }}</td>
                                    <td dir="ltr">{{ $campaign->utm_medium ?: '—' }}</td>
                                    <td dir="ltr">{{ $campaign->utm_campaign ?: '—' }}</td>
                                    <td dir="ltr"><strong>{{ number_format($campaign->total) }}</strong></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="empty-state">{{ $isEn ? 'No campaign visits in this period.' : 'لا توجد زيارات من حملات خلال هذه الفترة.' }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection
