@extends('layouts.admin')

@section('title', $faculty->exists ? $faculty->translated('name') : __('cms.actions.create').' '.__('cms.fields.faculty'))
@section('page_title', $faculty->exists ? $faculty->translated('name') : __('cms.actions.create').' '.__('cms.fields.faculty'))
@section('breadcrumbs')
    <span>/</span> <a href="{{ route('admin.faculties.index') }}">{{ __('cms.nav.faculties') }}</a>
    <span>/</span> <span>{{ $faculty->exists ? __('cms.actions.edit') : __('cms.actions.create') }}</span>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-xl-8">
        <form method="POST" enctype="multipart/form-data" action="{{ $faculty->exists ? route('admin.faculties.update', $faculty) : route('admin.faculties.store') }}">
            @csrf
            @if($faculty->exists) @method('PUT') @endif

            <div class="card mb-4">
                <div class="card-header">
                    <h2 class="card-title">{{ __('cms.fields.faculty') }}</h2>
                    <x-ui.bilingual-tabs scope="faculty" />
                </div>
                <div class="card-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-3">
                            <x-ui.form-field :label="__('cms.fields.code')" required>
                                <input type="text" name="code" value="{{ old('code', $faculty->code) }}" class="form-control" required maxlength="20">
                            </x-ui.form-field>
                        </div>
                        <div class="col-md-4">
                            <x-ui.form-field :label="__('cms.fields.slug_en')">
                                <input type="text" name="slug" value="{{ old('slug', $faculty->slug) }}" class="form-control font-monospace" placeholder="cs">
                            </x-ui.form-field>
                        </div>
                        @if(! $faculty->exists)
                        <div class="col-md-5">
                            <x-ui.form-field :label="__('cms.fields.domain')">
                                <input type="text" name="primary_domain" value="{{ old('primary_domain') }}" class="form-control font-monospace" placeholder="cs.msa-faculties.test">
                            </x-ui.form-field>
                        </div>
                        @endif
                    </div>

                    <div data-lang-pane="faculty" data-lang="en">
                        <div class="row g-3">
                            <div class="col-md-7">
                                <x-ui.form-field :label="__('cms.fields.name_en')" required>
                                    <input type="text" name="name_en" value="{{ old('name_en', $faculty->name_en) }}" class="form-control" required>
                                </x-ui.form-field>
                            </div>
                            <div class="col-md-5">
                                <x-ui.form-field :label="__('cms.fields.short_name_en')">
                                    <input type="text" name="short_name_en" value="{{ old('short_name_en', $faculty->short_name_en) }}" class="form-control">
                                </x-ui.form-field>
                            </div>
                            <div class="col-12">
                                <x-ui.form-field :label="__('cms.fields.description_en')">
                                    <textarea name="description_en" rows="3" class="form-control">{{ old('description_en', $faculty->description_en) }}</textarea>
                                </x-ui.form-field>
                            </div>
                            <div class="col-12">
                                <x-ui.form-field :label="__('cms.fields.address_en')" class="mb-0">
                                    <input type="text" name="address_en" value="{{ old('address_en', $faculty->address_en) }}" class="form-control">
                                </x-ui.form-field>
                            </div>
                        </div>
                    </div>

                    <div data-lang-pane="faculty" data-lang="ar" class="d-none" dir="rtl">
                        <div class="row g-3">
                            <div class="col-md-7">
                                <x-ui.form-field :label="__('cms.fields.name_ar')" required>
                                    <input type="text" name="name_ar" value="{{ old('name_ar', $faculty->name_ar) }}" class="form-control" dir="rtl" required>
                                </x-ui.form-field>
                            </div>
                            <div class="col-md-5">
                                <x-ui.form-field :label="__('cms.fields.short_name_ar')">
                                    <input type="text" name="short_name_ar" value="{{ old('short_name_ar', $faculty->short_name_ar) }}" class="form-control" dir="rtl">
                                </x-ui.form-field>
                            </div>
                            <div class="col-12">
                                <x-ui.form-field :label="__('cms.fields.description_ar')">
                                    <textarea name="description_ar" rows="3" class="form-control" dir="rtl">{{ old('description_ar', $faculty->description_ar) }}</textarea>
                                </x-ui.form-field>
                            </div>
                            <div class="col-12">
                                <x-ui.form-field :label="__('cms.fields.address_ar')" class="mb-0">
                                    <input type="text" name="address_ar" value="{{ old('address_ar', $faculty->address_ar) }}" class="form-control" dir="rtl">
                                </x-ui.form-field>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header"><h2 class="card-title">{{ __('cms.ui.branding_contact') }}</h2></div>
                <div class="card-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-3">
                            <x-ui.form-field :label="__('cms.fields.primary_color')">
                                <input type="color" name="primary_color" value="{{ old('primary_color', $faculty->primary_color ?: '#0B172A') }}" class="form-control form-control-color w-100">
                            </x-ui.form-field>
                        </div>
                        <div class="col-md-3">
                            <x-ui.form-field :label="__('cms.fields.secondary_color')">
                                <input type="color" name="secondary_color" value="{{ old('secondary_color', $faculty->secondary_color ?: '#C5A56D') }}" class="form-control form-control-color w-100">
                            </x-ui.form-field>
                        </div>
                        <div class="col-md-3">
                            <x-ui.form-field :label="__('cms.fields.logo')">
                                <input type="file" name="logo" class="form-control form-control-sm" accept="image/png,image/jpeg,image/webp">
                            </x-ui.form-field>
                        </div>
                        <div class="col-md-3">
                            <x-ui.form-field :label="__('cms.fields.favicon')">
                                <input type="file" name="favicon" class="form-control form-control-sm" accept="image/png,image/webp,.ico">
                            </x-ui.form-field>
                        </div>
                        <div class="col-md-6">
                            <x-ui.form-field :label="__('cms.ui.template')">
                                <select name="homepage_layout[template]" class="form-select">
                                    @foreach(config('cms.public_templates', []) as $tplKey => $tplMeta)
                                        <option value="{{ $tplKey }}" @selected(old('homepage_layout.template', $faculty->homepage_layout['template'] ?? 'academic_flagship') === $tplKey)>
                                            {{ app()->getLocale() === 'ar' ? $tplMeta['name_ar'] : $tplMeta['name_en'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </x-ui.form-field>
                        </div>
                        <div class="col-md-6">
                            <x-ui.form-field :label="app()->getLocale() === 'ar' ? 'تخطيط الواجهة (Hero)' : 'Hero Layout Variant'">
                                <select name="homepage_layout[hero_layout]" class="form-select">
                                    @foreach(config('cms.public_experience.hero_layouts', []) as $k => $meta)
                                        <option value="{{ $k }}" @selected(old('homepage_layout.hero_layout', $faculty->homepage_layout['hero_layout'] ?? 'editorial_split') === $k)>
                                            {{ app()->getLocale() === 'ar' ? $meta['ar'] : $meta['en'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </x-ui.form-field>
                        </div>
                        <div class="col-md-4">
                            <x-ui.form-field :label="app()->getLocale() === 'ar' ? 'مشهد 3D التفاعلي' : 'Interactive 3D Scene (Three.js)'">
                                <select name="homepage_layout[scene_3d]" class="form-select">
                                    @foreach(config('cms.public_experience.scenes_3d', []) as $k => $meta)
                                        <option value="{{ $k }}" @selected(old('homepage_layout.scene_3d', $faculty->homepage_layout['scene_3d'] ?? 'none') === $k)>
                                            {{ app()->getLocale() === 'ar' ? $meta['ar'] : $meta['en'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </x-ui.form-field>
                        </div>
                        <div class="col-md-4">
                            <x-ui.form-field :label="app()->getLocale() === 'ar' ? 'شدة الحركة (GSAP)' : 'Animation Intensity'">
                                <select name="homepage_layout[animation_intensity]" class="form-select">
                                    @foreach(config('cms.public_experience.animation_intensities', []) as $k => $meta)
                                        <option value="{{ $k }}" @selected(old('homepage_layout.animation_intensity', $faculty->homepage_layout['animation_intensity'] ?? 'refined') === $k)>
                                            {{ app()->getLocale() === 'ar' ? $meta['ar'] : $meta['en'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </x-ui.form-field>
                        </div>
                        <div class="col-md-4">
                            <x-ui.form-field :label="app()->getLocale() === 'ar' ? 'النقش البصري' : 'Visual Surface Pattern'">
                                <select name="homepage_layout[visual_pattern]" class="form-select">
                                    @foreach(config('cms.public_experience.visual_patterns', []) as $k => $meta)
                                        <option value="{{ $k }}" @selected(old('homepage_layout.visual_pattern', $faculty->homepage_layout['visual_pattern'] ?? 'architectural_grid') === $k)>
                                            {{ app()->getLocale() === 'ar' ? $meta['ar'] : $meta['en'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </x-ui.form-field>
                        </div>
                        <div class="col-md-6">
                            <x-ui.form-field :label="__('cms.fields.email')">
                                <input type="email" name="email" value="{{ old('email', $faculty->email) }}" class="form-control">
                            </x-ui.form-field>
                        </div>
                        <div class="col-md-6">
                            <x-ui.form-field :label="__('cms.fields.phone')">
                                <input type="text" name="phone" value="{{ old('phone', $faculty->phone) }}" class="form-control">
                            </x-ui.form-field>
                        </div>
                        <div class="col-md-4">
                            <x-ui.form-field label="Facebook" class="mb-0">
                                <input type="url" name="social_links[facebook]" value="{{ old('social_links.facebook', $faculty->social_links['facebook'] ?? '') }}" class="form-control form-control-sm">
                            </x-ui.form-field>
                        </div>
                        <div class="col-md-4">
                            <x-ui.form-field label="LinkedIn" class="mb-0">
                                <input type="url" name="social_links[linkedin]" value="{{ old('social_links.linkedin', $faculty->social_links['linkedin'] ?? '') }}" class="form-control form-control-sm">
                            </x-ui.form-field>
                        </div>
                        <div class="col-md-4">
                            <x-ui.form-field label="YouTube" class="mb-0">
                                <input type="url" name="social_links[youtube]" value="{{ old('social_links.youtube', $faculty->social_links['youtube'] ?? '') }}" class="form-control form-control-sm">
                            </x-ui.form-field>
                        </div>
                    </div>

                    <hr class="my-3">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="fac_active" @checked(old('is_active', $faculty->is_active))>
                                <label class="form-check-label small fw-semibold" for="fac_active">{{ __('cms.status.active') }}</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="maintenance_mode" value="1" id="fac_maint" @checked(old('maintenance_mode', $faculty->maintenance_mode))>
                                <label class="form-check-label small fw-semibold" for="fac_maint">{{ __('cms.status.maintenance') }}</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="maintenance_message_en" value="{{ old('maintenance_message_en', $faculty->maintenance_message_en) }}" class="form-control form-control-sm" placeholder="{{ __('cms.status.maintenance') }} (EN)">
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="maintenance_message_ar" value="{{ old('maintenance_message_ar', $faculty->maintenance_message_ar) }}" class="form-control form-control-sm" dir="rtl" placeholder="{{ __('cms.status.maintenance') }} (AR)">
                        </div>
                    </div>
                </div>
            </div>

            <div class="msa-action-bar">
                <x-ui.button variant="secondary" :href="route('admin.faculties.index')">{{ __('cms.actions.cancel') }}</x-ui.button>
                <x-ui.button type="submit" variant="primary" icon="check">{{ __('cms.actions.save') }}</x-ui.button>
            </div>
        </form>
    </div>

    @if($faculty->exists)
    <div class="col-xl-4">
        <div class="card mb-4">
            <div class="card-header"><h2 class="card-title">{{ __('cms.ui.domains') }}</h2></div>
            <div class="card-body">
                <div class="list-group list-group-flush mb-3">
                    @foreach($faculty->domains as $domain)
                        <div class="list-group-item px-0 d-flex justify-content-between align-items-center bg-transparent">
                            <div class="small font-monospace">
                                {{ $domain->domain }}
                                @if($domain->is_primary)<span class="msa-faculty-chip ms-1">{{ __('cms.ui.primary') }}</span>@endif
                            </div>
                            <form method="POST" action="{{ route('admin.faculties.domains.destroy', [$faculty, $domain]) }}" onsubmit="return confirm('{{ __('cms.actions.confirm_delete') }}')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-ghost text-danger"><x-ui.icon name="trash" class="msa-icon msa-icon-sm" /></button>
                            </form>
                        </div>
                    @endforeach
                </div>

                <form method="POST" action="{{ route('admin.faculties.domains.store', $faculty) }}">
                    @csrf
                    <div class="mb-2">
                        <input type="text" name="domain" class="form-control form-control-sm font-monospace" placeholder="cs.msa.edu.eg" required>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="is_primary" value="1" id="dom_primary">
                        <label class="form-check-label small" for="dom_primary">{{ __('cms.ui.primary') }}</label>
                    </div>
                    <x-ui.button type="submit" variant="secondary" size="sm" icon="plus" class="w-100">{{ __('cms.actions.add_new') }}</x-ui.button>
                </form>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body text-center">
                @if($faculty->logoUrl())
                    <img src="{{ $faculty->logoUrl() }}" alt="{{ $faculty->translated('name') }}" class="mb-3" style="width:96px;height:96px;object-fit:contain;">
                @endif
                <div class="d-flex justify-content-center gap-2 mb-3">
                    <span class="msa-faculty-chip"><span class="rounded-circle d-inline-block" style="width:10px;height:10px;background:{{ $faculty->primary_color }};"></span>{{ $faculty->primary_color }}</span>
                    <span class="msa-faculty-chip"><span class="rounded-circle d-inline-block" style="width:10px;height:10px;background:{{ $faculty->secondary_color }};"></span>{{ $faculty->secondary_color }}</span>
                </div>
                <div class="small text-start">
                    <div class="fw-semibold mb-1">{{ __('cms.ui.local_dev_url') }}</div>
                    <a href="{{ $faculty->localDevUrl() }}" target="_blank" class="font-monospace d-block text-break mb-3">{{ $faculty->localDevUrl() }}</a>
                    <div class="fw-semibold mb-1">{{ __('cms.ui.seo_endpoints') }}</div>
                    <div class="font-monospace d-flex flex-column gap-1">
                        <a href="{{ url('/faculty/'.$faculty->slug.'/sitemap.xml') }}" target="_blank">/faculty/{{ $faculty->slug }}/sitemap.xml</a>
                        <a href="{{ url('/faculty/'.$faculty->slug.'/robots.txt') }}" target="_blank">/faculty/{{ $faculty->slug }}/robots.txt</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
