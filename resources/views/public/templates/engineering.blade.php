@php
    $isAr = app()->getLocale() === 'ar';
    $nextLocale = $isAr ? 'en' : 'ar';
    $layout = $faculty->homepage_layout ?? [];
    $stats = $layout['stats'] ?? [
        ['value' => (string) max($programs->count(), 1), 'label_en' => 'Accredited Programs', 'label_ar' => 'برامج معتمدة'],
        ['value' => '5 Yrs', 'label_en' => 'Engineering Track', 'label_ar' => 'سنوات دراسية'],
        ['value' => '2', 'label_en' => 'Dual Degrees (EG + UK)', 'label_ar' => 'شهادتان (مصرية + بريطانية)'],
        ['value' => '1996', 'label_en' => 'Established Since', 'label_ar' => 'عراقة منذ'],
    ];
    $ukPartner = $isAr
        ? ($layout['uk_partner_ar'] ?? 'بشهادة مزدوجة معتمدة من جامعة جرينتش — المملكة المتحدة')
        : ($layout['uk_partner_en'] ?? 'Dual-Validated with the University of Greenwich, UK');

    $majorIcons = [
        'ASE' => '<path d="M3 21h18"/><path d="M6 21V9l6-5 6 5v12"/><path d="M9 21v-6h6v6"/><path d="M12 4V2"/>',
        'CES' => '<path d="M2 18h20"/><path d="M4 18V9c4 0 4 4 8 4s4-4 8-4v9"/><path d="M8 13v5"/><path d="M16 13v5"/>',
        'CSE' => '<rect x="5" y="5" width="14" height="14" rx="2"/><rect x="9" y="9" width="6" height="6"/><path d="M9 1v4M15 1v4M9 19v4M15 19v4M1 9h4M1 15h4M19 9h4M19 15h4"/>',
        'ECE' => '<path d="M4.9 19.1C1 15.2 1 8.8 4.9 4.9"/><path d="M7.8 16.2c-2.3-2.3-2.3-6.1 0-8.5"/><circle cx="12" cy="12" r="2"/><path d="M16.2 7.8c2.3 2.3 2.3 6.1 0 8.5"/><path d="M19.1 4.9C23 8.8 23 15.1 19.1 19"/>',
        'ISE' => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.6 9H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9"/>',
        'MSE' => '<path d="M12 2v4"/><path d="m6.8 15-3.5 2"/><path d="m20.7 17-3.5-2"/><circle cx="12" cy="12" r="4"/><path d="M12 16v6"/><path d="M8 22h8"/>',
    ];

    $journeySteps = [
        [
            'yr' => '01',
            'title_en' => 'Unified Engineering Foundation',
            'title_ar' => 'السنة الإعدادية الهندسية الموحدة',
            'desc_en' => 'Build command over Engineering Mathematics, Physics, Mechanics, Technical Drafting, and Computing before selecting your specialization.',
            'desc_ar' => 'تأسيس هندسي مشترك في الرياضيات والفيزياء والميكانيكا والرسم الهندسي والبرمجة قبل اختيار التخصص الدقيق.',
        ],
        [
            'yr' => '02',
            'title_en' => 'Declare Your Discipline (6 Majors)',
            'title_ar' => 'اختيار التخصص الهندسي (6 تخصصات)',
            'desc_en' => 'Transition into Architectural, Civil, Computer, Electrical Communication, Industrial, or Mechatronics Systems Engineering.',
            'desc_ar' => 'الالتحاق بأحد الأقسام الستة: العمارة، المدني، نظم الحاسب، الاتصالات، النظم الصناعية، أو الميكاترونكس.',
        ],
        [
            'yr' => '03',
            'title_en' => 'Studio, Lab & Simulation Mastery',
            'title_ar' => 'التطبيق العملي في المعامل والاستوديوهات',
            'desc_en' => 'Design and test real prototypes in BIM studios, Robotics benches, 5G/VLSI labs, and structural materials facilities.',
            'desc_ar' => 'تنفيذ نماذج حقيقية داخل استوديوهات BIM ومعامل الروبوتات والـ VLSI واختبار المواد الإنشائية.',
        ],
        [
            'yr' => '04',
            'title_en' => 'Industry Internship & Applied Research',
            'title_ar' => 'التدريب الصناعي والبحث التطبيقي',
            'desc_en' => 'Bridge campus engineering with corporate internships, competitions, and co-authored IEEE/international publications.',
            'desc_ar' => 'الاندماج المبكر في سوق العمل عبر التدريب الصيفي الإلزامي والمسابقات الدولية والأبحاث المحكمة.',
        ],
        [
            'yr' => '05',
            'title_en' => 'Capstone & UK Dual-Degree Graduation',
            'title_ar' => 'مشروع التخرج والشهادة البريطانية المزدوجة',
            'desc_en' => 'Defend your graduation prototype before University of Greenwich external examiners and graduate with two accredited degrees.',
            'desc_ar' => 'مناقشة مشروع التخرج أمام ممتحنين خارجيين من جامعة جرينتش والتخرج بشهادتين معتمدتين (مصرية وبريطانية).',
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ $isAr ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ $faculty->faviconUrl() ?? asset(config('cms.branding.logo_compact')) }}">
    <title>{{ $seo?->{'default_meta_title_'.($isAr ? 'ar' : 'en')} ?: $faculty->translated('name').' | '.__('cms.app.university') }}</title>
    <meta name="description" content="{{ $seo?->{'default_meta_description_'.($isAr ? 'ar' : 'en')} ?: $faculty->translated('description') }}">
    <meta property="og:title" content="{{ $faculty->translated('name') }} | {{ __('cms.app.university') }}">
    <meta property="og:description" content="{{ $faculty->translated('description') }}">
    <meta property="og:type" content="website">
    @if($isAr)
        @vite(['resources/css/public-rtl.css', 'resources/js/public-faculty.js'])
    @else
        @vite(['resources/css/public-ltr.css', 'resources/js/public-faculty.js'])
    @endif
    <style>
        :root {
            --pub-navy: {{ $faculty->primary_color ?: '#062B4B' }};
            --pub-gold: {{ $faculty->secondary_color ?: '#C88A36' }};
        }
    </style>
</head>
<body>
{{-- Top Reading Progress Ribbon --}}
<div id="pubScrollProgress" class="pub-scroll-progress" aria-hidden="true"></div>

{{-- Utility Top Strip --}}
<div class="pub-utility py-2">
    <div class="container d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="d-flex align-items-center gap-3">
            <span class="d-inline-flex align-items-center gap-2">
                <span style="width:7px;height:7px;border-radius:99px;background:var(--pub-gold);"></span>
                <span>{{ $ukPartner }}</span>
            </span>
        </div>
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('locale.switch', $nextLocale) }}" class="fw-semibold">
                {{ $isAr ? 'English' : 'العربية' }}
            </a>
            <span class="opacity-25">|</span>
            <a href="{{ route('admin.dashboard') }}">
                {{ $isAr ? 'لوحة الإدارة' : 'CMS Portal' }}
            </a>
        </div>
    </div>
</div>

{{-- Sticky Hybrid Desktop Navigation --}}
<header id="pubHeader" class="pub-header">
    <div class="container pub-header-inner">
        <a href="{{ $faculty->localDevUrl() }}" class="pub-brand">
            <img src="{{ $faculty->logoUrl() ?? asset(config('cms.branding.logo_wide')) }}" alt="{{ __('cms.app.university') }}">
            <span class="pub-brand-divider d-none d-sm-block"></span>
            <div class="d-none d-sm-block">
                <div class="pub-brand-faculty">{{ $faculty->translated('name') }}</div>
                <div class="pub-brand-sub">{{ $isAr ? 'جامعة أكتوبر للعلوم الحديثة والآداب' : 'MSA University' }}</div>
            </div>
        </a>

        <nav class="d-none d-xl-block" aria-label="Primary navigation">
            <ul class="pub-nav-links">
                @if($primaryMenu && $primaryMenu->rootItems->isNotEmpty())
                    @foreach($primaryMenu->rootItems->take(5) as $item)
                        <li><a href="{{ $item->translated('url') ?: '#' }}" class="pub-nav-link">{{ $item->translated('label') }}</a></li>
                    @endforeach
                @else
                    <li><a href="#programs" class="pub-nav-link">{{ $isAr ? 'البرامج' : 'Programs' }}</a></li>
                    <li><a href="#journey" class="pub-nav-link">{{ $isAr ? 'رحلة 5 سنوات' : '5-Year Journey' }}</a></li>
                    <li><a href="#facilities" class="pub-nav-link">{{ $isAr ? 'المعامل' : 'Laboratories' }}</a></li>
                    <li><a href="#accreditation" class="pub-nav-link">{{ $isAr ? 'الاعتماد' : 'Accreditation' }}</a></li>
                    <li><a href="#news" class="pub-nav-link">{{ $isAr ? 'الأخبار' : 'News' }}</a></li>
                @endif
            </ul>
        </nav>

        <div class="d-flex align-items-center gap-2">
            <button type="button" class="pub-explore-btn" data-pub-menu-open>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h10M4 18h14"/></svg>
                <span>{{ $isAr ? 'استكشف الكلية' : 'Explore' }}</span>
            </button>
            <a href="#apply" class="pub-btn-primary d-none d-md-inline-flex">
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
                <img src="{{ asset(config('cms.branding.logo_wide')) }}" alt="MSA" style="height:40px;">
                <span class="badge text-bg-dark border border-warning-subtle">{{ $faculty->translated('name') }}</span>
            </div>
            <button type="button" class="pub-btn-ghost-dark" data-pub-menu-close>
                {{ $isAr ? 'إغلاق' : 'Close' }} &times;
            </button>
        </div>

        <div class="row g-4 g-lg-5 py-5">
            <div class="col-lg-4">
                <div class="pub-section-eyebrow" style="color: var(--pub-gold-bright);">{{ $isAr ? 'أقسام الموقع' : 'Navigation' }}</div>
                <div class="d-flex flex-column gap-2 mt-3">
                    <a href="#programs" class="pub-fs-link"><span>{{ $isAr ? 'البرامج الأكاديمية (6 تخصصات)' : 'Academic Programs (6 Majors)' }}</span><span>&rarr;</span></a>
                    <a href="#journey" class="pub-fs-link"><span>{{ $isAr ? 'رحلة الطالب خلال 5 سنوات' : 'The 5-Year Engineering Journey' }}</span><span>&rarr;</span></a>
                    <a href="#facilities" class="pub-fs-link"><span>{{ $isAr ? 'المعامل والاستوديوهات' : 'Laboratories & Studios' }}</span><span>&rarr;</span></a>
                    <a href="#accreditation" class="pub-fs-link"><span>{{ $isAr ? 'الشهادة البريطانية والاعتماد' : 'UK Validation & Accreditation' }}</span><span>&rarr;</span></a>
                    <a href="#news" class="pub-fs-link"><span>{{ $isAr ? 'الأخبار والفعاليات' : 'Newsroom & Events' }}</span><span>&rarr;</span></a>
                    <a href="#research" class="pub-fs-link"><span>{{ $isAr ? 'الأبحاث المحكمة' : 'Applied Research' }}</span><span>&rarr;</span></a>
                    <a href="#faqs" class="pub-fs-link"><span>{{ $isAr ? 'الأسئلة الشائعة' : 'FAQs & Admissions' }}</span><span>&rarr;</span></a>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="pub-section-eyebrow" style="color: var(--pub-gold-bright);">{{ $isAr ? 'التخصصات الهندسية الستة' : 'Six Specialized Majors' }}</div>
                <div class="row g-2 mt-2">
                    @foreach($programs as $prog)
                        <div class="col-sm-6">
                            <a href="#programs" class="pub-index-row h-100">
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
                    <h3 class="h5 fw-bold text-white mb-2">{{ $isAr ? 'ابدأ رحلتك الهندسية' : 'Start Your Engineering Degree' }}</h3>
                    <p class="small text-white-50 mb-4">{{ $ukPartner }}</p>
                    <div class="small text-white-50 mb-3">
                        @if($faculty->email)<div>{{ $faculty->email }}</div>@endif
                        @if($faculty->phone)<div>{{ $faculty->phone }}</div>@endif
                    </div>
                    <a href="#apply" class="pub-btn-gold w-100 justify-content-center">{{ $isAr ? 'تقدّم الآن' : 'Apply Now' }}</a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- 1. HERO: Architectural Blueprint + 3D Interactive Vector Stage --}}
<section class="pub-hero pub-blueprint">
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-lg-6" data-reveal>
                <div class="pub-hero-eyebrow">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="6"/><path d="M15.48 12.89 17 22l-5-3-5 3 1.52-9.11"/></svg>
                    <span>{{ $ukPartner }}</span>
                </div>

                <h1 class="pub-hero-title">
                    @if($isAr)
                        نصمم <span style="color: var(--pub-gold-bright);">البنية التحتية</span> والأنظمة الذكية لمستقبل مستدام
                    @else
                        Engineering <span style="color: var(--pub-gold-bright);">Precision</span>, Intelligent Systems &amp; Sustainable Cities
                    @endif
                </h1>

                <p class="pub-hero-lead">{{ $faculty->translated('description') }}</p>

                <div class="d-flex flex-wrap gap-3">
                    <a href="#programs" class="pub-btn-gold">
                        <span>{{ $isAr ? 'استكشف التخصصات الستة' : 'Explore 6 B.Sc. Majors' }}</span>
                        <span>&rarr;</span>
                    </a>
                    <a href="#journey" class="pub-btn-ghost-dark">
                        <span>{{ $isAr ? 'رحلة السنوات الخمس' : '5-Year Curriculum Story' }}</span>
                    </a>
                </div>
            </div>

            {{-- Bespoke 3D Tilt Engineering Blueprint SVG + Interactive Majors Index --}}
            <div class="col-lg-6 pub-3d-stage" data-reveal data-reveal-delay="120">
                <div class="pub-hero-3d-canvas" data-tilt-card data-tilt-max="5">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="pub-float-chip">
                            <span style="width:6px;height:6px;border-radius:99px;background:#34D399;"></span>
                            <span>{{ $faculty->code }} // BLUEPRINT 2026</span>
                        </span>
                        <span class="small font-monospace" style="color:#94A3B8;">30.0131° N, 30.9718° E</span>
                    </div>

                    {{-- Bespoke Animated Engineering Isometric Vector Illustration --}}
                    <div class="pub-hero-svg-frame">
                        <svg viewBox="0 0 560 215" class="w-100" style="height:auto;display:block;" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="MSA Engineering Architectural Blueprint">
                            {{-- Precision Coordinate Axes --}}
                            <line x1="20" y1="185" x2="540" y2="185" stroke="rgba(226,162,70,0.32)" stroke-dasharray="4 4"/>
                            <line x1="280" y1="12" x2="280" y2="205" stroke="rgba(226,162,70,0.2)" stroke-dasharray="3 5"/>

                            {{-- Left: Isometric Architectural Tower (ASE + CES) --}}
                            <g class="svg-float">
                                <polygon points="105,46 155,70 155,172 105,148" fill="rgba(200,138,54,0.14)" stroke="#E2A246" stroke-width="1.6" class="svg-draw"/>
                                <polygon points="105,46 55,70 55,172 105,148" fill="rgba(255,255,255,0.06)" stroke="#FFFFFF" stroke-width="1.3" class="svg-draw"/>
                                <polygon points="105,46 155,70 105,94 55,70" fill="rgba(226,162,70,0.22)" stroke="#E2A246" stroke-width="1.4"/>
                                {{-- Structural Truss Lines --}}
                                <line x1="55" y1="104" x2="105" y2="128" stroke="rgba(255,255,255,0.45)" stroke-width="1"/>
                                <line x1="155" y1="104" x2="105" y2="128" stroke="rgba(226,162,70,0.55)" stroke-width="1"/>
                                <line x1="55" y1="138" x2="105" y2="162" stroke="rgba(255,255,255,0.45)" stroke-width="1"/>
                                <line x1="155" y1="138" x2="105" y2="162" stroke="rgba(226,162,70,0.55)" stroke-width="1"/>
                            </g>

                            {{-- Center: Precision Interlocking Mechatronics Gears (MSE + ISE) --}}
                            <g class="svg-spin-slow">
                                <circle cx="280" cy="108" r="42" stroke="#E2A246" stroke-width="1.8" stroke-dasharray="8 6"/>
                                <circle cx="280" cy="108" r="28" stroke="rgba(255,255,255,0.65)" stroke-width="1.4"/>
                                <circle cx="280" cy="108" r="9" fill="#C88A36"/>
                                <line x1="280" y1="58" x2="280" y2="158" stroke="rgba(226,162,70,0.4)" stroke-width="1.2"/>
                                <line x1="230" y1="108" x2="330" y2="108" stroke="rgba(226,162,70,0.4)" stroke-width="1.2"/>
                            </g>
                            <g class="svg-spin-reverse">
                                <circle cx="342" cy="64" r="20" stroke="#E2A246" stroke-width="1.5" stroke-dasharray="5 4"/>
                                <circle cx="342" cy="64" r="6" stroke="#FFFFFF" stroke-width="1.4"/>
                            </g>

                            {{-- Right: Microchip & 5G Signal Pathways (CSE + ECE) --}}
                            <g>
                                <rect x="415" y="72" width="66" height="66" rx="10" fill="rgba(200,138,54,0.14)" stroke="#E2A246" stroke-width="1.6" class="svg-draw"/>
                                <rect x="431" y="88" width="34" height="34" rx="5" stroke="#FFFFFF" stroke-width="1.3"/>
                                <path d="M358 108 H415 M481 95 H522 M481 118 H515 M448 72 V42 M448 138 V168" stroke="#E2A246" stroke-width="1.4" class="svg-draw"/>
                                {{-- Glowing Telemetry Nodes --}}
                                <circle cx="105" cy="46" r="4" fill="#E2A246" class="svg-pulse-node"/>
                                <circle cx="448" cy="42" r="4" fill="#FFFFFF" class="svg-pulse-node"/>
                                <circle cx="522" cy="95" r="4" fill="#E2A246" class="svg-pulse-node"/>
                                <circle cx="155" cy="172" r="3.5" fill="#FFFFFF" class="svg-pulse-node"/>
                            </g>

                            {{-- Discipline Labels --}}
                            <text x="64" y="203" fill="#CBD5E1" font-size="10" font-family="monospace">ASE · CES</text>
                            <text x="248" y="203" fill="#E2A246" font-size="10" font-family="monospace">MSE · ISE</text>
                            <text x="422" y="203" fill="#CBD5E1" font-size="10" font-family="monospace">CSE · ECE</text>
                        </svg>
                    </div>

                    {{-- Quick Jump Grid of All 6 Engineering Majors --}}
                    <div class="row g-2">
                        @foreach($programs->take(6) as $prog)
                            <div class="col-6">
                                <a href="#programs" class="pub-index-row">
                                    <span class="small fw-semibold text-truncate">{{ $prog->department?->translated('name') ?: $prog->translated('name') }}</span>
                                    <span class="pub-code-pill">{{ $prog->code }}</span>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 2. TELEMETRY STATS BAND --}}
<section class="pub-stats-band">
    <div class="container">
        <div class="row g-0">
            @foreach($stats as $st)
                <div class="col-6 col-lg-3 pub-stat-cell" data-reveal>
                    <div class="pub-stat-val" data-count-up="{{ $st['value'] }}">{{ $st['value'] }}</div>
                    <div class="pub-stat-label">{{ $isAr ? $st['label_ar'] : $st['label_en'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 3. INTERACTIVE 6-MAJOR ENGINEERING PROGRAMS EXPLORER (3D Tilt + Custom Icons) --}}
<section id="programs" class="pub-section">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4" data-reveal>
            <div>
                <div class="pub-section-eyebrow">{{ $isAr ? 'التخصصات الأكاديمية' : 'Academic Disciplines' }}</div>
                <h2 class="pub-section-title">{{ $isAr ? 'ستة تخصصات هندسية معتمدة لمدة 5 سنوات' : 'Six 5-Year B.Sc. Engineering Majors' }}</h2>
                <p class="pub-section-sub mb-0">{{ $isAr ? 'يبدأ جميع الطلاب بسنة إعدادية هندسية موحدة قبل اختيار التخصص الدقيق والحصول على الشهادة المزدوجة.' : 'Begin with a common engineering foundation year, then specialize across six accredited disciplines validated by the University of Greenwich.' }}</p>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="pub-filter-pill active" data-program-filter="all">{{ $isAr ? 'الكل' : 'All Majors' }}</button>
                @foreach($programs as $prog)
                    <button type="button" class="pub-filter-pill" data-program-filter="{{ $prog->code }}">{{ $prog->code }}</button>
                @endforeach
            </div>
        </div>

        <div class="row g-4 pub-3d-stage">
            @foreach($programs as $idx => $prog)
                <div class="col-md-6 col-lg-4" data-program-code="{{ $prog->code }}" data-reveal data-reveal-delay="{{ ($idx % 3) * 80 }}">
                    <div class="pub-program-card" data-tilt-card data-tilt-max="6">
                        <div>
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span class="pub-major-icon">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                        {!! $majorIcons[$prog->code] ?? $majorIcons['MSE'] !!}
                                    </svg>
                                </span>
                                <span class="pub-code-pill-light">{{ $prog->code }} &middot; {{ $prog->duration_years }} {{ $isAr ? 'سنوات' : 'Yrs' }}</span>
                            </div>
                            <h3 class="h5 fw-bold mb-2" style="color: var(--pub-navy);">{{ $prog->translated('name') }}</h3>
                            <p class="small text-muted mb-3">{{ $prog->translated('summary') }}</p>
                        </div>

                        <div class="pt-3 border-top d-flex justify-content-between align-items-center small">
                            <span class="text-muted">
                                {{ $prog->credit_hours ? $prog->credit_hours.' '.($isAr ? 'ساعة معتمدة' : 'Credits') : ($isAr ? 'شهادة مزدوجة' : 'Dual Degree') }}
                            </span>
                            <span class="fw-semibold" style="color: var(--pub-navy);">
                                {{ $isAr ? 'اعتماد جرينتش' : 'Greenwich Validated' }} &rarr;
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 4. SCROLL STORYTELLING: 5-YEAR ENGINEERING JOURNEY --}}
<section id="journey" class="pub-section border-top border-bottom" style="background-color: var(--pub-surface-soft);">
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-start">
            <div class="col-lg-5 sticky-lg-top" style="top: 100px;" data-reveal>
                <div class="pub-section-eyebrow">{{ $isAr ? 'قصة التميز الهندسي' : 'Curriculum Storytelling' }}</div>
                <h2 class="pub-section-title">{{ $isAr ? 'من السنة الإعدادية إلى مهندس معتمد دوليًا' : 'From Freshman Blueprint to Dual-Degree Engineer' }}</h2>
                <p class="pub-section-sub mb-4">
                    {{ $isAr ? 'صُمم المسار الدراسي الممتد لخمس سنوات ليصقل التفكير الهندسي والتحليلي خطوة بخطوة حتى مناقشة مشروع التخرج أمام ممتحنين من المملكة المتحدة.' : 'Our structured 5-year honours pathway builds analytical fundamentals, hands-on prototyping, industrial exposure, and UK-examined capstone design.' }}
                </p>
                <div class="p-4 rounded-4 pub-blueprint text-white border border-warning-subtle">
                    <div class="small text-uppercase fw-semibold mb-1" style="color: var(--pub-gold-bright);">{{ $isAr ? 'الشهادة المزدوجة' : 'Dual Validation' }}</div>
                    <div class="fw-bold mb-2">{{ $isAr ? 'مصر + المملكة المتحدة' : 'Egypt + United Kingdom' }}</div>
                    <p class="small mb-0" style="color: #CBD5E1;">
                        {{ $isAr ? 'تقييم خارجي مباشر لمشاريع التخرج من جامعة جرينتش وقيد فوري بنقابة المهندسين المصرية.' : 'External academic auditing by University of Greenwich examiners alongside full Supreme Council & EES recognition.' }}
                    </p>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="pub-story-track">
                    @foreach($journeySteps as $idx => $step)
                        <div class="pub-story-step" data-tilt-card data-tilt-max="3" data-reveal data-reveal-delay="{{ $idx * 70 }}">
                            <span class="pub-story-marker">{{ $step['yr'] }}</span>
                            <div class="small font-monospace fw-bold mb-1" style="color: var(--pub-gold-deep);">
                                {{ $isAr ? 'السنة '.$step['yr'] : 'YEAR '.$step['yr'] }}
                            </div>
                            <h3 class="h6 fw-bold mb-1" style="color: var(--pub-navy);">{{ $isAr ? $step['title_ar'] : $step['title_en'] }}</h3>
                            <p class="small text-muted mb-0">{{ $isAr ? $step['desc_ar'] : $step['desc_en'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 5. LABORATORIES & DESIGN STUDIOS --}}
@if($facilities->isNotEmpty())
<section id="facilities" class="pub-section">
    <div class="container">
        <div class="mb-4" data-reveal>
            <div class="pub-section-eyebrow">{{ $isAr ? 'البنية المعملية' : 'Applied Infrastructure' }}</div>
            <h2 class="pub-section-title">{{ $isAr ? 'المعامل الهندسية واستوديوهات التصميم' : 'Engineering Laboratories & Design Studios' }}</h2>
        </div>

        <div class="row g-4 pub-3d-stage">
            @foreach($facilities as $idx => $lab)
                <div class="col-md-6" data-reveal data-reveal-delay="{{ ($idx % 2) * 90 }}">
                    <div class="pub-card p-4" data-tilt-card data-tilt-max="4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="pub-code-pill-light">{{ $lab->department?->code ?? $faculty->code }} LAB</span>
                            @if($lab->capacity)
                                <span class="small text-muted">{{ $isAr ? 'السعة:' : 'Capacity:' }} <strong>{{ $lab->capacity }}</strong></span>
                            @endif
                        </div>
                        <h3 class="h5 fw-bold mb-2" style="color: var(--pub-navy);">{{ $lab->translated('name') }}</h3>
                        <p class="small text-muted mb-3">{{ $lab->translated('equipment') ?: strip_tags((string) $lab->translated('description')) }}</p>
                        <div class="small fw-medium" style="color: var(--pub-gold-deep);">{{ $lab->translated('location') }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- 6. ACCREDITATION & UK VALIDATION DARK BAND --}}
@if($accreditations->isNotEmpty())
<section id="accreditation" class="pub-section pub-blueprint text-white">
    <div class="container">
        <div class="mb-5" data-reveal>
            <div class="pub-section-eyebrow" style="color: var(--pub-gold-bright);">{{ $isAr ? 'الاعتماد المحلي والدولي' : 'National & International Recognition' }}</div>
            <h2 class="pub-section-title text-white">{{ $isAr ? 'اعتماد أكاديمي مزدوج يفتح آفاق العالم' : 'Globally Benchmarked Quality & Dual Degrees' }}</h2>
        </div>

        <div class="row g-4 pub-3d-stage">
            @foreach($accreditations as $idx => $acc)
                <div class="col-lg-4" data-reveal data-reveal-delay="{{ $idx * 90 }}">
                    <div class="pub-dark-card" data-tilt-card data-tilt-max="5">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="pub-code-pill">{{ $acc->certificate_number ?: 'ACCREDITED' }}</span>
                        </div>
                        <h3 class="h5 fw-bold text-white mb-2">{{ $acc->translated('title') }}</h3>
                        <div class="small fw-semibold mb-2" style="color: var(--pub-gold-bright);">{{ $acc->translated('body') }}</div>
                        <p class="small mb-0" style="color: #B8C6DA;">{{ $acc->translated('summary') }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- 7. NEWSROOM BENTO + UPCOMING EVENTS --}}
<section id="news" class="pub-section">
    <div class="container">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-7" data-reveal>
                <div class="pub-section-eyebrow">{{ $isAr ? 'أخبار الكلية' : 'Faculty Newsroom' }}</div>
                <h2 class="pub-section-title mb-4">{{ $isAr ? 'أحدث الإنجازات والإعلانات' : 'Latest News & Breakthroughs' }}</h2>
                <div class="d-flex flex-column gap-3">
                    @foreach($news as $idx => $article)
                        <article class="pub-card p-4" data-tilt-card data-tilt-max="3">
                            <div class="d-flex align-items-center gap-2 mb-2 small text-muted">
                                @if($article->category)<span class="pub-code-pill-light">{{ $article->category->translated('name') }}</span>@endif
                                <span>{{ $article->published_at?->format('d M Y') }}</span>
                            </div>
                            <h3 class="{{ $idx === 0 ? 'h5' : 'h6' }} fw-bold mb-2" style="color: var(--pub-navy);">{{ $article->translated('title') }}</h3>
                            <p class="small text-muted mb-0">{{ $article->translated('excerpt') }}</p>
                        </article>
                    @endforeach
                </div>
            </div>

            <div class="col-lg-5" data-reveal data-reveal-delay="120">
                <div class="pub-section-eyebrow">{{ $isAr ? 'الفعاليات القادمة' : 'Upcoming Events' }}</div>
                <h2 class="pub-section-title mb-4">{{ $isAr ? 'المعارض والندوات' : 'Expos & Symposiums' }}</h2>
                <div class="d-flex flex-column gap-3">
                    @foreach($events as $event)
                        <div class="pub-card p-3 d-flex align-items-start gap-3" data-tilt-card data-tilt-max="4">
                            <div class="pub-event-date">
                                <div class="pub-event-day">{{ $event->starts_at?->format('d') }}</div>
                                <div class="pub-event-mon">{{ $event->starts_at?->format('M') }}</div>
                            </div>
                            <div>
                                <h3 class="h6 fw-bold mb-1" style="color: var(--pub-navy);">{{ $event->translated('title') }}</h3>
                                <p class="small text-muted mb-1">{{ $event->translated('summary') }}</p>
                                <div class="small fw-medium" style="color: var(--pub-gold-deep);">{{ $event->translated('location') }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if($research->isNotEmpty())
                <div id="research" class="mt-5">
                    <div class="pub-section-eyebrow">{{ $isAr ? 'البحث العلمي' : 'Applied Research' }}</div>
                    <h3 class="h5 fw-bold mb-3" style="color: var(--pub-navy);">{{ $isAr ? 'منشورات بحثية محكمة' : 'Featured Publications' }}</h3>
                    <div class="d-flex flex-column gap-2">
                        @foreach($research as $paper)
                            <div class="pub-card p-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="pub-code-pill-light">{{ $paper->publication_year }}</span>
                                    @if($paper->doi)<span class="small font-monospace text-muted">{{ $paper->doi }}</span>@endif
                                </div>
                                <div class="fw-semibold small mb-1" style="color: var(--pub-navy);">{{ $paper->translated('title') }}</div>
                                <div class="small text-muted">{{ $paper->translated('authors') }} &middot; {{ $paper->translated('journal') }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- 8. INTERACTIVE FAQ + ADMISSIONS CTA --}}
<section id="faqs" class="pub-section bg-white border-top">
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-start">
            <div class="col-lg-7" data-reveal>
                <div class="pub-section-eyebrow">{{ $isAr ? 'إجابات سريعة' : 'Prospective Students' }}</div>
                <h2 class="pub-section-title mb-4">{{ $isAr ? 'الأسئلة الشائعة حول كلية الهندسة' : 'Frequently Asked Questions' }}</h2>
                <div class="accordion pub-accordion" id="pubFaqAccordion">
                    @foreach($faqs as $idx => $faq)
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button {{ $idx > 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse_{{ $faq->id }}">
                                    {{ $faq->translated('question') }}
                                </button>
                            </h3>
                            <div id="faqCollapse_{{ $faq->id }}" class="accordion-collapse collapse {{ $idx === 0 ? 'show' : '' }}" data-bs-parent="#pubFaqAccordion">
                                <div class="accordion-body small text-muted">{!! $faq->translated('answer') !!}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="col-lg-5" id="apply" data-reveal data-reveal-delay="100">
                <div class="pub-hero-3d-canvas text-white p-4 p-md-5" data-tilt-card data-tilt-max="4">
                    <div class="pub-section-eyebrow" style="color: var(--pub-gold-bright);">{{ $isAr ? 'القبول والتسجيل' : 'Admissions Open' }}</div>
                    <h2 class="h3 fw-bold mb-3">{{ $isAr ? 'صمّم مستقبلك الهندسي في جامعة MSA' : 'Build Your Engineering Future at MSA' }}</h2>
                    <p class="small mb-4" style="color:#C3D0E2;">
                        {{ $isAr ? 'احجز جولة داخل المعامل الهندسية أو تواصل مع مكتب القبول للتعرف على شروط الالتحاق والشهادة البريطانية المزدوجة.' : 'Schedule a guided tour of our engineering studios and laboratories, or speak with an admissions advisor about UK dual-degree pathways.' }}
                    </p>
                    <div class="d-flex flex-column gap-2 small mb-4" style="color:#E2E8F0;">
                        @if($faculty->email)<div>{{ $isAr ? 'البريد:' : 'Email:' }} <strong>{{ $faculty->email }}</strong></div>@endif
                        @if($faculty->phone)<div>{{ $isAr ? 'الهاتف:' : 'Phone:' }} <strong>{{ $faculty->phone }}</strong></div>@endif
                        @if($faculty->translated('address'))<div>{{ $faculty->translated('address') }}</div>@endif
                    </div>
                    <a href="mailto:{{ $faculty->email ?: 'admissions@msa.edu.eg' }}" class="pub-btn-gold w-100 justify-content-center">
                        {{ $isAr ? 'تواصل مع القبول الآن' : 'Contact Admissions' }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Institutional Footer --}}
<footer class="pub-footer">
    <div class="container">
        <div class="row g-4 pb-4 border-bottom border-secondary-subtle">
            <div class="col-lg-5">
                <img src="{{ asset(config('cms.branding.logo_wide')) }}" alt="MSA University" style="height:42px;" class="mb-3">
                <p class="small mb-0">{{ $faculty->translated('description') }}</p>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="fw-bold text-white small mb-3">{{ $isAr ? 'التخصصات' : 'Majors' }}</div>
                <ul class="list-unstyled small d-flex flex-column gap-2">
                    @foreach($programs->take(6) as $p)
                        <li><a href="#programs">{{ $p->code }} — {{ $p->department?->translated('name') ?: $p->translated('name') }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="fw-bold text-white small mb-3">{{ $isAr ? 'روابط مؤسسية' : 'Institutional Links' }}</div>
                <ul class="list-unstyled small d-flex flex-column gap-2">
                    <li><a href="{{ url('/faculty/'.$faculty->slug.'/sitemap.xml') }}">Sitemap (XML)</a></li>
                    <li><a href="{{ url('/faculty/'.$faculty->slug.'/robots.txt') }}">Robots.txt</a></li>
                    <li><a href="{{ route('admin.dashboard') }}">{{ $isAr ? 'لوحة إدارة الكليات' : 'Central CMS Dashboard' }}</a></li>
                </ul>
            </div>
        </div>
        <div class="pt-3 d-flex flex-wrap justify-content-between align-items-center small">
            <span>&copy; {{ date('Y') }} {{ __('cms.app.university') }} — {{ $faculty->translated('name') }}</span>
            <span>{{ $ukPartner }}</span>
        </div>
    </div>
</footer>

{{-- Consent-Aware Tracking Banner --}}
@if($consentRequired)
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
</body>
</html>
