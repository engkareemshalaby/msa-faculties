@extends('layouts.admin')

@section('title', ($item->exists ? __('cms.actions.edit') : __('cms.actions.create')).' '.__('cms.nav.'.$moduleKey))
@section('page_title', ($item->exists ? __('cms.actions.edit') : __('cms.actions.create')).' '.__('cms.nav.'.$moduleKey))
@section('breadcrumbs') / <a href="{{ route($routePrefix.'.index') }}">{{ __('cms.nav.'.$moduleKey) }}</a> / {{ $item->exists ? __('cms.actions.edit') : __('cms.actions.create') }} @endsection

@section('content')
<form method="POST" action="{{ $item->exists ? route($routePrefix.'.update', $item) : route($routePrefix.'.store') }}">
    @csrf
    @if($item->exists) @method('PUT') @endif

    <div class="row g-4">
        <div class="col-lg-9">
            <div class="card">
                <div class="card-body">
                    @if(! $item->exists && ($isAllFacultiesView ?? false))
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.faculty') }} *</label>
                            <select name="faculty_id" class="form-select" required>
                                <option value="">— {{ __('cms.fields.faculty') }} —</option>
                                @foreach($accessibleFaculties as $fac)
                                    <option value="{{ $fac->id }}" @selected((int) old('faculty_id') === $fac->id)>{{ $fac->translated('name') }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="row g-3">
                        @foreach($fields as $field)
                            @php($val = old($field['name'], $item->{$field['name']}))
                            @if($val instanceof \Carbon\CarbonInterface)
                                @php($val = $val->format('Y-m-d'))
                            @endif
                            <div class="col-md-{{ $field['col'] ?? 6 }}">
                                <label class="form-label small fw-semibold">
                                    {{ $field['label'] }} @if(!empty($field['required'])) * @endif
                                </label>

                                @if($field['type'] === 'select')
                                    <select name="{{ $field['name'] }}" class="form-select" @required(!empty($field['required']))>
                                        @if(!empty($field['nullable']))<option value="">— Optional —</option>@endif
                                        @foreach($field['options'] as $optVal => $optLabel)
                                            <option value="{{ $optVal }}" @selected((string) $val === (string) $optVal)>{{ $optLabel }}</option>
                                        @endforeach
                                    </select>
                                @elseif($field['type'] === 'textarea')
                                    <textarea name="{{ $field['name'] }}" rows="3" class="form-control" @if(!empty($field['rtl'])) dir="rtl" @endif @required(!empty($field['required']))>{{ $val }}</textarea>
                                @elseif($field['type'] === 'editor')
                                    <textarea name="{{ $field['name'] }}" data-msa-editor data-height="240" class="form-control" dir="{{ !empty($field['rtl']) ? 'rtl' : 'ltr' }}">{{ $val }}</textarea>
                                @else
                                    <input type="{{ $field['type'] }}" name="{{ $field['name'] }}" value="{{ $val }}" class="form-control" @if(!empty($field['rtl'])) dir="rtl" @endif @required(!empty($field['required']))>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3">
            <div class="card">
                <div class="card-header"><h3 class="card-title">Publishing</h3></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">{{ __('cms.fields.status') }}</label>
                        <select name="status" class="form-select">
                            <option value="draft" @selected(old('status', $item->status) === 'draft')>{{ __('cms.status.draft') }}</option>
                            <option value="published" @selected(old('status', $item->status) === 'published')>{{ __('cms.status.published') }}</option>
                            <option value="archived" @selected(old('status', $item->status) === 'archived')>{{ __('cms.status.archived') }}</option>
                        </select>
                    </div>
                    @if(in_array('sort_order', $item->getFillable(), true))
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">{{ __('cms.fields.sort_order') }}</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', $item->sort_order ?? 0) }}" class="form-control form-control-sm" min="0">
                    </div>
                    @endif
                    <button type="submit" class="btn btn-primary w-100 mb-2">{{ __('cms.actions.save') }}</button>
                    <a href="{{ route($routePrefix.'.index') }}" class="btn btn-outline-secondary w-100 btn-sm">{{ __('cms.actions.cancel') }}</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
