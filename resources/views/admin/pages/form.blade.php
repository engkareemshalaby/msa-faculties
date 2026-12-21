@extends('layouts.admin')

@section('title', $page->exists ? __('cms.actions.edit').' '.$page->translated('title') : __('cms.actions.create').' '.__('cms.nav.pages'))
@section('page_title', $page->exists ? $page->translated('title') : __('cms.actions.create').' '.__('cms.nav.pages'))
@section('breadcrumbs') / <a href="{{ route('admin.pages.index') }}">{{ __('cms.nav.pages') }}</a> / {{ $page->exists ? __('cms.actions.edit') : __('cms.actions.create') }} @endsection

@section('page_actions')
    @if($page->exists)
        <a href="{{ route('admin.pages.builder', $page) }}" class="btn btn-sm btn-gold"><i class="fa-solid fa-cubes me-1"></i>{{ __('cms.actions.manage_sections') }}</a>
        <a href="{{ route('admin.pages.preview', $page) }}" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-eye me-1"></i>{{ __('cms.actions.preview') }}</a>
    @endif
@endsection

@section('content')
<form method="POST" action="{{ $page->exists ? route('admin.pages.update', $page) : route('admin.pages.store') }}">
    @csrf
    @if($page->exists) @method('PUT') @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-body">
                    @if(! $page->exists && ($isAllFacultiesView ?? false))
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

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.title_en') }} *</label>
                            <input type="text" name="title_en" value="{{ old('title_en', $page->title_en) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.title_ar') }} *</label>
                            <input type="text" name="title_ar" value="{{ old('title_ar', $page->title_ar) }}" class="form-control" dir="rtl" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.slug_en') }}</label>
                            <input type="text" name="slug_en" value="{{ old('slug_en', $page->slug_en) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.slug_ar') }}</label>
                            <input type="text" name="slug_ar" value="{{ old('slug_ar', $page->slug_ar) }}" class="form-control">
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.excerpt_en') }}</label>
                            <textarea name="excerpt_en" rows="3" class="form-control">{{ old('excerpt_en', $page->excerpt_en) }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.excerpt_ar') }}</label>
                            <textarea name="excerpt_ar" rows="3" class="form-control" dir="rtl">{{ old('excerpt_ar', $page->excerpt_ar) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- SEO Panel --}}
            <div class="card">
                <div class="card-header"><h3 class="card-title">SEO & Open Graph</h3></div>
                <div class="card-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small">{{ __('cms.fields.meta_title_en') }}</label>
                            <input type="text" name="meta_title_en" value="{{ old('meta_title_en', $page->meta_title_en) }}" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">{{ __('cms.fields.meta_title_ar') }}</label>
                            <input type="text" name="meta_title_ar" value="{{ old('meta_title_ar', $page->meta_title_ar) }}" class="form-control form-control-sm" dir="rtl">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">{{ __('cms.fields.meta_description_en') }}</label>
                            <textarea name="meta_description_en" rows="2" class="form-control form-control-sm">{{ old('meta_description_en', $page->meta_description_en) }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">{{ __('cms.fields.meta_description_ar') }}</label>
                            <textarea name="meta_description_ar" rows="2" class="form-control form-control-sm" dir="rtl">{{ old('meta_description_ar', $page->meta_description_ar) }}</textarea>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small">{{ __('cms.fields.canonical_url') }}</label>
                            <input type="url" name="canonical_url" value="{{ old('canonical_url', $page->canonical_url) }}" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="no_index" value="1" id="p_noindex" @checked(old('no_index', $page->no_index))>
                                <label class="form-check-label small" for="p_noindex">{{ __('cms.fields.no_index') }}</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header"><h3 class="card-title">Publishing</h3></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">{{ __('cms.fields.status') }}</label>
                        <select name="status" class="form-select">
                            @foreach(config('cms.editorial_statuses') as $st)
                                <option value="{{ $st }}" @selected(old('status', $page->status) === $st)>{{ __('cms.status.'.$st) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">{{ __('cms.fields.scheduled_at') }}</label>
                        <input type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at', $page->scheduled_at?->format('Y-m-d\TH:i')) }}" class="form-control form-control-sm">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Template</label>
                        <select name="template" class="form-select form-select-sm">
                            <option value="default" @selected(old('template', $page->template) === 'default')>Default Academic Page</option>
                            <option value="homepage" @selected(old('template', $page->template) === 'homepage')>Faculty Homepage</option>
                            <option value="landing" @selected(old('template', $page->template) === 'landing')>Campaign / Admissions Landing</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Parent Page</label>
                        <select name="parent_id" class="form-select form-select-sm">
                            <option value="">None (Top Level)</option>
                            @foreach($parentPages as $parent)
                                <option value="{{ $parent->id }}" @selected((int) old('parent_id', $page->parent_id) === $parent->id)>{{ $parent->translated('title') }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="is_homepage" value="1" id="p_home" @checked(old('is_homepage', $page->is_homepage))>
                        <label class="form-check-label small fw-semibold" for="p_home">{{ __('cms.fields.is_homepage') }}</label>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">{{ __('cms.actions.save') }}</button>
                </div>
            </div>

            @if($page->exists && $page->revisions->isNotEmpty())
            <div class="card">
                <div class="card-header"><h3 class="card-title">Revision History</h3></div>
                <ul class="list-group list-group-flush small">
                    @foreach($page->revisions->take(5) as $rev)
                        <li class="list-group-item d-flex justify-content-between">
                            <span>v{{ $rev->version }} — {{ $rev->note ?: 'Updated' }}</span>
                            <span class="text-muted">{{ $rev->created_at?->diffForHumans() }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
            @endif
        </div>
    </div>
</form>
@endsection
