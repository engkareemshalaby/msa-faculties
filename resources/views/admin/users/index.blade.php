@extends('layouts.admin')

@section('title', __('cms.nav.users'))
@section('page_title', __('cms.nav.users'))
@section('page_subtitle', __('cms.modules.users_subtitle'))
@section('breadcrumbs') <span>/</span> <span>{{ __('cms.nav.users') }}</span> @endsection

@section('page_actions')
    @if(auth()->user()->hasPermission('users.create'))
        <x-ui.button variant="primary" size="sm" :href="route('admin.users.create')" icon="plus">{{ __('cms.actions.add_new') }}</x-ui.button>
    @endif
@endsection

@section('content')
<x-ui.filter-bar :action="route('admin.users.index')">
    <input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm" style="max-width:260px;" placeholder="{{ __('cms.actions.search') }}...">
    <select name="status" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
        <option value="">{{ __('cms.ui.all_statuses') }}</option>
        <option value="active" @selected(request('status') === 'active')>{{ __('cms.status.active') }}</option>
        <option value="inactive" @selected(request('status') === 'inactive')>{{ __('cms.status.inactive') }}</option>
    </select>
    <x-slot:end>
        <x-ui.button type="submit" variant="secondary" size="sm">{{ __('cms.actions.filter') }}</x-ui.button>
    </x-slot:end>
</x-ui.filter-bar>

@if($users->isEmpty())
    <div class="card"><x-ui.empty-state icon="users" /></div>
@else
    <x-ui.table :paginator="$users">
        <thead>
            <tr>
                <th>{{ __('cms.nav.users') }}</th>
                <th>{{ __('cms.nav.roles') }}</th>
                <th>{{ __('cms.ui.two_factor') }}</th>
                <th>{{ __('cms.fields.status') }}</th>
                <th class="text-end">{{ __('cms.fields.actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <span class="msa-avatar">{{ strtoupper(mb_substr($user->name, 0, 2)) }}</span>
                            <div>
                                <div class="fw-semibold small">{{ $user->name }}</div>
                                <div class="text-muted" style="font-size:0.75rem;">{{ $user->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex flex-wrap gap-1">
                            @foreach($user->globalRoles as $role)
                                <span class="msa-faculty-chip" style="border-color:var(--msa-gold-border);">{{ $role->translated('display_name') }}</span>
                            @endforeach
                            @foreach($user->facultyAssignments as $assign)
                                <span class="msa-faculty-chip">{{ $assign->faculty?->code }}: {{ $assign->role?->translated('display_name') }}</span>
                            @endforeach
                        </div>
                    </td>
                    <td>
                        <x-ui.status-badge :status="$user->hasTwoFactorEnabled() ? 'active' : 'draft'" :label="$user->hasTwoFactorEnabled() ? __('cms.ui.on') : __('cms.ui.off')" />
                    </td>
                    <td><x-ui.status-badge :status="$user->is_active ? 'active' : 'inactive'" /></td>
                    <td class="text-end">
                        <x-ui.action-menu>
                            @if(auth()->user()->hasPermission('users.edit') && auth()->user()->canManageUser($user))
                                <a href="{{ route('admin.users.edit', $user) }}" class="dropdown-item">
                                    <x-ui.icon name="edit" class="msa-icon msa-icon-sm" />{{ __('cms.actions.edit') }}
                                </a>
                            @endif
                            @if(auth()->user()->hasPermission('users.delete') && auth()->id() !== $user->id && auth()->user()->canManageUser($user) && ! $user->isSuperAdmin())
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('{{ __('cms.actions.confirm_delete') }}')">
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
