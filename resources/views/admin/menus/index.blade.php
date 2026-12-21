@extends('layouts.admin')

@section('title', __('cms.nav.menus'))
@section('page_title', __('cms.nav.menus'))
@section('page_subtitle', __('cms.modules.menus_subtitle'))
@section('breadcrumbs') / {{ __('cms.nav.menus') }} @endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        @if(auth()->user()->hasPermission('menus.create'))
        <div class="card">
            <div class="card-header"><h3 class="card-title">{{ __('cms.actions.create') }} {{ __('cms.nav.menus') }}</h3></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.menus.store') }}">
                    @csrf
                    @if($isAllFacultiesView ?? false)
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.faculty') }} *</label>
                            <select name="faculty_id" class="form-select form-select-sm" required>
                                <option value="">— {{ __('cms.fields.faculty') }} —</option>
                                @foreach($accessibleFaculties as $fac)
                                    <option value="{{ $fac->id }}">{{ $fac->translated('name') }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">{{ __('cms.fields.name_en') }} *</label>
                        <input type="text" name="name_en" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">{{ __('cms.fields.name_ar') }} *</label>
                        <input type="text" name="name_ar" class="form-control form-control-sm" dir="rtl" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Navigation Location</label>
                        <select name="location" class="form-select form-select-sm">
                            @foreach($locations as $loc)
                                <option value="{{ $loc }}">{{ ucwords(str_replace('_', ' ', $loc)) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100">{{ __('cms.actions.create') }}</button>
                </form>
            </div>
        </div>
        @endif
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="table-responsive">
                <table class="table msa-table table-hover">
                    <thead>
                        <tr>
                            <th>Menu</th>
                            <th>{{ __('cms.fields.faculty') }}</th>
                            <th>Location</th>
                            <th>Items</th>
                            <th class="text-end">{{ __('cms.fields.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($menus as $menu)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $menu->translated('name') }}</div>
                                    <div class="text-muted small font-monospace">{{ $menu->slug }}</div>
                                </td>
                                <td><span class="badge text-bg-light border">{{ $menu->faculty?->code }}</span></td>
                                <td><span class="badge text-bg-light border small">{{ ucwords(str_replace('_', ' ', $menu->location)) }}</span></td>
                                <td><span class="badge text-bg-light border">{{ $menu->items_count }}</span></td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('admin.menus.edit', $menu) }}" class="btn btn-sm btn-gold"><i class="fa-solid fa-diagram-project me-1"></i>{{ __('cms.actions.manage_items') }}</a>
                                    @if(auth()->user()->hasPermission('menus.delete'))
                                        <form method="POST" action="{{ route('admin.menus.destroy', $menu) }}" class="d-inline" onsubmit="return confirm('{{ __('cms.actions.confirm_delete') }}')">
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
        </div>
    </div>
</div>
@endsection
