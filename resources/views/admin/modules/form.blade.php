@extends('layouts.admin')

@section('title', ($item->exists ? __('cms.actions.edit') : __('cms.actions.create')).' '.__('cms.nav.'.$moduleKey))
@section('page_title', ($item->exists ? __('cms.actions.edit') : __('cms.actions.create')).' '.__('cms.nav.'.$moduleKey))
@section('breadcrumbs')
    <span>/</span> <a href="{{ route($routePrefix.'.index') }}">{{ __('cms.nav.'.$moduleKey) }}</a>
    <span>/</span> <span>{{ $item->exists ? __('cms.actions.edit') : __('cms.actions.create') }}</span>
@endsection

@section('content')
<form method="POST" action="{{ $item->exists ? route($routePrefix.'.update', $item) : route($routePrefix.'.store') }}">
    @csrf
    @if($item->exists) @method('PUT') @endif

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header"><h2 class="card-title">{{ __('cms.nav.'.$moduleKey) }}</h2></div>
                <div class="card-body">
                    @if(! $item->exists && ($isAllFacultiesView ?? false))
                        <x-ui.form-field :label="__('cms.fields.faculty')" required>
                            <select name="faculty_id" class="form-select" required>
                                <option value="">— {{ __('cms.fields.faculty') }} —</option>
                                @foreach($accessibleFaculties as $fac)
                                    <option value="{{ $fac->id }}" @selected((int) old('faculty_id') === $fac->id)>{{ $fac->translated('name') }}</option>
                                @endforeach
                            </select>
                        </x-ui.form-field>
                    @endif

                    <div class="row g-3">
                        @foreach($fields as $field)
                            @php($val = old($field['name'], $item->{$field['name']}))
                            @if($val instanceof \Carbon\CarbonInterface)
                                @php($val = $val->format('Y-m-d'))
                            @endif
                            <div class="col-md-{{ $field['col'] ?? 6 }}">
                                <x-ui.form-field :label="$field['label']" :required="!empty($field['required'])">
                                    @if($field['type'] === 'select')
                                        <select name="{{ $field['name'] }}" class="form-select" @required(!empty($field['required']))>
                                            @if(!empty($field['nullable']))<option value="">{{ __('cms.ui.optional') }}</option>@endif
                                            @foreach($field['options'] as $optVal => $optLabel)
                                                <option value="{{ $optVal }}" @selected((string) $val === (string) $optVal)>{{ $optLabel }}</option>
                                            @endforeach
                                        </select>
                                    @elseif($field['type'] === 'textarea')
                                        <textarea name="{{ $field['name'] }}" rows="3" class="form-control" @if(!empty($field['rtl'])) dir="rtl" @endif @required(!empty($field['required']))>{{ $val }}</textarea>
                                    @elseif($field['type'] === 'editor')
                                        <textarea name="{{ $field['name'] }}" data-msa-editor data-height="260" class="form-control" dir="{{ !empty($field['rtl']) ? 'rtl' : 'ltr' }}">{{ $val }}</textarea>
                                    @else
                                        <input type="{{ $field['type'] }}" name="{{ $field['name'] }}" value="{{ $val }}" class="form-control" @if(!empty($field['rtl'])) dir="rtl" @endif @required(!empty($field['required']))>
                                    @endif
                                </x-ui.form-field>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card">
                <div class="card-header"><h2 class="card-title">{{ __('cms.ui.publishing_settings') }}</h2></div>
                <div class="card-body">
                    <x-ui.form-field :label="__('cms.fields.status')">
                        <select name="status" class="form-select">
                            <option value="draft" @selected(old('status', $item->status) === 'draft')>{{ __('cms.status.draft') }}</option>
                            <option value="published" @selected(old('status', $item->status) === 'published')>{{ __('cms.status.published') }}</option>
                            <option value="archived" @selected(old('status', $item->status) === 'archived')>{{ __('cms.status.archived') }}</option>
                        </select>
                    </x-ui.form-field>
                    @if(in_array('sort_order', $item->getFillable(), true))
                    <x-ui.form-field :label="__('cms.fields.sort_order')" class="mb-0">
                        <input type="number" name="sort_order" value="{{ old('sort_order', $item->sort_order ?? 0) }}" class="form-control" min="0">
                    </x-ui.form-field>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="msa-action-bar">
        <x-ui.button variant="secondary" :href="route($routePrefix.'.index')">{{ __('cms.actions.cancel') }}</x-ui.button>
        <x-ui.button type="submit" variant="primary" icon="check">{{ __('cms.actions.save') }}</x-ui.button>
    </div>
</form>
@endsection
