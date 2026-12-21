<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/png" href="{{ $faculty->faviconUrl() ?? asset(config('cms.branding.logo_compact')) }}">
    <title>{{ $faculty->translated('name') }} — {{ __('cms.status.maintenance') }}</title>
    @vite([app()->getLocale() === 'ar' ? 'resources/css/admin-rtl.css' : 'resources/css/admin-ltr.css'])
</head>
<body>
<div class="msa-auth-wrapper">
    <div class="msa-auth-card p-5 text-center">
        <div class="mb-3">
            <img src="{{ $faculty->logoUrl() ?? asset(config('cms.branding.logo_compact')) }}"
                 alt="{{ $faculty->translated('name') }}"
                 style="height:72px;width:auto;object-fit:contain;">
        </div>
        <h1 class="h4 fw-bold mb-2">{{ $faculty->translated('name') }}</h1>
        <span class="badge badge-status-pending_review mb-3">{{ __('cms.status.maintenance') }}</span>
        <p class="text-muted small mb-0">
            {{ $faculty->translated('maintenance_message') ?: 'This faculty portal is currently undergoing scheduled maintenance. Please check back shortly.' }}
        </p>
    </div>
</div>
</body>
</html>
