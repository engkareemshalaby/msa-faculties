<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $faculty->translated('name') }} — {{ __('cms.app.university') }}</title>
    @vite([app()->getLocale() === 'ar' ? 'resources/css/admin-rtl.css' : 'resources/css/admin-ltr.css'])
</head>
<body>
<div class="msa-auth-wrapper">
    <div class="msa-auth-card p-5 text-center" style="max-width:560px;">
        <div class="msa-brand-crest mx-auto mb-3" style="width:60px;height:60px;font-size:1.3rem;">{{ $faculty->code }}</div>
        <h1 class="h4 fw-bold mb-2">{{ $faculty->translated('name') }}</h1>
        <p class="text-muted small mb-4">{{ $faculty->translated('description') }}</p>
        <div class="p-3 rounded bg-body-tertiary border small text-muted mb-4">
            {{ __('cms.app.demo_notice') }}
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-primary btn-sm">{{ __('cms.nav.dashboard') }}</a>
    </div>
</div>
</body>
</html>
