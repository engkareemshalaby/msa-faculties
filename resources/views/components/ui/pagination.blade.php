@props(['paginator'])

@if($paginator && method_exists($paginator, 'hasPages') && $paginator->total() > 0)
    <div class="card-footer d-flex flex-wrap align-items-center justify-content-between gap-2 small text-muted">
        <div>
            {{ __('cms.ui.showing_results', ['from' => $paginator->firstItem(), 'to' => $paginator->lastItem(), 'total' => $paginator->total()]) }}
        </div>
        @if($paginator->hasPages())
            <div class="mb-0">
                {{ $paginator->links() }}
            </div>
        @endif
    </div>
@endif
