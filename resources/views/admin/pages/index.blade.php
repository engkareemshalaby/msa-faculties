@extends('layouts.admin')

@section('title', __('cms.nav.pages'))
@section('page_title', __('cms.nav.pages'))
@section('page_subtitle', __('cms.modules.pages_subtitle'))
@section('breadcrumbs') <span>/</span> <span>{{ __('cms.nav.pages') }}</span> @endsection

@section('page_actions')
    @if(auth()->user()->hasPermission('pages.create'))
        <x-ui.button variant="primary" size="sm" :href="route('admin.pages.create')" icon="plus">{{ __('cms.actions.add_new') }}</x-ui.button>
    @endif
@endsection

@section('content')
<x-ui.filter-bar :action="route('admin.pages.index')">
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
        <input class="form-check-input" type="checkbox" name="trashed" value="1" id="p_trash" @checked(request('trashed') === '1') onchange="this.form.submit()">
        <label class="form-check-label small text-muted" for="p_trash">{{ __('cms.ui.trashed') }}</label>
    </div>
    <x-slot:end>
        <x-ui.button type="submit" variant="secondary" size="sm">{{ __('cms.actions.filter') }}</x-ui.button>
        @if(request()->hasAny(['search', 'status', 'faculty_id', 'trashed', 'sort']))
            <x-ui.button variant="ghost" size="sm" :href="route('admin.pages.index')">{{ __('cms.actions.reset') }}</x-ui.button>
        @endif
    </x-slot:end>
</x-ui.filter-bar>

@if($pages->isEmpty())
    <div class="card">
        <x-ui.empty-state icon="pages">
            @if(auth()->user()->hasPermission('pages.create'))
                <x-slot:action>
                    <x-ui.button variant="primary" size="sm" :href="route('admin.pages.create')" icon="plus">{{ __('cms.actions.add_new') }}</x-ui.button>
                </x-slot:action>
            @endif
        </x-ui.empty-state>
    </div>
@else
    <x-ui.table :paginator="$pages">
        <thead>
            <tr>
                <th>{{ __('cms.fields.title_en') }}</th>
                <th>{{ __('cms.fields.faculty') }}</th>
                <th>{{ __('cms.page_builder.title') }}</th>
                <th>{{ __('cms.fields.status') }}</th>
                <th>{{ __('cms.fields.updated_at') }}</th>
                <th class="text-end">{{ __('cms.fields.actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pages as $page)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <a href="{{ $page->trashed() ? '#' : route('admin.pages.edit', $page) }}" class="fw-semibold text-body">{{ $page->translated('title') }}</a>
                            @if($page->is_homepage)
                                <span class="msa-faculty-chip" style="border-color:var(--msa-gold-border);color:#9A7B42;">{{ __('cms.ui.home_badge') }}</span>
                            @endif
                        </div>
                        <div class="text-muted small font-monospace">/{{ $page->slug_en }}</div>
                    </td>
                    <td><span class="msa-faculty-chip">{{ $page->faculty?->code }}</span></td>
                    <td class="small text-muted">{{ __('cms.ui.sections_count', ['count' => $page->sections_count]) }}</td>
                    <td><x-ui.status-badge :status="$page->status" /></td>
                    <td class="small text-muted text-nowrap">{{ $page->updated_at?->format('d M Y') }}</td>
                    <td class="text-end">
                        @if($page->trashed())
                            @if(auth()->user()->hasPermission('pages.restore'))
                                <form method="POST" action="{{ route('admin.pages.restore', $page->id) }}" class="d-inline">
                                    @csrf
                                    <x-ui.button type="submit" variant="secondary" size="sm" icon="restore">{{ __('cms.actions.restore') }}</x-ui.button>
                                </form>
                            @endif
                        @else
                            <x-ui.action-menu>
                                @if(auth()->user()->hasPermission('pages.edit'))
                                    <a href="{{ route('admin.pages.builder', $page) }}" class="dropdown-item">
                                        <x-ui.icon name="blocks" class="msa-icon msa-icon-sm" />{{ __('cms.actions.manage_sections') }}
                                    </a>
                                    <a href="{{ route('admin.pages.edit', $page) }}" class="dropdown-item">
                                        <x-ui.icon name="edit" class="msa-icon msa-icon-sm" />{{ __('cms.actions.edit') }}
                                    </a>
                                @endif
                                <a href="{{ route('admin.pages.preview', $page) }}" target="_blank" class="dropdown-item">
                                    <x-ui.icon name="eye" class="msa-icon msa-icon-sm" />{{ __('cms.actions.preview') }}
                                </a>
                                @if(auth()->user()->hasPermission('pages.delete'))
                                    <hr class="dropdown-divider my-1">
                                    <form method="POST" action="{{ route('admin.pages.destroy', $page) }}" onsubmit="return confirm('{{ __('cms.actions.confirm_delete') }}')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger">
                                            <x-ui.icon name="trash" class="msa-icon msa-icon-sm" />{{ __('cms.actions.delete') }}
                                        </button>
                                    </form>
                                @endif
                            </x-ui.action-menu>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </x-ui.table>
@endif
@endsection
