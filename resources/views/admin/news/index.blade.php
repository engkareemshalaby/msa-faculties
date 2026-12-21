@extends('layouts.admin')

@section('title', __('cms.nav.news'))
@section('page_title', __('cms.nav.news'))
@section('page_subtitle', __('cms.modules.news_subtitle'))
@section('breadcrumbs') <span>/</span> <span>{{ __('cms.nav.news') }}</span> @endsection

@section('page_actions')
    @if(auth()->user()->hasPermission('news.create'))
        <x-ui.button variant="primary" size="sm" :href="route('admin.news.create')" icon="plus">{{ __('cms.actions.add_new') }}</x-ui.button>
    @endif
@endsection

@section('content')
<x-ui.filter-bar :action="route('admin.news.index')">
    <input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm" style="max-width:260px;" placeholder="{{ __('cms.actions.search') }}...">
    @if(($isAllFacultiesView ?? false) && isset($accessibleFaculties))
        <select name="faculty_id" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
            <option value="">{{ __('cms.ui.all_faculties_filter') }}</option>
            @foreach($accessibleFaculties as $fac)
                <option value="{{ $fac->id }}" @selected((int) request('faculty_id') === $fac->id)>{{ $fac->translated('short_name') ?: $fac->code }}</option>
            @endforeach
        </select>
    @endif
    <select name="status" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
        <option value="">{{ __('cms.ui.all_statuses') }}</option>
        @foreach(config('cms.editorial_statuses') as $st)
            <option value="{{ $st }}" @selected(request('status') === $st)>{{ __('cms.status.'.$st) }}</option>
        @endforeach
    </select>
    <select name="sort" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
        <option value="newest" @selected(request('sort', 'newest') === 'newest')>{{ __('cms.ui.sort_newest') }}</option>
        <option value="oldest" @selected(request('sort') === 'oldest')>{{ __('cms.ui.sort_oldest') }}</option>
        <option value="title_asc" @selected(request('sort') === 'title_asc')>{{ __('cms.ui.sort_title_asc') }}</option>
    </select>
    <div class="form-check ms-1">
        <input class="form-check-input" type="checkbox" name="trashed" value="1" id="n_trash" @checked(request('trashed') === '1') onchange="this.form.submit()">
        <label class="form-check-label small text-muted" for="n_trash">{{ __('cms.ui.trashed') }}</label>
    </div>
    <x-slot:end>
        <x-ui.button type="submit" variant="secondary" size="sm">{{ __('cms.actions.filter') }}</x-ui.button>
        @if(request()->hasAny(['search', 'status', 'faculty_id', 'trashed', 'sort']))
            <x-ui.button variant="ghost" size="sm" :href="route('admin.news.index')">{{ __('cms.actions.reset') }}</x-ui.button>
        @endif
    </x-slot:end>
</x-ui.filter-bar>

@if($newsItems->isEmpty())
    <div class="card">
        <x-ui.empty-state icon="news">
            @if(auth()->user()->hasPermission('news.create'))
                <x-slot:action>
                    <x-ui.button variant="primary" size="sm" :href="route('admin.news.create')" icon="plus">{{ __('cms.actions.add_new') }}</x-ui.button>
                </x-slot:action>
            @endif
        </x-ui.empty-state>
    </div>
@else
<form method="POST" action="{{ route('admin.news.bulk') }}">
    @csrf
    <div data-msa-bulk-bar="news" class="d-none msa-toolbar border-warning-subtle">
        <span class="small fw-semibold"><span data-msa-bulk-count>0</span> {{ __('cms.actions.bulk_action') }}</span>
        <div class="d-flex align-items-center gap-2">
            <select name="action" class="form-select form-select-sm" style="width:170px;">
                <option value="publish">{{ __('cms.actions.publish') }}</option>
                <option value="approve">{{ __('cms.actions.approve') }}</option>
                <option value="archive">{{ __('cms.actions.archive') }}</option>
                <option value="delete">{{ __('cms.actions.delete') }}</option>
            </select>
            <x-ui.button type="submit" variant="primary" size="sm">{{ __('cms.actions.apply') }}</x-ui.button>
        </div>
    </div>

    <x-ui.table :paginator="$newsItems">
        <thead>
            <tr>
                <th style="width:36px;"><input type="checkbox" class="form-check-input" data-msa-select-all="news"></th>
                <th>{{ __('cms.nav.news') }}</th>
                <th>{{ __('cms.fields.faculty') }}</th>
                <th>{{ __('cms.fields.author') }}</th>
                <th>{{ __('cms.fields.status') }}</th>
                <th>{{ __('cms.fields.published_at') }}</th>
                <th class="text-end">{{ __('cms.fields.actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($newsItems as $item)
                <tr>
                    <td><input type="checkbox" class="form-check-input" name="ids[]" value="{{ $item->id }}" data-msa-select-item="news"></td>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            @if($item->featuredImage?->thumbnailUrl())
                                <img src="{{ $item->featuredImage->thumbnailUrl() }}" alt="" class="msa-row-thumb">
                            @else
                                <span class="msa-row-thumb-placeholder"><x-ui.icon name="news" class="msa-icon msa-icon-sm" /></span>
                            @endif
                            <div class="min-w-0">
                                <a href="{{ $item->trashed() ? '#' : route('admin.news.edit', $item) }}" class="fw-semibold text-body d-block text-truncate" style="max-width:360px;">
                                    {{ $item->translated('title') }}
                                </a>
                                <div class="text-muted small">{{ $item->category?->translated('name') ?? __('cms.ui.none') }}</div>
                            </div>
                        </div>
                    </td>
                    <td><span class="msa-faculty-chip">{{ $item->faculty?->code }}</span></td>
                    <td class="small text-muted">{{ $item->author?->name ?? '—' }}</td>
                    <td><x-ui.status-badge :status="$item->status" /></td>
                    <td class="small text-muted text-nowrap">
                        {{ $item->published_at?->format('d M Y') ?? ($item->scheduled_at?->format('d M Y H:i') ?? '—') }}
                    </td>
                    <td class="text-end">
                        @if($item->trashed())
                            <button type="button" class="btn btn-sm btn-secondary-surface" onclick="document.getElementById('restore_news_{{ $item->id }}').submit();">
                                <x-ui.icon name="restore" class="msa-icon msa-icon-sm" />{{ __('cms.actions.restore') }}
                            </button>
                        @else
                            <x-ui.action-menu>
                                @if(auth()->user()->hasPermission('news.edit'))
                                    <a href="{{ route('admin.news.edit', $item) }}" class="dropdown-item">
                                        <x-ui.icon name="edit" class="msa-icon msa-icon-sm" />{{ __('cms.actions.edit') }}
                                    </a>
                                @endif
                                <a href="{{ route('admin.news.preview', $item) }}" target="_blank" class="dropdown-item">
                                    <x-ui.icon name="eye" class="msa-icon msa-icon-sm" />{{ __('cms.actions.preview') }}
                                </a>
                                @if(auth()->user()->hasPermission('news.delete'))
                                    <hr class="dropdown-divider my-1">
                                    <button type="button" class="dropdown-item text-danger" onclick="if(confirm('{{ __('cms.actions.confirm_delete') }}')) document.getElementById('delete_news_{{ $item->id }}').submit();">
                                        <x-ui.icon name="trash" class="msa-icon msa-icon-sm" />{{ __('cms.actions.delete') }}
                                    </button>
                                @endif
                            </x-ui.action-menu>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </x-ui.table>
</form>

@foreach($newsItems as $item)
    @if($item->trashed())
        <form id="restore_news_{{ $item->id }}" method="POST" action="{{ route('admin.news.restore', $item->id) }}" class="d-none">@csrf</form>
    @else
        <form id="delete_news_{{ $item->id }}" method="POST" action="{{ route('admin.news.destroy', $item) }}" class="d-none">@csrf @method('DELETE')</form>
    @endif
@endforeach
@endif
@endsection
