@extends('layouts.admin')

@section('title', __('cms.nav.activity_logs'))
@section('page_title', __('cms.nav.activity_logs'))
@section('page_subtitle', __('cms.modules.activity_logs_subtitle'))
@section('breadcrumbs') / {{ __('cms.nav.activity_logs') }} @endsection

@section('page_actions')
    @if(auth()->user()->hasPermission('activity_logs.export'))
        <a href="{{ route('admin.activity-logs.export', request()->query()) }}" class="btn btn-sm btn-outline-primary">
            <i class="fa-solid fa-file-csv me-1"></i>{{ __('cms.actions.export_csv') }}
        </a>
    @endif
@endsection

@section('content')
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-3"><input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="{{ __('cms.actions.search') }}..."></div>
            <div class="col-md-3">
                <select name="action_type" class="form-select form-select-sm">
                    <option value="">All Actions</option>
                    @foreach($actions as $act)
                        <option value="{{ $act }}" @selected(request('action_type') === $act)>{{ $act }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2"><input type="date" name="from" value="{{ request('from') }}" class="form-control form-control-sm"></div>
            <div class="col-md-2"><input type="date" name="to" value="{{ request('to') }}" class="form-control form-control-sm"></div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-primary w-100">{{ __('cms.actions.filter') }}</button>
                <a href="{{ route('admin.activity-logs.index') }}" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-rotate-left"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table msa-table table-hover small">
            <thead>
                <tr>
                    <th>Timestamp</th>
                    <th>Actor</th>
                    <th>{{ __('cms.fields.faculty') }}</th>
                    <th>Action</th>
                    <th>Subject</th>
                    <th>Details</th>
                    <th>IP</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td class="text-nowrap text-muted">{{ $log->created_at?->format('Y-m-d H:i:s') }}</td>
                        <td>
                            <div class="fw-semibold">{{ $log->user?->name ?? 'System' }}</div>
                            <div class="text-muted" style="font-size:0.72rem;">{{ $log->user?->email }}</div>
                        </td>
                        <td><span class="badge text-bg-light border">{{ $log->faculty?->code ?? 'Global' }}</span></td>
                        <td><span class="badge badge-status-approved">{{ $log->action }}</span></td>
                        <td class="font-monospace">{{ $log->shortSubjectType() }}@if($log->subject_id)#{{ $log->subject_id }}@endif</td>
                        <td>
                            <div>{{ $log->description }}</div>
                            @if($log->new_values)
                                <code class="d-block text-muted text-truncate" style="max-width:280px;">{{ json_encode($log->new_values) }}</code>
                            @endif
                        </td>
                        <td class="font-monospace text-muted">{{ $log->ip_address }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-5 text-muted">{{ __('cms.empty.title') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($logs->hasPages())<div class="card-footer">{{ $logs->links() }}</div>@endif
</div>
@endsection
