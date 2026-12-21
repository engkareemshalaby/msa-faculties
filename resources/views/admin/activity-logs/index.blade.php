@extends('layouts.admin')

@section('title', __('cms.nav.activity_logs'))
@section('page_title', __('cms.nav.activity_logs'))
@section('page_subtitle', __('cms.modules.activity_logs_subtitle'))
@section('breadcrumbs') <span>/</span> <span>{{ __('cms.nav.activity_logs') }}</span> @endsection

@section('page_actions')
    @if(auth()->user()->hasPermission('activity_logs.export'))
        <x-ui.button variant="secondary" size="sm" :href="route('admin.activity-logs.export', request()->query())" icon="download">{{ __('cms.actions.export_csv') }}</x-ui.button>
    @endif
@endsection

@section('content')
<x-ui.filter-bar :action="route('admin.activity-logs.index')">
    <input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm" style="max-width:240px;" placeholder="{{ __('cms.actions.search') }}...">
    <select name="action_type" class="form-select form-select-sm" style="width:auto;">
        <option value="">{{ __('cms.ui.all_actions') }}</option>
        @foreach($actions as $act)
            <option value="{{ $act }}" @selected(request('action_type') === $act)>{{ $act }}</option>
        @endforeach
    </select>
    <input type="date" name="from" value="{{ request('from') }}" class="form-control form-control-sm" style="width:auto;">
    <input type="date" name="to" value="{{ request('to') }}" class="form-control form-control-sm" style="width:auto;">
    <x-slot:end>
        <x-ui.button type="submit" variant="secondary" size="sm">{{ __('cms.actions.filter') }}</x-ui.button>
        @if(request()->hasAny(['search', 'action_type', 'from', 'to']))
            <x-ui.button variant="ghost" size="sm" :href="route('admin.activity-logs.index')">{{ __('cms.actions.reset') }}</x-ui.button>
        @endif
    </x-slot:end>
</x-ui.filter-bar>

@if($logs->isEmpty())
    <div class="card"><x-ui.empty-state icon="activity" /></div>
@else
    <x-ui.table :paginator="$logs">
        <thead>
            <tr>
                <th>{{ __('cms.ui.timestamp') }}</th>
                <th>{{ __('cms.ui.actor') }}</th>
                <th>{{ __('cms.fields.faculty') }}</th>
                <th>{{ __('cms.ui.action') }}</th>
                <th>{{ __('cms.ui.subject') }}</th>
                <th>{{ __('cms.ui.details') }}</th>
                <th>{{ __('cms.ui.ip_address') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($logs as $log)
                <tr class="small">
                    <td class="text-nowrap text-muted font-monospace">{{ $log->created_at?->format('Y-m-d H:i') }}</td>
                    <td>
                        <div class="fw-semibold">{{ $log->user?->name ?? 'System' }}</div>
                        <div class="text-muted" style="font-size:0.72rem;">{{ $log->user?->email }}</div>
                    </td>
                    <td><span class="msa-faculty-chip">{{ $log->faculty?->code ?? __('cms.ui.global') }}</span></td>
                    <td><x-ui.status-badge status="approved" :label="$log->action" /></td>
                    <td class="font-monospace text-muted">{{ $log->shortSubjectType() }}@if($log->subject_id)#{{ $log->subject_id }}@endif</td>
                    <td>
                        <div>{{ $log->description }}</div>
                        @if($log->new_values)
                            <code class="d-block text-muted text-truncate" style="max-width:260px;">{{ json_encode($log->new_values) }}</code>
                        @endif
                    </td>
                    <td class="font-monospace text-muted">{{ $log->ip_address }}</td>
                </tr>
            @endforeach
        </tbody>
    </x-ui.table>
@endif
@endsection
