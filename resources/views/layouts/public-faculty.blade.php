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
    // Master Institutional Palette: Deep MSA Navy (#062B4B), Refined Gold (#C88A36), Warm Ivory (#FAF8F3)
    // Paired cleanly with each faculty's exact configurable brand accent (--pub-accent) — never heavy muddy dark washes!
    $brandDeep = $faculty->primary_color ?: '#062B4B';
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
            --pub-navy: {{ $brandDeep }};
            --pub-navy-deep: #041B30;
            --pub-gold: #C88A36;
            --pub-gold-bright: #E2A246;
            --pub-gold-deep: #A66E24;
            --pub-ivory: #FAF8F3;
            --pub-ivory-deep: #F2ECE0;
            --pub-accent: {{ $facultyAccent }};
            --pub-accent-rgb: {{ $accentRgb }};
            --pub-accent-ink: {{ $accentInk }};
            --pub-accent-soft: rgba({{ $accentRgb }}, 0.13);
            --pub-accent-border: rgba({{ $accentRgb }}, 0.42);
            --pub-brand-deep: {{ $brandDeep }};
            --ed-ink: {{ $brandDeep }};
            --ed-stone: #FAF8F3;
        }
    </style>
    @stack('head')
</head>
<body class="{{ $themeClass }} @yield('body_class')" data-animation-intensity="{{ $animationIntensity }}">
{{-- Top Reading Progress Ribbon & Faculty Identity Accent Bar --}}
<div id="pubScrollProgress" class="pub-scroll-progress" aria-hidden="true"></div>
<div class="pub-accent-bar" aria-hidden="true"></div>

{{-- Utility Top Strip (Sophisticated Deep Navy + Faculty Exact Accent Pill) --}}
<div class="pub-utility py-2" style="background-color: var(--pub-navy-deep); color: #CBD5E1;">
    <div class="container-ed d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="d-flex align-items-center gap-2">
            <span class="fw-bold font-monospace px-2 py-0 rounded-pill" style="background: var(--pub-accent); color: var(--pub-accent-ink); font-size:0.68rem;">{{ $faculty->code }}</span>
            <span class="fw-medium">{{ $ukPartner }}</span>
        </div>
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('locale.switch', $nextLocale) }}" class="fw-bold text-white">
                {{ $isAr ? 'English' : 'العربية' }}
            </a>
            <span class="opacity-25">|</span>
            <a href="{{ route('admin.dashboard') }}" class="fw-medium">
                {{ $isAr ? 'لوحة الإدارة' : 'CMS Portal' }}
            </a>
        </div>
    </div>
</div>

{{-- Sticky Hybrid Desktop Navigation (Full-Width Agency Scale) --}}
<header id="pubHeader" class="pub-header">
    <div class="container-ed pub-header-inner">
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
                    <li><a href="{{ $faculty->publicUrl('facilities') }}" class="pub-nav-link">{{ $isAr ? 'المعامل' : 'Labs' }}</a></li>
                    <li><a href="{{ $faculty->publicUrl('research') }}" class="pub-nav-link">{{ $isAr ? 'الأبحاث' : 'Research' }}</a></li>
                    <li><a href="{{ $faculty->publicUrl('staff') }}" class="pub-nav-link">{{ $isAr ? 'هيئة التدريس' : 'Faculty' }}</a></li>
                    <li><a href="{{ $faculty->publicUrl('news') }}" class="pub-nav-link">{{ $isAr ? 'الأخبار' : 'News' }}</a></li>
                @endif
            </ul>
        </nav>

        <div class="d-flex align-items-center gap-2">
            <button type="button" class="pub-explore-btn" data-pub-menu-open>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h10M4 18h14"/></svg>
                <span>{{ $isAr ? 'القائمة' : 'Menu' }}</span>
            </button>
            @php($headerApplyUrl = $layout['apply_url'] ?? ($faculty->publicUrl().'#apply'))
            <a href="{{ $headerApplyUrl }}" @if(str_starts_with($headerApplyUrl, 'http')) target="_blank" rel="noopener noreferrer" @endif class="ed-btn-accent py-2 px-3 small d-none d-md-inline-flex">
                {{ $isAr ? 'قدّم الآن' : 'Apply Now' }}
            </a>
        </div>
    </div>
</header>

{{-- Fullscreen Multilevel Navigation Overlay (Bespoke Agency Architecture) --}}
<div id="pubFullscreenMenu" class="pub-fs-menu" role="dialog" aria-modal="true" aria-label="Full faculty menu">
    <div class="container-ed py-4 py-lg-5">
        <div class="d-flex justify-content-between align-items-center pb-4 border-bottom" style="border-color: rgba(255,255,255,0.12) !important;">
            <div class="d-flex align-items-center gap-3">
                <img src="{{ $faculty->logoUrl() ?? asset(config('cms.branding.logo_compact')) }}" alt="{{ $faculty->translated('name') }}" class="pub-faculty-seal rounded-circle bg-white p-1">
                <div>
                    <div class="fw-bold text-white lh-sm fs-5">{{ $faculty->translated('name') }}</div>
                    <div class="small" style="color: #9FB0C8;">{{ $isAr ? 'جامعة أكتوبر للعلوم الحديثة والآداب' : 'MSA University' }} &middot; <span style="color: var(--pub-accent); font-weight: 700;">{{ $faculty->code }}</span></div>
                </div>
            </div>
            <button type="button" class="ed-btn-outline ed-btn-outline-light py-2 px-4 small" data-pub-menu-close>
                {{ $isAr ? 'إغلاق القائمة' : 'Close Menu' }} &times;
            </button>
        </div>

        <div class="row g-4 g-lg-5 py-5">
            {{-- Level 1: Multilevel Category Triggers --}}
            <div class="col-lg-4">
                <div class="ed-kicker ed-kicker-light mb-3">{{ $isAr ? 'الأقسام الرئيسية' : 'Explore Sections' }}</div>
                <div class="d-flex flex-column" role="tablist" aria-label="Multilevel navigation categories">
                    <button type="button" class="ed-fs-cat-btn is-active" data-fs-tab="academics" role="tab" aria-selected="true">
                        <span>{{ $isAr ? 'الدراسة والبرامج' : 'Academics & Degrees' }}</span>
                        <span class="ed-fs-arrow">&rarr;</span>
                    </button>
                    <button type="button" class="ed-fs-cat-btn" data-fs-tab="research" role="tab" aria-selected="false">
                        <span>{{ $isAr ? 'المعامل والأبحاث والأساتذة' : 'Labs, Research & Staff' }}</span>
                        <span class="ed-fs-arrow">&rarr;</span>
                    </button>
                    <button type="button" class="ed-fs-cat-btn" data-fs-tab="campus" role="tab" aria-selected="false">
                        <span>{{ $isAr ? 'عن الكلية والأخبار والفعاليات' : 'About, News & Events' }}</span>
                        <span class="ed-fs-arrow">&rarr;</span>
                    </button>
                </div>

                <div class="mt-4 pt-3 d-flex flex-wrap gap-2">
                    <a href="{{ route('locale.switch', $nextLocale) }}" class="ed-btn-outline ed-btn-outline-light py-2 px-3 small">
                        {{ $isAr ? 'Switch to English' : 'التحويل إلى العربية' }}
                    </a>
                </div>
            </div>

            {{-- Level 2: Dynamic Sub-Navigation Panel --}}
            <div class="col-lg-5">
                <div data-fs-panel="academics">
                    <div class="ed-kicker ed-kicker-light mb-3">{{ $isAr ? 'البرامج والتخصصات الأكاديمية' : 'Degree Programs & Tracks' }}</div>
                    <div class="d-flex flex-column gap-2 mb-3">
                        <a href="{{ $faculty->publicUrl('programs') }}" class="pub-index-row" style="border-color: var(--pub-accent);">
                            <span class="small fw-bold text-white">{{ $isAr ? 'عرض دليل البرامج الكامل' : 'All Academic Programs Directory' }}</span>
                            <span style="color: var(--pub-accent);">&rarr;</span>
                        </a>
                        @foreach($navPrograms as $idx => $prog)
                            <a href="{{ $faculty->publicUrl('programs/'.$prog->slug_en) }}" class="pub-index-row">
                                <span class="d-flex align-items-center gap-2 min-w-0">
                                    <span class="font-monospace small" style="color: var(--pub-accent);">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="small fw-semibold text-truncate">{{ $prog->translated('name') }}</span>
                                </span>
                                <span class="pub-code-pill">{{ $prog->code }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div data-fs-panel="research" class="d-none">
                    <div class="ed-kicker ed-kicker-light mb-3">{{ $isAr ? 'البحث العلمي والمعامل وهيئة التدريس' : 'Research, Facilities & Faculty' }}</div>
                    <div class="d-flex flex-column">
                        <a href="{{ $faculty->publicUrl('facilities') }}" class="ed-fs-mega-link"><span>{{ $isAr ? 'المعامل والاستوديوهات والمرافق' : 'Laboratories & Facilities' }}</span><span class="ed-fs-arrow">&rarr;</span></a>
                        <a href="{{ $faculty->publicUrl('research') }}" class="ed-fs-mega-link"><span>{{ $isAr ? 'الأبحاث المحكمة ومشاريع الطلاب' : 'Applied Research & Projects' }}</span><span class="ed-fs-arrow">&rarr;</span></a>
                        <a href="{{ $faculty->publicUrl('staff') }}" class="ed-fs-mega-link"><span>{{ $isAr ? 'القيادة وهيئة التدريس' : 'Leadership & Academic Staff' }}</span><span class="ed-fs-arrow">&rarr;</span></a>
                    </div>
                </div>

                <div data-fs-panel="campus" class="d-none">
                    <div class="ed-kicker ed-kicker-light mb-3">{{ $isAr ? 'الهوية والأخبار والفعاليات' : 'Institutional & Campus Life' }}</div>
                    <div class="d-flex flex-column">
                        <a href="{{ $faculty->publicUrl() }}" class="ed-fs-mega-link"><span>{{ $isAr ? 'الصفحة الرئيسية للكلية' : 'Faculty Home' }}</span><span class="ed-fs-arrow">&rarr;</span></a>
                        <a href="{{ $faculty->publicUrl('about') }}" class="ed-fs-mega-link"><span>{{ $isAr ? 'عن الكلية وشهادات الاعتماد' : 'About & Accreditation Dossier' }}</span><span class="ed-fs-arrow">&rarr;</span></a>
                        <a href="{{ $faculty->publicUrl('news') }}" class="ed-fs-mega-link"><span>{{ $isAr ? 'المجلة الرقمية والأخبار' : 'Digital Newsroom' }}</span><span class="ed-fs-arrow">&rarr;</span></a>
                        <a href="{{ $faculty->publicUrl('events') }}" class="ed-fs-mega-link"><span>{{ $isAr ? 'الفعاليات والمؤتمرات' : 'Events & Seminars' }}</span><span class="ed-fs-arrow">&rarr;</span></a>
                        @foreach($navPages->take(3) as $cmsNavPage)
                            <a href="{{ $faculty->publicUrl('p/'.$cmsNavPage->slug_en) }}" class="ed-fs-mega-link"><span>{{ $cmsNavPage->translated('title') }}</span><span class="ed-fs-arrow">&rarr;</span></a>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Level 3: Visual Admissions & Campus Card --}}
            <div class="col-lg-3">
                <div class="rounded-4 overflow-hidden h-100 d-flex flex-column justify-content-between" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.12); border-top: 3px solid var(--pub-accent);">
                    @if($faculty->heroImageUrl())
                        <div style="aspect-ratio: 16/9; overflow: hidden;">
                            <img src="{{ $faculty->heroImageUrl() }}" alt="{{ $faculty->translated('name') }}" class="w-100 h-100" style="object-fit: cover;" loading="lazy">
                        </div>
                    @endif
                    <div class="p-4 d-flex flex-column justify-content-between flex-grow-1">
                        <div>
                            <div class="ed-kicker ed-kicker-light mb-2">{{ $isAr ? 'القبول والتواصل' : 'Admissions' }}</div>
                            <h3 class="h5 fw-bold text-white mb-2">{{ $isAr ? 'انضم إلى '.$faculty->translated('short_name') : 'Study at '.$faculty->translated('short_name') }}</h3>
                            <p class="small mb-3" style="color: #E2E8F0;">{{ $ukPartner }}</p>
                            <div class="small mb-4 d-flex flex-column gap-1" style="color: #CBD5E1;">
                                @if($faculty->email)<div>{{ $faculty->email }}</div>@endif
                                @if($faculty->phone)<div>{{ $faculty->phone }}</div>@endif
                            </div>
                        </div>
                        <a href="{{ $faculty->publicUrl() }}#apply" class="ed-btn-accent w-100 justify-content-center">{{ $isAr ? 'تقدّم الآن' : 'Apply Now' }} &rarr;</a>
                    </div>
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
    <div class="container-ed">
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
