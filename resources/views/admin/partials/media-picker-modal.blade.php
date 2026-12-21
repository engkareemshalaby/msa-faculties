<div class="modal fade" id="msaMediaPickerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fa-solid fa-photo-film me-2 text-warning"></i>{{ __('cms.nav.media') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-2 mb-3">
                    <div class="col-md-7">
                        <input type="search" id="msaMediaPickerSearch" class="form-control form-control-sm" placeholder="{{ __('cms.actions.search') }}...">
                    </div>
                    <div class="col-md-3">
                        <select id="msaMediaPickerType" class="form-select form-select-sm">
                            <option value="">All types</option>
                            <option value="image">Images</option>
                            <option value="document">Documents</option>
                            <option value="video">Videos</option>
                        </select>
                    </div>
                    <div class="col-md-2 text-end">
                        <a href="{{ route('admin.media.index') }}" target="_blank" class="btn btn-sm btn-outline-primary w-100">
                            <i class="fa-solid fa-upload me-1"></i>{{ __('cms.actions.upload') }}
                        </a>
                    </div>
                </div>
                <div id="msaMediaPickerGrid"
                     class="row g-3"
                     data-endpoint="{{ route('admin.media.picker') }}"
                     data-empty="{{ __('cms.empty.title') }}">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">{{ __('cms.actions.close') }}</button>
            </div>
        </div>
    </div>
</div>
