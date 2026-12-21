@extends('layouts.admin')

@section('title', __('cms.nav.analytics'))
@section('page_title', __('cms.nav.analytics'))
@section('page_subtitle', __('cms.modules.analytics_subtitle'))
@section('breadcrumbs') <span>/</span> <span>{{ __('cms.nav.analytics') }}</span> @endsection

@section('page_actions')
    <form method="GET" action="{{ route('admin.analytics.index') }}" class="d-flex flex-wrap gap-2">
        @if(auth()->user()->hasGlobalAccess())
            <select name="faculty_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">{{ __('cms.ui.all_faculties_filter') }}</option>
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
        <x-ui.button variant="secondary" size="sm" :href="route('admin.analytics.export', request()->query())" icon="download">{{ __('cms.actions.export_csv') }}</x-ui.button>
    @endif
@endsection

@section('content')
<div class="card p-3 mb-4 d-flex flex-row align-items-center gap-3">
    <span class="msa-kpi-icon is-accent"><x-ui.icon name="plug" class="msa-icon" /></span>
    <div class="small">
        <strong class="d-block">{{ __('cms.dashboard.external_analytics_title') }}</strong>
        <span class="text-muted">{{ __('cms.dashboard.external_analytics_note') }}</span>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3"><x-ui.kpi-card :label="__('cms.dashboard.total_pages')" :value="$overview['kpis']['pages']" icon="pages" :meta="'+'.$overview['kpis']['period_delta']['pages']" /></div>
    <div class="col-6 col-md-3"><x-ui.kpi-card :label="__('cms.dashboard.total_news')" :value="$overview['kpis']['news']" icon="news" :meta="'+'.$overview['kpis']['period_delta']['news']" /></div>
    <div class="col-6 col-md-3"><x-ui.kpi-card :label="__('cms.dashboard.total_events')" :value="$overview['kpis']['events']" icon="events" :meta="'+'.$overview['kpis']['period_delta']['events']" /></div>
    <div class="col-6 col-md-3"><x-ui.kpi-card :label="__('cms.dashboard.total_media')" :value="$overview['kpis']['media']" icon="media" /></div>
</div>

<div class="row g-3">
    @foreach($overview['integrations'] as $item)
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header">
                    <h2 class="card-title">{{ $item['label'] }}</h2>
                    <x-ui.status-badge :status="$item['is_configured'] ? 'configured' : 'draft'" :label="$item['is_configured'] ? __('cms.status.configured') : __('cms.status.not_configured')" />
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.analytics.integrations.update', $item['provider']) }}">
                        @csrf @method('PUT')
                        <div class="d-flex flex-wrap gap-4 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_enabled" value="1" id="en_{{ $item['provider'] }}" @checked($item['setting']?->is_enabled)>
                                <label class="form-check-label small" for="en_{{ $item['provider'] }}">{{ __('cms.status.enabled') }}</label>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="consent_required" value="1" id="consent_{{ $item['provider'] }}" @checked($item['consent_required'])>
                                <label class="form-check-label small" for="consent_{{ $item['provider'] }}">{{ __('cms.ui.consent_aware') }}</label>
                            </div>
                        </div>

                        @foreach($item['fields'] as $field)
                            @php($isSecret = str_contains($field, 'secret') || str_contains($field, 'token') || str_contains($field, 'json'))
                            <x-ui.form-field :label="ucwords(str_replace('_', ' ', $field))" class="mb-2">
                                @if($isSecret)
                                    <input type="password" name="credentials[{{ $field }}]" class="form-control form-control-sm" placeholder="{{ $item['has_credentials'] ? __('cms.ui.encrypted_placeholder') : '' }}">
                                @else
                                    <input type="text" name="public_config[{{ $field }}]" value="{{ $item['public_config'][$field] ?? '' }}" class="form-control form-control-sm font-monospace">
                                @endif
                            </x-ui.form-field>
                        @endforeach

                        @if(auth()->user()->hasPermission('analytics.manage_settings'))
                            <div class="mt-3 text-end">
                                <x-ui.button type="submit" variant="primary" size="sm">{{ __('cms.actions.save') }}</x-ui.button>
                            </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
