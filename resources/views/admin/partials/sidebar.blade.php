@php($user = auth()->user())
<aside class="app-sidebar msa-sidebar shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="{{ route('admin.dashboard') }}" class="brand-link text-decoration-none d-flex align-items-center gap-2">
            <span class="msa-brand-crest">MSA</span>
            <span class="brand-text fw-semibold text-white">
                <span class="d-block lh-1" style="font-size:0.92rem;">{{ __('cms.app.university') }}</span>
                <span class="d-block text-white-50 mt-1" style="font-size:0.68rem;">Faculties CMS</span>
            </span>
        </a>
    </div>

    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu">
                <li class="nav-header">{{ __('cms.nav.overview') }}</li>
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-gauge-high"></i>
                        <p>{{ __('cms.nav.dashboard') }}</p>
                    </a>
                </li>
                @if($user->hasPermission('analytics.view'))
                <li class="nav-item">
                    <a href="{{ route('admin.analytics.index') }}" class="nav-link {{ request()->routeIs('admin.analytics.*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-chart-line"></i>
                        <p>{{ __('cms.nav.analytics') }}</p>
                    </a>
                </li>
                @endif

                <li class="nav-header">{{ __('cms.nav.editorial') }}</li>
                @if($user->hasPermission('pages.view'))
                <li class="nav-item">
                    <a href="{{ route('admin.pages.index') }}" class="nav-link {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-layer-group"></i>
                        <p>{{ __('cms.nav.pages') }}</p>
                    </a>
                </li>
                @endif
                @if($user->hasPermission('menus.view'))
                <li class="nav-item">
                    <a href="{{ route('admin.menus.index') }}" class="nav-link {{ request()->routeIs('admin.menus.*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-bars-staggered"></i>
                        <p>{{ __('cms.nav.menus') }}</p>
                    </a>
                </li>
                @endif
                @if($user->hasPermission('news.view'))
                <li class="nav-item">
                    <a href="{{ route('admin.news.index') }}" class="nav-link {{ request()->routeIs('admin.news.*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-newspaper"></i>
                        <p>{{ __('cms.nav.news') }}</p>
                    </a>
                </li>
                @endif
                @if($user->hasPermission('events.view'))
                <li class="nav-item">
                    <a href="{{ route('admin.events.index') }}" class="nav-link {{ request()->routeIs('admin.events.*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-calendar-days"></i>
                        <p>{{ __('cms.nav.events') }}</p>
                    </a>
                </li>
                @endif
                @if($user->hasPermission('media.view'))
                <li class="nav-item">
                    <a href="{{ route('admin.media.index') }}" class="nav-link {{ request()->routeIs('admin.media.*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-photo-film"></i>
                        <p>{{ __('cms.nav.media') }}</p>
                    </a>
                </li>
                @endif

                <li class="nav-header">{{ __('cms.nav.academics') }}</li>
                @if($user->hasPermission('departments.view'))
                <li class="nav-item">
                    <a href="{{ route('admin.departments.index') }}" class="nav-link {{ request()->routeIs('admin.departments.*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-sitemap"></i>
                        <p>{{ __('cms.nav.departments') }}</p>
                    </a>
                </li>
                @endif
                @if($user->hasPermission('programs.view'))
                <li class="nav-item">
                    <a href="{{ route('admin.programs.index') }}" class="nav-link {{ request()->routeIs('admin.programs.*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-graduation-cap"></i>
                        <p>{{ __('cms.nav.programs') }}</p>
                    </a>
                </li>
                @endif
                @if($user->hasPermission('research.view'))
                <li class="nav-item">
                    <a href="{{ route('admin.research.index') }}" class="nav-link {{ request()->routeIs('admin.research.*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-flask"></i>
                        <p>{{ __('cms.nav.research') }}</p>
                    </a>
                </li>
                @endif
                @if($user->hasPermission('facilities.view'))
                <li class="nav-item">
                    <a href="{{ route('admin.facilities.index') }}" class="nav-link {{ request()->routeIs('admin.facilities.*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-building-user"></i>
                        <p>{{ __('cms.nav.facilities') }}</p>
                    </a>
                </li>
                @endif
                @if($user->hasPermission('accreditations.view'))
                <li class="nav-item">
                    <a href="{{ route('admin.accreditations.index') }}" class="nav-link {{ request()->routeIs('admin.accreditations.*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-award"></i>
                        <p>{{ __('cms.nav.accreditations') }}</p>
                    </a>
                </li>
                @endif
                @if($user->hasPermission('faqs.view'))
                <li class="nav-item">
                    <a href="{{ route('admin.faqs.index') }}" class="nav-link {{ request()->routeIs('admin.faqs.*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-circle-question"></i>
                        <p>{{ __('cms.nav.faqs') }}</p>
                    </a>
                </li>
                @endif

                <li class="nav-header">{{ __('cms.nav.administration') }}</li>
                @if($user->hasPermission('faculties.view'))
                <li class="nav-item">
                    <a href="{{ route('admin.faculties.index') }}" class="nav-link {{ request()->routeIs('admin.faculties.*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-building-columns"></i>
                        <p>{{ __('cms.nav.faculties') }}</p>
                    </a>
                </li>
                @endif
                @if($user->hasPermission('users.view'))
                <li class="nav-item">
                    <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-users-gear"></i>
                        <p>{{ __('cms.nav.users') }}</p>
                    </a>
                </li>
                @endif
                @if($user->hasPermission('roles.view'))
                <li class="nav-item">
                    <a href="{{ route('admin.roles.index') }}" class="nav-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-shield-halved"></i>
                        <p>{{ __('cms.nav.roles') }}</p>
                    </a>
                </li>
                @endif
                @if($user->hasPermission('seo.view'))
                <li class="nav-item">
                    <a href="{{ route('admin.seo.index') }}" class="nav-link {{ request()->routeIs('admin.seo.*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-magnifying-glass-chart"></i>
                        <p>{{ __('cms.nav.seo') }}</p>
                    </a>
                </li>
                @endif
                @if($user->hasPermission('activity_logs.view'))
                <li class="nav-item">
                    <a href="{{ route('admin.activity-logs.index') }}" class="nav-link {{ request()->routeIs('admin.activity-logs.*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-clock-rotate-left"></i>
                        <p>{{ __('cms.nav.activity_logs') }}</p>
                    </a>
                </li>
                @endif
                @if($user->hasPermission('settings.view'))
                <li class="nav-item">
                    <a href="{{ route('admin.settings.index') }}" class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-sliders"></i>
                        <p>{{ __('cms.nav.settings') }}</p>
                    </a>
                </li>
                @endif
            </ul>
        </nav>
    </div>
</aside>
