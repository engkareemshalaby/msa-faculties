@extends('layouts.admin')

@section('title', __('cms.nav.faculties'))
@section('page_title', __('cms.nav.faculties'))
@section('page_subtitle', __('cms.modules.faculties_subtitle'))
@section('breadcrumbs') / {{ __('cms.nav.faculties') }} @endsection

@section('page_actions')
    @if(auth()->user()->hasPermission('faculties.create'))
        <a href="{{ route('admin.faculties.create') }}" class="btn btn-sm btn-primary">
            <i class="fa-solid fa-plus me-1"></i>{{ __('cms.actions.add_new') }}
        </a>
    @endif
@endsection

@section('content')
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="{{ __('cms.actions.search') }}...">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">{{ __('cms.fields.status') }}: All</option>
                    <option value="active" @selected(request('status') === 'active')>{{ __('cms.status.active') }}</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>{{ __('cms.status.inactive') }}</option>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary">{{ __('cms.actions.filter') }}</button>
                <a href="{{ route('admin.faculties.index') }}" class="btn btn-sm btn-outline-secondary">{{ __('cms.actions.reset') }}</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table msa-table table-hover">
            <thead>
                <tr>
                    <th>{{ __('cms.fields.code') }}</th>
                    <th>{{ __('cms.fields.faculty') }}</th>
                    <th>{{ __('cms.fields.domain') }}</th>
                    <th class="text-center">{{ __('cms.nav.pages') }} / {{ __('cms.nav.news') }} / {{ __('cms.nav.programs') }}</th>
                    <th>{{ __('cms.fields.status') }}</th>
                    <th class="text-end">{{ __('cms.fields.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($faculties as $faculty)
                    <tr>
                        <td>
                            <span class="badge fw-bold text-white px-2 py-1" style="background:{{ $faculty->primary_color }};border-bottom:2px solid {{ $faculty->secondary_color }};">
                                {{ $faculty->code }}
                            </span>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $faculty->name_en }}</div>
                            <div class="text-muted small" dir="rtl">{{ $faculty->name_ar }}</div>
                        </td>
                        <td>
                            <div class="small font-monospace">{{ $faculty->primaryDomain?->domain ?? '—' }}</div>
                            <div class="small text-muted">
                                Dev: <a href="{{ $faculty->localDevUrl() }}" target="_blank" class="text-decoration-none">/faculty/{{ $faculty->slug }}</a>
                            </div>
                        </td>
                        <td class="text-center small">
                            <span class="badge text-bg-light border">{{ $faculty->pages_count }}</span>
                            <span class="badge text-bg-light border">{{ $faculty->news_count }}</span>
                            <span class="badge text-bg-light border">{{ $faculty->academic_programs_count }}</span>
                        </td>
                        <td>
                            <span class="badge {{ $faculty->is_active ? 'badge-status-active' : 'badge-status-inactive' }}">
                                {{ $faculty->is_active ? __('cms.status.active') : __('cms.status.inactive') }}
                            </span>
                            @if($faculty->maintenance_mode)
                                <span class="badge badge-status-pending_review ms-1">{{ __('cms.status.maintenance') }}</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            @if(auth()->user()->hasPermission('faculties.edit'))
                                <a href="{{ route('admin.faculties.edit', $faculty) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.faculties.toggle', $faculty) }}" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-secondary" title="{{ $faculty->is_active ? __('cms.actions.deactivate') : __('cms.actions.activate') }}">
                                        <i class="fa-solid {{ $faculty->is_active ? 'fa-pause' : 'fa-play' }}"></i>
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-5 text-muted">{{ __('cms.empty.title') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($faculties->hasPages())
        <div class="card-footer">{{ $faculties->links() }}</div>
    @endif
</div>
@endsection
