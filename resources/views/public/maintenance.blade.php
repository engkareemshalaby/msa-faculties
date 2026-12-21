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
<body class="d-flex align-items-center justify-content-center min-vh-100 p-4">
    <div class="msa-auth-box text-center" style="max-width:480px;">
        <img src="{{ $faculty->logoUrl() ?? asset(config('cms.branding.logo_compact')) }}" alt="{{ $faculty->translated('name') }}" class="mb-3" style="height:72px;width:auto;object-fit:contain;">
        <h1 class="h4 fw-bold mb-2">{{ $faculty->translated('name') }}</h1>
        <div class="mb-3"><x-ui.status-badge status="maintenance" /></div>
        <p class="text-muted small mb-0">
            {{ $faculty->translated('maintenance_message') ?: 'This faculty portal is currently undergoing scheduled maintenance. Please check back shortly.' }}
        </p>
    </div>
</body>
</html>
