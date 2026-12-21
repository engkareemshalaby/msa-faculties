@extends('layouts.admin')

@section('title', __('cms.nav.roles'))
@section('page_title', __('cms.nav.roles'))
@section('page_subtitle', __('cms.modules.roles_subtitle'))
@section('breadcrumbs') <span>/</span> <span>{{ __('cms.nav.roles') }}</span> @endsection

@section('page_actions')
    @if(auth()->user()->hasPermission('roles.create'))
        <x-ui.button variant="primary" size="sm" :href="route('admin.roles.create')" icon="plus">{{ __('cms.actions.add_new') }}</x-ui.button>
    @endif
@endsection

@section('content')
<x-ui.table>
    <thead>
        <tr>
            <th>{{ __('cms.nav.roles') }}</th>
            <th>{{ __('cms.ui.scope') }}</th>
            <th>{{ __('cms.ui.authority_level') }}</th>
            <th>{{ __('cms.nav.roles') }}</th>
            <th>{{ __('cms.nav.users') }}</th>
            <th class="text-end">{{ __('cms.fields.actions') }}</th>
        </tr>
    </thead>
    <tbody>
        @foreach($roles as $role)
            <tr>
                <td>
                    <a href="{{ route('admin.roles.edit', $role) }}" class="fw-semibold text-body d-block">{{ $role->translated('display_name') }}</a>
                    <div class="text-muted small font-monospace">{{ $role->slug }}</div>
                </td>
                <td>
                    <span class="msa-faculty-chip">{{ $role->scope === 'global' ? __('cms.ui.scope_global') : __('cms.ui.scope_faculty') }}</span>
                    @if($role->is_system)
                        <span class="msa-faculty-chip ms-1" style="border-color:var(--msa-gold-border);">{{ __('cms.ui.system_role') }}</span>
                    @endif
                </td>
                <td class="font-monospace small text-muted">{{ $role->level }}</td>
                <td class="small text-muted">{{ __('cms.ui.permissions_count', ['count' => $role->permissions_count]) }}</td>
                <td class="small text-muted">{{ __('cms.ui.users_count', ['count' => $role->global_users_count + $role->faculty_assignments_count]) }}</td>
                <td class="text-end">
                    <x-ui.action-menu>
                        @if(auth()->user()->hasPermission('roles.edit'))
                            <a href="{{ route('admin.roles.edit', $role) }}" class="dropdown-item">
                                <x-ui.icon name="edit" class="msa-icon msa-icon-sm" />{{ __('cms.actions.edit') }}
                            </a>
                        @endif
                        @if(auth()->user()->hasPermission('roles.delete') && ! $role->isProtected())
                            <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" onsubmit="return confirm('{{ __('cms.actions.confirm_delete') }}')">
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
@endsection
