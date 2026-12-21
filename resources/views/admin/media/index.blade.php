@extends('layouts.admin')

@section('title', __('cms.nav.media'))
@section('page_title', __('cms.nav.media'))
@section('page_subtitle', __('cms.modules.media_subtitle'))
@section('breadcrumbs') / {{ __('cms.nav.media') }} @endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-3">
        {{-- Upload Box --}}
        @if(auth()->user()->hasPermission('media.create'))
        <div class="card mb-3">
            <div class="card-header"><h3 class="card-title"><i class="fa-solid fa-cloud-arrow-up me-2 text-warning"></i>{{ __('cms.actions.upload') }}</h3></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.media.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div id="msaDropzone" class="msa-dropzone mb-3">
                        <i class="fa-solid fa-cloud-arrow-up fa-2x text-warning mb-2"></i>
                        <div class="small fw-semibold">Drop files here or click to browse</div>
                        <div class="text-muted" style="font-size:0.74rem;">Max {{ number_format($maxUploadKb / 1024, 1) }} MB &middot; Images, PDF, Office, Video</div>
                        <input type="file" id="msaMediaFilesInput" name="files[]" multiple class="d-none" required>
                    </div>
                    <div id="msaSelectedFilesList" class="mb-2"></div>

                    <div class="mb-2">
                        <label class="form-label small">{{ __('cms.fields.folder') }}</label>
                        <select name="folder_id" class="form-select form-select-sm">
                            <option value="">Root</option>
                            @foreach($folders as $folder)
                                <option value="{{ $folder->id }}">{{ $folder->translated('name') }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">{{ __('cms.fields.tags') }}</label>
                        <input type="text" name="tags" class="form-control form-control-sm" placeholder="campus, banner, 2026">
                    </div>
                    @if(auth()->user()->hasGlobalAccess())
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" name="is_shared" value="1" id="m_shared">
                            <label class="form-check-label small" for="m_shared">{{ __('cms.fields.is_shared') }}</label>
                        </div>
                    @endif
                    <button type="submit" class="btn btn-primary btn-sm w-100">{{ __('cms.actions.upload') }}</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3 class="card-title">{{ __('cms.fields.folder') }}s</h3></div>
            <div class="card-body">
                <ul class="list-group list-group-flush mb-3 small">
                    <li class="list-group-item px-0"><a href="{{ route('admin.media.index') }}" class="text-decoration-none">All Files</a></li>
                    @foreach($folders as $folder)
                        <li class="list-group-item px-0">
                            <a href="{{ route('admin.media.index', ['folder_id' => $folder->id]) }}" class="text-decoration-none">
                                <i class="fa-regular fa-folder me-1 text-warning"></i>{{ $folder->translated('name') }}
                            </a>
                        </li>
                    @endforeach
                </ul>
                <form method="POST" action="{{ route('admin.media.folders.store') }}">
                    @csrf
                    <input type="text" name="name_en" class="form-control form-control-sm mb-2" placeholder="Folder Name (EN)" required>
                    <input type="text" name="name_ar" class="form-control form-control-sm mb-2" placeholder="اسم المجلد" dir="rtl" required>
                    <button type="submit" class="btn btn-sm btn-outline-primary w-100">{{ __('cms.actions.create') }}</button>
                </form>
            </div>
        </div>
        @endif
    </div>

    <div class="col-lg-9">
        <div class="card mb-3">
            <div class="card-body py-2">
                <form method="GET" class="row g-2 align-items-center">
                    <div class="col-md-5"><input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="{{ __('cms.actions.search') }}..."></div>
                    <div class="col-md-3">
                        <select name="type" class="form-select form-select-sm">
                            <option value="">All Types</option>
                            <option value="image" @selected(request('type') === 'image')>Images</option>
                            <option value="document" @selected(request('type') === 'document')>Documents</option>
                            <option value="video" @selected(request('type') === 'video')>Videos</option>
                        </select>
                    </div>
                    <div class="col-md-4 d-flex gap-2">
                        <button type="submit" class="btn btn-sm btn-primary">{{ __('cms.actions.filter') }}</button>
                        <a href="{{ route('admin.media.index') }}" class="btn btn-sm btn-outline-secondary">{{ __('cms.actions.reset') }}</a>
                    </div>
                </form>
            </div>
        </div>

        @if($mediaItems->isEmpty())
            <div class="card">
                <div class="msa-empty-state">
                    <div class="msa-empty-icon"><i class="fa-regular fa-images"></i></div>
                    <h5>{{ __('cms.empty.title') }}</h5>
                    <p class="small mb-0">{{ __('cms.empty.subtitle') }}</p>
                </div>
            </div>
        @else
            <div class="row g-3">
                @foreach($mediaItems as $item)
                    <div class="col-6 col-md-4 col-xl-3">
                        <div class="msa-media-card h-100 d-flex flex-column">
                            <div class="msa-media-thumb">
                                @if($item->isImage())
                                    <img src="{{ $item->thumbnailUrl() }}" alt="{{ $item->translated('alt') }}" loading="lazy">
                                @else
                                    <div class="text-center">
                                        <i class="fa-solid {{ $item->file_type === 'video' ? 'fa-film' : 'fa-file-pdf' }} fa-2x text-warning mb-1"></i>
                                        <div class="small text-uppercase text-muted">{{ $item->extension }}</div>
                                    </div>
                                @endif
                            </div>
                            <div class="p-2 flex-grow-1 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="small fw-semibold text-truncate" title="{{ $item->original_name }}">{{ $item->translated('title') ?: $item->original_name }}</div>
                                    <div class="text-muted" style="font-size:0.72rem;">
                                        {{ $item->humanSize() }}
                                        @if($item->webp_path) &middot; <span class="text-success">WebP</span>@endif
                                        @if($item->is_shared) &middot; <span class="text-primary">Shared</span>@endif
                                    </div>
                                </div>
                                <div class="d-flex gap-1 mt-2">
                                    <a href="{{ $item->url() }}" target="_blank" class="btn btn-sm btn-outline-secondary py-0 px-2"><i class="fa-solid fa-eye"></i></a>
                                    @if(auth()->user()->hasPermission('media.edit'))
                                        <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" data-bs-toggle="modal" data-bs-target="#mediaEditModal_{{ $item->id }}">
                                            <i class="fa-solid fa-pen"></i>
                                        </button>
                                    @endif
                                    @if(auth()->user()->hasPermission('media.delete'))
                                        <form method="POST" action="{{ route('admin.media.destroy', $item) }}" class="ms-auto" onsubmit="return confirm('{{ __('cms.actions.confirm_delete') }}')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2"><i class="fa-solid fa-trash"></i></button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Bilingual Metadata Edit Modal --}}
                        <div class="modal fade" id="mediaEditModal_{{ $item->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <form method="POST" action="{{ route('admin.media.update', $item) }}" class="modal-content">
                                    @csrf @method('PUT')
                                    <div class="modal-header">
                                        <h6 class="modal-title text-truncate">{{ $item->original_name }}</h6>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-2">
                                            <label class="form-label small">{{ __('cms.fields.title_en') }}</label>
                                            <input type="text" name="title_en" value="{{ $item->title_en }}" class="form-control form-control-sm">
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label small">{{ __('cms.fields.title_ar') }}</label>
                                            <input type="text" name="title_ar" value="{{ $item->title_ar }}" class="form-control form-control-sm" dir="rtl">
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label small">{{ __('cms.fields.alt_en') }}</label>
                                            <input type="text" name="alt_en" value="{{ $item->alt_en }}" class="form-control form-control-sm">
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label small">{{ __('cms.fields.alt_ar') }}</label>
                                            <input type="text" name="alt_ar" value="{{ $item->alt_ar }}" class="form-control form-control-sm" dir="rtl">
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label small">{{ __('cms.fields.caption_en') }}</label>
                                            <textarea name="caption_en" rows="2" class="form-control form-control-sm">{{ $item->caption_en }}</textarea>
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label small">{{ __('cms.fields.caption_ar') }}</label>
                                            <textarea name="caption_ar" rows="2" class="form-control form-control-sm" dir="rtl">{{ $item->caption_ar }}</textarea>
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label small">{{ __('cms.fields.tags') }}</label>
                                            <input type="text" name="tags" value="{{ implode(', ', (array) $item->tags) }}" class="form-control form-control-sm">
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">{{ __('cms.actions.cancel') }}</button>
                                        <button type="submit" class="btn btn-sm btn-primary">{{ __('cms.actions.save') }}</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-3">{{ $mediaItems->links() }}</div>
        @endif
    </div>
</div>
@endsection
