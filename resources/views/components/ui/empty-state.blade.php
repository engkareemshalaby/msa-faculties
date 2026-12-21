@props([
    'icon' => 'pages',
    'title' => null,
    'subtitle' => null,
])

<div {{ $attributes->merge(['class' => 'msa-empty']) }}>
    <div class="msa-empty-icon">
        <x-ui.icon :name="$icon" class="msa-icon-lg" />
    </div>
    <h5 class="h6 fw-semibold mb-1 text-body">{{ $title ?? __('cms.empty.title') }}</h5>
    <p class="small mb-3">{{ $subtitle ?? __('cms.empty.subtitle') }}</p>
    @if(isset($action))
        <div>{{ $action }}</div>
    @endif
</div>
