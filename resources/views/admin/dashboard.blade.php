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
        <a href="{{ route('admin.news.create') }}" class="btn btn-sm btn-gold">
            <i class="fa-solid fa-plus me-1"></i>{{ __('cms.nav.news') }}
        </a>
    @endif
    @if(auth()->user()->hasPermission('pages.create'))
        <a href="{{ route('admin.pages.create') }}" class="btn btn-sm btn-primary">
            <i class="fa-solid fa-layer-group me-1"></i>{{ __('cms.nav.pages') }}
        </a>
    @endif
@endsection

@section('content')
@php($kpis = $overview['kpis'])

{{-- KPI Row --}}
<div class="row g-3 mb-4">
    @if($isExecutiveView)
    <div class="col-6 col-md-4 col-xl-2">
        <div class="msa-kpi-card h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="msa-kpi-value" data-msa-counter="{{ $kpis['faculties'] }}">{{ $kpis['faculties'] }}</div>
                    <div class="msa-kpi-label">{{ __('cms.dashboard.total_faculties') }}</div>
                </div>
                <span class="msa-kpi-icon"><i class="fa-solid fa-building-columns"></i></span>
            </div>
        </div>
    </div>
    @endif
    <div class="col-6 col-md-4 col-xl-2">
        <div class="msa-kpi-card h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="msa-kpi-value" data-msa-counter="{{ $kpis['pages'] }}">{{ $kpis['pages'] }}</div>
                    <div class="msa-kpi-label">{{ __('cms.dashboard.total_pages') }}</div>
                </div>
                <span class="msa-kpi-icon"><i class="fa-solid fa-layer-group"></i></span>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="msa-kpi-card h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="msa-kpi-value" data-msa-counter="{{ $kpis['news'] }}">{{ $kpis['news'] }}</div>
                    <div class="msa-kpi-label">{{ __('cms.dashboard.total_news') }}</div>
                </div>
                <span class="msa-kpi-icon"><i class="fa-solid fa-newspaper"></i></span>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="msa-kpi-card h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="msa-kpi-value" data-msa-counter="{{ $kpis['events'] }}">{{ $kpis['events'] }}</div>
                    <div class="msa-kpi-label">{{ __('cms.dashboard.total_events') }}</div>
                </div>
                <span class="msa-kpi-icon"><i class="fa-solid fa-calendar-days"></i></span>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="msa-kpi-card h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="msa-kpi-value" data-msa-counter="{{ $kpis['programs'] }}">{{ $kpis['programs'] }}</div>
                    <div class="msa-kpi-label">{{ __('cms.dashboard.total_programs') }}</div>
                </div>
                <span class="msa-kpi-icon"><i class="fa-solid fa-graduation-cap"></i></span>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="msa-kpi-card h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="msa-kpi-value" data-msa-counter="{{ $kpis['pending_reviews'] }}">{{ $kpis['pending_reviews'] }}</div>
                    <div class="msa-kpi-label">{{ __('cms.dashboard.pending_reviews') }}</div>
                </div>
                <span class="msa-kpi-icon"><i class="fa-solid fa-hourglass-half"></i></span>
            </div>
        </div>
    </div>
</div>

{{-- Charts Row --}}
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title"><i class="fa-solid fa-chart-line me-2 text-warning"></i>{{ __('cms.dashboard.publishing_trend') }}</h3>
                <span class="badge text-bg-light border small">{{ __('cms.nav.pages') }} / {{ __('cms.nav.news') }} / {{ __('cms.nav.events') }}</span>
            </div>
            <div class="card-body">
                <canvas id="msaTrendChart" height="110"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <h3 class="card-title"><i class="fa-solid fa-chart-pie me-2 text-warning"></i>{{ __('cms.dashboard.content_distribution') }}</h3>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="msaDistributionChart" height="220"></canvas>
            </div>
        </div>
    </div>
</div>

@if($isExecutiveView && $overview['facultyComparison']->count() > 0)
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title"><i class="fa-solid fa-chart-column me-2 text-warning"></i>{{ __('cms.dashboard.faculty_comparison') }}</h3>
        <a href="{{ route('admin.analytics.index') }}" class="btn btn-sm btn-outline-primary">{{ __('cms.nav.analytics') }}</a>
    </div>
    <div class="card-body">
        <canvas id="msaFacultyBarChart" height="80"></canvas>
    </div>
</div>
@endif

{{-- Activity, Upcoming Events & External Analytics Honest Status --}}
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title"><i class="fa-solid fa-clock-rotate-left me-2 text-warning"></i>{{ __('cms.dashboard.recent_activity') }}</h3>
                @if(auth()->user()->hasPermission('activity_logs.view'))
                    <a href="{{ route('admin.activity-logs.index') }}" class="btn btn-sm btn-outline-secondary">{{ __('cms.actions.view') }}</a>
                @endif
            </div>
            <div class="card-body p-0">
                @if($overview['recentActivity']->isEmpty())
                    <div class="msa-empty-state py-4">
                        <div class="msa-empty-icon"><i class="fa-regular fa-clock"></i></div>
                        <p class="mb-0 small">{{ __('cms.empty.title') }}</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table msa-table table-hover">
                            <tbody>
                                @foreach($overview['recentActivity'] as $log)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold small">{{ $log->user?->name ?? 'System' }}</div>
                                            <div class="text-muted" style="font-size:0.75rem;">{{ $log->description ?: $log->action }}</div>
                                        </td>
                                        <td><span class="badge text-bg-light border small">{{ $log->action }}</span></td>
                                        <td class="text-muted small text-end text-nowrap">{{ $log->created_at?->diffForHumans() }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title"><i class="fa-solid fa-calendar-check me-2 text-warning"></i>{{ __('cms.dashboard.upcoming_events') }}</h3>
                <a href="{{ route('admin.events.index') }}" class="btn btn-sm btn-outline-secondary">{{ __('cms.actions.view') }}</a>
            </div>
            <div class="card-body p-0">
                @if($overview['upcomingEvents']->isEmpty())
                    <div class="p-4 text-center text-muted small">{{ __('cms.empty.title') }}</div>
                @else
                    <ul class="list-group list-group-flush">
                        @foreach($overview['upcomingEvents'] as $event)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div class="pe-2">
                                    <div class="fw-semibold small">{{ $event->translated('title') }}</div>
                                    <div class="text-muted" style="font-size:0.75rem;">
                                        {{ $event->faculty?->translated('short_name') }} &middot; {{ $event->starts_at?->format('d M Y, H:i') }}
                                    </div>
                                </div>
                                <span class="badge badge-status-{{ $event->status }} small">{{ __('cms.status.'.$event->status) }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title"><i class="fa-solid fa-plug me-2 text-warning"></i>{{ __('cms.dashboard.external_analytics_title') }}</h3>
                @if(auth()->user()->hasPermission('analytics.manage_settings'))
                    <a href="{{ route('admin.analytics.index') }}" class="btn btn-sm btn-outline-primary">{{ __('cms.nav.settings') }}</a>
                @endif
            </div>
            <div class="card-body">
                <p class="small text-muted mb-3">{{ __('cms.dashboard.external_analytics_note') }}</p>
                <div class="d-flex flex-wrap gap-2">
                    @foreach($overview['integrations'] as $item)
                        <span class="badge {{ $item['is_configured'] ? 'badge-status-published' : 'badge-status-draft' }} py-2 px-2">
                            {{ $item['label'] }}:
                            {{ $item['is_configured'] ? __('cms.status.configured') : __('cms.status.not_configured') }}
                        </span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (!window.Chart) return;

    const trendCtx = document.getElementById('msaTrendChart');
    if (trendCtx) {
        new window.Chart(trendCtx, {
            type: 'line',
            data: {
                labels: @json($overview['trend']['labels']),
                datasets: [
                    {
                        label: @json(__('cms.nav.news')),
                        data: @json($overview['trend']['news']),
                        borderColor: '#0B1F3A',
                        backgroundColor: 'rgba(11, 31, 58, 0.12)',
                        tension: 0.35,
                        fill: true,
                    },
                    {
                        label: @json(__('cms.nav.events')),
                        data: @json($overview['trend']['events']),
                        borderColor: '#C8A45D',
                        backgroundColor: 'rgba(200, 164, 93, 0.16)',
                        tension: 0.35,
                        fill: true,
                    },
                    {
                        label: @json(__('cms.nav.pages')),
                        data: @json($overview['trend']['pages']),
                        borderColor: '#3B82F6',
                        backgroundColor: 'rgba(59, 130, 246, 0.08)',
                        tension: 0.35,
                        fill: false,
                    }
                ]
            },
            options: { responsive: true, plugins: { legend: { position: 'bottom' } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
        });
    }

    const distCtx = document.getElementById('msaDistributionChart');
    if (distCtx) {
        new window.Chart(distCtx, {
            type: 'doughnut',
            data: {
                labels: @json($overview['distribution']['labels']),
                datasets: [{
                    data: @json($overview['distribution']['values']),
                    backgroundColor: ['#0B1F3A', '#C8A45D', '#2563EB', '#059669', '#64748B'],
                    borderWidth: 0
                }]
            },
            options: { responsive: true, cutout: '65%', plugins: { legend: { position: 'bottom' } } }
        });
    }

    const facCtx = document.getElementById('msaFacultyBarChart');
    if (facCtx) {
        const faculties = @json($overview['facultyComparison']->map(fn($f) => ['name' => $f->code, 'pages' => $f->pages_count, 'news' => $f->news_count, 'events' => $f->events_count, 'programs' => $f->academic_programs_count])->values());
        new window.Chart(facCtx, {
            type: 'bar',
            data: {
                labels: faculties.map(f => f.name),
                datasets: [
                    { label: @json(__('cms.nav.pages')), data: faculties.map(f => f.pages), backgroundColor: '#0B1F3A' },
                    { label: @json(__('cms.nav.news')), data: faculties.map(f => f.news), backgroundColor: '#C8A45D' },
                    { label: @json(__('cms.nav.events')), data: faculties.map(f => f.events), backgroundColor: '#3B82F6' },
                    { label: @json(__('cms.nav.programs')), data: faculties.map(f => f.programs), backgroundColor: '#10B981' },
                ]
            },
            options: { responsive: true, plugins: { legend: { position: 'bottom' } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
        });
    }
});
</script>
@endpush
