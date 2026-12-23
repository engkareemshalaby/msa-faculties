@php
    $isAr = app()->getLocale() === 'ar';
    $nextLocale = $isAr ? 'en' : 'ar';
    $layout = $faculty->homepage_layout ?? [];
    $facultyAccent = $faculty->secondary_color ?: '#C88A36';
    $ukPartner = $isAr
        ? ($layout['uk_partner_ar'] ?? 'جامعة أكتوبر للعلوم الحديثة والآداب — MSA')
        : ($layout['uk_partner_en'] ?? 'MSA University — Accredited Academic Excellence');
    $themeClass = 'theme-'.preg_replace('/[^a-z0-9\-]/', '', strtolower($faculty->slug));
    $hexClean = ltrim($facultyAccent, '#');
    $r = strlen($hexClean) === 6 ? hexdec(substr($hexClean, 0, 2)) : 220;
    $g = strlen($hexClean) === 6 ? hexdec(substr($hexClean, 2, 2)) : 161;
    $b = strlen($hexClean) === 6 ? hexdec(substr($hexClean, 4, 2)) : 39;
    $accentRgb = "{$r}, {$g}, {$b}";
    $yiq = (($r * 299) + ($g * 587) + ($b * 114)) / 1000;
    $accentInk = $yiq >= 148 ? '#062B4B' : '#FFFFFF';
    // Derive a rich, high-contrast deep surface soaked in THIS faculty's exact official hex color
    $blendWeight = $yiq >= 148 ? 0.22 : 0.56;
    $baseR = 7; $baseG = 20; $baseB = 34;
    $deepR = (int) round($r * $blendWeight + $baseR * (1 - $blendWeight));
    $deepG = (int) round($g * $blendWeight + $baseG * (1 - $blendWeight));
    $deepB = (int) round($b * $blendWeight + $baseB * (1 - $blendWeight));
    $brandDeep = sprintf('#%02X%02X%02X', $deepR, $deepG, $deepB);
    $brandDeepRgb = "{$deepR}, {$deepG}, {$deepB}";
    $navPrograms = $programs ?? collect();
    $navPages = $publishedPages ?? collect();
    $animationIntensity = $layout['animation_intensity'] ?? 'refined';
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ $isAr ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ $faculty->faviconUrl() ?? asset(config('cms.branding.logo_compact')) }}">
    <title>@yield('meta_title', ($seo?->{'default_meta_title_'.($isAr ? 'ar' : 'en')} ?: $faculty->translated('name').' | '.__('cms.app.university')))</title>
    <meta name="description" content="@yield('meta_description', ($seo?->{'default_meta_description_'.($isAr ? 'ar' : 'en')} ?: $faculty->translated('description')))">
    @hasSection('meta_robots')
        <meta name="robots" content="@yield('meta_robots')">
    @endif
    <meta property="og:title" content="@yield('meta_title', $faculty->translated('name').' | '.__('cms.app.university'))">
    <meta property="og:description" content="@yield('meta_description', $faculty->translated('description'))">
    <meta property="og:type" content="website">
    @if($isAr)
        @vite(['resources/css/public-rtl.css', 'resources/js/public-faculty.js'])
    @else
        @vite(['resources/css/public-ltr.css', 'resources/js/public-faculty.js'])
    @endif
    <style>
        :root {
            --pub-navy: {{ $faculty->primary_color ?: '#062B4B' }};
            --pub-gold: {{ $facultyAccent }};
            --pub-gold-bright: {{ $facultyAccent }};
            --pub-gold-deep: {{ $facultyAccent }};
            --pub-accent: {{ $facultyAccent }};
            --pub-accent-rgb: {{ $accentRgb }};
            --pub-accent-ink: {{ $accentInk }};
            --pub-accent-soft: rgba({{ $accentRgb }}, 0.14);
            --pub-accent-border: rgba({{ $accentRgb }}, 0.42);
            --pub-brand-deep: {{ $brandDeep }};
            --pub-brand-deep-rgb: {{ $brandDeepRgb }};
            --pub-brand-tint: rgba({{ $accentRgb }}, 0.055);
            --ed-ink: {{ $brandDeep }};
            --ed-stone: rgba({{ $accentRgb }}, 0.055);
        }
    </style>
    @stack('head')
</head>
<body class="{{ $themeClass }} @yield('body_class')" data-animation-intensity="{{ $animationIntensity }}">
{{-- Top Reading Progress Ribbon & Faculty Identity Accent Bar --}}
<div id="pubScrollProgress" class="pub-scroll-progress" aria-hidden="true"></div>
<div class="pub-accent-bar" aria-hidden="true"></div>

{{-- Utility Top Strip (Exact Official Faculty Color Identity Band) --}}
<div class="pub-utility pub-utility-branded py-2">
    <div class="container d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="d-flex align-items-center gap-2">
            <span class="fw-bold font-monospace px-2 py-0 rounded" style="background: rgba(255,255,255,0.18); font-size:0.7rem;">{{ $faculty->code }}</span>
            <span class="fw-medium">{{ $ukPartner }}</span>
        </div>
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('locale.switch', $nextLocale) }}" class="fw-bold">
                {{ $isAr ? 'English' : 'العربية' }}
            </a>
            <span class="opacity-50">|</span>
            <a href="{{ route('admin.dashboard') }}" class="fw-medium">
                {{ $isAr ? 'لوحة الإدارة' : 'CMS Portal' }}
            </a>
        </div>
    </div>
</div>

{{-- Sticky Hybrid Desktop Navigation --}}
<header id="pubHeader" class="pub-header">
    <div class="container pub-header-inner">
        <a href="{{ $faculty->publicUrl() }}" class="pub-brand">
            <img src="{{ $faculty->logoUrl() ?? asset(config('cms.branding.logo_compact')) }}" alt="{{ $faculty->translated('name') }}" class="pub-faculty-seal">
            <div class="min-w-0">
                <div class="pub-brand-faculty text-truncate">{{ $faculty->translated('name') }}</div>
                <div class="pub-brand-sub text-truncate">{{ $isAr ? 'جامعة أكتوبر للعلوم الحديثة والآداب' : 'MSA University' }} &middot; <span style="color: var(--pub-accent); font-weight: 700;">{{ $faculty->code }}</span></div>
            </div>
        </a>

        <nav class="d-none d-xl-block" aria-label="Primary navigation">
            <ul class="pub-nav-links">
                @if(($primaryMenu ?? null) && $primaryMenu->rootItems->isNotEmpty())
                    @foreach($primaryMenu->rootItems->take(5) as $item)
                        @php
                            $rawUrl = $item->translated('url') ?: '#';
                            $href = str_starts_with($rawUrl, 'http') || str_starts_with($rawUrl, '#')
                                ? $rawUrl
                                : $faculty->publicUrl(ltrim($rawUrl, '/'));
                        @endphp
                        <li><a href="{{ $href }}" class="pub-nav-link">{{ $item->translated('label') }}</a></li>
                    @endforeach
                @else
                    <li><a href="{{ $faculty->publicUrl('about') }}" class="pub-nav-link">{{ $isAr ? 'عن الكلية' : 'About' }}</a></li>
                    <li><a href="{{ $faculty->publicUrl('programs') }}" class="pub-nav-link">{{ $isAr ? 'البرامج' : 'Programs' }}</a></li>
                    <li><a href="{{ $faculty->publicUrl('facilities') }}" class="pub-nav-link">{{ $isAr ? 'المعامل' : 'Laboratories' }}</a></li>
                    <li><a href="{{ $faculty->publicUrl('news') }}" class="pub-nav-link">{{ $isAr ? 'الأخبار' : 'News' }}</a></li>
                    <li><a href="{{ $faculty->publicUrl('events') }}" class="pub-nav-link">{{ $isAr ? 'الفعاليات' : 'Events' }}</a></li>
                @endif
            </ul>
        </nav>

        <div class="d-flex align-items-center gap-2">
            <button type="button" class="pub-explore-btn" data-pub-menu-open>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h10M4 18h14"/></svg>
                <span>{{ $isAr ? 'القائمة' : 'Menu' }}</span>
            </button>
            <a href="{{ $faculty->publicUrl() }}#apply" class="ed-btn-accent py-2 px-3 small d-none d-md-inline-flex">
                {{ $isAr ? 'قدّم الآن' : 'Apply Now' }}
            </a>
        </div>
    </div>
</header>

{{-- Fullscreen Multilevel Navigation Overlay --}}
<div id="pubFullscreenMenu" class="pub-fs-menu pub-blueprint" role="dialog" aria-modal="true" aria-label="Full faculty menu">
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center pb-4 border-bottom border-secondary-subtle">
            <div class="d-flex align-items-center gap-3">
                <img src="{{ $faculty->logoUrl() ?? asset(config('cms.branding.logo_compact')) }}" alt="{{ $faculty->translated('name') }}" class="pub-faculty-seal rounded-circle bg-white p-1">
                <div>
                    <div class="fw-bold text-white lh-sm">{{ $faculty->translated('name') }}</div>
                    <div class="small" style="color: #9FB0C8;">{{ $isAr ? 'جامعة أكتوبر للعلوم الحديثة والآداب' : 'MSA University' }}</div>
                </div>
            </div>
            <button type="button" class="pub-btn-ghost-dark" data-pub-menu-close>
                {{ $isAr ? 'إغلاق' : 'Close' }} &times;
            </button>
        </div>

        <div class="row g-4 g-lg-5 py-5">
            <div class="col-lg-4">
                <div class="pub-section-eyebrow" style="color: var(--pub-gold-bright);">{{ $isAr ? 'أقسام الموقع' : 'Navigation' }}</div>
                <div class="d-flex flex-column gap-2 mt-3">
                    <a href="{{ $faculty->publicUrl() }}" class="pub-fs-link"><span>{{ $isAr ? 'الرئيسية' : 'Faculty Home' }}</span><span>&rarr;</span></a>
                    <a href="{{ $faculty->publicUrl('about') }}" class="pub-fs-link"><span>{{ $isAr ? 'عن الكلية والاعتماد' : 'About & Accreditation' }}</span><span>&rarr;</span></a>
                    <a href="{{ $faculty->publicUrl('programs') }}" class="pub-fs-link"><span>{{ $isAr ? 'البرامج الأكاديمية' : 'Academic Programs' }}</span><span>&rarr;</span></a>
                    <a href="{{ $faculty->publicUrl('facilities') }}" class="pub-fs-link"><span>{{ $isAr ? 'المعامل والاستوديوهات' : 'Laboratories & Facilities' }}</span><span>&rarr;</span></a>
                    <a href="{{ $faculty->publicUrl('news') }}" class="pub-fs-link"><span>{{ $isAr ? 'الأخبار والبيانات' : 'Faculty Newsroom' }}</span><span>&rarr;</span></a>
                    <a href="{{ $faculty->publicUrl('events') }}" class="pub-fs-link"><span>{{ $isAr ? 'الفعاليات والندوات' : 'Events & Calendar' }}</span><span>&rarr;</span></a>
                    @foreach($navPages->take(3) as $cmsNavPage)
                        <a href="{{ $faculty->publicUrl('p/'.$cmsNavPage->slug_en) }}" class="pub-fs-link"><span>{{ $cmsNavPage->translated('title') }}</span><span>&rarr;</span></a>
                    @endforeach
                </div>
            </div>

            <div class="col-lg-5">
                <div class="pub-section-eyebrow" style="color: var(--pub-gold-bright);">{{ $isAr ? 'البرامج والتخصصات' : 'Degree Programs' }}</div>
                <div class="row g-2 mt-2">
                    @foreach($navPrograms as $prog)
                        <div class="col-sm-6">
                            <a href="{{ $faculty->publicUrl('programs/'.$prog->slug_en) }}" class="pub-index-row h-100">
                                <span class="small fw-semibold">{{ $prog->translated('name') }}</span>
                                <span class="pub-code-pill">{{ $prog->code }}</span>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="col-lg-3">
                <div class="pub-dark-card">
                    <div class="pub-section-eyebrow" style="color: var(--pub-gold-bright);">{{ $isAr ? 'القبول والتواصل' : 'Admissions Desk' }}</div>
                    <h3 class="h5 fw-bold text-white mb-2">{{ $isAr ? 'ابدأ رحلتك في '.$faculty->translated('short_name') : 'Start Your Degree in '.$faculty->translated('short_name') }}</h3>
                    <p class="small text-white-50 mb-4">{{ $ukPartner }}</p>
                    <div class="small text-white-50 mb-3">
                        @if($faculty->email)<div>{{ $faculty->email }}</div>@endif
                        @if($faculty->phone)<div>{{ $faculty->phone }}</div>@endif
                    </div>
                    <a href="{{ $faculty->publicUrl() }}#apply" class="pub-btn-gold w-100 justify-content-center">{{ $isAr ? 'تقدّم الآن' : 'Apply Now' }}</a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Main Faculty Content --}}
<main>
    @yield('content')
</main>

{{-- Institutional Footer --}}
<footer class="pub-footer">
    <div class="container">
        <div class="row g-4 pb-4 border-bottom border-secondary-subtle">
            <div class="col-lg-5">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <img src="{{ $faculty->logoUrl() ?? asset(config('cms.branding.logo_compact')) }}" alt="{{ $faculty->translated('name') }}" class="pub-faculty-seal rounded-circle bg-white p-1">
                    <div>
                        <div class="fw-bold text-white">{{ $faculty->translated('name') }}</div>
                        <div class="small" style="color: #9FB0C8;">{{ $isAr ? 'جامعة أكتوبر للعلوم الحديثة والآداب' : 'MSA University' }}</div>
                    </div>
                </div>
                <p class="small mb-0">{{ $faculty->translated('description') }}</p>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="fw-bold text-white small mb-3">{{ $isAr ? 'البرامج الأكاديمية' : 'Academic Programs' }}</div>
                <ul class="list-unstyled small d-flex flex-column gap-2">
                    @foreach($navPrograms->take(6) as $p)
                        <li><a href="{{ $faculty->publicUrl('programs/'.$p->slug_en) }}">{{ $p->code }} — {{ $p->translated('name') }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="fw-bold text-white small mb-3">{{ $isAr ? 'روابط الكلية' : 'Faculty Links' }}</div>
                <ul class="list-unstyled small d-flex flex-column gap-2">
                    <li><a href="{{ $faculty->publicUrl('news') }}">{{ $isAr ? 'كل أخبار الكلية' : 'All Faculty News' }}</a></li>
                    <li><a href="{{ $faculty->publicUrl('events') }}">{{ $isAr ? 'الفعاليات والندوات' : 'Events & Seminars' }}</a></li>
                    @foreach($navPages->take(3) as $cmsFooterPage)
                        <li><a href="{{ $faculty->publicUrl('p/'.$cmsFooterPage->slug_en) }}">{{ $cmsFooterPage->translated('title') }}</a></li>
                    @endforeach
                    <li><a href="{{ $faculty->publicUrl('sitemap.xml') }}">Sitemap (XML)</a> &middot; <a href="{{ $faculty->publicUrl('robots.txt') }}">Robots.txt</a></li>
                    <li><a href="{{ route('admin.dashboard') }}">{{ $isAr ? 'لوحة إدارة الكليات' : 'Central CMS Dashboard' }}</a></li>
                </ul>
            </div>
        </div>
        <div class="pt-3 d-flex flex-wrap justify-content-between align-items-center small gap-2">
            <span>&copy; {{ date('Y') }} {{ __('cms.app.university') }} — {{ $faculty->translated('name') }}</span>
            <span>{{ $ukPartner }}</span>
        </div>
    </div>
</footer>

{{-- Consent-Aware Tracking Banner --}}
@if($consentRequired ?? false)
<div id="pubConsentBar" class="pub-consent-bar d-none">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="small">
            {{ $isAr ? 'نستخدم أدوات قياس لتحسين تجربتك الأكاديمية بعد موافقتك فقط.' : 'We use consent-aware analytics to improve your academic browsing experience.' }}
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-sm btn-outline-light" data-consent-decline>{{ $isAr ? 'الأساسية فقط' : 'Essential Only' }}</button>
            <button type="button" class="pub-btn-gold py-1 px-3 small" data-consent-accept>{{ $isAr ? 'موافق' : 'Accept' }}</button>
        </div>
    </div>
</div>
@endif
@stack('scripts')
</body>
</html>
