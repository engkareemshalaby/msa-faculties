@extends('layouts.admin')

@section('title', $role->exists ? __('cms.actions.edit').' '.$role->translated('display_name') : __('cms.actions.create').' '.__('cms.nav.roles'))
@section('page_title', $role->exists ? $role->translated('display_name') : __('cms.actions.create').' '.__('cms.nav.roles'))
@section('breadcrumbs') / <a href="{{ route('admin.roles.index') }}">{{ __('cms.nav.roles') }}</a> / {{ $role->exists ? __('cms.actions.edit') : __('cms.actions.create') }} @endsection

@section('content')
<form method="POST" action="{{ $role->exists ? route('admin.roles.update', $role) : route('admin.roles.store') }}">
    @csrf
    @if($role->exists) @method('PUT') @endif

    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">{{ __('cms.fields.name_en') }} *</label>
                    <input type="text" name="display_name_en" value="{{ old('display_name_en', $role->display_name_en) }}" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">{{ __('cms.fields.name_ar') }} *</label>
                    <input type="text" name="display_name_ar" value="{{ old('display_name_ar', $role->display_name_ar) }}" class="form-control" dir="rtl" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Scope</label>
                    <select name="scope" class="form-select" @disabled($role->is_system)>
                        <option value="faculty" @selected(old('scope', $role->scope) === 'faculty')>Faculty</option>
                        <option value="global" @selected(old('scope', $role->scope) === 'global')>Global</option>
                    </select>
                    @if($role->is_system)<input type="hidden" name="scope" value="{{ $role->scope }}">@endif
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Level</label>
                    <input type="number" name="level" value="{{ old('level', $role->level) }}" class="form-control" min="10" max="1000" @readonly($role->is_system)>
                </div>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">{{ __('cms.fields.description_en') }}</label>
                    <input type="text" name="description_en" value="{{ old('description_en', $role->description_en) }}" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">{{ __('cms.fields.description_ar') }}</label>
                    <input type="text" name="description_ar" value="{{ old('description_ar', $role->description_ar) }}" class="form-control" dir="rtl">
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header"><h3 class="card-title">Permission Matrix (Module &times; Operation)</h3></div>
        <div class="table-responsive">
            <table class="table msa-table">
                <thead>
                    <tr>
                        <th>Module</th>
                        <th>Permissions</th>
                    </tr>
                </thead>
                <tbody>
                    @php($checkedIds = old('permissions', $selectedPermissions))
                    @foreach($permissionsByModule as $module => $perms)
                        <tr>
                            <td class="fw-semibold text-uppercase small" style="width:200px;">{{ str_replace('_', ' ', $module) }}</td>
                            <td>
                                <div class="d-flex flex-wrap gap-3">
                                    @foreach($perms as $perm)
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox"
                                                   name="permissions[]"
                                                   value="{{ $perm->id }}"
                                                   id="perm_{{ $perm->id }}"
                                                   @checked($role->slug === 'super_admin' || in_array($perm->id, $checkedIds))
                                                   @disabled($role->slug === 'super_admin')>
                                            <label class="form-check-label small" for="perm_{{ $perm->id }}">
                                                {{ ucwords(str_replace('_', ' ', $perm->action)) }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">{{ __('cms.actions.save') }}</button>
        <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary">{{ __('cms.actions.cancel') }}</a>
    </div>
</form>
@endsection
