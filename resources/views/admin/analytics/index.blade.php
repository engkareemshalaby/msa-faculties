@extends('layouts.admin')

@section('title', __('cms.nav.analytics'))
@section('page_title', __('cms.nav.analytics'))
@section('page_subtitle', __('cms.modules.analytics_subtitle'))
@section('breadcrumbs') / {{ __('cms.nav.analytics') }} @endsection

@section('page_actions')
    <form method="GET" action="{{ route('admin.analytics.index') }}" class="d-flex flex-wrap gap-2">
        @if(auth()->user()->hasGlobalAccess())
            <select name="faculty_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">{{ __('cms.app.all_faculties') }}</option>
                @foreach($accessibleFaculties as $fac)
                    <option value="{{ $fac->id }}" @selected($filterFacultyId === $fac->id)>{{ $fac->translated('name') }}</option>
                @endforeach
            </select>
        @endif
        <select name="range" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="30d" @selected($overview['range'] === '30d')>{{ __('cms.dashboard.last_30_days') }}</option>
            <option value="90d" @selected($overview['range'] === '90d')>{{ __('cms.dashboard.last_90_days') }}</option>
            <option value="12m" @selected($overview['range'] === '12m')>{{ __('cms.dashboard.last_12_months') }}</option>
            <option value="all" @selected($overview['range'] === 'all')>{{ __('cms.dashboard.all_time') }}</option>
        </select>
    </form>
    @if(auth()->user()->hasPermission('analytics.export'))
        <a href="{{ route('admin.analytics.export', request()->query()) }}" class="btn btn-sm btn-outline-primary">
            <i class="fa-solid fa-file-csv me-1"></i>{{ __('cms.actions.export_csv') }}
        </a>
    @endif
@endsection

@section('content')
<div class="alert alert-light border shadow-sm d-flex align-items-center gap-3 mb-4">
    <i class="fa-solid fa-shield-halved fa-lg text-warning"></i>
    <div class="small">
        <strong>{{ __('cms.dashboard.external_analytics_title') }}:</strong>
        {{ __('cms.dashboard.external_analytics_note') }}
    </div>
</div>

{{-- Database Metrics Summary --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="msa-kpi-card">
            <div class="msa-kpi-value" data-msa-counter="{{ $overview['kpis']['pages'] }}">{{ $overview['kpis']['pages'] }}</div>
            <div class="msa-kpi-label">{{ __('cms.dashboard.total_pages') }} (+{{ $overview['kpis']['period_delta']['pages'] }})</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="msa-kpi-card">
            <div class="msa-kpi-value" data-msa-counter="{{ $overview['kpis']['news'] }}">{{ $overview['kpis']['news'] }}</div>
            <div class="msa-kpi-label">{{ __('cms.dashboard.total_news') }} (+{{ $overview['kpis']['period_delta']['news'] }})</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="msa-kpi-card">
            <div class="msa-kpi-value" data-msa-counter="{{ $overview['kpis']['events'] }}">{{ $overview['kpis']['events'] }}</div>
            <div class="msa-kpi-label">{{ __('cms.dashboard.total_events') }} (+{{ $overview['kpis']['period_delta']['events'] }})</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="msa-kpi-card">
            <div class="msa-kpi-value" data-msa-counter="{{ $overview['kpis']['media'] }}">{{ $overview['kpis']['media'] }}</div>
            <div class="msa-kpi-label">{{ __('cms.dashboard.total_media') }}</div>
        </div>
    </div>
</div>

{{-- Tracking & External Reporting Providers --}}
<div class="row g-3">
    @foreach($overview['integrations'] as $item)
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">{{ $item['label'] }}</h3>
                    @if($item['is_configured'])
                        <span class="badge badge-status-published">{{ __('cms.status.configured') }}</span>
                    @else
                        <span class="badge badge-status-draft">{{ __('cms.status.not_configured') }}</span>
                    @endif
                </div>
                <div class="card-body">
                    @if(! $item['is_configured'])
                        <div class="p-3 rounded bg-body-tertiary border mb-3 small text-muted">
                            <i class="fa-solid fa-circle-info me-1 text-warning"></i>
                            {{ __('cms.status.not_configured') }} — Configure valid tracking identifiers or encrypted API credentials below.
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.analytics.integrations.update', $item['provider']) }}">
                        @csrf
                        @method('PUT')
                        <div class="d-flex gap-4 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_enabled" value="1" id="en_{{ $item['provider'] }}" @checked($item['setting']?->is_enabled)>
                                <label class="form-check-label small" for="en_{{ $item['provider'] }}">{{ __('cms.status.enabled') }}</label>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="consent_required" value="1" id="consent_{{ $item['provider'] }}" @checked($item['consent_required'])>
                                <label class="form-check-label small" for="consent_{{ $item['provider'] }}">Consent-Aware Tracking</label>
                            </div>
                        </div>

                        @foreach($item['fields'] as $field)
                            @php($isSecret = str_contains($field, 'secret') || str_contains($field, 'token') || str_contains($field, 'json'))
                            <div class="mb-2">
                                <label class="form-label small fw-semibold">{{ ucwords(str_replace('_', ' ', $field)) }}</label>
                                @if($isSecret)
                                    <input type="password"
                                           name="credentials[{{ $field }}]"
                                           class="form-control form-control-sm"
                                           placeholder="{{ $item['has_credentials'] ? '•••••••• (Encrypted — leave blank to keep)' : 'Enter encrypted credential' }}">
                                @else
                                    <input type="text"
                                           name="public_config[{{ $field }}]"
                                           value="{{ $item['public_config'][$field] ?? '' }}"
                                           class="form-control form-control-sm">
                                @endif
                            </div>
                        @endforeach

                        @if(auth()->user()->hasPermission('analytics.manage_settings'))
                            <div class="mt-3 text-end">
                                <button type="submit" class="btn btn-sm btn-primary">{{ __('cms.actions.save') }}</button>
                            </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
