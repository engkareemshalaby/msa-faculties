@props(['id', 'title', 'size' => 'lg'])

<div class="modal fade" id="{{ $id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-{{ $size }} modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg" style="border-radius: var(--msa-radius-lg);">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-semibold fs-6">{{ $title }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('cms.actions.close') }}"></button>
            </div>
            <div class="modal-body">
                {{ $slot }}
            </div>
            @if(isset($footer))
                <div class="modal-footer border-top">
                    {{ $footer }}
                </div>
            @endif
        </div>
    </div>
</div>
