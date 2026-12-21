@extends('layouts.admin')

@section('title', $page->exists ? $page->translated('title') : __('cms.actions.create').' '.__('cms.nav.pages'))
@section('page_title', $page->exists ? $page->translated('title') : __('cms.actions.create').' '.__('cms.nav.pages'))
@section('breadcrumbs')
    <span>/</span> <a href="{{ route('admin.pages.index') }}">{{ __('cms.nav.pages') }}</a>
    <span>/</span> <span>{{ $page->exists ? __('cms.actions.edit') : __('cms.actions.create') }}</span>
@endsection

@section('page_actions')
    @if($page->exists)
        <x-ui.button variant="gold" size="sm" :href="route('admin.pages.builder', $page)" icon="blocks">{{ __('cms.actions.manage_sections') }}</x-ui.button>
        <x-ui.button variant="secondary" size="sm" :href="route('admin.pages.preview', $page)" target="_blank" icon="eye">{{ __('cms.actions.preview') }}</x-ui.button>
    @endif
@endsection

@section('content')
<form method="POST" action="{{ $page->exists ? route('admin.pages.update', $page) : route('admin.pages.store') }}">
    @csrf
    @if($page->exists) @method('PUT') @endif

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h2 class="card-title">{{ __('cms.nav.pages') }}</h2>
                    <x-ui.bilingual-tabs scope="page" />
                </div>
                <div class="card-body">
                    @if(! $page->exists && ($isAllFacultiesView ?? false))
                        <x-ui.form-field :label="__('cms.fields.faculty')" required>
                            <select name="faculty_id" class="form-select" required>
                                <option value="">— {{ __('cms.fields.faculty') }} —</option>
                                @foreach($accessibleFaculties as $fac)
                                    <option value="{{ $fac->id }}" @selected((int) old('faculty_id') === $fac->id)>{{ $fac->translated('name') }}</option>
                                @endforeach
                            </select>
                        </x-ui.form-field>
                    @endif

                    <div class="row g-4">
                        <div class="col-12" data-lang-pane="page" data-lang="en">
                            <div class="row g-3">
                                <div class="col-md-7">
                                    <x-ui.form-field :label="__('cms.fields.title_en')" required>
                                        <input type="text" name="title_en" value="{{ old('title_en', $page->title_en) }}" class="form-control" required>
                                    </x-ui.form-field>
                                </div>
                                <div class="col-md-5">
                                    <x-ui.form-field :label="__('cms.fields.slug_en')">
                                        <input type="text" name="slug_en" value="{{ old('slug_en', $page->slug_en) }}" class="form-control font-monospace">
                                    </x-ui.form-field>
                                </div>
                                <div class="col-12">
                                    <x-ui.form-field :label="__('cms.fields.excerpt_en')">
                                        <textarea name="excerpt_en" rows="3" class="form-control">{{ old('excerpt_en', $page->excerpt_en) }}</textarea>
                                    </x-ui.form-field>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 d-none" data-lang-pane="page" data-lang="ar" dir="rtl">
                            <div class="row g-3">
                                <div class="col-md-7">
                                    <x-ui.form-field :label="__('cms.fields.title_ar')" required>
                                        <input type="text" name="title_ar" value="{{ old('title_ar', $page->title_ar) }}" class="form-control" dir="rtl" required>
                                    </x-ui.form-field>
                                </div>
                                <div class="col-md-5">
                                    <x-ui.form-field :label="__('cms.fields.slug_ar')">
                                        <input type="text" name="slug_ar" value="{{ old('slug_ar', $page->slug_ar) }}" class="form-control font-monospace">
                                    </x-ui.form-field>
                                </div>
                                <div class="col-12">
                                    <x-ui.form-field :label="__('cms.fields.excerpt_ar')">
                                        <textarea name="excerpt_ar" rows="3" class="form-control" dir="rtl">{{ old('excerpt_ar', $page->excerpt_ar) }}</textarea>
                                    </x-ui.form-field>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- SEO & Open Graph --}}
            <div class="card">
                <div class="card-header"><h2 class="card-title">{{ __('cms.ui.seo_panel') }}</h2></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <x-ui.form-field :label="__('cms.fields.meta_title_en')">
                                <input type="text" name="meta_title_en" value="{{ old('meta_title_en', $page->meta_title_en) }}" class="form-control">
                            </x-ui.form-field>
                        </div>
                        <div class="col-md-6">
                            <x-ui.form-field :label="__('cms.fields.meta_title_ar')">
                                <input type="text" name="meta_title_ar" value="{{ old('meta_title_ar', $page->meta_title_ar) }}" class="form-control" dir="rtl">
                            </x-ui.form-field>
                        </div>
                        <div class="col-md-6">
                            <x-ui.form-field :label="__('cms.fields.meta_description_en')">
                                <textarea name="meta_description_en" rows="2" class="form-control">{{ old('meta_description_en', $page->meta_description_en) }}</textarea>
                            </x-ui.form-field>
                        </div>
                        <div class="col-md-6">
                            <x-ui.form-field :label="__('cms.fields.meta_description_ar')">
                                <textarea name="meta_description_ar" rows="2" class="form-control" dir="rtl">{{ old('meta_description_ar', $page->meta_description_ar) }}</textarea>
                            </x-ui.form-field>
                        </div>
                        <div class="col-md-8">
                            <x-ui.form-field :label="__('cms.fields.canonical_url')" class="mb-0">
                                <input type="url" name="canonical_url" value="{{ old('canonical_url', $page->canonical_url) }}" class="form-control">
                            </x-ui.form-field>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="no_index" value="1" id="p_noindex" @checked(old('no_index', $page->no_index))>
                                <label class="form-check-label small" for="p_noindex">{{ __('cms.fields.no_index') }}</label>
                            </div>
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
                                <option value="{{ $st }}" @selected(old('status', $page->status) === $st)>{{ __('cms.status.'.$st) }}</option>
                            @endforeach
                        </select>
                    </x-ui.form-field>

                    <x-ui.form-field :label="__('cms.fields.scheduled_at')">
                        <input type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at', $page->scheduled_at?->format('Y-m-d\TH:i')) }}" class="form-control">
                    </x-ui.form-field>

                    <x-ui.form-field :label="__('cms.ui.template')">
                        <select name="template" class="form-select">
                            <option value="default" @selected(old('template', $page->template) === 'default')>Default Academic Page</option>
                            <option value="homepage" @selected(old('template', $page->template) === 'homepage')>Faculty Homepage</option>
                            <option value="landing" @selected(old('template', $page->template) === 'landing')>Admissions Landing</option>
                        </select>
                    </x-ui.form-field>

                    <x-ui.form-field :label="__('cms.ui.parent_page')">
                        <select name="parent_id" class="form-select">
                            <option value="">{{ __('cms.ui.top_level') }}</option>
                            @foreach($parentPages as $parent)
                                <option value="{{ $parent->id }}" @selected((int) old('parent_id', $page->parent_id) === $parent->id)>{{ $parent->translated('title') }}</option>
                            @endforeach
                        </select>
                    </x-ui.form-field>

                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_homepage" value="1" id="p_home" @checked(old('is_homepage', $page->is_homepage))>
                        <label class="form-check-label small fw-medium" for="p_home">{{ __('cms.fields.is_homepage') }}</label>
                    </div>
                </div>
            </div>

            @if($page->exists && $page->revisions->isNotEmpty())
                <div class="card">
                    <div class="card-header"><h2 class="card-title">{{ __('cms.ui.revision_history') }}</h2></div>
                    <div class="list-group list-group-flush small">
                        @foreach($page->revisions->take(5) as $rev)
                            <div class="list-group-item d-flex justify-content-between align-items-center bg-transparent">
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
        <x-ui.button variant="secondary" :href="route('admin.pages.index')">{{ __('cms.actions.cancel') }}</x-ui.button>
        <div class="d-flex align-items-center gap-2">
            @if($page->exists)
                <x-ui.button variant="secondary" :href="route('admin.pages.preview', $page)" target="_blank" icon="eye">{{ __('cms.actions.preview') }}</x-ui.button>
            @endif
            <x-ui.button type="submit" variant="primary" icon="check">{{ __('cms.actions.save') }}</x-ui.button>
        </div>
    </div>
</form>
@endsection
