<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ ($isRtl ?? false) ? 'rtl' : 'ltr' }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', __('cms.auth.login_title')) — {{ __('cms.app.name') }}</title>
    @if($isRtl ?? false)
        @vite(['resources/css/admin-rtl.css', 'resources/js/admin.js'])
    @else
        @vite(['resources/css/admin-ltr.css', 'resources/js/admin.js'])
    @endif
</head>
<body>
<div class="msa-auth-wrapper">
    <div class="msa-auth-card">
        <div class="p-4 text-white" style="background: linear-gradient(135deg, #071528 0%, #0B1F3A 100%); border-bottom: 3px solid #C8A45D;">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="d-flex align-items-center gap-2">
                    <div class="msa-brand-crest">MSA</div>
                    <div>
                        <div class="fw-bold">{{ __('cms.app.university') }}</div>
                        <div class="small text-white-50">{{ __('cms.app.subtitle') }}</div>
                    </div>
                </div>
                @php($nextLocale = ($currentLocale ?? 'en') === 'ar' ? 'en' : 'ar')
                <a href="{{ route('locale.switch', $nextLocale) }}" class="btn btn-sm btn-outline-light">
                    {{ $nextLocale === 'ar' ? 'العربية' : 'EN' }}
                </a>
            </div>
            <h1 class="h5 fw-bold mb-1">@yield('auth_heading')</h1>
            <p class="small text-white-50 mb-0">@yield('auth_subheading')</p>
        </div>

        <div class="p-4">
            @if(session('status'))
                <div class="alert alert-success small">{{ session('status') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger small">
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
