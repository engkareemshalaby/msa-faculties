<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/png" href="{{ asset(config('cms.branding.logo_compact')) }}">
    <title>Preview: {{ $news->translated('title') }}</title>
    @vite([app()->getLocale() === 'ar' ? 'resources/css/admin-rtl.css' : 'resources/css/admin-ltr.css'])
</head>
<body class="bg-light">
<div class="bg-dark text-white py-2 px-4 d-flex justify-content-between align-items-center small">
    <span class="d-flex align-items-center gap-2">
        <img src="{{ asset(config('cms.branding.logo_compact')) }}" alt="{{ __('cms.app.university') }}" style="height:22px;width:auto;">
        <span>News Preview — {{ $news->faculty?->translated('name') }} ({{ __('cms.status.'.$news->status) }})</span>
    </span>
    <span class="badge bg-warning text-dark">NOINDEX</span>
</div>
<article class="container py-5" style="max-width:820px;">
    <h1 class="fw-bold mb-2">{{ $news->translated('title') }}</h1>
    <div class="text-muted small mb-4">{{ $news->category?->translated('name') }} &middot; {{ $news->author?->name }}</div>
    @if($news->featuredImage)
        <img src="{{ $news->featuredImage->url() }}" alt="{{ $news->featuredImage->translated('alt') }}" class="img-fluid rounded mb-4">
    @endif
    <div class="card p-4">{!! $news->translated('content') !!}</div>
</article>
</body>
</html>
