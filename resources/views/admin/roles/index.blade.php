@extends('layouts.admin')

@section('title', __('cms.nav.roles'))
@section('page_title', __('cms.nav.roles'))
@section('page_subtitle', __('cms.modules.roles_subtitle'))
@section('breadcrumbs') / {{ __('cms.nav.roles') }} @endsection

@section('page_actions')
    @if(auth()->user()->hasPermission('roles.create'))
        <a href="{{ route('admin.roles.create') }}" class="btn btn-sm btn-primary">
            <i class="fa-solid fa-plus me-1"></i>{{ __('cms.actions.add_new') }}
        </a>
    @endif
@endsection

@section('content')
<div class="card">
    <div class="table-responsive">
        <table class="table msa-table table-hover">
            <thead>
                <tr>
                    <th>Role</th>
                    <th>Scope</th>
                    <th>Authority Level</th>
                    <th>Permissions</th>
                    <th>Assigned Users</th>
                    <th class="text-end">{{ __('cms.fields.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($roles as $role)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $role->display_name_en }}</div>
                            <div class="text-muted small">{{ $role->display_name_ar }} &middot; <code>{{ $role->slug }}</code></div>
                        </td>
                        <td>
                            <span class="badge {{ $role->scope === 'global' ? 'bg-primary' : 'text-bg-light border' }}">
                                {{ ucfirst($role->scope) }}
                            </span>
                            @if($role->is_system)<span class="badge badge-status-approved ms-1">System</span>@endif
                        </td>
                        <td><span class="font-monospace small">{{ $role->level }}</span></td>
                        <td><span class="badge text-bg-light border">{{ $role->permissions_count }}</span></td>
                        <td><span class="badge text-bg-light border">{{ $role->global_users_count + $role->faculty_assignments_count }}</span></td>
                        <td class="text-end text-nowrap">
                            @if(auth()->user()->hasPermission('roles.edit'))
                                <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i></a>
                            @endif
                            @if(auth()->user()->hasPermission('roles.delete') && ! $role->isProtected())
                                <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" class="d-inline" onsubmit="return confirm('{{ __('cms.actions.confirm_delete') }}')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
