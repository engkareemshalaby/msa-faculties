@extends('layouts.admin')

@section('title', __('cms.nav.pages'))
@section('page_title', __('cms.nav.pages'))
@section('page_subtitle', __('cms.modules.pages_subtitle'))
@section('breadcrumbs') / {{ __('cms.nav.pages') }} @endsection

@section('page_actions')
    @if(auth()->user()->hasPermission('pages.create'))
        <a href="{{ route('admin.pages.create') }}" class="btn btn-sm btn-primary">
            <i class="fa-solid fa-plus me-1"></i>{{ __('cms.actions.add_new') }}
        </a>
    @endif
@endsection

@section('content')
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-4"><input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="{{ __('cms.actions.search') }}..."></div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    @foreach(config('cms.editorial_statuses') as $st)
                        <option value="{{ $st }}" @selected(request('status') === $st)>{{ __('cms.status.'.$st) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="trashed" value="1" id="p_trash" @checked(request('trashed') === '1')>
                    <label class="form-check-label small" for="p_trash">Trashed</label>
                </div>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary">{{ __('cms.actions.filter') }}</button>
                <a href="{{ route('admin.pages.index') }}" class="btn btn-sm btn-outline-secondary">{{ __('cms.actions.reset') }}</a>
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
                    <th>Sections</th>
                    <th>{{ __('cms.fields.status') }}</th>
                    <th class="text-end">{{ __('cms.fields.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pages as $page)
                    <tr>
                        <td>
                            <div class="fw-semibold">
                                {{ $page->translated('title') }}
                                @if($page->is_homepage)<span class="badge bg-warning text-dark ms-1">Home</span>@endif
                            </div>
                            <div class="text-muted small font-monospace">/{{ $page->slug_en }}</div>
                        </td>
                        <td><span class="badge text-bg-light border">{{ $page->faculty?->code }}</span></td>
                        <td><span class="badge text-bg-light border">{{ $page->sections_count }}</span></td>
                        <td><span class="badge badge-status-{{ $page->status }}">{{ __('cms.status.'.$page->status) }}</span></td>
                        <td class="text-end text-nowrap">
                            @if($page->trashed())
                                @if(auth()->user()->hasPermission('pages.restore'))
                                    <form method="POST" action="{{ route('admin.pages.restore', $page->id) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-success">{{ __('cms.actions.restore') }}</button>
                                    </form>
                                @endif
                            @else
                                <a href="{{ route('admin.pages.preview', $page) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="{{ __('cms.actions.preview') }}"><i class="fa-solid fa-eye"></i></a>
                                @if(auth()->user()->hasPermission('pages.edit'))
                                    <a href="{{ route('admin.pages.builder', $page) }}" class="btn btn-sm btn-gold" title="{{ __('cms.actions.manage_sections') }}"><i class="fa-solid fa-cubes me-1"></i>{{ __('cms.actions.manage_sections') }}</a>
                                    <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i></a>
                                @endif
                                @if(auth()->user()->hasPermission('pages.delete'))
                                    <form method="POST" action="{{ route('admin.pages.destroy', $page) }}" class="d-inline" onsubmit="return confirm('{{ __('cms.actions.confirm_delete') }}')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                @endif
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-5 text-muted">{{ __('cms.empty.title') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($pages->hasPages())<div class="card-footer">{{ $pages->links() }}</div>@endif
</div>
@endsection
