@extends('layouts.admin')

@section('title', $role->exists ? $role->translated('display_name') : __('cms.actions.create').' '.__('cms.nav.roles'))
@section('page_title', $role->exists ? $role->translated('display_name') : __('cms.actions.create').' '.__('cms.nav.roles'))
@section('breadcrumbs')
    <span>/</span> <a href="{{ route('admin.roles.index') }}">{{ __('cms.nav.roles') }}</a>
    <span>/</span> <span>{{ $role->exists ? __('cms.actions.edit') : __('cms.actions.create') }}</span>
@endsection

@section('content')
<form method="POST" action="{{ $role->exists ? route('admin.roles.update', $role) : route('admin.roles.store') }}">
    @csrf
    @if($role->exists) @method('PUT') @endif

    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <x-ui.form-field :label="__('cms.fields.name_en')" required>
                        <input type="text" name="display_name_en" value="{{ old('display_name_en', $role->display_name_en) }}" class="form-control" required>
                    </x-ui.form-field>
                </div>
                <div class="col-md-4">
                    <x-ui.form-field :label="__('cms.fields.name_ar')" required>
                        <input type="text" name="display_name_ar" value="{{ old('display_name_ar', $role->display_name_ar) }}" class="form-control" dir="rtl" required>
                    </x-ui.form-field>
                </div>
                <div class="col-md-2">
                    <x-ui.form-field :label="__('cms.ui.scope')">
                        <select name="scope" class="form-select" @disabled($role->is_system)>
                            <option value="faculty" @selected(old('scope', $role->scope) === 'faculty')>{{ __('cms.ui.scope_faculty') }}</option>
                            <option value="global" @selected(old('scope', $role->scope) === 'global')>{{ __('cms.ui.scope_global') }}</option>
                        </select>
                        @if($role->is_system)<input type="hidden" name="scope" value="{{ $role->scope }}">@endif
                    </x-ui.form-field>
                </div>
                <div class="col-md-2">
                    <x-ui.form-field :label="__('cms.ui.authority_level')">
                        <input type="number" name="level" value="{{ old('level', $role->level) }}" class="form-control" min="10" max="1000" @readonly($role->is_system)>
                    </x-ui.form-field>
                </div>
                <div class="col-md-6">
                    <x-ui.form-field :label="__('cms.fields.description_en')" class="mb-0">
                        <input type="text" name="description_en" value="{{ old('description_en', $role->description_en) }}" class="form-control">
                    </x-ui.form-field>
                </div>
                <div class="col-md-6">
                    <x-ui.form-field :label="__('cms.fields.description_ar')" class="mb-0">
                        <input type="text" name="description_ar" value="{{ old('description_ar', $role->description_ar) }}" class="form-control" dir="rtl">
                    </x-ui.form-field>
                </div>
            </div>
        </div>
    </div>

    {{-- Searchable Grouped Permission Matrix --}}
    <div class="msa-toolbar mb-3">
        <div class="fw-semibold small d-flex align-items-center gap-2">
            <x-ui.icon name="roles" class="msa-icon" />
            <span>{{ __('cms.nav.roles') }}</span>
        </div>
        <input type="search" id="msaPermSearch" class="form-control form-control-sm" style="max-width:300px;" placeholder="{{ __('cms.ui.search_permissions') }}">
    </div>

    @php($checkedIds = old('permissions', $selectedPermissions))
    <div class="row g-3">
        @foreach($permissionsByModule as $module => $perms)
            <div class="col-md-6 col-xl-4" data-perm-module-card="{{ $module }}">
                <div class="card h-100">
                    <div class="card-header py-2">
                        <span class="fw-semibold small text-uppercase">{{ str_replace('_', ' ', $module) }}</span>
                        @if($role->slug !== 'super_admin')
                            <label class="form-check form-check-inline m-0 small text-muted">
                                <input type="checkbox" class="form-check-input" data-perm-module-toggle="{{ $module }}">
                                <span style="font-size:0.74rem;">{{ __('cms.ui.select_all_module') }}</span>
                            </label>
                        @endif
                    </div>
                    <div class="card-body py-2">
                        <div class="d-flex flex-column gap-2">
                            @foreach($perms as $perm)
                                <label class="form-check m-0 d-flex align-items-center gap-2 small" data-perm-item="{{ $perm->name }} {{ $perm->translated('display_name') }}">
                                    <input class="form-check-input m-0" type="checkbox"
                                           name="permissions[]"
                                           value="{{ $perm->id }}"
                                           data-perm-checkbox="{{ $module }}"
                                           @checked($role->slug === 'super_admin' || in_array($perm->id, $checkedIds))
                                           @disabled($role->slug === 'super_admin')>
                                    <span>{{ $perm->translated('display_name') }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="msa-action-bar">
        <x-ui.button variant="secondary" :href="route('admin.roles.index')">{{ __('cms.actions.cancel') }}</x-ui.button>
        <x-ui.button type="submit" variant="primary" icon="check">{{ __('cms.actions.save') }}</x-ui.button>
    </div>
</form>
@endsection
