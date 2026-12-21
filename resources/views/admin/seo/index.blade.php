@extends('layouts.admin')

@section('title', __('cms.nav.seo'))
@section('page_title', __('cms.nav.seo'))
@section('page_subtitle', __('cms.modules.seo_subtitle'))
@section('breadcrumbs') / {{ __('cms.nav.seo') }} @endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">SEO Defaults ({{ $currentFaculty ? $currentFaculty->translated('name') : __('cms.app.all_faculties') }})</h3>
                @if($currentFaculty)
                    <div class="d-flex gap-2 small">
                        <a href="{{ url('/faculty/'.$currentFaculty->slug.'/sitemap.xml') }}" target="_blank" class="btn btn-sm btn-outline-primary">sitemap.xml</a>
                        <a href="{{ url('/faculty/'.$currentFaculty->slug.'/robots.txt') }}" target="_blank" class="btn btn-sm btn-outline-secondary">robots.txt</a>
                    </div>
                @endif
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.seo.update') }}">
                    @csrf @method('PUT')
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.meta_title_en') }}</label>
                            <input type="text" name="default_meta_title_en" value="{{ old('default_meta_title_en', $seoSetting->default_meta_title_en) }}" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.meta_title_ar') }}</label>
                            <input type="text" name="default_meta_title_ar" value="{{ old('default_meta_title_ar', $seoSetting->default_meta_title_ar) }}" class="form-control form-control-sm" dir="rtl">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.meta_description_en') }}</label>
                            <textarea name="default_meta_description_en" rows="3" class="form-control form-control-sm">{{ old('default_meta_description_en', $seoSetting->default_meta_description_en) }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.meta_description_ar') }}</label>
                            <textarea name="default_meta_description_ar" rows="3" class="form-control form-control-sm" dir="rtl">{{ old('default_meta_description_ar', $seoSetting->default_meta_description_ar) }}</textarea>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">robots.txt</label>
                        <textarea name="robots_txt" rows="4" class="form-control form-control-sm font-monospace">{{ old('robots_txt', $seoSetting->robots_txt) }}</textarea>
                    </div>

                    <div class="d-flex gap-4 mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="sitemap_enabled" value="1" id="seo_sm" @checked($seoSetting->sitemap_enabled)>
                            <label class="form-check-label small" for="seo_sm">Generate Dynamic Sitemap</label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="hreflang_enabled" value="1" id="seo_hl" @checked($seoSetting->hreflang_enabled)>
                            <label class="form-check-label small" for="seo_hl">Emit Bilingual hreflang Tags</label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">{{ __('cms.actions.save') }}</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card">
            <div class="card-header"><h3 class="card-title">URL Redirects</h3></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.seo.redirects.store') }}" class="row g-2 mb-3">
                    @csrf
                    <div class="col-5"><input type="text" name="source_path" class="form-control form-control-sm" placeholder="/old-page" required></div>
                    <div class="col-5"><input type="text" name="target_url" class="form-control form-control-sm" placeholder="/new-page" required></div>
                    <div class="col-2">
                        <select name="status_code" class="form-select form-select-sm">
                            <option value="301">301</option>
                            <option value="302">302</option>
                        </select>
                    </div>
                    <div class="col-12"><button type="submit" class="btn btn-sm btn-gold w-100">{{ __('cms.actions.add_new') }}</button></div>
                </form>

                <ul class="list-group list-group-flush small">
                    @forelse($redirects as $redir)
                        <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <div class="text-truncate pe-2 font-monospace">
                                <span class="badge text-bg-light border">{{ $redir->status_code }}</span>
                                {{ $redir->source_path }} &rarr; {{ $redir->target_url }}
                            </div>
                            <form method="POST" action="{{ route('admin.seo.redirects.destroy', $redir) }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </li>
                    @empty
                        <li class="list-group-item px-0 text-muted text-center py-3">No redirects configured.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
