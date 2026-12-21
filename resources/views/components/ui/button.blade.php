@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
    'icon' => null,
])

@php
    $variantClass = match ($variant) {
        'primary' => 'btn-primary',
        'gold' => 'btn-gold',
        'secondary' => 'btn-secondary-surface',
        'ghost' => 'btn-ghost',
        'danger' => 'btn-outline-danger',
        default => 'btn-primary',
    };
    $sizeClass = $size === 'sm' ? 'btn-sm' : '';
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => trim("btn $variantClass $sizeClass")]) }}>
        @if($icon)<x-ui.icon :name="$icon" class="msa-icon msa-icon-sm" />@endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => trim("btn $variantClass $sizeClass")]) }}>
        @if($icon)<x-ui.icon :name="$icon" class="msa-icon msa-icon-sm" />@endif
        {{ $slot }}
    </button>
@endif
