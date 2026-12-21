@props(['status', 'label' => null])

@php
    $display = $label ?? __('cms.status.'.$status);
@endphp

<span {{ $attributes->merge(['class' => 'msa-status msa-status-'.$status]) }}>
    <span class="msa-status-dot"></span>
    {{ $display }}
</span>
