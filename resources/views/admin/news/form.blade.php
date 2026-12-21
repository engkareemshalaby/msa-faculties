@extends('layouts.admin')

@section('title', $news->exists ? $news->translated('title') : __('cms.actions.create').' '.__('cms.nav.news'))
@section('page_title', $news->exists ? $news->translated('title') : __('cms.actions.create').' '.__('cms.nav.news'))
@section('breadcrumbs')
    <span>/</span> <a href="{{ route('admin.news.index') }}">{{ __('cms.nav.news') }}</a>
    <span>/</span> <span>{{ $news->exists ? __('cms.actions.edit') : __('cms.actions.create') }}</span>
@endsection

@section('page_actions')
    @if($news->exists)
        <x-ui.button variant="secondary" size="sm" :href="route('admin.news.preview', $news)" target="_blank" icon="eye">{{ __('cms.actions.preview') }}</x-ui.button>
    @endif
@endsection

@section('content')
<form method="POST" action="{{ $news->exists ? route('admin.news.update', $news) : route('admin.news.store') }}">
    @csrf
    @if($news->exists) @method('PUT') @endif

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h2 class="card-title">{{ __('cms.nav.news') }}</h2>
                    <x-ui.bilingual-tabs scope="news" />
                </div>
                <div class="card-body">
                    @if(! $news->exists && ($isAllFacultiesView ?? false))
                        <x-ui.form-field :label="__('cms.fields.faculty')" required>
                            <select name="faculty_id" class="form-select" required>
                                <option value="">— {{ __('cms.fields.faculty') }} —</option>
                                @foreach($accessibleFaculties as $fac)
                                    <option value="{{ $fac->id }}" @selected((int) old('faculty_id') === $fac->id)>{{ $fac->translated('name') }}</option>
                                @endforeach
                            </select>
                        </x-ui.form-field>
                    @endif

                    <div data-lang-pane="news" data-lang="en">
                        <x-ui.form-field :label="__('cms.fields.title_en')" required>
                            <input type="text" name="title_en" value="{{ old('title_en', $news->title_en) }}" class="form-control" required>
                        </x-ui.form-field>

                        <x-ui.form-field :label="__('cms.fields.excerpt_en')">
                            <textarea name="excerpt_en" rows="2" class="form-control">{{ old('excerpt_en', $news->excerpt_en) }}</textarea>
                        </x-ui.form-field>

                        <x-ui.form-field :label="__('cms.fields.content_en')">
                            <textarea name="content_en" data-msa-editor dir="ltr" class="form-control">{{ old('content_en', $news->content_en) }}</textarea>
                        </x-ui.form-field>
                    </div>

                    <div data-lang-pane="news" data-lang="ar" class="d-none" dir="rtl">
                        <x-ui.form-field :label="__('cms.fields.title_ar')" required>
                            <input type="text" name="title_ar" value="{{ old('title_ar', $news->title_ar) }}" class="form-control" dir="rtl" required>
                        </x-ui.form-field>

                        <x-ui.form-field :label="__('cms.fields.excerpt_ar')">
                            <textarea name="excerpt_ar" rows="2" class="form-control" dir="rtl">{{ old('excerpt_ar', $news->excerpt_ar) }}</textarea>
                        </x-ui.form-field>

                        <x-ui.form-field :label="__('cms.fields.content_ar')">
                            <textarea name="content_ar" data-msa-editor dir="rtl" class="form-control">{{ old('content_ar', $news->content_ar) }}</textarea>
                        </x-ui.form-field>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h2 class="card-title">{{ __('cms.ui.seo_panel') }}</h2></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <x-ui.form-field :label="__('cms.fields.meta_title_en')">
                                <input type="text" name="meta_title_en" value="{{ old('meta_title_en', $news->meta_title_en) }}" class="form-control">
                            </x-ui.form-field>
                        </div>
                        <div class="col-md-6">
                            <x-ui.form-field :label="__('cms.fields.meta_title_ar')">
                                <input type="text" name="meta_title_ar" value="{{ old('meta_title_ar', $news->meta_title_ar) }}" class="form-control" dir="rtl">
                            </x-ui.form-field>
                        </div>
                        <div class="col-md-6">
                            <x-ui.form-field :label="__('cms.fields.meta_description_en')" class="mb-0">
                                <textarea name="meta_description_en" rows="2" class="form-control">{{ old('meta_description_en', $news->meta_description_en) }}</textarea>
                            </x-ui.form-field>
                        </div>
                        <div class="col-md-6">
                            <x-ui.form-field :label="__('cms.fields.meta_description_ar')" class="mb-0">
                                <textarea name="meta_description_ar" rows="2" class="form-control" dir="rtl">{{ old('meta_description_ar', $news->meta_description_ar) }}</textarea>
                            </x-ui.form-field>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card mb-4">
                <div class="card-header"><h2 class="card-title">{{ __('cms.ui.publishing_settings') }}</h2></div>
                <div class="card-body">
                    <x-ui.form-field :label="__('cms.fields.status')">
                        <select name="status" class="form-select">
                            @foreach(config('cms.editorial_statuses') as $st)
                                <option value="{{ $st }}" @selected(old('status', $news->status) === $st)>{{ __('cms.status.'.$st) }}</option>
                            @endforeach
                        </select>
                    </x-ui.form-field>

                    <x-ui.form-field :label="__('cms.fields.category')">
                        <select name="category_id" class="form-select">
                            <option value="">{{ __('cms.ui.none') }}</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" @selected((int) old('category_id', $news->category_id) === $cat->id)>{{ $cat->translated('name') }}</option>
                            @endforeach
                        </select>
                    </x-ui.form-field>

                    <x-ui.form-field :label="__('cms.fields.tags')">
                        <input type="text" name="new_tags" class="form-control" placeholder="research, awards, 2026">
                    </x-ui.form-field>

                    <x-ui.form-field :label="__('cms.fields.scheduled_at')">
                        <input type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at', $news->scheduled_at?->format('Y-m-d\TH:i')) }}" class="form-control">
                    </x-ui.form-field>

                    <x-ui.form-field :label="__('cms.fields.featured_image')">
                        <input type="hidden" id="news_featured_image_id" name="featured_image_id" value="{{ old('featured_image_id', $news->featured_image_id) }}">
                        <div id="news_featured_preview" class="mb-2">
                            @if($news->featuredImage)
                                <img src="{{ $news->featuredImage->thumbnailUrl() }}" class="rounded border w-100" style="max-height:140px;object-fit:cover;">
                            @endif
                        </div>
                        <x-ui.button variant="secondary" size="sm" icon="media" class="w-100" data-msa-media-target="news_featured_image_id" data-msa-media-preview="news_featured_preview">
                            {{ __('cms.actions.select_media') }}
                        </x-ui.button>
                    </x-ui.form-field>

                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="n_feat" @checked(old('is_featured', $news->is_featured))>
                        <label class="form-check-label small fw-medium" for="n_feat">{{ __('cms.fields.is_featured') }}</label>
                    </div>
                </div>
            </div>

            @if($news->exists && $news->revisions->isNotEmpty())
                <div class="card">
                    <div class="card-header"><h2 class="card-title">{{ __('cms.ui.revision_history') }}</h2></div>
                    <div class="list-group list-group-flush small">
                        @foreach($news->revisions->take(5) as $rev)
                            <div class="list-group-item d-flex justify-content-between bg-transparent">
                                <span>v{{ $rev->version }} &middot; {{ $rev->note }}</span>
                                <span class="text-muted">{{ $rev->created_at?->diffForHumans() }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>

    <div class="msa-action-bar">
        <x-ui.button variant="secondary" :href="route('admin.news.index')">{{ __('cms.actions.cancel') }}</x-ui.button>
        <div class="d-flex align-items-center gap-2">
            @if($news->exists)
                <x-ui.button variant="secondary" :href="route('admin.news.preview', $news)" target="_blank" icon="eye">{{ __('cms.actions.preview') }}</x-ui.button>
            @endif
            <x-ui.button type="submit" variant="primary" icon="check">{{ __('cms.actions.save') }}</x-ui.button>
        </div>
    </div>
</form>
@endsection
