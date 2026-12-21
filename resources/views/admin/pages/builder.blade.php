@extends('layouts.admin')

@section('title', __('cms.page_builder.title').' — '.$page->translated('title'))
@section('page_title', __('cms.page_builder.title').': '.$page->translated('title'))
@section('page_subtitle', __('cms.page_builder.reorder_hint'))
@section('breadcrumbs') / <a href="{{ route('admin.pages.index') }}">{{ __('cms.nav.pages') }}</a> / {{ __('cms.page_builder.title') }} @endsection

@section('page_actions')
    <a href="{{ route('admin.pages.preview', $page) }}" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-eye me-1"></i>{{ __('cms.actions.preview') }}</a>
    <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen me-1"></i>{{ __('cms.actions.edit') }}</a>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h3 class="card-title"><i class="fa-solid fa-plus-circle me-2 text-warning"></i>{{ __('cms.page_builder.add_section') }}</h3></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.pages.sections.store', $page) }}">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Section Type *</label>
                        <select name="type" class="form-select form-select-sm" required>
                            @foreach($sectionTypes as $type)
                                <option value="{{ $type }}">{{ __('cms.page_builder.types.'.$type) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">{{ __('cms.fields.title_en') }}</label>
                        <input type="text" name="title_en" class="form-control form-control-sm">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">{{ __('cms.fields.title_ar') }}</label>
                        <input type="text" name="title_ar" class="form-control form-control-sm" dir="rtl">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">{{ __('cms.fields.content_en') }}</label>
                        <textarea name="body_en" rows="3" class="form-control form-control-sm"></textarea>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">{{ __('cms.fields.content_ar') }}</label>
                        <textarea name="body_ar" rows="3" class="form-control form-control-sm" dir="rtl"></textarea>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6"><input type="text" name="cta_label_en" class="form-control form-control-sm" placeholder="CTA Label (EN)"></div>
                        <div class="col-6"><input type="text" name="cta_label_ar" class="form-control form-control-sm" dir="rtl" placeholder="نص الزر (AR)"></div>
                    </div>
                    <div class="mb-3">
                        <input type="text" name="cta_url" class="form-control form-control-sm" placeholder="CTA / Video / Media URL">
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="is_enabled" value="1" id="sec_en" checked>
                        <label class="form-check-label small" for="sec_en">{{ __('cms.status.enabled') }}</label>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100">{{ __('cms.page_builder.add_section') }}</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        @if($page->sections->isEmpty())
            <div class="card">
                <div class="msa-empty-state">
                    <div class="msa-empty-icon"><i class="fa-solid fa-cubes"></i></div>
                    <h5>{{ __('cms.page_builder.no_sections') }}</h5>
                </div>
            </div>
        @else
            <div data-msa-sortable data-reorder-url="{{ route('admin.pages.sections.reorder', $page) }}" class="d-flex flex-column gap-3">
                @foreach($page->sections as $section)
                    <div class="card" data-item-id="{{ $section->id }}">
                        <div class="card-header d-flex justify-content-between align-items-center py-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="msa-drag-handle" title="Drag to reorder"><i class="fa-solid fa-grip-vertical"></i></span>
                                <span class="badge bg-primary">{{ __('cms.page_builder.types.'.$section->type) }}</span>
                                <strong class="small">{{ $section->translated('title') ?: 'Untitled Section' }}</strong>
                            </div>
                            <div class="d-flex align-items-center gap-1">
                                <form method="POST" action="{{ route('admin.pages.sections.toggle', [$page, $section]) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-sm {{ $section->is_enabled ? 'btn-outline-success' : 'btn-outline-secondary' }}">
                                        {{ $section->is_enabled ? __('cms.status.enabled') : __('cms.status.disabled') }}
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.pages.sections.destroy', [$page, $section]) }}" onsubmit="return confirm('{{ __('cms.actions.confirm_delete') }}')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </div>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('admin.pages.sections.update', [$page, $section]) }}">
                                @csrf @method('PUT')
                                <input type="hidden" name="is_enabled" value="{{ $section->is_enabled ? 1 : 0 }}">
                                <div class="row g-2 mb-2">
                                    <div class="col-md-6">
                                        <input type="text" name="title_en" value="{{ $section->title_en }}" class="form-control form-control-sm" placeholder="{{ __('cms.fields.title_en') }}">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" name="title_ar" value="{{ $section->title_ar }}" class="form-control form-control-sm" dir="rtl" placeholder="{{ __('cms.fields.title_ar') }}">
                                    </div>
                                    <div class="col-md-6">
                                        <textarea name="body_en" rows="2" class="form-control form-control-sm" placeholder="{{ __('cms.fields.content_en') }}">{{ $section->content_en['body'] ?? ($section->content_en['subtitle'] ?? '') }}</textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <textarea name="body_ar" rows="2" class="form-control form-control-sm" dir="rtl" placeholder="{{ __('cms.fields.content_ar') }}">{{ $section->content_ar['body'] ?? ($section->content_ar['subtitle'] ?? '') }}</textarea>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <button type="submit" class="btn btn-sm btn-outline-primary">{{ __('cms.actions.save') }}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
