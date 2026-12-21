<div class="msa-tree-node p-2" data-item-id="{{ $item->id }}">
    <div class="d-flex align-items-center justify-content-between gap-2">
        <div class="d-flex align-items-center gap-2 min-w-0">
            <span class="msa-drag-handle"><x-ui.icon name="grip" class="msa-icon msa-icon-sm" /></span>
            <div class="min-w-0">
                <div class="fw-semibold small text-truncate">
                    {{ $item->label_en }} <span class="text-muted fw-normal">/ {{ $item->label_ar }}</span>
                </div>
                <div class="text-muted font-monospace" style="font-size:0.72rem;">
                    {{ $item->url_en ?: ($item->page?->slug_en ? '/'.$item->page->slug_en : $item->type) }}
                </div>
            </div>
        </div>
        <div class="d-flex align-items-center gap-1 flex-shrink-0">
            <span class="msa-faculty-chip">{{ __('cms.ui.'.$item->type) }}</span>
            <button type="button" class="btn btn-sm btn-ghost" data-bs-toggle="collapse" data-bs-target="#menuItemEdit_{{ $item->id }}" title="{{ __('cms.ui.item_settings') }}">
                <x-ui.icon name="edit" class="msa-icon msa-icon-sm" />
            </button>
            <form method="POST" action="{{ route('admin.menus.items.destroy', [$menu, $item]) }}" onsubmit="return confirm('{{ __('cms.actions.confirm_delete') }}')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-sm btn-ghost text-danger"><x-ui.icon name="trash" class="msa-icon msa-icon-sm" /></button>
            </form>
        </div>
    </div>

    {{-- Expandable Inline Item Settings --}}
    <div id="menuItemEdit_{{ $item->id }}" class="collapse mt-2 pt-2 border-top">
        <form method="POST" action="{{ route('admin.menus.items.update', [$menu, $item]) }}">
            @csrf @method('PUT')
            <div class="row g-2 mb-2">
                <div class="col-md-6">
                    <label class="form-label mb-1">{{ __('cms.fields.name_en') }}</label>
                    <input type="text" name="label_en" value="{{ $item->label_en }}" class="form-control form-control-sm" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label mb-1">{{ __('cms.fields.name_ar') }}</label>
                    <input type="text" name="label_ar" value="{{ $item->label_ar }}" class="form-control form-control-sm" dir="rtl" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label mb-1">{{ __('cms.ui.link_type') }}</label>
                    <select name="type" class="form-select form-select-sm">
                        <option value="internal_page" @selected($item->type === 'internal_page')>{{ __('cms.ui.internal_page') }}</option>
                        <option value="internal_module" @selected($item->type === 'internal_module')>{{ __('cms.ui.internal_module') }}</option>
                        <option value="custom_url" @selected($item->type === 'custom_url')>{{ __('cms.ui.custom_url') }}</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label mb-1">{{ __('cms.ui.parent_item') }}</label>
                    <select name="parent_id" class="form-select form-select-sm">
                        <option value="">{{ __('cms.ui.top_level') }}</option>
                        @foreach($menu->items->where('id', '!=', $item->id) as $candidate)
                            <option value="{{ $candidate->id }}" @selected($item->parent_id === $candidate->id)>{{ $candidate->translated('label') }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label mb-1">{{ __('cms.ui.internal_page') }}</label>
                    <select name="page_id" class="form-select form-select-sm">
                        <option value="">{{ __('cms.ui.none') }}</option>
                        @foreach($pages as $p)
                            <option value="{{ $p->id }}" @selected($item->page_id === $p->id)>{{ $p->translated('title') }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label mb-1">URL (EN)</label>
                    <input type="text" name="url_en" value="{{ $item->url_en }}" class="form-control form-control-sm font-monospace">
                </div>
                <div class="col-md-5">
                    <label class="form-label mb-1">URL (AR)</label>
                    <input type="text" name="url_ar" value="{{ $item->url_ar }}" class="form-control form-control-sm font-monospace">
                </div>
                <div class="col-md-2">
                    <label class="form-label mb-1">Target</label>
                    <select name="target" class="form-select form-select-sm">
                        <option value="_self" @selected($item->target === '_self')>_self</option>
                        <option value="_blank" @selected($item->target === '_blank')>_blank</option>
                    </select>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="mi_act_{{ $item->id }}" @checked($item->is_active)>
                    <label class="form-check-label small" for="mi_act_{{ $item->id }}">{{ __('cms.status.active') }}</label>
                </div>
                <x-ui.button type="submit" variant="primary" size="sm">{{ __('cms.actions.save') }}</x-ui.button>
            </div>
        </form>
    </div>

    @if($item->children->isNotEmpty() && ($depth ?? 0) < 3)
        <div data-msa-sortable data-sortable-group="menu-tree" data-parent-id="{{ $item->id }}" data-reorder-url="{{ route('admin.menus.items.reorder', $menu) }}" class="msa-tree-children">
            @foreach($item->children as $child)
                @include('admin.menus._node', ['item' => $child, 'menu' => $menu, 'pages' => $pages, 'depth' => ($depth ?? 0) + 1])
            @endforeach
        </div>
    @endif
</div>
