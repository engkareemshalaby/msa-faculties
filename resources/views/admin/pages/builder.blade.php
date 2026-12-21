@extends('layouts.admin')

@section('title', __('cms.page_builder.title').' — '.$page->translated('title'))
@section('page_title', __('cms.page_builder.title').': '.$page->translated('title'))
@section('page_subtitle', __('cms.page_builder.reorder_hint'))
@section('breadcrumbs')
    <span>/</span> <a href="{{ route('admin.pages.index') }}">{{ __('cms.nav.pages') }}</a>
    <span>/</span> <span>{{ __('cms.page_builder.title') }}</span>
@endsection

@section('page_actions')
    <span id="msaOrderSavedToast" class="msa-status msa-status-published d-none">
        <span class="msa-status-dot"></span>{{ __('cms.ui.order_saved') }}
    </span>
    <x-ui.button variant="secondary" size="sm" :href="route('admin.pages.preview', $page)" target="_blank" icon="eye">{{ __('cms.actions.preview') }}</x-ui.button>
    <x-ui.button variant="secondary" size="sm" :href="route('admin.pages.edit', $page)" icon="edit">{{ __('cms.actions.edit') }}</x-ui.button>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-xl-4">
        <div class="card sticky-xl-top" style="top: 76px;">
            <div class="card-header">
                <h2 class="card-title"><x-ui.icon name="plus" class="msa-icon" />{{ __('cms.page_builder.add_section') }}</h2>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.pages.sections.store', $page) }}">
                    @csrf
                    <x-ui.form-field :label="__('cms.ui.section_type')" required>
                        <select name="type" class="form-select" required>
                            @foreach($sectionTypes as $type)
                                <option value="{{ $type }}">{{ __('cms.page_builder.types.'.$type) }}</option>
                            @endforeach
                        </select>
                    </x-ui.form-field>

                    <x-ui.form-field :label="__('cms.fields.title_en')">
                        <input type="text" name="title_en" class="form-control">
                    </x-ui.form-field>

                    <x-ui.form-field :label="__('cms.fields.title_ar')">
                        <input type="text" name="title_ar" class="form-control" dir="rtl">
                    </x-ui.form-field>

                    <x-ui.form-field :label="__('cms.fields.content_en')">
                        <textarea name="body_en" rows="3" class="form-control"></textarea>
                    </x-ui.form-field>

                    <x-ui.form-field :label="__('cms.fields.content_ar')">
                        <textarea name="body_ar" rows="3" class="form-control" dir="rtl"></textarea>
                    </x-ui.form-field>

                    <div class="row g-2 mb-3">
                        <div class="col-6"><input type="text" name="cta_label_en" class="form-control form-control-sm" placeholder="CTA (EN)"></div>
                        <div class="col-6"><input type="text" name="cta_label_ar" class="form-control form-control-sm" dir="rtl" placeholder="CTA (AR)"></div>
                        <div class="col-12"><input type="text" name="cta_url" class="form-control form-control-sm" placeholder="/programs"></div>
                    </div>

                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="is_enabled" value="1" id="sec_en" checked>
                        <label class="form-check-label small" for="sec_en">{{ __('cms.status.enabled') }}</label>
                    </div>
                    <x-ui.button type="submit" variant="primary" class="w-100" icon="plus">{{ __('cms.page_builder.add_section') }}</x-ui.button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-xl-8">
        @if($page->sections->isEmpty())
            <div class="card">
                <x-ui.empty-state icon="blocks" :title="__('cms.page_builder.no_sections')" subtitle="" />
            </div>
        @else
            <div data-msa-sortable data-reorder-url="{{ route('admin.pages.sections.reorder', $page) }}" class="d-flex flex-column gap-3">
                @foreach($page->sections as $section)
                    <div class="msa-tree-node" data-item-id="{{ $section->id }}">
                        <div class="p-3 d-flex justify-content-between align-items-center gap-2 border-bottom">
                            <div class="d-flex align-items-center gap-2 min-w-0">
                                <span class="msa-drag-handle"><x-ui.icon name="grip" class="msa-icon" /></span>
                                <span class="msa-faculty-chip">{{ __('cms.page_builder.types.'.$section->type) }}</span>
                                <span class="fw-semibold small text-truncate">{{ $section->translated('title') ?: __('cms.ui.untitled_section') }}</span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <form method="POST" action="{{ route('admin.pages.sections.toggle', [$page, $section]) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-secondary-surface">
                                        <x-ui.status-badge :status="$section->is_enabled ? 'active' : 'draft'" :label="$section->is_enabled ? __('cms.status.enabled') : __('cms.status.disabled')" class="border-0 p-0 bg-transparent" />
                                    </button>
                                </form>
                                <button type="button" class="btn btn-sm btn-ghost" data-bs-toggle="collapse" data-bs-target="#secBody_{{ $section->id }}">
                                    <x-ui.icon name="edit" class="msa-icon msa-icon-sm" />
                                </button>
                                <form method="POST" action="{{ route('admin.pages.sections.destroy', [$page, $section]) }}" onsubmit="return confirm('{{ __('cms.actions.confirm_delete') }}')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-ghost text-danger"><x-ui.icon name="trash" class="msa-icon msa-icon-sm" /></button>
                                </form>
                            </div>
                        </div>

                        <div id="secBody_{{ $section->id }}" class="collapse p-3">
                            <form method="POST" action="{{ route('admin.pages.sections.update', [$page, $section]) }}">
                                @csrf @method('PUT')
                                <input type="hidden" name="is_enabled" value="{{ $section->is_enabled ? 1 : 0 }}">
                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">{{ __('cms.fields.title_en') }}</label>
                                        <input type="text" name="title_en" value="{{ $section->title_en }}" class="form-control form-control-sm">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">{{ __('cms.fields.title_ar') }}</label>
                                        <input type="text" name="title_ar" value="{{ $section->title_ar }}" class="form-control form-control-sm" dir="rtl">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">{{ __('cms.fields.content_en') }}</label>
                                        <textarea name="body_en" rows="3" class="form-control form-control-sm">{{ $section->content_en['body'] ?? ($section->content_en['subtitle'] ?? '') }}</textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">{{ __('cms.fields.content_ar') }}</label>
                                        <textarea name="body_ar" rows="3" class="form-control form-control-sm" dir="rtl">{{ $section->content_ar['body'] ?? ($section->content_ar['subtitle'] ?? '') }}</textarea>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <x-ui.button type="submit" variant="primary" size="sm">{{ __('cms.actions.save') }}</x-ui.button>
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
