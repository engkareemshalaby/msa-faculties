@extends('layouts.admin')

@section('title', __('cms.nav.faculties'))
@section('page_title', __('cms.nav.faculties'))
@section('page_subtitle', __('cms.modules.faculties_subtitle'))
@section('breadcrumbs') <span>/</span> <span>{{ __('cms.nav.faculties') }}</span> @endsection

@section('page_actions')
    @if(auth()->user()->hasPermission('faculties.create'))
        <x-ui.button variant="primary" size="sm" :href="route('admin.faculties.create')" icon="plus">{{ __('cms.actions.add_new') }}</x-ui.button>
    @endif
@endsection

@section('content')
<x-ui.filter-bar :action="route('admin.faculties.index')">
    <input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm" style="max-width:260px;" placeholder="{{ __('cms.actions.search') }}...">
    <select name="status" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
        <option value="">{{ __('cms.ui.all_statuses') }}</option>
        <option value="active" @selected(request('status') === 'active')>{{ __('cms.status.active') }}</option>
        <option value="inactive" @selected(request('status') === 'inactive')>{{ __('cms.status.inactive') }}</option>
    </select>
    <x-slot:end>
        <x-ui.button type="submit" variant="secondary" size="sm">{{ __('cms.actions.filter') }}</x-ui.button>
        @if(request()->hasAny(['search', 'status']))
            <x-ui.button variant="ghost" size="sm" :href="route('admin.faculties.index')">{{ __('cms.actions.reset') }}</x-ui.button>
        @endif
    </x-slot:end>
</x-ui.filter-bar>

@if($faculties->isEmpty())
    <div class="card"><x-ui.empty-state icon="faculties" /></div>
@else
    <x-ui.table :paginator="$faculties">
        <thead>
            <tr>
                <th>{{ __('cms.fields.faculty') }}</th>
                <th>{{ __('cms.fields.domain') }}</th>
                <th>{{ __('cms.nav.pages') }} / {{ __('cms.nav.news') }} / {{ __('cms.nav.programs') }}</th>
                <th>{{ __('cms.fields.status') }}</th>
                <th class="text-end">{{ __('cms.fields.actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($faculties as $faculty)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            @if($faculty->logoUrl())
                                <img src="{{ $faculty->logoUrl() }}" alt="{{ $faculty->code }}" style="width:40px;height:40px;object-fit:contain;flex-shrink:0;">
                            @endif
                            <div>
                                <div class="d-flex align-items-center gap-2">
                                    <a href="{{ route('admin.faculties.edit', $faculty) }}" class="fw-semibold text-body">{{ $faculty->name_en }}</a>
                                    <span class="msa-faculty-chip" style="border-inline-start:3px solid {{ $faculty->secondary_color }};">{{ $faculty->code }}</span>
                                    <span class="rounded-circle d-inline-block border" style="width:12px;height:12px;background:{{ $faculty->secondary_color }};" title="{{ $faculty->secondary_color }}"></span>
                                </div>
                                <div class="text-muted small" dir="rtl">{{ $faculty->name_ar }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="small font-monospace">{{ $faculty->primaryDomain?->domain ?? '—' }}</div>
                        <a href="{{ $faculty->localDevUrl() }}" target="_blank" class="small text-muted font-monospace">/faculty/{{ $faculty->slug }}</a>
                    </td>
                    <td class="small text-muted">
                        <span class="msa-faculty-chip">{{ $faculty->pages_count }}</span>
                        <span class="msa-faculty-chip">{{ $faculty->news_count }}</span>
                        <span class="msa-faculty-chip">{{ $faculty->academic_programs_count }}</span>
                    </td>
                    <td>
                        <div class="d-flex flex-wrap gap-1">
                            <x-ui.status-badge :status="$faculty->is_active ? 'active' : 'inactive'" />
                            @if($faculty->maintenance_mode)
                                <x-ui.status-badge status="maintenance" />
                            @endif
                        </div>
                    </td>
                    <td class="text-end">
                        @if(auth()->user()->hasPermission('faculties.edit'))
                            <x-ui.action-menu>
                                <a href="{{ route('admin.faculties.edit', $faculty) }}" class="dropdown-item">
                                    <x-ui.icon name="edit" class="msa-icon msa-icon-sm" />{{ __('cms.actions.edit') }}
                                </a>
                                <a href="{{ $faculty->localDevUrl() }}" target="_blank" class="dropdown-item">
                                    <x-ui.icon name="eye" class="msa-icon msa-icon-sm" />{{ __('cms.actions.preview') }}
                                </a>
                                <hr class="dropdown-divider my-1">
                                <form method="POST" action="{{ route('admin.faculties.toggle', $faculty) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="dropdown-item">
                                        <x-ui.icon name="check" class="msa-icon msa-icon-sm" />
                                        {{ $faculty->is_active ? __('cms.actions.deactivate') : __('cms.actions.activate') }}
                                    </button>
                                </form>
                            </x-ui.action-menu>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </x-ui.table>
@endif
@endsection
