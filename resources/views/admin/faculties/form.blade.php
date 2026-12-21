@extends('layouts.admin')

@section('title', $faculty->exists ? __('cms.actions.edit').' '.$faculty->translated('name') : __('cms.actions.create').' '.__('cms.fields.faculty'))
@section('page_title', $faculty->exists ? $faculty->translated('name') : __('cms.actions.create').' '.__('cms.fields.faculty'))
@section('breadcrumbs') / <a href="{{ route('admin.faculties.index') }}">{{ __('cms.nav.faculties') }}</a> / {{ $faculty->exists ? __('cms.actions.edit') : __('cms.actions.create') }} @endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data" action="{{ $faculty->exists ? route('admin.faculties.update', $faculty) : route('admin.faculties.store') }}">
                    @csrf
                    @if($faculty->exists) @method('PUT') @endif

                    <div class="row g-3 mb-3">
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.code') }} *</label>
                            <input type="text" name="code" value="{{ old('code', $faculty->code) }}" class="form-control" required maxlength="20">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.slug_en') }}</label>
                            <input type="text" name="slug" value="{{ old('slug', $faculty->slug) }}" class="form-control" placeholder="e.g. cs">
                        </div>
                        @if(! $faculty->exists)
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.domain') }}</label>
                            <input type="text" name="primary_domain" value="{{ old('primary_domain') }}" class="form-control" placeholder="cs.msa-faculties.test">
                        </div>
                        @endif
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.name_en') }} *</label>
                            <input type="text" name="name_en" value="{{ old('name_en', $faculty->name_en) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.name_ar') }} *</label>
                            <input type="text" name="name_ar" value="{{ old('name_ar', $faculty->name_ar) }}" class="form-control" dir="rtl" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.short_name_en') }}</label>
                            <input type="text" name="short_name_en" value="{{ old('short_name_en', $faculty->short_name_en) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.short_name_ar') }}</label>
                            <input type="text" name="short_name_ar" value="{{ old('short_name_ar', $faculty->short_name_ar) }}" class="form-control" dir="rtl">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.description_en') }}</label>
                            <textarea name="description_en" rows="3" class="form-control">{{ old('description_en', $faculty->description_en) }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.description_ar') }}</label>
                            <textarea name="description_ar" rows="3" class="form-control" dir="rtl">{{ old('description_ar', $faculty->description_ar) }}</textarea>
                        </div>
                    </div>

                    <hr>
                    <h6 class="fw-bold mb-3">Branding & Contact</h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.primary_color') }}</label>
                            <input type="color" name="primary_color" value="{{ old('primary_color', $faculty->primary_color ?: '#0B1F3A') }}" class="form-control form-control-color w-100">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.secondary_color') }}</label>
                            <input type="color" name="secondary_color" value="{{ old('secondary_color', $faculty->secondary_color ?: '#C8A45D') }}" class="form-control form-control-color w-100">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.logo') }}</label>
                            <input type="file" name="logo" class="form-control form-control-sm" accept="image/png,image/jpeg,image/webp">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.favicon') }}</label>
                            <input type="file" name="favicon" class="form-control form-control-sm" accept="image/png,image/webp,.ico">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.email') }}</label>
                            <input type="email" name="email" value="{{ old('email', $faculty->email) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.phone') }}</label>
                            <input type="text" name="phone" value="{{ old('phone', $faculty->phone) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.address_en') }}</label>
                            <input type="text" name="address_en" value="{{ old('address_en', $faculty->address_en) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">{{ __('cms.fields.address_ar') }}</label>
                            <input type="text" name="address_ar" value="{{ old('address_ar', $faculty->address_ar) }}" class="form-control" dir="rtl">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Facebook URL</label>
                            <input type="url" name="social_links[facebook]" value="{{ old('social_links.facebook', $faculty->social_links['facebook'] ?? '') }}" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">LinkedIn URL</label>
                            <input type="url" name="social_links[linkedin]" value="{{ old('social_links.linkedin', $faculty->social_links['linkedin'] ?? '') }}" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">YouTube URL</label>
                            <input type="url" name="social_links[youtube]" value="{{ old('social_links.youtube', $faculty->social_links['youtube'] ?? '') }}" class="form-control form-control-sm">
                        </div>
                    </div>

                    <hr>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="fac_active" @checked(old('is_active', $faculty->is_active))>
                                <label class="form-check-label fw-semibold small" for="fac_active">{{ __('cms.status.active') }}</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="maintenance_mode" value="1" id="fac_maint" @checked(old('maintenance_mode', $faculty->maintenance_mode))>
                                <label class="form-check-label fw-semibold small" for="fac_maint">{{ __('cms.status.maintenance') }}</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Maintenance Message (EN)</label>
                            <input type="text" name="maintenance_message_en" value="{{ old('maintenance_message_en', $faculty->maintenance_message_en) }}" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Maintenance Message (AR)</label>
                            <input type="text" name="maintenance_message_ar" value="{{ old('maintenance_message_ar', $faculty->maintenance_message_ar) }}" class="form-control form-control-sm" dir="rtl">
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">{{ __('cms.actions.save') }}</button>
                        <a href="{{ route('admin.faculties.index') }}" class="btn btn-outline-secondary">{{ __('cms.actions.cancel') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if($faculty->exists)
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header"><h3 class="card-title">{{ __('cms.fields.domain') }}s</h3></div>
            <div class="card-body">
                <ul class="list-group list-group-flush mb-3">
                    @foreach($faculty->domains as $domain)
                        <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <div class="small font-monospace">
                                {{ $domain->domain }}
                                @if($domain->is_primary)<span class="badge bg-primary ms-1">Primary</span>@endif
                            </div>
                            <form method="POST" action="{{ route('admin.faculties.domains.destroy', [$faculty, $domain]) }}" onsubmit="return confirm('{{ __('cms.actions.confirm_delete') }}')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </li>
                    @endforeach
                </ul>

                <form method="POST" action="{{ route('admin.faculties.domains.store', $faculty) }}">
                    @csrf
                    <div class="mb-2">
                        <input type="text" name="domain" class="form-control form-control-sm" placeholder="e.g. cs.msa.edu.eg" required>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="is_primary" value="1" id="dom_primary">
                        <label class="form-check-label small" for="dom_primary">Set as primary domain</label>
                    </div>
                    <button type="submit" class="btn btn-sm btn-gold w-100">{{ __('cms.actions.add_new') }}</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-body small">
                <div class="fw-semibold mb-2">Local Development URL</div>
                <a href="{{ $faculty->localDevUrl() }}" target="_blank" class="font-monospace text-break">{{ $faculty->localDevUrl() }}</a>
                <hr>
                <div class="fw-semibold mb-1">SEO Endpoints</div>
                <div class="font-monospace">
                    <a href="{{ url('/faculty/'.$faculty->slug.'/sitemap.xml') }}" target="_blank">/faculty/{{ $faculty->slug }}/sitemap.xml</a><br>
                    <a href="{{ url('/faculty/'.$faculty->slug.'/robots.txt') }}" target="_blank">/faculty/{{ $faculty->slug }}/robots.txt</a>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
