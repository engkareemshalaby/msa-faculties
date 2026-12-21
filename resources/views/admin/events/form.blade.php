@extends('layouts.admin')

@section('title', $event->exists ? $event->translated('title') : __('cms.actions.create').' '.__('cms.nav.events'))
@section('page_title', $event->exists ? $event->translated('title') : __('cms.actions.create').' '.__('cms.nav.events'))
@section('breadcrumbs')
    <span>/</span> <a href="{{ route('admin.events.index') }}">{{ __('cms.nav.events') }}</a>
    <span>/</span> <span>{{ $event->exists ? __('cms.actions.edit') : __('cms.actions.create') }}</span>
@endsection

@section('content')
<form method="POST" action="{{ $event->exists ? route('admin.events.update', $event) : route('admin.events.store') }}">
    @csrf
    @if($event->exists) @method('PUT') @endif

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">{{ __('cms.nav.events') }}</h2>
                    <x-ui.bilingual-tabs scope="event" />
                </div>
                <div class="card-body">
                    @if(! $event->exists && ($isAllFacultiesView ?? false))
                        <x-ui.form-field :label="__('cms.fields.faculty')" required>
                            <select name="faculty_id" class="form-select" required>
                                <option value="">— {{ __('cms.fields.faculty') }} —</option>
                                @foreach($accessibleFaculties as $fac)
                                    <option value="{{ $fac->id }}">{{ $fac->translated('name') }}</option>
                                @endforeach
                            </select>
                        </x-ui.form-field>
                    @endif

                    <div data-lang-pane="event" data-lang="en">
                        <x-ui.form-field :label="__('cms.fields.title_en')" required>
                            <input type="text" name="title_en" value="{{ old('title_en', $event->title_en) }}" class="form-control" required>
                        </x-ui.form-field>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <x-ui.form-field :label="__('cms.fields.location_en')">
                                    <input type="text" name="location_en" value="{{ old('location_en', $event->location_en) }}" class="form-control">
                                </x-ui.form-field>
                            </div>
                            <div class="col-md-6">
                                <x-ui.form-field :label="__('cms.fields.organizer_en')">
                                    <input type="text" name="organizer_en" value="{{ old('organizer_en', $event->organizer_en) }}" class="form-control">
                                </x-ui.form-field>
                            </div>
                        </div>
                        <x-ui.form-field :label="__('cms.fields.description_en')">
                            <textarea name="description_en" data-msa-editor dir="ltr" class="form-control">{{ old('description_en', $event->description_en) }}</textarea>
                        </x-ui.form-field>
                    </div>

                    <div data-lang-pane="event" data-lang="ar" class="d-none" dir="rtl">
                        <x-ui.form-field :label="__('cms.fields.title_ar')" required>
                            <input type="text" name="title_ar" value="{{ old('title_ar', $event->title_ar) }}" class="form-control" dir="rtl" required>
                        </x-ui.form-field>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <x-ui.form-field :label="__('cms.fields.location_ar')">
                                    <input type="text" name="location_ar" value="{{ old('location_ar', $event->location_ar) }}" class="form-control" dir="rtl">
                                </x-ui.form-field>
                            </div>
                            <div class="col-md-6">
                                <x-ui.form-field :label="__('cms.fields.organizer_ar')">
                                    <input type="text" name="organizer_ar" value="{{ old('organizer_ar', $event->organizer_ar) }}" class="form-control" dir="rtl">
                                </x-ui.form-field>
                            </div>
                        </div>
                        <x-ui.form-field :label="__('cms.fields.description_ar')">
                            <textarea name="description_ar" data-msa-editor dir="rtl" class="form-control">{{ old('description_ar', $event->description_ar) }}</textarea>
                        </x-ui.form-field>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card">
                <div class="card-header"><h2 class="card-title">{{ __('cms.ui.schedule_registration') }}</h2></div>
                <div class="card-body">
                    <x-ui.form-field :label="__('cms.fields.status')">
                        <select name="status" class="form-select">
                            @foreach(config('cms.event_statuses') as $st)
                                <option value="{{ $st }}" @selected(old('status', $event->status) === $st)>{{ __('cms.status.'.$st) }}</option>
                            @endforeach
                        </select>
                    </x-ui.form-field>

                    <x-ui.form-field :label="__('cms.fields.starts_at')" required>
                        <input type="datetime-local" name="starts_at" value="{{ old('starts_at', $event->starts_at?->format('Y-m-d\TH:i')) }}" class="form-control" required>
                    </x-ui.form-field>

                    <x-ui.form-field :label="__('cms.fields.ends_at')">
                        <input type="datetime-local" name="ends_at" value="{{ old('ends_at', $event->ends_at?->format('Y-m-d\TH:i')) }}" class="form-control">
                    </x-ui.form-field>

                    <x-ui.form-field :label="__('cms.fields.registration_url')">
                        <input type="url" name="registration_url" value="{{ old('registration_url', $event->registration_url) }}" class="form-control">
                    </x-ui.form-field>

                    <x-ui.form-field :label="__('cms.fields.capacity')">
                        <input type="number" name="capacity" value="{{ old('capacity', $event->capacity) }}" class="form-control" min="1">
                    </x-ui.form-field>

                    <x-ui.form-field :label="__('cms.fields.featured_image')" class="mb-0">
                        <input type="hidden" id="event_featured_image_id" name="featured_image_id" value="{{ old('featured_image_id', $event->featured_image_id) }}">
                        <div id="event_featured_preview" class="mb-2">
                            @if($event->featuredImage)
                                <img src="{{ $event->featuredImage->thumbnailUrl() }}" class="rounded border w-100" style="max-height:140px;object-fit:cover;">
                            @endif
                        </div>
                        <x-ui.button variant="secondary" size="sm" icon="media" class="w-100" data-msa-media-target="event_featured_image_id" data-msa-media-preview="event_featured_preview">
                            {{ __('cms.actions.select_media') }}
                        </x-ui.button>
                    </x-ui.form-field>
                </div>
            </div>
        </div>
    </div>

    <div class="msa-action-bar">
        <x-ui.button variant="secondary" :href="route('admin.events.index')">{{ __('cms.actions.cancel') }}</x-ui.button>
        <x-ui.button type="submit" variant="primary" icon="check">{{ __('cms.actions.save') }}</x-ui.button>
    </div>
</form>
@endsection
