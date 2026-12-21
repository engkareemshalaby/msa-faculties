@props(['align' => 'end', 'width' => '220px'])

<div {{ $attributes->merge(['class' => 'dropdown']) }}>
    <div data-bs-toggle="dropdown" aria-expanded="false" role="button">
        {{ $trigger }}
    </div>
    <div class="dropdown-menu dropdown-menu-{{ $align }}" style="min-width: {{ $width }};">
        {{ $slot }}
    </div>
</div>
