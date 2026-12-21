@extends('layouts.admin')

@section('title', __('cms.nav.news'))
@section('page_title', __('cms.nav.news'))
@section('page_subtitle', __('cms.modules.news_subtitle'))
@section('breadcrumbs') / {{ __('cms.nav.news') }} @endsection

@section('page_actions')
    @if(auth()->user()->hasPermission('news.create'))
        <a href="{{ route('admin.news.create') }}" class="btn btn-sm btn-primary"><i class="fa-solid fa-plus me-1"></i>{{ __('cms.actions.add_new') }}</a>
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
                    <input class="form-check-input" type="checkbox" name="trashed" value="1" id="n_trash" @checked(request('trashed') === '1')>
                    <label class="form-check-label small" for="n_trash">Trashed</label>
                </div>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary">{{ __('cms.actions.filter') }}</button>
                <a href="{{ route('admin.news.index') }}" class="btn btn-sm btn-outline-secondary">{{ __('cms.actions.reset') }}</a>
            </div>
        </form>
    </div>
</div>

<form method="POST" action="{{ route('admin.news.bulk') }}">
    @csrf
    <div data-msa-bulk-bar="news" class="d-none alert alert-light border d-flex align-items-center justify-content-between py-2 mb-3">
        <span class="small fw-semibold"><span data-msa-bulk-count>0</span> selected</span>
        <div class="d-flex gap-2">
            <select name="action" class="form-select form-select-sm" style="width:160px;">
                <option value="publish">{{ __('cms.actions.publish') }}</option>
                <option value="approve">{{ __('cms.actions.approve') }}</option>
                <option value="archive">{{ __('cms.actions.archive') }}</option>
                <option value="delete">{{ __('cms.actions.delete') }}</option>
            </select>
            <button type="submit" class="btn btn-sm btn-primary">{{ __('cms.actions.apply') }}</button>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table msa-table table-hover">
                <thead>
                    <tr>
                        <th style="width:36px;"><input type="checkbox" class="form-check-input" data-msa-select-all="news"></th>
                        <th>{{ __('cms.fields.title_en') }}</th>
                        <th>{{ __('cms.fields.faculty') }}</th>
                        <th>{{ __('cms.fields.category') }}</th>
                        <th>{{ __('cms.fields.status') }}</th>
                        <th>{{ __('cms.fields.published_at') }}</th>
                        <th class="text-end">{{ __('cms.fields.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($newsItems as $item)
                        <tr>
                            <td><input type="checkbox" class="form-check-input" name="ids[]" value="{{ $item->id }}" data-msa-select-item="news"></td>
                            <td>
                                <div class="fw-semibold">{{ $item->translated('title') }}</div>
                                <div class="text-muted small">{{ $item->author?->name }}</div>
                            </td>
                            <td><span class="badge text-bg-light border">{{ $item->faculty?->code }}</span></td>
                            <td class="small">{{ $item->category?->translated('name') ?? '—' }}</td>
                            <td><span class="badge badge-status-{{ $item->status }}">{{ __('cms.status.'.$item->status) }}</span></td>
                            <td class="small text-muted">{{ $item->published_at?->format('d M Y') ?? ($item->scheduled_at ? 'Scheduled: '.$item->scheduled_at->format('d M') : '—') }}</td>
                            <td class="text-end text-nowrap">
                                @if($item->trashed())
                                    <a href="{{ route('admin.news.restore', $item->id) }}" onclick="event.preventDefault(); document.getElementById('restore_news_{{ $item->id }}').submit();" class="btn btn-sm btn-outline-success">{{ __('cms.actions.restore') }}</a>
                                @else
                                    <a href="{{ route('admin.news.preview', $item) }}" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-eye"></i></a>
                                    @if(auth()->user()->hasPermission('news.edit'))
                                        <a href="{{ route('admin.news.edit', $item) }}" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i></a>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-5 text-muted">{{ __('cms.empty.title') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($newsItems->hasPages())<div class="card-footer">{{ $newsItems->links() }}</div>@endif
    </div>
</form>

@foreach($newsItems as $item)
    @if($item->trashed())
        <form id="restore_news_{{ $item->id }}" method="POST" action="{{ route('admin.news.restore', $item->id) }}" class="d-none">@csrf</form>
    @endif
@endforeach
@endsection
