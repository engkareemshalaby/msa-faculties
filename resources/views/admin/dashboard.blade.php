@extends('layouts.admin')

@section('title', __('cms.nav.dashboard'))
@section('page_title', $isExecutiveView ? __('cms.dashboard.executive_title') : __('cms.dashboard.faculty_title', ['faculty' => $currentFaculty?->translated('name')]))
@section('page_subtitle', __('cms.dashboard.welcome', ['name' => auth()->user()->name]))

@section('page_actions')
    <form method="GET" action="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2">
        <select name="range" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="30d" @selected($overview['range'] === '30d')>{{ __('cms.dashboard.last_30_days') }}</option>
            <option value="90d" @selected($overview['range'] === '90d')>{{ __('cms.dashboard.last_90_days') }}</option>
            <option value="12m" @selected($overview['range'] === '12m')>{{ __('cms.dashboard.last_12_months') }}</option>
            <option value="all" @selected($overview['range'] === 'all')>{{ __('cms.dashboard.all_time') }}</option>
        </select>
    </form>
    @if(auth()->user()->hasPermission('news.create'))
        <x-ui.button variant="secondary" size="sm" :href="route('admin.news.create')" icon="plus">{{ __('cms.nav.news') }}</x-ui.button>
    @endif
    @if(auth()->user()->hasPermission('pages.create'))
        <x-ui.button variant="primary" size="sm" :href="route('admin.pages.create')" icon="plus">{{ __('cms.nav.pages') }}</x-ui.button>
    @endif
@endsection

@section('content')
@php($kpis = $overview['kpis'])

{{-- Compact Actionable KPI Row --}}
<div class="row g-3 mb-4">
    @if($isExecutiveView)
    <div class="col-6 col-md-4 col-xl-2">
        <x-ui.kpi-card :label="__('cms.dashboard.total_faculties')" :value="$kpis['faculties']" icon="faculties" :href="route('admin.faculties.index')" />
    </div>
    @endif
    <div class="col-6 col-md-4 col-xl-2">
        <x-ui.kpi-card :label="__('cms.dashboard.total_pages')" :value="$kpis['pages']" icon="pages" :meta="'+'.$kpis['period_delta']['pages'].' '.__('cms.dashboard.date_range')" :href="route('admin.pages.index')" />
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <x-ui.kpi-card :label="__('cms.dashboard.total_news')" :value="$kpis['news']" icon="news" :meta="'+'.$kpis['period_delta']['news'].' '.__('cms.dashboard.date_range')" :href="route('admin.news.index')" />
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <x-ui.kpi-card :label="__('cms.dashboard.total_events')" :value="$kpis['events']" icon="events" :meta="'+'.$kpis['period_delta']['events'].' '.__('cms.dashboard.date_range')" :href="route('admin.events.index')" />
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <x-ui.kpi-card :label="__('cms.dashboard.total_programs')" :value="$kpis['programs']" icon="programs" :href="route('admin.programs.index')" />
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <x-ui.kpi-card :label="__('cms.dashboard.pending_reviews')" :value="$kpis['pending_reviews']" icon="clock" :accent="$kpis['pending_reviews'] > 0" :href="route('admin.news.index', ['status' => 'pending_review'])" />
    </div>
</div>

{{-- Primary Charts Row (Controlled 280px heights, horizontal bars for comparisons) --}}
<div class="row g-3 mb-4">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header">
                <h2 class="card-title">
                    <x-ui.icon name="analytics" class="msa-icon text-muted" />
                    <span>{{ __('cms.dashboard.publishing_trend') }}</span>
                </h2>
                <span class="small text-muted">{{ __('cms.nav.pages') }} &middot; {{ __('cms.nav.news') }} &middot; {{ __('cms.nav.events') }}</span>
            </div>
            <div class="card-body">
                <div class="msa-chart-box">
                    <canvas id="msaTrendChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header">
                <h2 class="card-title">
                    <x-ui.icon name="faculties" class="msa-icon text-muted" />
                    <span>{{ $isExecutiveView ? __('cms.dashboard.faculty_comparison') : __('cms.dashboard.content_distribution') }}</span>
                </h2>
                @if(auth()->user()->hasPermission('analytics.view'))
                    <a href="{{ route('admin.analytics.index') }}" class="small fw-medium">{{ __('cms.ui.view_all') }}</a>
                @endif
            </div>
            <div class="card-body">
                <div class="msa-chart-box">
                    <canvas id="{{ $isExecutiveView ? 'msaFacultyCompareChart' : 'msaDistributionBarChart' }}"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Actionable Editorial Queues: Awaiting Approval + Recently Updated --}}
<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header">
                <h2 class="card-title">
                    <x-ui.icon name="clock" class="msa-icon text-muted" />
                    <span>{{ __('cms.ui.awaiting_approval') }}</span>
                </h2>
                <x-ui.status-badge status="pending_review" :label="(string) $kpis['pending_reviews']" />
            </div>
            <div class="card-body p-0">
                @if($overview['pendingItems']->isEmpty())
                    <x-ui.empty-state icon="check" :title="__('cms.ui.no_pending_approvals')" subtitle="" class="py-4" />
                @else
                    <div class="list-group list-group-flush">
                        @foreach($overview['pendingItems'] as $item)
                            <div class="list-group-item px-3 py-2 d-flex align-items-center justify-content-between gap-2 bg-transparent">
                                <div class="min-w-0">
                                    <div class="fw-semibold small text-truncate">{{ $item['title'] }}</div>
                                    <div class="text-muted" style="font-size:0.74rem;">
                                        <span class="msa-faculty-chip me-1">{{ $item['faculty'] }}</span>
                                        {{ $item['type'] }} &middot; {{ $item['updated_at']?->diffForHumans() }}
                                    </div>
                                </div>
                                <x-ui.button variant="secondary" size="sm" :href="$item['url']">{{ __('cms.ui.review') }}</x-ui.button>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header">
                <h2 class="card-title">
                    <x-ui.icon name="edit" class="msa-icon text-muted" />
                    <span>{{ __('cms.ui.recently_updated') }}</span>
                </h2>
            </div>
            <div class="card-body p-0">
                @if($overview['recentlyUpdated']->isEmpty())
                    <x-ui.empty-state icon="pages" class="py-4" />
                @else
                    <div class="list-group list-group-flush">
                        @foreach($overview['recentlyUpdated'] as $item)
                            <a href="{{ $item['url'] }}" class="list-group-item list-group-item-action px-3 py-2 d-flex align-items-center justify-content-between gap-2 bg-transparent">
                                <div class="min-w-0">
                                    <div class="fw-semibold small text-truncate text-body">{{ $item['title'] }}</div>
                                    <div class="text-muted" style="font-size:0.74rem;">
                                        <span class="msa-faculty-chip me-1">{{ $item['faculty'] }}</span>
                                        {{ $item['type'] }} &middot; {{ $item['updated_at']?->diffForHumans() }}
                                    </div>
                                </div>
                                <x-ui.status-badge :status="$item['status']" />
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Bottom Row: Activity Feed + Upcoming Events + Integrations & Website Analytics Status --}}
<div class="row g-3">
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header">
                <h2 class="card-title">
                    <x-ui.icon name="activity" class="msa-icon text-muted" />
                    <span>{{ __('cms.dashboard.recent_activity') }}</span>
                </h2>
                @if(auth()->user()->hasPermission('activity_logs.view'))
                    <a href="{{ route('admin.activity-logs.index') }}" class="small fw-medium">{{ __('cms.ui.view_all') }}</a>
                @endif
            </div>
            <div class="card-body p-0">
                @if($overview['recentActivity']->isEmpty())
                    <x-ui.empty-state icon="activity" class="py-4" />
                @else
                    <div class="list-group list-group-flush">
                        @foreach($overview['recentActivity']->take(6) as $log)
                            <div class="list-group-item px-3 py-2 d-flex justify-content-between align-items-start gap-2 bg-transparent">
                                <div class="min-w-0">
                                    <div class="small fw-semibold text-truncate">{{ $log->user?->name ?? 'System' }}</div>
                                    <div class="text-muted text-truncate" style="font-size:0.74rem;">{{ $log->description ?: $log->action }}</div>
                                </div>
                                <span class="text-muted text-nowrap" style="font-size:0.72rem;">{{ $log->created_at?->diffForHumans() }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <h2 class="card-title">
                    <x-ui.icon name="events" class="msa-icon text-muted" />
                    <span>{{ __('cms.dashboard.upcoming_events') }}</span>
                </h2>
                <a href="{{ route('admin.events.index') }}" class="small fw-medium">{{ __('cms.ui.view_all') }}</a>
            </div>
            <div class="card-body p-0">
                @if($overview['upcomingEvents']->isEmpty())
                    <x-ui.empty-state icon="events" class="py-4" />
                @else
                    <div class="list-group list-group-flush">
                        @foreach($overview['upcomingEvents'] as $event)
                            <a href="{{ route('admin.events.edit', $event) }}" class="list-group-item list-group-item-action px-3 py-2 d-flex justify-content-between align-items-center gap-2 bg-transparent">
                                <div class="min-w-0">
                                    <div class="small fw-semibold text-truncate text-body">{{ $event->translated('title') }}</div>
                                    <div class="text-muted" style="font-size:0.74rem;">
                                        {{ $event->faculty?->code }} &middot; {{ $event->starts_at?->format('d M Y, H:i') }}
                                    </div>
                                </div>
                                <x-ui.status-badge :status="$event->status" />
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-3">
        <div class="card h-100">
            <div class="card-header">
                <h2 class="card-title">
                    <x-ui.icon name="plug" class="msa-icon text-muted" />
                    <span>{{ __('cms.ui.website_analytics') }}</span>
                </h2>
            </div>
            <div class="card-body d-flex flex-column justify-content-between gap-3">
                <div class="p-3 rounded border bg-body-tertiary small text-muted">
                    {{ __('cms.ui.website_analytics_disconnected') }}
                </div>
                <div class="d-flex flex-column gap-2">
                    @foreach($overview['integrations'] as $item)
                        <div class="d-flex align-items-center justify-content-between small">
                            <span class="text-truncate pe-2">{{ $item['label'] }}</span>
                            <x-ui.status-badge :status="$item['is_configured'] ? 'configured' : 'draft'" :label="$item['is_configured'] ? __('cms.status.configured') : __('cms.status.not_configured')" />
                        </div>
                    @endforeach
                </div>
                @if(auth()->user()->hasPermission('analytics.manage_settings'))
                    <x-ui.button variant="secondary" size="sm" :href="route('admin.analytics.index')" class="w-100">{{ __('cms.nav.analytics') }}</x-ui.button>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (!window.Chart) return;
    const gridColor = 'rgba(148, 163, 184, 0.16)';
    const textColor = '#64748B';

    const trendEl = document.getElementById('msaTrendChart');
    if (trendEl) {
        new window.Chart(trendEl, {
            type: 'line',
            data: {
                labels: @json($overview['trend']['labels']),
                datasets: [
                    { label: @json(__('cms.nav.news')), data: @json($overview['trend']['news']), borderColor: '#0B172A', backgroundColor: 'rgba(11, 23, 42, 0.08)', tension: 0.3, fill: true, borderWidth: 2, pointRadius: 3 },
                    { label: @json(__('cms.nav.events')), data: @json($overview['trend']['events']), borderColor: '#C5A56D', backgroundColor: 'rgba(197, 165, 109, 0.1)', tension: 0.3, fill: false, borderWidth: 2, pointRadius: 3 },
                    { label: @json(__('cms.nav.pages')), data: @json($overview['trend']['pages']), borderColor: '#475569', tension: 0.3, fill: false, borderWidth: 2, borderDash: [4, 4], pointRadius: 2.5 }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, usePointStyle: true, color: textColor } } },
                scales: {
                    x: { grid: { display: false }, ticks: { color: textColor } },
                    y: { beginAtZero: true, grid: { color: gridColor }, ticks: { precision: 0, color: textColor } }
                }
            }
        });
    }

    const facEl = document.getElementById('msaFacultyCompareChart');
    if (facEl) {
        const faculties = @json($facultyChartData);
        new window.Chart(facEl, {
            type: 'bar',
            data: {
                labels: faculties.map(f => f.name),
                datasets: [
                    { label: @json(__('cms.nav.pages')), data: faculties.map(f => f.pages), backgroundColor: '#0B172A', borderRadius: 4 },
                    { label: @json(__('cms.nav.news')), data: faculties.map(f => f.news), backgroundColor: '#C5A56D', borderRadius: 4 },
                    { label: @json(__('cms.nav.events')), data: faculties.map(f => f.events), backgroundColor: '#64748B', borderRadius: 4 },
                    { label: @json(__('cms.nav.programs')), data: faculties.map(f => f.programs), backgroundColor: '#1F3048', borderRadius: 4 },
                ]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, usePointStyle: true, color: textColor } } },
                scales: {
                    x: { stacked: true, beginAtZero: true, grid: { color: gridColor }, ticks: { precision: 0, color: textColor } },
                    y: { stacked: true, grid: { display: false }, ticks: { color: textColor } }
                }
            }
        });
    }

    const distEl = document.getElementById('msaDistributionBarChart');
    if (distEl) {
        new window.Chart(distEl, {
            type: 'bar',
            data: {
                labels: @json($overview['distribution']['labels']),
                datasets: [{
                    data: @json($overview['distribution']['values']),
                    backgroundColor: ['#0B172A', '#1F3048', '#C5A56D', '#475569', '#94A3B8'],
                    borderRadius: 6,
                    barThickness: 22
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { beginAtZero: true, grid: { color: gridColor }, ticks: { precision: 0, color: textColor } },
                    y: { grid: { display: false }, ticks: { color: textColor } }
                }
            }
        });
    }
});
</script>
@endpush
