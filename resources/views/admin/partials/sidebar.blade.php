@php
    $user = auth()->user();
    $groups = [
        [
            'id' => 'navOverview',
            'label' => __('cms.ui.general_group'),
            'open' => true,
            'items' => [
                ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'icon' => 'dashboard', 'label' => __('cms.nav.dashboard'), 'perm' => null],
                ['route' => 'admin.analytics.index', 'match' => 'admin.analytics.*', 'icon' => 'analytics', 'label' => __('cms.nav.analytics'), 'perm' => 'analytics.view'],
            ],
        ],
        [
            'id' => 'navEditorial',
            'label' => __('cms.ui.content_group'),
            'open' => true,
            'items' => [
                ['route' => 'admin.pages.index', 'match' => 'admin.pages.*', 'icon' => 'pages', 'label' => __('cms.nav.pages'), 'perm' => 'pages.view'],
                ['route' => 'admin.menus.index', 'match' => 'admin.menus.*', 'icon' => 'menus', 'label' => __('cms.nav.menus'), 'perm' => 'menus.view'],
                ['route' => 'admin.news.index', 'match' => 'admin.news.*', 'icon' => 'news', 'label' => __('cms.nav.news'), 'perm' => 'news.view'],
                ['route' => 'admin.events.index', 'match' => 'admin.events.*', 'icon' => 'events', 'label' => __('cms.nav.events'), 'perm' => 'events.view'],
                ['route' => 'admin.media.index', 'match' => 'admin.media.*', 'icon' => 'media', 'label' => __('cms.nav.media'), 'perm' => 'media.view'],
            ],
        ],
        [
            'id' => 'navAcademic',
            'label' => __('cms.ui.academic_group'),
            'open' => request()->routeIs('admin.departments.*', 'admin.programs.*', 'admin.research.*', 'admin.facilities.*', 'admin.accreditations.*', 'admin.faqs.*'),
            'items' => [
                ['route' => 'admin.departments.index', 'match' => 'admin.departments.*', 'icon' => 'departments', 'label' => __('cms.nav.departments'), 'perm' => 'departments.view'],
                ['route' => 'admin.programs.index', 'match' => 'admin.programs.*', 'icon' => 'programs', 'label' => __('cms.nav.programs'), 'perm' => 'programs.view'],
                ['route' => 'admin.research.index', 'match' => 'admin.research.*', 'icon' => 'research', 'label' => __('cms.nav.research'), 'perm' => 'research.view'],
                ['route' => 'admin.facilities.index', 'match' => 'admin.facilities.*', 'icon' => 'facilities', 'label' => __('cms.nav.facilities'), 'perm' => 'facilities.view'],
                ['route' => 'admin.accreditations.index', 'match' => 'admin.accreditations.*', 'icon' => 'accreditations', 'label' => __('cms.nav.accreditations'), 'perm' => 'accreditations.view'],
                ['route' => 'admin.faqs.index', 'match' => 'admin.faqs.*', 'icon' => 'faqs', 'label' => __('cms.nav.faqs'), 'perm' => 'faqs.view'],
            ],
        ],
        [
            'id' => 'navSystem',
            'label' => __('cms.ui.system_group'),
            'open' => request()->routeIs('admin.faculties.*', 'admin.users.*', 'admin.roles.*', 'admin.seo.*', 'admin.activity-logs.*', 'admin.settings.*'),
            'items' => [
                ['route' => 'admin.faculties.index', 'match' => 'admin.faculties.*', 'icon' => 'faculties', 'label' => __('cms.nav.faculties'), 'perm' => 'faculties.view'],
                ['route' => 'admin.users.index', 'match' => 'admin.users.*', 'icon' => 'users', 'label' => __('cms.nav.users'), 'perm' => 'users.view'],
                ['route' => 'admin.roles.index', 'match' => 'admin.roles.*', 'icon' => 'roles', 'label' => __('cms.nav.roles'), 'perm' => 'roles.view'],
                ['route' => 'admin.seo.index', 'match' => 'admin.seo.*', 'icon' => 'seo', 'label' => __('cms.nav.seo'), 'perm' => 'seo.view'],
                ['route' => 'admin.activity-logs.index', 'match' => 'admin.activity-logs.*', 'icon' => 'activity', 'label' => __('cms.nav.activity_logs'), 'perm' => 'activity_logs.view'],
                ['route' => 'admin.settings.index', 'match' => 'admin.settings.*', 'icon' => 'settings', 'label' => __('cms.nav.settings'), 'perm' => 'settings.view'],
            ],
        ],
    ];
@endphp

<aside class="msa-rail" aria-label="Main navigation">
    <div class="msa-rail-header">
        <a href="{{ route('admin.dashboard') }}" class="msa-brand-link" title="{{ __('cms.app.name') }}">
            <img src="{{ asset(config('cms.branding.logo_wide')) }}" alt="{{ __('cms.app.university') }}" class="msa-brand-logo-wide">
            <img src="{{ asset(config('cms.branding.logo_compact')) }}" alt="{{ __('cms.app.university') }}" class="msa-brand-logo-compact">
        </a>
    </div>

    {{-- In-Sidebar Tenant Context Switcher --}}
    @if(isset($accessibleFaculties))
    <div class="msa-rail-context dropdown">
        <button type="button" class="msa-rail-tenant-btn" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="d-flex align-items-center gap-2 text-truncate">
                @if($currentFaculty?->logoUrl())
                    <img src="{{ $currentFaculty->logoUrl() }}" alt="{{ $currentFaculty->code }}" style="width:20px;height:20px;object-fit:contain;flex-shrink:0;">
                @else
                    <span class="msa-tenant-dot" style="background-color: {{ $currentFaculty?->secondary_color ?? '#C88A36' }};"></span>
                @endif
                <span class="text-truncate">
                    @if($isAllFacultiesView ?? false)
                        {{ __('cms.app.all_faculties') }}
                    @elseif($currentFaculty)
                        {{ $currentFaculty->translated('short_name') ?: $currentFaculty->translated('name') }}
                    @else
                        {{ __('cms.app.switch_faculty') }}
                    @endif
                </span>
            </span>
            <x-ui.icon name="chevron-down" class="msa-icon msa-icon-sm opacity-75" />
        </button>
        <div class="dropdown-menu w-100" style="min-width: 235px;">
            @if($user->hasGlobalAccess())
                <form method="POST" action="{{ route('admin.context.faculty') }}">
                    @csrf
                    <input type="hidden" name="faculty_id" value="all">
                    <button type="submit" class="dropdown-item justify-content-between {{ ($isAllFacultiesView ?? false) ? 'active' : '' }}">
                        <span>{{ __('cms.app.all_faculties') }}</span>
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

    {{-- Collapsible Navigation Groups --}}
    <nav class="msa-rail-scroll">
        @foreach($groups as $group)
            @php
                $visibleItems = collect($group['items'])->filter(fn ($i) => $i['perm'] === null || $user->hasPermission($i['perm']));
            @endphp
            @if($visibleItems->isNotEmpty())
                <div class="msa-nav-group">
                    <button type="button"
                            class="msa-nav-group-toggle"
                            data-bs-toggle="collapse"
                            data-bs-target="#{{ $group['id'] }}"
                            aria-expanded="{{ $group['open'] ? 'true' : 'false' }}">
                        <span>{{ $group['label'] }}</span>
                        <x-ui.icon name="chevron-down" class="msa-icon msa-icon-sm msa-chevron" />
                    </button>
                    <div id="{{ $group['id'] }}" class="collapse {{ $group['open'] ? 'show' : '' }}">
                        <ul class="msa-nav-list">
                            @foreach($visibleItems as $item)
                                @php($active = request()->routeIs($item['match']))
                                <li>
                                    <a href="{{ route($item['route']) }}"
                                       class="msa-nav-item {{ $active ? 'is-active' : '' }}"
                                       title="{{ $item['label'] }}">
                                        <x-ui.icon :name="$item['icon']" class="msa-icon" />
                                        <span class="msa-nav-label text-truncate">{{ $item['label'] }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif
        @endforeach
    </nav>

    <div class="msa-rail-footer">
        <span class="msa-rail-footer-text text-truncate">{{ __('cms.app.name') }}</span>
        <span class="badge text-bg-dark border border-secondary-subtle" style="font-size:0.65rem;">v1</span>
    </div>
</aside>
