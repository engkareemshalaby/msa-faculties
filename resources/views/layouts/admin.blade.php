<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ ($isRtl ?? false) ? 'rtl' : 'ltr' }}" data-bs-theme="{{ auth()->user()?->theme ?? 'light' }}">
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
<body>
<div class="msa-shell">
    {{-- Mobile Backdrop --}}
    <div class="msa-rail-backdrop" data-msa-drawer-close></div>

    {{-- Custom Navigation Rail --}}
    @include('admin.partials.sidebar')

    {{-- Main Workspace Stage --}}
    <div class="msa-main-stage">
        {{-- Compact Topbar --}}
        <header class="msa-topbar">
            <div class="d-flex align-items-center gap-2 min-w-0">
                <button type="button" class="msa-topbar-btn" data-msa-rail-toggle aria-label="{{ __('cms.ui.toggle_navigation') }}" title="{{ __('cms.ui.collapse_sidebar') }}">
                    <x-ui.icon name="sidebar" class="msa-icon" />
                </button>

                {{-- Global Search --}}
                <form action="{{ route('admin.search') }}" method="GET" class="msa-topbar-search d-none d-md-block">
                    <span class="msa-search-leading"><x-ui.icon name="search" class="msa-icon msa-icon-sm" /></span>
                    <input id="msaGlobalSearchInput" type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('cms.app.search_placeholder') }}" autocomplete="off">
                    <span class="msa-kbd">/</span>
                </form>
            </div>

            <div class="d-flex align-items-center gap-1 gap-sm-2">
                {{-- Topbar Faculty Switcher --}}
                @if(isset($accessibleFaculties))
                <div class="dropdown">
                    <button type="button" class="msa-tenant-switcher" data-bs-toggle="dropdown" aria-expanded="false">
                        @if($currentFaculty?->logoUrl())
                            <img src="{{ $currentFaculty->logoUrl() }}" alt="{{ $currentFaculty->code }}" style="width:20px;height:20px;object-fit:contain;flex-shrink:0;">
                        @else
                            <span class="msa-tenant-dot" style="background-color: {{ $currentFaculty?->secondary_color ?? '#C88A36' }};"></span>
                        @endif
                        <span class="text-truncate d-none d-sm-inline" style="max-width: 180px;">
                            @if($isAllFacultiesView ?? false)
                                {{ __('cms.app.all_faculties') }}
                            @elseif($currentFaculty)
                                {{ $currentFaculty->translated('short_name') ?: $currentFaculty->translated('name') }}
                            @else
                                {{ __('cms.app.switch_faculty') }}
                            @endif
                        </span>
                        <x-ui.icon name="chevron-down" class="msa-icon msa-icon-sm text-muted" />
                    </button>
                    <div class="dropdown-menu dropdown-menu-end" style="min-width: 270px;">
                        <div class="px-2 py-1 text-uppercase text-muted fw-semibold" style="font-size:0.68rem;">{{ __('cms.app.switch_faculty') }}</div>
                        @if(auth()->user()?->hasGlobalAccess())
                            <form method="POST" action="{{ route('admin.context.faculty') }}">
                                @csrf
                                <input type="hidden" name="faculty_id" value="all">
                                <button type="submit" class="dropdown-item justify-content-between {{ ($isAllFacultiesView ?? false) ? 'active' : '' }}">
                                    <span class="d-flex align-items-center gap-2">
                                        <x-ui.icon name="faculties" class="msa-icon msa-icon-sm" />
                                        <span>{{ __('cms.app.all_faculties') }}</span>
                                    </span>
                                    @if($isAllFacultiesView ?? false)<x-ui.icon name="check" class="msa-icon msa-icon-sm" />@endif
                                </button>
                            </form>
                            <hr class="dropdown-divider my-1">
                        @endif
                        @foreach($accessibleFaculties as $fac)
                            <form method="POST" action="{{ route('admin.context.faculty') }}">
                                @csrf
                                <input type="hidden" name="faculty_id" value="{{ $fac->id }}">
                                <button type="submit" class="dropdown-item justify-content-between {{ ($currentFaculty?->id === $fac->id) ? 'active' : '' }}">
                                    <span class="d-flex align-items-center gap-2 text-truncate">
                                        @if($fac->logoUrl())
                                            <img src="{{ $fac->logoUrl() }}" alt="{{ $fac->code }}" style="width:18px;height:18px;object-fit:contain;flex-shrink:0;">
                                        @endif
                                        <span class="msa-tenant-dot" style="background-color: {{ $fac->secondary_color }};"></span>
                                        <span class="text-truncate">{{ $fac->translated('name') }}</span>
                                    </span>
                                    <span class="msa-faculty-chip">{{ $fac->code }}</span>
                                </button>
                            </form>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Language Selector --}}
                @php($nextLocale = ($currentLocale ?? 'en') === 'ar' ? 'en' : 'ar')
                <a href="{{ route('locale.switch', $nextLocale) }}" class="msa-topbar-btn" title="{{ __('cms.fields.locale') }}">
                    <x-ui.icon name="globe" class="msa-icon" />
                    <span class="d-none d-lg-inline">{{ $nextLocale === 'ar' ? 'العربية' : 'EN' }}</span>
                </a>

                {{-- Light/Dark Toggle --}}
                <button type="button" class="msa-topbar-btn" data-msa-theme-toggle title="{{ __('cms.actions.toggle_theme') }}" aria-label="{{ __('cms.actions.toggle_theme') }}">
                    <span data-msa-theme-moon><x-ui.icon name="moon" class="msa-icon" /></span>
                    <span data-msa-theme-sun class="d-none"><x-ui.icon name="sun" class="msa-icon" /></span>
                </button>

                {{-- Notifications Dropdown --}}
                <div class="dropdown">
                    <button type="button" class="msa-topbar-btn position-relative" data-bs-toggle="dropdown" aria-expanded="false" aria-label="{{ __('cms.ui.notifications') }}">
                        <x-ui.icon name="bell" class="msa-icon" />
                        <span class="msa-notif-dot"></span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end" style="min-width: 260px;">
                        <div class="px-2 py-1 fw-semibold small border-bottom mb-1">{{ __('cms.ui.notifications') }}</div>
                        @if(auth()->user()->hasPermission('news.view'))
                            <a href="{{ route('admin.news.index', ['status' => 'pending_review']) }}" class="dropdown-item">
                                <x-ui.icon name="clock" class="msa-icon msa-icon-sm text-warning" />
                                <span>{{ __('cms.dashboard.pending_reviews') }} ({{ __('cms.nav.news') }})</span>
                            </a>
                        @endif
                        @if(auth()->user()->hasPermission('pages.view'))
                            <a href="{{ route('admin.pages.index', ['status' => 'pending_review']) }}" class="dropdown-item">
                                <x-ui.icon name="pages" class="msa-icon msa-icon-sm text-warning" />
                                <span>{{ __('cms.dashboard.pending_reviews') }} ({{ __('cms.nav.pages') }})</span>
                            </a>
                        @endif
                        @if(auth()->user()->hasPermission('activity_logs.view'))
                            <a href="{{ route('admin.activity-logs.index') }}" class="dropdown-item">
                                <x-ui.icon name="activity" class="msa-icon msa-icon-sm text-muted" />
                                <span>{{ __('cms.nav.activity_logs') }}</span>
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Profile Dropdown --}}
                <div class="dropdown">
                    <button type="button" class="msa-topbar-btn ps-1 pe-2" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="msa-avatar">{{ strtoupper(mb_substr(auth()->user()->name, 0, 2)) }}</span>
                        <span class="d-none d-xl-inline fw-semibold text-body text-truncate" style="max-width: 140px;">{{ auth()->user()->name }}</span>
                        <x-ui.icon name="chevron-down" class="msa-icon msa-icon-sm text-muted d-none d-xl-inline" />
                    </button>
                    <div class="dropdown-menu dropdown-menu-end" style="min-width: 230px;">
                        <div class="px-2 py-2 border-bottom mb-1">
                            <div class="fw-semibold small text-truncate">{{ auth()->user()->name }}</div>
                            <div class="text-muted text-truncate" style="font-size:0.74rem;">{{ auth()->user()->email }}</div>
                        </div>
                        <a href="{{ route('admin.profile.edit') }}" class="dropdown-item">
                            <x-ui.icon name="user" class="msa-icon msa-icon-sm" />
                            <span>{{ __('cms.nav.profile') }}</span>
                        </a>
                        <hr class="dropdown-divider my-1">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <x-ui.icon name="logout" class="msa-icon msa-icon-sm" />
                                <span>{{ __('cms.nav.logout') }}</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        {{-- Page Content --}}
        <main class="msa-content">
            @hasSection('page_title')
                <div class="msa-page-head">
                    <div>
                        <nav class="msa-breadcrumbs" aria-label="breadcrumb">
                            <a href="{{ route('admin.dashboard') }}">{{ __('cms.nav.dashboard') }}</a>
                            @yield('breadcrumbs')
                        </nav>
                        <h1 class="msa-page-heading">@yield('page_title')</h1>
                        @hasSection('page_subtitle')
                            <p class="msa-page-subtitle">@yield('page_subtitle')</p>
                        @endif
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        @yield('page_actions')
                    </div>
                </div>
            @endif

            {{-- Flash Notifications --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 border-0 shadow-sm mb-4" role="alert">
                    <x-ui.icon name="check" class="msa-icon msa-icon-sm" />
                    <span class="small fw-medium">{{ session('success') }}</span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ __('cms.actions.close') }}"></button>
                </div>
            @endif

            @if(session('warning'))
                <div class="alert alert-warning alert-dismissible fade show border-0 shadow-sm mb-4 small" role="alert">
                    {{ session('warning') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ __('cms.actions.close') }}"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4 small" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ __('cms.actions.close') }}"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4 small" role="alert">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ __('cms.actions.close') }}"></button>
                </div>
            @endif

            @yield('content')
        </main>

        {{-- Restrained Footer --}}
        <footer class="msa-footer">
            <div class="d-flex align-items-center gap-2">
                <img src="{{ asset(config('cms.branding.logo_compact')) }}" alt="{{ __('cms.app.university') }}" class="msa-footer-crest">
                <span><strong>{{ __('cms.app.university') }}</strong> &middot; {{ __('cms.app.subtitle') }}</span>
            </div>
            <div>{{ __('cms.app.demo_notice') }}</div>
        </footer>
    </div>
</div>

@include('admin.partials.media-picker-modal')
@stack('scripts')
</body>
</html>
