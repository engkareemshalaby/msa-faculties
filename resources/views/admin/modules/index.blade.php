@extends('layouts.admin')

@section('title', __('cms.nav.'.$moduleKey))
@section('page_title', __('cms.nav.'.$moduleKey))
@section('page_subtitle', __('cms.modules.'.$moduleKey.'_subtitle'))
@section('breadcrumbs') / {{ __('cms.nav.'.$moduleKey) }} @endsection

@section('page_actions')
    @if(auth()->user()->hasPermission($permissionPrefix.'.create'))
        <a href="{{ route($routePrefix.'.create') }}" class="btn btn-sm btn-primary">
            <i class="fa-solid fa-plus me-1"></i>{{ __('cms.actions.add_new') }}
        </a>
    @endif
@endsection

@section('content')
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-6"><input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="{{ __('cms.actions.search') }}..."></div>
            <div class="col-md-6 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary">{{ __('cms.actions.filter') }}</button>
                <a href="{{ route($routePrefix.'.index') }}" class="btn btn-sm btn-outline-secondary">{{ __('cms.actions.reset') }}</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table msa-table table-hover">
            <thead>
                <tr>
                    <th>{{ __('cms.fields.title_en') }}</th>
                    <th>{{ __('cms.fields.faculty') }}</th>
                    <th>{{ $extraColumnLabel }}</th>
                    <th>{{ __('cms.fields.status') }}</th>
                    <th class="text-end">{{ __('cms.fields.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    <tr>
                        <td class="fw-semibold">{{ $item->translated($titleField) }}</td>
                        <td><span class="badge text-bg-light border">{{ $item->faculty?->code }}</span></td>
                        <td class="small text-muted">{{ $extraColumnCallback($item) }}</td>
                        <td><span class="badge badge-status-{{ $item->status }}">{{ __('cms.status.'.$item->status) }}</span></td>
                        <td class="text-end text-nowrap">
                            @if(auth()->user()->hasPermission($permissionPrefix.'.edit'))
                                <a href="{{ route($routePrefix.'.edit', $item) }}" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i></a>
                            @endif
                            @if(auth()->user()->hasPermission($permissionPrefix.'.delete'))
                                <form method="POST" action="{{ route($routePrefix.'.destroy', $item) }}" class="d-inline" onsubmit="return confirm('{{ __('cms.actions.confirm_delete') }}')">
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
    @if($items->hasPages())<div class="card-footer">{{ $items->links() }}</div>@endif
</div>
@endsection
