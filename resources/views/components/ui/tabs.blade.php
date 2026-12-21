@props(['items' => [], 'active' => null])

<div {{ $attributes->merge(['class' => 'msa-tabs flex-wrap']) }}>
    @foreach($items as $key => $item)
        <a href="{{ $item['url'] }}" class="msa-tab-btn {{ $active === $key ? 'active' : '' }}">
            {{ $item['label'] }}
        </a>
    @endforeach
</div>
