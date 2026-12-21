@props([
    'title',
    'subtitle' => null,
    'breadcrumbs' => [],
])

<div class="msa-page-head">
    <div>
        <nav class="msa-breadcrumbs" aria-label="breadcrumb">
            <a href="{{ route('admin.dashboard') }}">{{ __('cms.nav.dashboard') }}</a>
            @foreach($breadcrumbs as $crumb)
                <span aria-hidden="true">/</span>
                @if(!empty($crumb['url']))
                    <a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a>
                @else
                    <span>{{ $crumb['label'] }}</span>
                @endif
            @endforeach
        </nav>
        <h1 class="msa-page-heading">{{ $title }}</h1>
        @if($subtitle)
            <p class="msa-page-subtitle">{{ $subtitle }}</p>
        @endif
    </div>

    @if(isset($actions))
        <div class="d-flex flex-wrap align-items-center gap-2">
            {{ $actions }}
        </div>
    @endif
</div>
