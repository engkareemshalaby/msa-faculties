@extends('layouts.admin')

@section('title', __('cms.nav.media'))
@section('page_title', __('cms.nav.media'))
@section('page_subtitle', __('cms.modules.media_subtitle'))
@section('breadcrumbs') <span>/</span> <span>{{ __('cms.nav.media') }}</span> @endsection

@section('page_actions')
    <div class="msa-tabs">
        <a href="{{ route('admin.media.index', array_merge(request()->query(), ['view' => 'grid'])) }}" class="msa-tab-btn {{ $viewMode === 'grid' ? 'active' : '' }}">
            <x-ui.icon name="grid" class="msa-icon msa-icon-sm" />{{ __('cms.ui.grid_view') }}
        </a>
        <a href="{{ route('admin.media.index', array_merge(request()->query(), ['view' => 'list'])) }}" class="msa-tab-btn {{ $viewMode === 'list' ? 'active' : '' }}">
            <x-ui.icon name="list" class="msa-icon msa-icon-sm" />{{ __('cms.ui.list_view') }}
        </a>
    </div>
    @if(auth()->user()->hasPermission('media.create'))
        <x-ui.button variant="primary" size="sm" icon="upload" data-bs-toggle="collapse" data-bs-target="#msaUploadDrawer">
            {{ __('cms.actions.upload') }}
        </x-ui.button>
    @endif
@endsection

@section('content')
{{-- Collapsible Drag-and-Drop Upload Panel --}}
@if(auth()->user()->hasPermission('media.create'))
<div id="msaUploadDrawer" class="collapse mb-4">
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.media.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-3 align-items-center">
                    <div class="col-lg-7">
                        <div id="msaDropzone" class="msa-dropzone">
                            <x-ui.icon name="upload" class="msa-icon-lg text-muted mb-2" />
                            <div class="fw-semibold small">{{ __('cms.ui.drop_files_here') }}</div>
                            <div class="text-muted" style="font-size:0.75rem;">Max {{ number_format($maxUploadKb / 1024, 1) }} MB &middot; JPG, PNG, WebP, PDF, Office, MP4</div>
                            <input type="file" id="msaMediaFilesInput" name="files[]" multiple class="d-none" required>
                        </div>
                        <div id="msaSelectedFilesList" class="mt-2"></div>
                    </div>
                    <div class="col-lg-5">
                        <x-ui.form-field :label="__('cms.fields.folder')">
                            <select name="folder_id" class="form-select form-select-sm">
                                <option value="">{{ __('cms.ui.root_folder') }}</option>
                                @foreach($folders as $folder)
                                    <option value="{{ $folder->id }}">{{ $folder->translated('name') }}</option>
                                @endforeach
                            </select>
                        </x-ui.form-field>
                        <x-ui.form-field :label="__('cms.fields.tags')">
                            <input type="text" name="tags" class="form-control form-control-sm" placeholder="campus, banner, 2026">
                        </x-ui.form-field>
                        @if(auth()->user()->hasGlobalAccess())
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" name="is_shared" value="1" id="m_shared">
                                <label class="form-check-label small" for="m_shared">{{ __('cms.fields.is_shared') }}</label>
                            </div>
                        @endif
                        <x-ui.button type="submit" variant="primary" size="sm" icon="upload" class="w-100">{{ __('cms.actions.upload') }}</x-ui.button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<div class="row g-4">
    {{-- Left Column: Folder Navigation --}}
    <div class="col-lg-2">
        <div class="card">
            <div class="card-header py-2">
                <h2 class="card-title small">{{ __('cms.fields.folder') }}</h2>
            </div>
            <div class="list-group list-group-flush small">
                <a href="{{ route('admin.media.index', ['view' => $viewMode]) }}" class="list-group-item list-group-item-action bg-transparent {{ ! request('folder_id') && request('scope') !== 'shared' ? 'fw-bold text-body' : 'text-muted' }}">
                    <x-ui.icon name="folder" class="msa-icon msa-icon-sm me-1" />{{ __('cms.ui.root_folder') }}
                </a>
                <a href="{{ route('admin.media.index', ['scope' => 'shared', 'view' => $viewMode]) }}" class="list-group-item list-group-item-action bg-transparent {{ request('scope') === 'shared' ? 'fw-bold text-body' : 'text-muted' }}">
                    <x-ui.icon name="globe" class="msa-icon msa-icon-sm me-1" />{{ __('cms.ui.shared') }}
                </a>
                @foreach($folders as $folder)
                    <a href="{{ route('admin.media.index', ['folder_id' => $folder->id, 'view' => $viewMode]) }}" class="list-group-item list-group-item-action bg-transparent {{ (int) request('folder_id') === $folder->id ? 'fw-bold text-body' : 'text-muted' }}">
                        <x-ui.icon name="folder" class="msa-icon msa-icon-sm me-1" />{{ $folder->translated('name') }}
                    </a>
                @endforeach
            </div>
            @if(auth()->user()->hasPermission('media.create'))
            <div class="card-body border-top p-2">
                <form method="POST" action="{{ route('admin.media.folders.store') }}">
                    @csrf
                    <input type="text" name="name_en" class="form-control form-control-sm mb-1" placeholder="{{ __('cms.ui.new_folder') }} (EN)" required>
                    <input type="text" name="name_ar" class="form-control form-control-sm mb-2" placeholder="{{ __('cms.ui.new_folder') }} (AR)" dir="rtl" required>
                    <x-ui.button type="submit" variant="secondary" size="sm" class="w-100">{{ __('cms.actions.create') }}</x-ui.button>
                </form>
            </div>
            @endif
        </div>
    </div>

    {{-- Center Column: Asset Browser (Grid or List + Multi-select Bulk Bar) --}}
    <div class="col-lg-7">
        <x-ui.filter-bar :action="route('admin.media.index')">
            <input type="hidden" name="view" value="{{ $viewMode }}">
            <input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm" style="max-width:240px;" placeholder="{{ __('cms.actions.search') }}...">
            <select name="type" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
                <option value="">{{ __('cms.ui.all_types') }}</option>
                <option value="image" @selected(request('type') === 'image')>{{ __('cms.ui.images') }}</option>
                <option value="document" @selected(request('type') === 'document')>{{ __('cms.ui.documents') }}</option>
                <option value="video" @selected(request('type') === 'video')>{{ __('cms.ui.videos') }}</option>
            </select>
            <x-slot:end>
                <x-ui.button type="submit" variant="secondary" size="sm">{{ __('cms.actions.filter') }}</x-ui.button>
            </x-slot:end>
        </x-ui.filter-bar>

        @if($mediaItems->isEmpty())
            <div class="card"><x-ui.empty-state icon="media" /></div>
        @else
            <form method="POST" action="{{ route('admin.media.bulk') }}">
                @csrf
                <input type="hidden" name="action" value="delete">
                <div data-msa-bulk-bar="media" class="d-none msa-toolbar mb-3">
                    <span class="small fw-semibold"><span data-msa-bulk-count>0</span> {{ __('cms.actions.bulk_action') }}</span>
                    <x-ui.button type="submit" variant="danger" size="sm" icon="trash">{{ __('cms.actions.delete') }}</x-ui.button>
                </div>

                @if($viewMode === 'list')
                    <x-ui.table :paginator="$mediaItems">
                        <thead>
                            <tr>
                                <th style="width:36px;"><input type="checkbox" class="form-check-input" data-msa-select-all="media"></th>
                                <th>{{ __('cms.fields.file') }}</th>
                                <th>{{ __('cms.fields.faculty') }}</th>
                                <th>Size</th>
                                <th>{{ __('cms.fields.created_at') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($mediaItems as $item)
                                @php
                                    $payload = [
                                        'id' => $item->id,
                                        'original_name' => $item->original_name,
                                        'url' => $item->url(),
                                        'thumb_url' => $item->thumbnailUrl(),
                                        'is_image' => $item->isImage(),
                                        'extension' => $item->extension,
                                        'mime_type' => $item->mime_type,
                                        'size_human' => $item->humanSize(),
                                        'dimensions' => $item->width ? $item->width.'×'.$item->height : '',
                                        'references' => $item->referenceCount(),
                                        'title_en' => $item->title_en,
                                        'title_ar' => $item->title_ar,
                                        'alt_en' => $item->alt_en,
                                        'alt_ar' => $item->alt_ar,
                                        'caption_en' => $item->caption_en,
                                        'caption_ar' => $item->caption_ar,
                                        'tags' => (array) $item->tags,
                                        'update_url' => route('admin.media.update', $item),
                                        'delete_url' => route('admin.media.destroy', $item),
                                    ];
                                @endphp
                                <tr data-media-inspect='@json($payload)' style="cursor:pointer;">
                                    <td><input type="checkbox" class="form-check-input" name="ids[]" value="{{ $item->id }}" data-msa-select-item="media"></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            @if($item->isImage())
                                                <img src="{{ $item->thumbnailUrl() }}" alt="" class="msa-row-thumb">
                                            @else
                                                <span class="msa-row-thumb-placeholder text-uppercase small">{{ $item->extension }}</span>
                                            @endif
                                            <div class="min-w-0">
                                                <div class="small fw-semibold text-truncate" style="max-width:220px;">{{ $item->translated('title') ?: $item->original_name }}</div>
                                                <div class="text-muted" style="font-size:0.72rem;">{{ $item->original_name }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="msa-faculty-chip">{{ $item->is_shared ? __('cms.ui.shared') : ($item->faculty?->code ?? '—') }}</span></td>
                                    <td class="small text-muted">{{ $item->humanSize() }}</td>
                                    <td class="small text-muted">{{ $item->created_at?->format('d M Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </x-ui.table>
                @else
                    <div class="row g-3">
                        @foreach($mediaItems as $item)
                            @php
                                $payload = [
                                    'id' => $item->id,
                                    'original_name' => $item->original_name,
                                    'url' => $item->url(),
                                    'thumb_url' => $item->thumbnailUrl(),
                                    'is_image' => $item->isImage(),
                                    'extension' => $item->extension,
                                    'mime_type' => $item->mime_type,
                                    'size_human' => $item->humanSize(),
                                    'dimensions' => $item->width ? $item->width.'×'.$item->height : '',
                                    'references' => $item->referenceCount(),
                                    'title_en' => $item->title_en,
                                    'title_ar' => $item->title_ar,
                                    'alt_en' => $item->alt_en,
                                    'alt_ar' => $item->alt_ar,
                                    'caption_en' => $item->caption_en,
                                    'caption_ar' => $item->caption_ar,
                                    'tags' => (array) $item->tags,
                                    'update_url' => route('admin.media.update', $item),
                                    'delete_url' => route('admin.media.destroy', $item),
                                ];
                            @endphp
                            <div class="col-6 col-md-4">
                                <div class="msa-media-tile h-100" data-media-inspect='@json($payload)'>
                                    <div class="msa-media-preview">
                                        <input type="checkbox" name="ids[]" value="{{ $item->id }}" data-msa-select-item="media" class="form-check-input position-absolute top-0 start-0 m-2 shadow-sm">
                                        @if($item->isImage())
                                            <img src="{{ $item->thumbnailUrl() }}" alt="{{ $item->translated('alt') }}" loading="lazy">
                                        @else
                                            <span class="msa-faculty-chip text-uppercase">{{ $item->extension }}</span>
                                        @endif
                                    </div>
                                    <div class="p-2">
                                        <div class="small fw-semibold text-truncate">{{ $item->translated('title') ?: $item->original_name }}</div>
                                        <div class="d-flex justify-content-between text-muted" style="font-size:0.72rem;">
                                            <span>{{ $item->humanSize() }}</span>
                                            <span>@if($item->webp_path)WebP @endif @if($item->is_shared)&middot; {{ __('cms.ui.shared') }}@endif</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-3">{{ $mediaItems->links() }}</div>
                @endif
            </form>
        @endif
    </div>

    {{-- Right Column: Asset Details & Usage Inspector Panel --}}
    <div class="col-lg-3">
        <div id="msaMediaInspector" class="card sticky-lg-top" style="top: 76px;">
            <div class="card-header">
                <h2 class="card-title small">{{ __('cms.ui.media_details') }}</h2>
            </div>
            <div class="card-body">
                <div data-insp-empty class="text-center text-muted py-4 small">
                    <x-ui.icon name="media" class="msa-icon-lg mb-2 opacity-50" />
                    <p class="mb-0">{{ __('cms.ui.select_asset_prompt') }}</p>
                </div>

                <div data-insp-body class="d-none">
                    <div data-insp-preview class="mb-3"></div>
                    <div class="small fw-semibold text-truncate" data-insp-filename></div>
                    <div class="text-muted mb-2" style="font-size:0.74rem;" data-insp-meta></div>
                    <div class="msa-faculty-chip mb-3">
                        <x-ui.icon name="link" class="msa-icon msa-icon-sm" />
                        <span>{{ __('cms.ui.file_usage', ['count' => '']) }} <strong data-insp-refs>0</strong></span>
                    </div>

                    <div class="input-group input-group-sm mb-3">
                        <input type="text" class="form-control font-monospace" data-insp-url readonly>
                        <button type="button" class="btn btn-secondary-surface" onclick="navigator.clipboard?.writeText(this.previousElementSibling.value)">
                            {{ __('cms.ui.copy_url') }}
                        </button>
                    </div>

                    <form method="POST" action="#" data-insp-form>
                        @csrf @method('PUT')
                        <div class="mb-2">
                            <label class="form-label mb-1">{{ __('cms.fields.title_en') }}</label>
                            <input type="text" name="title_en" class="form-control form-control-sm">
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1">{{ __('cms.fields.title_ar') }}</label>
                            <input type="text" name="title_ar" class="form-control form-control-sm" dir="rtl">
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1">{{ __('cms.fields.alt_en') }}</label>
                            <input type="text" name="alt_en" class="form-control form-control-sm">
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1">{{ __('cms.fields.alt_ar') }}</label>
                            <input type="text" name="alt_ar" class="form-control form-control-sm" dir="rtl">
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1">{{ __('cms.fields.caption_en') }}</label>
                            <textarea name="caption_en" rows="2" class="form-control form-control-sm"></textarea>
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1">{{ __('cms.fields.caption_ar') }}</label>
                            <textarea name="caption_ar" rows="2" class="form-control form-control-sm" dir="rtl"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label mb-1">{{ __('cms.fields.tags') }}</label>
                            <input type="text" name="tags" class="form-control form-control-sm">
                        </div>
                        @if(auth()->user()->hasPermission('media.edit'))
                            <x-ui.button type="submit" variant="primary" size="sm" class="w-100 mb-2">{{ __('cms.actions.save') }}</x-ui.button>
                        @endif
                    </form>

                    @if(auth()->user()->hasPermission('media.delete'))
                    <form method="POST" action="#" data-insp-delete-form onsubmit="return confirm('{{ __('cms.actions.confirm_delete') }}')">
                        @csrf @method('DELETE')
                        <x-ui.button type="submit" variant="danger" size="sm" icon="trash" class="w-100">{{ __('cms.actions.delete') }}</x-ui.button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
