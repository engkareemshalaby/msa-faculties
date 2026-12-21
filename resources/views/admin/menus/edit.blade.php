@extends('layouts.admin')

@section('title', $menu->translated('name'))
@section('page_title', $menu->translated('name'))
@section('page_subtitle', __('cms.modules.menus_subtitle'))
@section('breadcrumbs')
    <span>/</span> <a href="{{ route('admin.menus.index') }}">{{ __('cms.nav.menus') }}</a>
    <span>/</span> <span>{{ $menu->translated('name') }}</span>
@endsection

@section('page_actions')
    <span id="msaOrderSavedToast" class="msa-status msa-status-published d-none">
        <span class="msa-status-dot"></span>{{ __('cms.ui.order_saved') }}
    </span>
    <span class="msa-faculty-chip">{{ $menu->faculty?->translated('name') }}</span>
@endsection

@section('content')
{{-- Visual Navigation Builder Top Configuration Strip --}}
<form method="POST" action="{{ route('admin.menus.update', $menu) }}" class="msa-toolbar mb-4">
    @csrf @method('PUT')
    <div class="row g-2 align-items-end w-100">
        <div class="col-md-3">
            <label class="form-label mb-1">{{ __('cms.fields.name_en') }}</label>
            <input type="text" name="name_en" value="{{ old('name_en', $menu->name_en) }}" class="form-control form-control-sm" required>
        </div>
        <div class="col-md-3">
            <label class="form-label mb-1">{{ __('cms.fields.name_ar') }}</label>
            <input type="text" name="name_ar" value="{{ old('name_ar', $menu->name_ar) }}" class="form-control form-control-sm" dir="rtl" required>
        </div>
        <div class="col-md-3">
            <label class="form-label mb-1">{{ __('cms.ui.menu_location') }}</label>
            <select name="location" class="form-select form-select-sm">
                @foreach($locations as $loc)
                    <option value="{{ $loc }}" @selected($menu->location === $loc)>{{ ucwords(str_replace('_', ' ', $loc)) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex align-items-center justify-content-end gap-2">
            <div class="form-check form-switch mb-1">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="m_act" @checked($menu->is_active)>
                <label class="form-check-label small" for="m_act">{{ __('cms.status.active') }}</label>
            </div>
            <x-ui.button type="submit" variant="primary" size="sm" icon="check">{{ __('cms.actions.save') }}</x-ui.button>
        </div>
    </div>
</form>

<div class="row g-4">
    {{-- Left Palette: Add Navigation Items --}}
    <div class="col-xl-4">
        <div class="card sticky-xl-top" style="top: 76px;">
            <div class="card-header">
                <h2 class="card-title"><x-ui.icon name="plus" class="msa-icon" />{{ __('cms.ui.add_menu_item') }}</h2>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.menus.items.store', $menu) }}">
                    @csrf
                    <x-ui.form-field :label="__('cms.fields.name_en')" required>
                        <input type="text" name="label_en" class="form-control form-control-sm" required>
                    </x-ui.form-field>
                    <x-ui.form-field :label="__('cms.fields.name_ar')" required>
                        <input type="text" name="label_ar" class="form-control form-control-sm" dir="rtl" required>
                    </x-ui.form-field>
                    <x-ui.form-field :label="__('cms.ui.parent_item')">
                        <select name="parent_id" class="form-select form-select-sm">
                            <option value="">{{ __('cms.ui.top_level') }}</option>
                            @foreach($menu->items as $existing)
                                <option value="{{ $existing->id }}">{{ $existing->translated('label') }}</option>
                            @endforeach
                        </select>
                    </x-ui.form-field>
                    <x-ui.form-field :label="__('cms.ui.link_type')">
                        <select name="type" class="form-select form-select-sm">
                            <option value="internal_page">{{ __('cms.ui.internal_page') }}</option>
                            <option value="internal_module">{{ __('cms.ui.internal_module') }}</option>
                            <option value="custom_url">{{ __('cms.ui.custom_url') }}</option>
                        </select>
                    </x-ui.form-field>
                    <x-ui.form-field :label="__('cms.ui.internal_page')">
                        <select name="page_id" class="form-select form-select-sm">
                            <option value="">{{ __('cms.ui.optional') }}</option>
                            @foreach($pages as $p)
                                <option value="{{ $p->id }}">{{ $p->translated('title') }}</option>
                            @endforeach
                        </select>
                    </x-ui.form-field>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label">URL (EN)</label>
                            <input type="text" name="url_en" class="form-control form-control-sm font-monospace" placeholder="/programs">
                        </div>
                        <div class="col-6">
                            <label class="form-label">URL (AR)</label>
                            <input type="text" name="url_ar" class="form-control form-control-sm font-monospace" placeholder="/ar/programs">
                        </div>
                    </div>
                    <x-ui.form-field :label="__('cms.ui.open_same_tab')">
                        <select name="target" class="form-select form-select-sm">
                            <option value="_self">{{ __('cms.ui.open_same_tab') }}</option>
                            <option value="_blank">{{ __('cms.ui.open_new_tab') }}</option>
                        </select>
                    </x-ui.form-field>
                    <x-ui.button type="submit" variant="primary" class="w-100" icon="plus">{{ __('cms.actions.add_new') }}</x-ui.button>
                </form>
            </div>
        </div>
    </div>

    {{-- Right Canvas: Interactive Nested Tree --}}
    <div class="col-xl-8">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title"><x-ui.icon name="menus" class="msa-icon" />{{ __('cms.ui.menu_tree') }}</h2>
                <span class="small text-muted">{{ __('cms.ui.items_count', ['count' => $menu->items->count()]) }}</span>
            </div>
            <div class="card-body">
                @if($menu->rootItems->isEmpty())
                    <x-ui.empty-state icon="menus" />
                @else
                    <div data-msa-sortable data-sortable-group="menu-tree" data-reorder-url="{{ route('admin.menus.items.reorder', $menu) }}" class="d-flex flex-column gap-2">
                        @foreach($menu->rootItems as $item)
                            @include('admin.menus._node', ['item' => $item, 'menu' => $menu, 'pages' => $pages, 'depth' => 0])
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
