@extends('layouts.admin')

@section('title', __('cms.nav.seo'))
@section('page_title', __('cms.nav.seo'))
@section('page_subtitle', __('cms.modules.seo_subtitle'))
@section('breadcrumbs') <span>/</span> <span>{{ __('cms.nav.seo') }}</span> @endsection

@section('page_actions')
    @if($currentFaculty)
        <x-ui.button variant="secondary" size="sm" :href="url('/faculty/'.$currentFaculty->slug.'/sitemap.xml')" target="_blank" icon="link">sitemap.xml</x-ui.button>
        <x-ui.button variant="secondary" size="sm" :href="url('/faculty/'.$currentFaculty->slug.'/robots.txt')" target="_blank" icon="link">robots.txt</x-ui.button>
    @endif
@endsection

@section('content')
<div class="row g-4">
    <div class="col-xl-7">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">{{ __('cms.ui.seo_panel') }}</h2>
                <span class="msa-faculty-chip">{{ $currentFaculty ? $currentFaculty->translated('short_name') : __('cms.app.all_faculties') }}</span>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.seo.update') }}">
                    @csrf @method('PUT')
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <x-ui.form-field :label="__('cms.fields.meta_title_en')">
                                <input type="text" name="default_meta_title_en" value="{{ old('default_meta_title_en', $seoSetting->default_meta_title_en) }}" class="form-control">
                            </x-ui.form-field>
                        </div>
                        <div class="col-md-6">
                            <x-ui.form-field :label="__('cms.fields.meta_title_ar')">
                                <input type="text" name="default_meta_title_ar" value="{{ old('default_meta_title_ar', $seoSetting->default_meta_title_ar) }}" class="form-control" dir="rtl">
                            </x-ui.form-field>
                        </div>
                        <div class="col-md-6">
                            <x-ui.form-field :label="__('cms.fields.meta_description_en')">
                                <textarea name="default_meta_description_en" rows="3" class="form-control">{{ old('default_meta_description_en', $seoSetting->default_meta_description_en) }}</textarea>
                            </x-ui.form-field>
                        </div>
                        <div class="col-md-6">
                            <x-ui.form-field :label="__('cms.fields.meta_description_ar')">
                                <textarea name="default_meta_description_ar" rows="3" class="form-control" dir="rtl">{{ old('default_meta_description_ar', $seoSetting->default_meta_description_ar) }}</textarea>
                            </x-ui.form-field>
                        </div>
                    </div>

                    <x-ui.form-field label="robots.txt">
                        <textarea name="robots_txt" rows="4" class="form-control font-monospace">{{ old('robots_txt', $seoSetting->robots_txt) }}</textarea>
                    </x-ui.form-field>

                    <div class="d-flex flex-wrap gap-4 mb-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="sitemap_enabled" value="1" id="seo_sm" @checked($seoSetting->sitemap_enabled)>
                            <label class="form-check-label small" for="seo_sm">{{ __('cms.ui.sitemap_toggle') }}</label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="hreflang_enabled" value="1" id="seo_hl" @checked($seoSetting->hreflang_enabled)>
                            <label class="form-check-label small" for="seo_hl">{{ __('cms.ui.hreflang_toggle') }}</label>
                        </div>
                    </div>

                    <x-ui.button type="submit" variant="primary" icon="check">{{ __('cms.actions.save') }}</x-ui.button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-xl-5">
        <div class="card">
            <div class="card-header"><h2 class="card-title">{{ __('cms.ui.redirects') }}</h2></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.seo.redirects.store') }}" class="row g-2 mb-3">
                    @csrf
                    <div class="col-5"><input type="text" name="source_path" class="form-control form-control-sm font-monospace" placeholder="/old-path" required></div>
                    <div class="col-4"><input type="text" name="target_url" class="form-control form-control-sm font-monospace" placeholder="/new-path" required></div>
                    <div class="col-3">
                        <select name="status_code" class="form-select form-select-sm">
                            <option value="301">301</option>
                            <option value="302">302</option>
                        </select>
                    </div>
                    <div class="col-12"><x-ui.button type="submit" variant="secondary" size="sm" icon="plus" class="w-100">{{ __('cms.actions.add_new') }}</x-ui.button></div>
                </form>

                <div class="list-group list-group-flush small">
                    @forelse($redirects as $redir)
                        <div class="list-group-item px-0 d-flex justify-content-between align-items-center bg-transparent">
                            <div class="text-truncate pe-2 font-monospace">
                                <span class="msa-faculty-chip me-1">{{ $redir->status_code }}</span>
                                {{ $redir->source_path }} &rarr; {{ $redir->target_url }}
                            </div>
                            <form method="POST" action="{{ route('admin.seo.redirects.destroy', $redir) }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-ghost text-danger"><x-ui.icon name="trash" class="msa-icon msa-icon-sm" /></button>
                            </form>
                        </div>
                    @empty
                        <p class="text-muted text-center py-3 mb-0">{{ __('cms.ui.no_redirects') }}</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
