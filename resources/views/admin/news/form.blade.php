@extends('layouts.admin')

@section('title', $news->exists ? __('cms.actions.edit').' '.__('cms.nav.news') : __('cms.actions.create').' '.__('cms.nav.news'))
@section('page_title', $news->exists ? $news->translated('title') : __('cms.actions.create').' '.__('cms.nav.news'))
@section('breadcrumbs') / <a href="{{ route('admin.news.index') }}">{{ __('cms.nav.news') }}</a> / {{ $news->exists ? __('cms.actions.edit') : __('cms.actions.create') }} @endsection

@section('page_actions')
    @if($news->exists)
        <a href="{{ route('admin.news.preview', $news) }}" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-eye me-1"></i>{{ __('cms.actions.preview') }}</a>
    @endif
@endsection

@section('content')
<form method="POST" action="{{ $news->exists ? route('admin.news.update', $news) : route('admin.news.store') }}">
    @csrf
    @if($news->exists) @method('PUT') @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-body">
                    @if(! $news->exists && ($isAllFacultiesView ?? false))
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
                            <input type="text" name="title_en" value="{{ old('title_en', $news->title_en) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.title_ar') }} *</label>
                            <input type="text" name="title_ar" value="{{ old('title_ar', $news->title_ar) }}" class="form-control" dir="rtl" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small">{{ __('cms.fields.excerpt_en') }}</label>
                            <textarea name="excerpt_en" rows="2" class="form-control">{{ old('excerpt_en', $news->excerpt_en) }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">{{ __('cms.fields.excerpt_ar') }}</label>
                            <textarea name="excerpt_ar" rows="2" class="form-control" dir="rtl">{{ old('excerpt_ar', $news->excerpt_ar) }}</textarea>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">{{ __('cms.fields.content_en') }}</label>
                        <textarea name="content_en" data-msa-editor dir="ltr" class="form-control">{{ old('content_en', $news->content_en) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">{{ __('cms.fields.content_ar') }}</label>
                        <textarea name="content_ar" data-msa-editor dir="rtl" class="form-control">{{ old('content_ar', $news->content_ar) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h3 class="card-title">SEO Settings</h3></div>
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-md-6"><input type="text" name="meta_title_en" value="{{ old('meta_title_en', $news->meta_title_en) }}" class="form-control form-control-sm" placeholder="{{ __('cms.fields.meta_title_en') }}"></div>
                        <div class="col-md-6"><input type="text" name="meta_title_ar" value="{{ old('meta_title_ar', $news->meta_title_ar) }}" class="form-control form-control-sm" dir="rtl" placeholder="{{ __('cms.fields.meta_title_ar') }}"></div>
                        <div class="col-md-6"><textarea name="meta_description_en" rows="2" class="form-control form-control-sm" placeholder="{{ __('cms.fields.meta_description_en') }}">{{ old('meta_description_en', $news->meta_description_en) }}</textarea></div>
                        <div class="col-md-6"><textarea name="meta_description_ar" rows="2" class="form-control form-control-sm" dir="rtl" placeholder="{{ __('cms.fields.meta_description_ar') }}">{{ old('meta_description_ar', $news->meta_description_ar) }}</textarea></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header"><h3 class="card-title">Editorial Workflow</h3></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">{{ __('cms.fields.status') }}</label>
                        <select name="status" class="form-select">
                            @foreach(config('cms.editorial_statuses') as $st)
                                <option value="{{ $st }}" @selected(old('status', $news->status) === $st)>{{ __('cms.status.'.$st) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">{{ __('cms.fields.category') }}</label>
                        <select name="category_id" class="form-select form-select-sm">
                            <option value="">— None —</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" @selected((int) old('category_id', $news->category_id) === $cat->id)>{{ $cat->translated('name') }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">{{ __('cms.fields.tags') }}</label>
                        <input type="text" name="new_tags" class="form-control form-control-sm" placeholder="Comma-separated tags">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">{{ __('cms.fields.scheduled_at') }}</label>
                        <input type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at', $news->scheduled_at?->format('Y-m-d\TH:i')) }}" class="form-control form-control-sm">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">{{ __('cms.fields.featured_image') }}</label>
                        <input type="hidden" id="news_featured_image_id" name="featured_image_id" value="{{ old('featured_image_id', $news->featured_image_id) }}">
                        <div id="news_featured_preview" class="mb-2">
                            @if($news->featuredImage)
                                <img src="{{ $news->featuredImage->thumbnailUrl() }}" class="img-thumbnail" style="max-height:90px;">
                            @endif
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary w-100" data-msa-media-target="news_featured_image_id" data-msa-media-preview="news_featured_preview">
                            <i class="fa-solid fa-image me-1"></i>{{ __('cms.actions.select_media') }}
                        </button>
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="n_feat" @checked(old('is_featured', $news->is_featured))>
                        <label class="form-check-label small" for="n_feat">{{ __('cms.fields.is_featured') }}</label>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">{{ __('cms.actions.save') }}</button>
                </div>
            </div>

            @if($news->exists && $news->revisions->isNotEmpty())
            <div class="card">
                <div class="card-header"><h3 class="card-title">Revisions</h3></div>
                <ul class="list-group list-group-flush small">
                    @foreach($news->revisions->take(5) as $rev)
                        <li class="list-group-item d-flex justify-content-between">
                            <span>v{{ $rev->version }} — {{ $rev->note }}</span>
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
