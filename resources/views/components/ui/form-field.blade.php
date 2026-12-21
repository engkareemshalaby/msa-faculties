@props([
    'label' => null,
    'for' => null,
    'required' => false,
    'help' => null,
    'error' => null,
])

<div {{ $attributes->merge(['class' => 'mb-3']) }}>
    @if($label)
        <label @if($for) for="{{ $for }}" @endif class="form-label">
            {{ $label }}
            @if($required)<span class="text-danger">*</span>@endif
        </label>
    @endif

    {{ $slot }}

    @if($help)
        <div class="msa-form-help">{{ $help }}</div>
    @endif

    @if($error)
        <div class="text-danger small mt-1">{{ $error }}</div>
    @endif
</div>
