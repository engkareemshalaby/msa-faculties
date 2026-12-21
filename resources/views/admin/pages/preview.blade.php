<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/png" href="{{ asset(config('cms.branding.logo_compact')) }}">
    <title>Preview: {{ $page->translated('title') }}</title>
    @vite([app()->getLocale() === 'ar' ? 'resources/css/admin-rtl.css' : 'resources/css/admin-ltr.css'])
</head>
<body class="bg-light">
<div class="bg-dark text-white py-2 px-4 d-flex justify-content-between align-items-center small">
    <span class="d-flex align-items-center gap-2">
        <img src="{{ asset(config('cms.branding.logo_compact')) }}" alt="{{ __('cms.app.university') }}" style="height:22px;width:auto;">
        <span>CMS Draft Preview — {{ $page->faculty?->translated('name') }} ({{ __('cms.status.'.$page->status) }})</span>
    </span>
    <span class="badge bg-warning text-dark">NOINDEX</span>
</div>
<div class="container py-5">
    <h1 class="fw-bold mb-2">{{ $page->translated('title') }}</h1>
    <p class="lead text-muted mb-4">{{ $page->translated('excerpt') }}</p>
    @foreach($page->sections as $section)
        <section class="card p-4 mb-4">
            <span class="badge bg-primary align-self-start mb-2">{{ __('cms.page_builder.types.'.$section->type) }}</span>
            @if($section->translated('title'))
                <h2 class="h4 fw-bold">{{ $section->translated('title') }}</h2>
            @endif
            @php($content = app()->getLocale() === 'ar' ? $section->content_ar : $section->content_en)
            @if(! empty($content['body']))
                <div>{!! $content['body'] !!}</div>
            @elseif(! empty($content['subtitle']))
                <p class="mb-0 text-muted">{{ $content['subtitle'] }}</p>
            @endif
        </section>
    @endforeach
</div>
</body>
</html>
