<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ $faculty->faviconUrl() ?? asset(config('cms.branding.logo_compact')) }}">
    <title>{{ $faculty->translated('name') }} — {{ __('cms.app.university') }}</title>
    @vite([app()->getLocale() === 'ar' ? 'resources/css/admin-rtl.css' : 'resources/css/admin-ltr.css'])
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 p-4">
    <div class="card overflow-hidden" style="max-width:540px;width:100%;">
        <div class="p-4 text-center" style="background-color: var(--msa-navy); border-bottom: 2px solid var(--msa-gold);">
            <img src="{{ asset(config('cms.branding.logo_wide')) }}" alt="{{ __('cms.app.university') }}" style="height:40px;width:auto;max-width:100%;object-fit:contain;">
        </div>
        <div class="p-5 text-center">
            @if($faculty->logoUrl())
                <img src="{{ $faculty->logoUrl() }}" alt="{{ $faculty->translated('name') }}" class="mb-3" style="height:64px;width:auto;object-fit:contain;">
            @endif
            <h1 class="h4 fw-bold mb-2">{{ $faculty->translated('name') }}</h1>
            <p class="text-muted small mb-4">{{ $faculty->translated('description') }}</p>
            <div class="p-3 rounded border bg-body-tertiary small text-muted mb-4">
                {{ __('cms.app.demo_notice') }}
            </div>
            <x-ui.button variant="primary" size="sm" :href="route('admin.dashboard')">{{ __('cms.nav.dashboard') }}</x-ui.button>
        </div>
    </div>
</body>
</html>
