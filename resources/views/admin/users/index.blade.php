@extends('layouts.admin')

@section('title', __('cms.nav.users'))
@section('page_title', __('cms.nav.users'))
@section('page_subtitle', __('cms.modules.users_subtitle'))
@section('breadcrumbs') / {{ __('cms.nav.users') }} @endsection

@section('page_actions')
    @if(auth()->user()->hasPermission('users.create'))
        <a href="{{ route('admin.users.create') }}" class="btn btn-sm btn-primary">
            <i class="fa-solid fa-user-plus me-1"></i>{{ __('cms.actions.add_new') }}
        </a>
    @endif
@endsection

@section('content')
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-5"><input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="{{ __('cms.actions.search') }}..."></div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    <option value="active" @selected(request('status') === 'active')>{{ __('cms.status.active') }}</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>{{ __('cms.status.inactive') }}</option>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary">{{ __('cms.actions.filter') }}</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary">{{ __('cms.actions.reset') }}</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table msa-table table-hover">
            <thead>
                <tr>
                    <th>{{ __('cms.fields.name_en') }}</th>
                    <th>Roles & Faculties</th>
                    <th>2FA</th>
                    <th>{{ __('cms.fields.status') }}</th>
                    <th class="text-end">{{ __('cms.fields.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $user->name }}</div>
                            <div class="text-muted small">{{ $user->email }}</div>
                        </td>
                        <td>
                            @foreach($user->globalRoles as $role)
                                <span class="badge bg-primary me-1 mb-1">{{ $role->translated('display_name') }}</span>
                            @endforeach
                            @foreach($user->facultyAssignments as $assign)
                                <span class="badge text-bg-light border me-1 mb-1">
                                    {{ $assign->faculty?->code }}: {{ $assign->role?->translated('display_name') }}
                                </span>
                            @endforeach
                        </td>
                        <td>
                            <span class="badge {{ $user->hasTwoFactorEnabled() ? 'badge-status-published' : 'badge-status-draft' }}">
                                {{ $user->hasTwoFactorEnabled() ? '2FA On' : 'Off' }}
                            </span>
                        </td>
                        <td>
                            <span class="badge {{ $user->is_active ? 'badge-status-active' : 'badge-status-inactive' }}">
                                {{ $user->is_active ? __('cms.status.active') : __('cms.status.inactive') }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            @if(auth()->user()->hasPermission('users.edit') && auth()->user()->canManageUser($user))
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i></a>
                            @endif
                            @if(auth()->user()->hasPermission('users.delete') && auth()->id() !== $user->id && auth()->user()->canManageUser($user) && ! $user->isSuperAdmin())
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="d-inline" onsubmit="return confirm('{{ __('cms.actions.confirm_delete') }}')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-5 text-muted">{{ __('cms.empty.title') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())<div class="card-footer">{{ $users->links() }}</div>@endif
</div>
@endsection
