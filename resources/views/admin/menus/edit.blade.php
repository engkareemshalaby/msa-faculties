@extends('layouts.admin')

@section('title', $menu->translated('name'))
@section('page_title', $menu->translated('name'))
@section('page_subtitle', 'Drag items to reorder. Supports multilevel hybrid desktop & fullscreen menus.')
@section('breadcrumbs') / <a href="{{ route('admin.menus.index') }}">{{ __('cms.nav.menus') }}</a> / {{ $menu->translated('name') }} @endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header"><h3 class="card-title">Add Menu Item</h3></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.menus.items.store', $menu) }}">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Label (EN) *</label>
                        <input type="text" name="label_en" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Label (AR) *</label>
                        <input type="text" name="label_ar" class="form-control form-control-sm" dir="rtl" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Parent Item</label>
                        <select name="parent_id" class="form-select form-select-sm">
                            <option value="">Top Level</option>
                            @foreach($menu->items as $existing)
                                <option value="{{ $existing->id }}">{{ $existing->translated('label') }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Link Type</label>
                        <select name="type" class="form-select form-select-sm">
                            <option value="custom_url">Custom URL</option>
                            <option value="internal_page">Internal Page</option>
                            <option value="internal_module">Internal Module</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Internal Page</label>
                        <select name="page_id" class="form-select form-select-sm">
                            <option value="">— Optional —</option>
                            @foreach($pages as $p)
                                <option value="{{ $p->id }}">{{ $p->translated('title') }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">URL (EN)</label>
                        <input type="text" name="url_en" class="form-control form-control-sm" placeholder="/admissions">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">URL (AR)</label>
                        <input type="text" name="url_ar" class="form-control form-control-sm" placeholder="/ar/admissions">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Target</label>
                        <select name="target" class="form-select form-select-sm">
                            <option value="_self">Same Tab</option>
                            <option value="_blank">New Tab</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100">{{ __('cms.actions.add_new') }}</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Hierarchical Menu Tree</h3></div>
            <div class="card-body">
                @if($menu->rootItems->isEmpty())
                    <div class="msa-empty-state py-4"><p class="mb-0 small">{{ __('cms.empty.title') }}</p></div>
                @else
                    <div data-msa-sortable data-sortable-group="menu-root" data-reorder-url="{{ route('admin.menus.items.reorder', $menu) }}" class="d-flex flex-column gap-2">
                        @foreach($menu->rootItems as $item)
                            <div class="border rounded p-2 bg-body-tertiary" data-item-id="{{ $item->id }}">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="msa-drag-handle"><i class="fa-solid fa-grip-vertical"></i></span>
                                        <strong class="small">{{ $item->label_en }} / {{ $item->label_ar }}</strong>
                                        <span class="badge text-bg-light border small">{{ $item->url_en ?: $item->type }}</span>
                                    </div>
                                    <form method="POST" action="{{ route('admin.menus.items.destroy', [$menu, $item]) }}">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </div>

                                @if($item->children->isNotEmpty())
                                    <div data-msa-sortable data-parent-id="{{ $item->id }}" data-reorder-url="{{ route('admin.menus.items.reorder', $menu) }}" class="mt-2 ms-4 d-flex flex-column gap-1">
                                        @foreach($item->children as $child)
                                            <div class="border rounded p-2 bg-body d-flex justify-content-between align-items-center" data-item-id="{{ $child->id }}">
                                                <div class="d-flex align-items-center gap-2 small">
                                                    <span class="msa-drag-handle"><i class="fa-solid fa-grip-vertical"></i></span>
                                                    <span>{{ $child->label_en }} / {{ $child->label_ar }}</span>
                                                    <span class="text-muted font-monospace">{{ $child->url_en ?: $child->type }}</span>
                                                </div>
                                                <form method="POST" action="{{ route('admin.menus.items.destroy', [$menu, $child]) }}">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2"><i class="fa-solid fa-trash"></i></button>
                                                </form>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
