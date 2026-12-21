@extends('layouts.admin')

@section('title', __('cms.nav.events'))
@section('page_title', __('cms.nav.events'))
@section('page_subtitle', __('cms.modules.events_subtitle'))
@section('breadcrumbs') / {{ __('cms.nav.events') }} @endsection

@section('page_actions')
    <div class="btn-group btn-group-sm">
        <a href="{{ route('admin.events.index', array_merge(request()->query(), ['view' => 'list'])) }}" class="btn {{ $viewMode === 'list' ? 'btn-primary' : 'btn-outline-primary' }}">
            <i class="fa-solid fa-list me-1"></i>{{ __('cms.actions.list_view') }}
        </a>
        <a href="{{ route('admin.events.index', array_merge(request()->query(), ['view' => 'calendar'])) }}" class="btn {{ $viewMode === 'calendar' ? 'btn-primary' : 'btn-outline-primary' }}">
            <i class="fa-solid fa-calendar-days me-1"></i>{{ __('cms.actions.calendar_view') }}
        </a>
    </div>
    @if(auth()->user()->hasPermission('events.create'))
        <a href="{{ route('admin.events.create') }}" class="btn btn-sm btn-gold"><i class="fa-solid fa-plus me-1"></i>{{ __('cms.actions.add_new') }}</a>
    @endif
@endsection

@section('content')
@if($viewMode === 'calendar')
    @php($grouped = $events->groupBy(fn($e) => $e->starts_at?->format('F Y') ?? 'Unscheduled'))
    <div class="row g-3">
        @forelse($grouped as $month => $monthEvents)
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header"><h3 class="card-title"><i class="fa-regular fa-calendar me-2 text-warning"></i>{{ $month }}</h3></div>
                    <div class="list-group list-group-flush">
                        @foreach($monthEvents as $event)
                            <a href="{{ route('admin.events.edit', $event) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-semibold small">{{ $event->translated('title') }}</div>
                                    <div class="text-muted" style="font-size:0.75rem;">
                                        {{ $event->starts_at?->format('d M, H:i') }} &middot; {{ $event->translated('location') }}
                                    </div>
                                </div>
                                <span class="badge badge-status-{{ $event->status }} small">{{ __('cms.status.'.$event->status) }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><div class="card p-5 text-center text-muted">{{ __('cms.empty.title') }}</div></div>
        @endforelse
    </div>
@else
    <div class="card">
        <div class="table-responsive">
            <table class="table msa-table table-hover">
                <thead>
                    <tr>
                        <th>{{ __('cms.fields.title_en') }}</th>
                        <th>{{ __('cms.fields.faculty') }}</th>
                        <th>{{ __('cms.fields.starts_at') }}</th>
                        <th>{{ __('cms.fields.location_en') }}</th>
                        <th>{{ __('cms.fields.status') }}</th>
                        <th class="text-end">{{ __('cms.fields.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($events as $event)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $event->translated('title') }}</div>
                                <div class="text-muted small">{{ $event->translated('organizer') }}</div>
                            </td>
                            <td><span class="badge text-bg-light border">{{ $event->faculty?->code }}</span></td>
                            <td class="small">{{ $event->starts_at?->format('d M Y, H:i') }}</td>
                            <td class="small">{{ $event->translated('location') ?? '—' }}</td>
                            <td><span class="badge badge-status-{{ $event->status }}">{{ __('cms.status.'.$event->status) }}</span></td>
                            <td class="text-end text-nowrap">
                                @if(auth()->user()->hasPermission('events.edit'))
                                    <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i></a>
                                @endif
                                @if(auth()->user()->hasPermission('events.delete'))
                                    <form method="POST" action="{{ route('admin.events.destroy', $event) }}" class="d-inline" onsubmit="return confirm('{{ __('cms.actions.confirm_delete') }}')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-5 text-muted">{{ __('cms.empty.title') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($events, 'hasPages') && $events->hasPages())<div class="card-footer">{{ $events->links() }}</div>@endif
    </div>
@endif
@endsection
