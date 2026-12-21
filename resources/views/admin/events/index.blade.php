@extends('layouts.admin')

@section('title', __('cms.nav.events'))
@section('page_title', __('cms.nav.events'))
@section('page_subtitle', __('cms.modules.events_subtitle'))
@section('breadcrumbs') <span>/</span> <span>{{ __('cms.nav.events') }}</span> @endsection

@section('page_actions')
    <div class="msa-tabs">
        <a href="{{ route('admin.events.index', array_merge(request()->query(), ['view' => 'list'])) }}" class="msa-tab-btn {{ $viewMode === 'list' ? 'active' : '' }}">
            <x-ui.icon name="list" class="msa-icon msa-icon-sm" />{{ __('cms.actions.list_view') }}
        </a>
        <a href="{{ route('admin.events.index', array_merge(request()->query(), ['view' => 'calendar'])) }}" class="msa-tab-btn {{ $viewMode === 'calendar' ? 'active' : '' }}">
            <x-ui.icon name="events" class="msa-icon msa-icon-sm" />{{ __('cms.actions.calendar_view') }}
        </a>
    </div>
    @if(auth()->user()->hasPermission('events.create'))
        <x-ui.button variant="primary" size="sm" :href="route('admin.events.create')" icon="plus">{{ __('cms.actions.add_new') }}</x-ui.button>
    @endif
@endsection

@section('content')
<x-ui.filter-bar :action="route('admin.events.index')">
    <input type="hidden" name="view" value="{{ $viewMode }}">
    <input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm" style="max-width:260px;" placeholder="{{ __('cms.actions.search') }}...">
    @if(($isAllFacultiesView ?? false) && isset($accessibleFaculties))
        <select name="faculty_id" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
            <option value="">{{ __('cms.ui.all_faculties_filter') }}</option>
            @foreach($accessibleFaculties as $fac)
                <option value="{{ $fac->id }}" @selected((int) request('faculty_id') === $fac->id)>{{ $fac->translated('short_name') ?: $fac->code }}</option>
            @endforeach
        </select>
    @endif
    <select name="status" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
        <option value="">{{ __('cms.ui.all_statuses') }}</option>
        @foreach(config('cms.event_statuses') as $st)
            <option value="{{ $st }}" @selected(request('status') === $st)>{{ __('cms.status.'.$st) }}</option>
        @endforeach
    </select>
    <x-slot:end>
        <x-ui.button type="submit" variant="secondary" size="sm">{{ __('cms.actions.filter') }}</x-ui.button>
    </x-slot:end>
</x-ui.filter-bar>

@if($viewMode === 'calendar')
    @php($grouped = $events->groupBy(fn ($e) => $e->starts_at?->translatedFormat('F Y') ?? __('cms.ui.none')))
    @if($grouped->isEmpty())
        <div class="card"><x-ui.empty-state icon="events" /></div>
    @else
        <div class="row g-3">
            @foreach($grouped as $month => $monthEvents)
                <div class="col-lg-6">
                    <div class="card h-100">
                        <div class="card-header">
                            <h2 class="card-title"><x-ui.icon name="events" class="msa-icon text-muted" />{{ $month }}</h2>
                            <span class="msa-faculty-chip">{{ $monthEvents->count() }}</span>
                        </div>
                        <div class="list-group list-group-flush">
                            @foreach($monthEvents as $event)
                                <a href="{{ route('admin.events.edit', $event) }}" class="list-group-item list-group-item-action px-3 py-2 d-flex justify-content-between align-items-center bg-transparent">
                                    <div class="min-w-0">
                                        <div class="fw-semibold small text-truncate text-body">{{ $event->translated('title') }}</div>
                                        <div class="text-muted" style="font-size:0.75rem;">
                                            {{ $event->starts_at?->format('d M, H:i') }} &middot; {{ $event->translated('location') }}
                                        </div>
                                    </div>
                                    <x-ui.status-badge :status="$event->status" />
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@else
    @if($events->isEmpty())
        <div class="card"><x-ui.empty-state icon="events" /></div>
    @else
        <x-ui.table :paginator="$events">
            <thead>
                <tr>
                    <th>{{ __('cms.nav.events') }}</th>
                    <th>{{ __('cms.fields.faculty') }}</th>
                    <th>{{ __('cms.fields.starts_at') }}</th>
                    <th>{{ __('cms.fields.location_en') }}</th>
                    <th>{{ __('cms.fields.status') }}</th>
                    <th class="text-end">{{ __('cms.fields.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($events as $event)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                @if($event->featuredImage?->thumbnailUrl())
                                    <img src="{{ $event->featuredImage->thumbnailUrl() }}" alt="" class="msa-row-thumb">
                                @else
                                    <span class="msa-row-thumb-placeholder"><x-ui.icon name="events" class="msa-icon msa-icon-sm" /></span>
                                @endif
                                <div>
                                    <a href="{{ route('admin.events.edit', $event) }}" class="fw-semibold text-body d-block">{{ $event->translated('title') }}</a>
                                    <div class="text-muted small">{{ $event->translated('organizer') }}</div>
                                </div>
                            </div>
                        </td>
                        <td><span class="msa-faculty-chip">{{ $event->faculty?->code }}</span></td>
                        <td class="small text-nowrap">{{ $event->starts_at?->format('d M Y, H:i') }}</td>
                        <td class="small text-muted">{{ $event->translated('location') ?? '—' }}</td>
                        <td><x-ui.status-badge :status="$event->status" /></td>
                        <td class="text-end">
                            <x-ui.action-menu>
                                @if(auth()->user()->hasPermission('events.edit'))
                                    <a href="{{ route('admin.events.edit', $event) }}" class="dropdown-item">
                                        <x-ui.icon name="edit" class="msa-icon msa-icon-sm" />{{ __('cms.actions.edit') }}
                                    </a>
                                @endif
                                @if(auth()->user()->hasPermission('events.delete'))
                                    <form method="POST" action="{{ route('admin.events.destroy', $event) }}" onsubmit="return confirm('{{ __('cms.actions.confirm_delete') }}')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger">
                                            <x-ui.icon name="trash" class="msa-icon msa-icon-sm" />{{ __('cms.actions.delete') }}
                                        </button>
                                    </form>
                                @endif
                            </x-ui.action-menu>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </x-ui.table>
    @endif
@endif
@endsection
