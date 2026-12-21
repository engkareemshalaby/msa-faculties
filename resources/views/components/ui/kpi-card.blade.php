@props([
    'label',
    'value',
    'icon' => 'dashboard',
    'meta' => null,
    'accent' => false,
    'href' => null,
])

@if($href)
    <a href="{{ $href }}" class="msa-kpi text-decoration-none">
@else
    <div class="msa-kpi">
@endif
        <div class="msa-kpi-top">
            <span class="msa-kpi-label">{{ $label }}</span>
            <span class="msa-kpi-icon {{ $accent ? 'is-accent' : '' }}">
                <x-ui.icon :name="$icon" class="msa-icon" />
            </span>
        </div>
        <div class="msa-kpi-value" data-msa-counter="{{ is_numeric($value) ? $value : 0 }}">{{ $value }}</div>
        @if($meta)
            <div class="msa-kpi-meta">{{ $meta }}</div>
        @endif
@if($href)
    </a>
@else
    </div>
@endif
