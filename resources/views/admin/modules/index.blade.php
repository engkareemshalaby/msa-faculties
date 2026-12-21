@extends('layouts.admin')

@section('title', __('cms.nav.'.$moduleKey))
@section('page_title', __('cms.nav.'.$moduleKey))
@section('page_subtitle', __('cms.modules.'.$moduleKey.'_subtitle'))
@section('breadcrumbs') <span>/</span> <span>{{ __('cms.nav.'.$moduleKey) }}</span> @endsection

@section('page_actions')
    @if(auth()->user()->hasPermission($permissionPrefix.'.create'))
        <x-ui.button variant="primary" size="sm" :href="route($routePrefix.'.create')" icon="plus">{{ __('cms.actions.add_new') }}</x-ui.button>
    @endif
@endsection

@section('content')
<x-ui.filter-bar :action="route($routePrefix.'.index')">
    <input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm" style="max-width:280px;" placeholder="{{ __('cms.actions.search') }}...">
    <x-slot:end>
        <x-ui.button type="submit" variant="secondary" size="sm">{{ __('cms.actions.filter') }}</x-ui.button>
        @if(request()->filled('search'))
            <x-ui.button variant="ghost" size="sm" :href="route($routePrefix.'.index')">{{ __('cms.actions.reset') }}</x-ui.button>
        @endif
    </x-slot:end>
</x-ui.filter-bar>

@if($items->isEmpty())
    <div class="card">
        <x-ui.empty-state :icon="$moduleKey">
            @if(auth()->user()->hasPermission($permissionPrefix.'.create'))
                <x-slot:action>
                    <x-ui.button variant="primary" size="sm" :href="route($routePrefix.'.create')" icon="plus">{{ __('cms.actions.add_new') }}</x-ui.button>
                </x-slot:action>
            @endif
        </x-ui.empty-state>
    </div>
@else
    <x-ui.table :paginator="$items">
        <thead>
            <tr>
                <th>{{ __('cms.nav.'.$moduleKey) }}</th>
                <th>{{ __('cms.fields.faculty') }}</th>
                <th>{{ $extraColumnLabel }}</th>
                <th>{{ __('cms.fields.status') }}</th>
                <th class="text-end">{{ __('cms.fields.actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $item)
                <tr>
                    <td>
                        <a href="{{ route($routePrefix.'.edit', $item) }}" class="fw-semibold text-body">{{ $item->translated($titleField) }}</a>
                    </td>
                    <td><span class="msa-faculty-chip">{{ $item->faculty?->code }}</span></td>
                    <td class="small text-muted">{{ $extraColumnCallback($item) }}</td>
                    <td><x-ui.status-badge :status="$item->status" /></td>
                    <td class="text-end">
                        <x-ui.action-menu>
                            @if(auth()->user()->hasPermission($permissionPrefix.'.edit'))
                                <a href="{{ route($routePrefix.'.edit', $item) }}" class="dropdown-item">
                                    <x-ui.icon name="edit" class="msa-icon msa-icon-sm" />{{ __('cms.actions.edit') }}
                                </a>
                            @endif
                            @if(auth()->user()->hasPermission($permissionPrefix.'.delete'))
                                <form method="POST" action="{{ route($routePrefix.'.destroy', $item) }}" onsubmit="return confirm('{{ __('cms.actions.confirm_delete') }}')">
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
@endsection
