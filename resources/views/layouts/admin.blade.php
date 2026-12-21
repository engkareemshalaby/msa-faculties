<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ $isRtl ?? false ? 'rtl' : 'ltr' }}" data-bs-theme="{{ auth()->user()?->theme ?? 'light' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/png" href="{{ $currentFaculty?->faviconUrl() ?? asset(config('cms.branding.logo_compact')) }}">
    <title>@yield('title', __('cms.nav.dashboard')) — {{ __('cms.app.name') }}</title>

    @if($isRtl ?? false)
        @vite(['resources/css/admin-rtl.css', 'resources/js/admin.js'])
    @else
        @vite(['resources/css/admin-ltr.css', 'resources/js/admin.js'])
    @endif

    @stack('styles')
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">
    {{-- Top Navigation Bar --}}
    <nav class="app-header navbar navbar-expand msa-header">
        <div class="container-fluid">
            <ul class="navbar-nav align-items-center gap-2">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Toggle sidebar">
                        <i class="fa-solid fa-bars"></i>
                    </a>
                </li>

                {{-- Faculty Context Switcher --}}
                @if(isset($accessibleFaculties))
                <li class="nav-item dropdown">
                    <button class="msa-faculty-pill dropdown-toggle border" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="msa-faculty-dot" style="background-color: {{ $currentFaculty?->secondary_color ?? '#C8A45D' }};"></span>
                        <span class="text-truncate" style="max-width: 210px;">
                            @if($isAllFacultiesView ?? false)
                                {{ __('cms.app.all_faculties') }}
                            @elseif($currentFaculty)
                                {{ $currentFaculty->translated('short_name') ?: $currentFaculty->translated('name') }}
                            @else
                                {{ __('cms.app.switch_faculty') }}
                            @endif
                        </span>
                    </button>
                    <div class="dropdown-menu shadow-lg border-0 p-2" style="min-width: 280px;">
                        <div class="px-2 py-1 small text-uppercase text-muted fw-semibold">{{ __('cms.app.switch_faculty') }}</div>
                        @if(auth()->user()?->hasGlobalAccess())
                            <form method="POST" action="{{ route('admin.context.faculty') }}">
                                @csrf
                                <input type="hidden" name="faculty_id" value="all">
                                <button type="submit" class="dropdown-item rounded d-flex align-items-center justify-content-between py-2 {{ ($isAllFacultiesView ?? false) ? 'active' : '' }}">
                                    <span><i class="fa-solid fa-building-columns me-2"></i>{{ __('cms.app.all_faculties') }}</span>
                                    @if($isAllFacultiesView ?? false)<i class="fa-solid fa-check small"></i>@endif
                                </button>
                            </form>
                            <div class="dropdown-divider my-1"></div>
                        @endif
                        @foreach($accessibleFaculties as $fac)
                            <form method="POST" action="{{ route('admin.context.faculty') }}">
                                @csrf
                                <input type="hidden" name="faculty_id" value="{{ $fac->id }}">
                                <button type="submit" class="dropdown-item rounded d-flex align-items-center justify-content-between py-2 {{ ($currentFaculty?->id === $fac->id) ? 'active' : '' }}">
                                    <span class="d-flex align-items-center gap-2 text-truncate">
                                        <span class="msa-faculty-dot" style="background-color: {{ $fac->secondary_color }};"></span>
                                        <span class="text-truncate">{{ $fac->translated('name') }}</span>
                                    </span>
                                    <span class="badge text-bg-light border small">{{ $fac->code }}</span>
                                </button>
                            </form>
                        @endforeach
                    </div>
                </li>
                @endif

                {{-- Global Search --}}
                <li class="nav-item d-none d-md-block ms-2">
                    <form action="{{ route('admin.search') }}" method="GET" class="msa-search-box">
                        <i class="fa-solid fa-magnifying-glass msa-search-icon"></i>
                        <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="{{ __('cms.app.search_placeholder') }}">
                    </form>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto align-items-center gap-1">
                {{-- Locale Switcher --}}
                <li class="nav-item">
                    @php($nextLocale = ($currentLocale ?? 'en') === 'ar' ? 'en' : 'ar')
                    <a href="{{ route('locale.switch', $nextLocale) }}" class="nav-link fw-semibold small px-2" title="{{ __('cms.fields.locale') }}">
                        <i class="fa-solid fa-globe me-1"></i>
                        {{ $nextLocale === 'ar' ? 'العربية' : 'EN' }}
                    </a>
                </li>

                {{-- Theme Switcher --}}
                <li class="nav-item">
                    <button type="button" class="nav-link btn btn-link px-2" data-msa-theme-toggle title="{{ __('cms.actions.toggle_theme') }}">
                        <i data-msa-theme-icon class="fa-solid fa-moon"></i>
                    </button>
                </li>

                {{-- Notifications Dropdown --}}
                <li class="nav-item dropdown">
                    <a class="nav-link position-relative px-2" data-bs-toggle="dropdown" href="#" role="button" aria-label="Notifications">
                        <i class="fa-regular fa-bell"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end shadow border-0 p-2" style="min-width: 280px;">
                        <div class="px-2 py-1 fw-semibold small border-bottom mb-1">{{ __('cms.dashboard.recent_activity') }}</div>
                        <a href="{{ route('admin.activity-logs.index') }}" class="dropdown-item small rounded py-2">
                            <i class="fa-solid fa-clock-rotate-left me-2 text-muted"></i>{{ __('cms.nav.activity_logs') }}
                        </a>
                        <a href="{{ route('admin.news.index', ['status' => 'pending_review']) }}" class="dropdown-item small rounded py-2">
                            <i class="fa-solid fa-hourglass-half me-2 text-warning"></i>{{ __('cms.dashboard.pending_reviews') }}
                        </a>
                    </div>
                </li>

                {{-- User Profile Menu --}}
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown" href="#" role="button">
                        <span class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold text-white"
                              style="width:32px;height:32px;background:var(--msa-navy);font-size:0.78rem;">
                            {{ strtoupper(mb_substr(auth()->user()->name, 0, 2)) }}
                        </span>
                        <span class="d-none d-lg-inline small fw-semibold">{{ auth()->user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2" style="min-width: 220px;">
                        <li class="px-2 py-2 border-bottom mb-1">
                            <div class="fw-semibold small">{{ auth()->user()->name }}</div>
                            <div class="text-muted" style="font-size:0.74rem;">{{ auth()->user()->email }}</div>
                        </li>
                        <li>
                            <a class="dropdown-item rounded py-2 small" href="{{ route('admin.profile.edit') }}">
                                <i class="fa-regular fa-user me-2"></i>{{ __('cms.nav.profile') }}
                            </a>
                        </li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item rounded py-2 small text-danger">
                                    <i class="fa-solid fa-right-from-bracket me-2"></i>{{ __('cms.nav.logout') }}
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>

    {{-- Sidebar --}}
    @include('admin.partials.sidebar')

    {{-- Main Content --}}
    <main class="app-main">
        <div class="app-content-header pt-3 pb-1">
            <div class="container-fluid">
                <div class="msa-page-header">
                    <div>
                        <nav class="msa-breadcrumb" aria-label="breadcrumb">
                            <a href="{{ route('admin.dashboard') }}">{{ __('cms.nav.dashboard') }}</a>
                            @hasSection('breadcrumbs')
                                @yield('breadcrumbs')
                            @endif
                        </nav>
                        <h1 class="msa-page-title">@yield('page_title', __('cms.nav.dashboard'))</h1>
                        @hasSection('page_subtitle')
                            <p class="text-muted small mb-0 mt-1">@yield('page_subtitle')</p>
                        @endif
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        @yield('page_actions')
                    </div>
                </div>
            </div>
        </div>

        <div class="app-content pb-4">
            <div class="container-fluid">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('warning'))
                    <div class="alert alert-warning alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i>{{ session('warning') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <i class="fa-solid fa-circle-exclamation me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </main>

    <footer class="app-footer small text-muted d-flex flex-wrap justify-content-between align-items-center py-2 px-3">
        <div class="d-flex align-items-center gap-2">
            <img src="{{ asset(config('cms.branding.logo_compact')) }}" alt="{{ __('cms.app.university') }}" class="msa-footer-crest">
            <span><strong>{{ __('cms.app.university') }}</strong> — {{ __('cms.app.subtitle') }}</span>
        </div>
        <div>
            {{ __('cms.app.demo_notice') }}
        </div>
    </footer>
</div>

@include('admin.partials.media-picker-modal')
@stack('scripts')
</body>
</html>
