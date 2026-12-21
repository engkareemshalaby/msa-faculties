@extends('layouts.admin')

@section('title', __('cms.nav.menus'))
@section('page_title', __('cms.nav.menus'))
@section('page_subtitle', __('cms.modules.menus_subtitle'))
@section('breadcrumbs') <span>/</span> <span>{{ __('cms.nav.menus') }}</span> @endsection

@section('content')
<div class="row g-4">
    <div class="col-xl-4">
        @if(auth()->user()->hasPermission('menus.create'))
        <div class="card">
            <div class="card-header">
                <h2 class="card-title"><x-ui.icon name="plus" class="msa-icon" />{{ __('cms.actions.create') }} {{ __('cms.nav.menus') }}</h2>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.menus.store') }}">
                    @csrf
                    @if($isAllFacultiesView ?? false)
                        <x-ui.form-field :label="__('cms.fields.faculty')" required>
                            <select name="faculty_id" class="form-select" required>
                                <option value="">— {{ __('cms.fields.faculty') }} —</option>
                                @foreach($accessibleFaculties as $fac)
                                    <option value="{{ $fac->id }}">{{ $fac->translated('name') }}</option>
                                @endforeach
                            </select>
                        </x-ui.form-field>
                    @endif
                    <x-ui.form-field :label="__('cms.fields.name_en')" required>
                        <input type="text" name="name_en" class="form-control" required>
                    </x-ui.form-field>
                    <x-ui.form-field :label="__('cms.fields.name_ar')" required>
                        <input type="text" name="name_ar" class="form-control" dir="rtl" required>
                    </x-ui.form-field>
                    <x-ui.form-field :label="__('cms.ui.menu_location')">
                        <select name="location" class="form-select">
                            @foreach($locations as $loc)
                                <option value="{{ $loc }}">{{ ucwords(str_replace('_', ' ', $loc)) }}</option>
                            @endforeach
                        </select>
                    </x-ui.form-field>
                    <x-ui.button type="submit" variant="primary" class="w-100" icon="plus">{{ __('cms.actions.create') }}</x-ui.button>
                </form>
            </div>
        </div>
        @endif
    </div>

    <div class="col-xl-8">
        @if($menus->isEmpty())
            <div class="card"><x-ui.empty-state icon="menus" /></div>
        @else
            <x-ui.table :paginator="$menus">
                <thead>
                    <tr>
                        <th>{{ __('cms.nav.menus') }}</th>
                        <th>{{ __('cms.fields.faculty') }}</th>
                        <th>{{ __('cms.ui.menu_location') }}</th>
                        <th>{{ __('cms.actions.manage_items') }}</th>
                        <th class="text-end">{{ __('cms.fields.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($menus as $menu)
                        <tr>
                            <td>
                                <a href="{{ route('admin.menus.edit', $menu) }}" class="fw-semibold text-body d-block">{{ $menu->translated('name') }}</a>
                                <span class="text-muted small font-monospace">{{ $menu->slug }}</span>
                            </td>
                            <td><span class="msa-faculty-chip">{{ $menu->faculty?->code }}</span></td>
                            <td class="small text-muted">{{ ucwords(str_replace('_', ' ', $menu->location)) }}</td>
                            <td class="small text-muted">{{ __('cms.ui.items_count', ['count' => $menu->items_count]) }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex align-items-center gap-1">
                                    <x-ui.button variant="secondary" size="sm" :href="route('admin.menus.edit', $menu)" icon="menus">{{ __('cms.actions.manage_items') }}</x-ui.button>
                                    @if(auth()->user()->hasPermission('menus.delete'))
                                        <form method="POST" action="{{ route('admin.menus.destroy', $menu) }}" onsubmit="return confirm('{{ __('cms.actions.confirm_delete') }}')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-ghost text-danger"><x-ui.icon name="trash" class="msa-icon msa-icon-sm" /></button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-ui.table>
        @endif
    </div>
</div>
@endsection
