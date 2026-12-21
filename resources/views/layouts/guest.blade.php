<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ ($isRtl ?? false) ? 'rtl' : 'ltr' }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/png" href="{{ asset(config('cms.branding.logo_compact')) }}">
    <title>@yield('title', __('cms.auth.login_title')) — {{ __('cms.app.name') }}</title>
    @if($isRtl ?? false)
        @vite(['resources/css/admin-rtl.css', 'resources/js/admin.js'])
    @else
        @vite(['resources/css/admin-ltr.css', 'resources/js/admin.js'])
    @endif
</head>
<body>
<div class="msa-auth-page">
    <div class="msa-auth-brand-pane d-none d-lg-flex">
        <div>
            <img src="{{ asset(config('cms.branding.logo_wide')) }}" alt="{{ __('cms.app.university') }}" class="msa-auth-logo-wide">
        </div>
        <div style="max-width: 420px;">
            <div class="small text-uppercase fw-semibold mb-2" style="color: var(--msa-gold); letter-spacing: 0.08em;">
                {{ __('cms.app.name') }}
            </div>
            <h2 class="h3 fw-bold text-white mb-3">{{ __('cms.app.subtitle') }}</h2>
            <p class="small mb-0" style="color: #94A3B8; line-height: 1.7;">
                {{ __('cms.app.demo_notice') }}
            </p>
        </div>
        <div class="small" style="color: #64748B;">
            &copy; {{ date('Y') }} {{ __('cms.app.university') }}
        </div>
    </div>

    <div class="msa-auth-form-pane">
        <div class="w-100 d-flex justify-content-between align-items-center mb-4" style="max-width: 420px;">
            <img src="{{ asset(config('cms.branding.logo_compact')) }}" alt="{{ __('cms.app.university') }}" class="d-lg-none" style="height: 40px; width: auto;">
            <span class="d-none d-lg-inline small text-muted">{{ __('cms.app.university') }}</span>
            @php($nextLocale = ($currentLocale ?? 'en') === 'ar' ? 'en' : 'ar')
            <a href="{{ route('locale.switch', $nextLocale) }}" class="btn btn-sm btn-secondary-surface">
                <x-ui.icon name="globe" class="msa-icon msa-icon-sm" />
                <span>{{ $nextLocale === 'ar' ? 'العربية' : 'English' }}</span>
            </a>
        </div>

        <div class="msa-auth-box">
            <h1 class="h4 fw-bold mb-1">@yield('auth_heading')</h1>
            <p class="small text-muted mb-4">@yield('auth_subheading')</p>

            @if(session('status'))
                <div class="alert alert-success small border-0 mb-3">{{ session('status') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger small border-0 mb-3">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</div>
</body>
</html>
