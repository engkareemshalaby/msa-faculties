@props(['action' => null])

<form method="GET" @if($action) action="{{ $action }}" @endif {{ $attributes->merge(['class' => 'msa-toolbar']) }}>
    <div class="d-flex flex-wrap align-items-center gap-2 flex-grow-1">
        {{ $slot }}
    </div>
    @if(isset($end))
        <div class="d-flex flex-wrap align-items-center gap-2">
            {{ $end }}
        </div>
    @endif
</form>
