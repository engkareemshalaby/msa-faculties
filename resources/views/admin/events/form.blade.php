@extends('layouts.admin')

@section('title', $event->exists ? __('cms.actions.edit').' '.__('cms.nav.events') : __('cms.actions.create').' '.__('cms.nav.events'))
@section('page_title', $event->exists ? $event->translated('title') : __('cms.actions.create').' '.__('cms.nav.events'))
@section('breadcrumbs') / <a href="{{ route('admin.events.index') }}">{{ __('cms.nav.events') }}</a> / {{ $event->exists ? __('cms.actions.edit') : __('cms.actions.create') }} @endsection

@section('content')
<form method="POST" action="{{ $event->exists ? route('admin.events.update', $event) : route('admin.events.store') }}">
    @csrf
    @if($event->exists) @method('PUT') @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    @if(! $event->exists && ($isAllFacultiesView ?? false))
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.faculty') }} *</label>
                            <select name="faculty_id" class="form-select" required>
                                <option value="">— {{ __('cms.fields.faculty') }} —</option>
                                @foreach($accessibleFaculties as $fac)
                                    <option value="{{ $fac->id }}">{{ $fac->translated('name') }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.title_en') }} *</label>
                            <input type="text" name="title_en" value="{{ old('title_en', $event->title_en) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.title_ar') }} *</label>
                            <input type="text" name="title_ar" value="{{ old('title_ar', $event->title_ar) }}" class="form-control" dir="rtl" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.location_en') }}</label>
                            <input type="text" name="location_en" value="{{ old('location_en', $event->location_en) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.location_ar') }}</label>
                            <input type="text" name="location_ar" value="{{ old('location_ar', $event->location_ar) }}" class="form-control" dir="rtl">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.organizer_en') }}</label>
                            <input type="text" name="organizer_en" value="{{ old('organizer_en', $event->organizer_en) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.organizer_ar') }}</label>
                            <input type="text" name="organizer_ar" value="{{ old('organizer_ar', $event->organizer_ar) }}" class="form-control" dir="rtl">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">{{ __('cms.fields.description_en') }}</label>
                        <textarea name="description_en" data-msa-editor dir="ltr" class="form-control">{{ old('description_en', $event->description_en) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">{{ __('cms.fields.description_ar') }}</label>
                        <textarea name="description_ar" data-msa-editor dir="rtl" class="form-control">{{ old('description_ar', $event->description_ar) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header"><h3 class="card-title">Schedule & Registration</h3></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">{{ __('cms.fields.status') }}</label>
                        <select name="status" class="form-select">
                            @foreach(config('cms.event_statuses') as $st)
                                <option value="{{ $st }}" @selected(old('status', $event->status) === $st)>{{ __('cms.status.'.$st) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">{{ __('cms.fields.starts_at') }} *</label>
                        <input type="datetime-local" name="starts_at" value="{{ old('starts_at', $event->starts_at?->format('Y-m-d\TH:i')) }}" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">{{ __('cms.fields.ends_at') }}</label>
                        <input type="datetime-local" name="ends_at" value="{{ old('ends_at', $event->ends_at?->format('Y-m-d\TH:i')) }}" class="form-control form-control-sm">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">{{ __('cms.fields.registration_url') }}</label>
                        <input type="url" name="registration_url" value="{{ old('registration_url', $event->registration_url) }}" class="form-control form-control-sm">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">{{ __('cms.fields.capacity') }}</label>
                        <input type="number" name="capacity" value="{{ old('capacity', $event->capacity) }}" class="form-control form-control-sm" min="1">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">{{ __('cms.actions.save') }}</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
