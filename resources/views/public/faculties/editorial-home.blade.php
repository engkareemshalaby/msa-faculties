@extends('layouts.public-faculty')

@php
    $isAr = app()->getLocale() === 'ar';
    $layout = $faculty->homepage_layout ?? [];
    $scene3d = $layout['scene_3d'] ?? 'engineering_robotics';
    $configuredGallery = collect($layout['gallery_images'] ?? [])
        ->filter(fn ($p) => is_string($p) && $p !== '')
        ->map(fn ($p) => str_starts_with($p, 'images/') ? asset($p) : \Illuminate\Support\Facades\Storage::disk('public')->url($p))
        ->values()
        ->all();

    $heroPhoto = $faculty->heroImageUrl() ?? asset('images/faculties/engineering.webp');
    $studioPhoto = $configuredGallery[1]
        ?? ($faculty->slug === 'engineering' && is_file(public_path('images/faculties/engineering-studio.webp'))
            ? asset('images/faculties/engineering-studio.webp')
            : $heroPhoto);
    $expoPhoto = $configuredGallery[2]
        ?? ($faculty->slug === 'engineering' && is_file(public_path('images/faculties/engineering-expo.webp'))
            ? asset('images/faculties/engineering-expo.webp')
            : (is_file(public_path('images/faculties/engineering-expo.webp')) ? asset('images/faculties/engineering-expo.webp') : $heroPhoto));

    // Distinct photo pool for interactive program switcher & sticky scroll-driven journey
    $journeyPhotos = array_values(array_unique(array_filter(
        ! empty($configuredGallery) ? $configuredGallery : [$heroPhoto, $studioPhoto, $expoPhoto]
    )));

    $headlineEn = $layout['headline_en'] ?? $faculty->name_en;
    $headlineAr = $layout['headline_ar'] ?? $faculty->name_ar;
    $highlightEn = $layout['highlight_en'] ?? ($faculty->short_name_en ?: $faculty->code);
    $highlightAr = $layout['highlight_ar'] ?? ($faculty->short_name_ar ?: $faculty->code);
    $partnerLabel = $isAr
        ? ($layout['uk_partner_ar'] ?? 'جامعة أكتوبر للعلوم الحديثة والآداب — MSA')
        : ($layout['uk_partner_en'] ?? 'MSA University · Accredited Academic Excellence');

    $stats = $layout['stats'] ?? [
        ['value' => (string) max($programs->count(), 1), 'label_en' => 'Degree Programs', 'label_ar' => 'برامج أكاديمية'],
        ['value' => (string) max($departments->count(), 1), 'label_en' => 'Academic Departments', 'label_ar' => 'أقسام علمية'],
        ['value' => (string) max($facilities->count(), 1), 'label_en' => 'Specialized Facilities', 'label_ar' => 'معامل ومرافق متخصصة'],
        ['value' => '2', 'label_en' => 'Dual Recognition', 'label_ar' => 'اعتماد محلي ودولي'],
    ];

    $journeySteps = $layout['journey'] ?? [
        [
            'yr' => '01',
            'title_en' => 'Core Disciplinary Foundations',
            'title_ar' => 'التأسيس الأكاديمي والعلمي',
            'desc_en' => 'Build command over essential theory, scientific methods, and modern digital tools inside '.$faculty->name_en.'.',
            'desc_ar' => 'بناء أساس علمي ومعرفي راسخ في مبادئ التخصص والأدوات الرقمية الحديثة داخل '.$faculty->name_ar.'.',
        ],
        [
            'yr' => '02',
            'title_en' => 'Specialized Tracks & Applied Labs',
            'title_ar' => 'التخصص الدقيق والمعامل التخصصية',
            'desc_en' => 'Translate concepts into hands-on laboratory experiments, clinical or studio practice, and collaborative projects.',
            'desc_ar' => 'تحويل النظريات إلى تطبيق عملي داخل المعامل والاستوديوهات والعيادات التخصصية والمشروعات الجماعية.',
        ],
        [
            'yr' => '03',
            'title_en' => 'Field Training & Applied Research',
            'title_ar' => 'التدريب الميداني والبحث التطبيقي',
            'desc_en' => 'Connect classroom rigor with field placements, industry workshops, and faculty-mentored research.',
            'desc_ar' => 'ربط الدراسة بسوق العمل عبر التدريب الميداني المعتمد وورش العمل والأبحاث التطبيقية.',
        ],
        [
            'yr' => '04',
            'title_en' => 'Graduation Capstone & Career Launch',
            'title_ar' => 'مشروع التخرج والانطلاق المهني',
            'desc_en' => 'Present an externally benchmarked graduation project or portfolio aligned with Egyptian and international quality standards.',
            'desc_ar' => 'مناقشة مشروع التخرج وفق المعايير الوطنية والدولية للانطلاق نحو سوق العمل أو الدراسات العليا.',
        ],
    ];
@endphp

@section('content')
{{-- 1. FULL-VIEWPORT IMMERSIVE HERO WITH SEAMLESS INTEGRATED 3D EXPERIENCE (NO BOXED CARD!) --}}
<section class="ed-hero-immersive">
    {{-- Blended Real Campus Photography Background (Static Fallback on Mobile/Reduced Motion) --}}
    @if($heroPhoto)
        <img src="{{ $heroPhoto }}" alt="" class="ed-hero-bg-photo" aria-hidden="true" loading="eager">
    @endif
    <div class="ed-hero-bg-scrim" aria-hidden="true"></div>

    {{-- Seamless Full-Bleed Three.js 3D Stage Floating Directly in Hero Space (Desktop, Lazy-Loaded) --}}
    @if($scene3d !== 'none')
        <div class="ed-hero-3d-stage"
             data-pub-3d-scene="{{ $scene3d }}"
             data-pub-accent="{{ $faculty->secondary_color ?: '#DCA127' }}"
             data-pub-navy="{{ $faculty->primary_color ?: '#062B4B' }}"
             aria-hidden="true">
            <div data-pub-3d-canvas class="w-100 h-100"></div>
        </div>
    @endif

    <div class="container-ed ed-hero-content my-auto">
        <div class="row">
            <div class="col-lg-8 col-xl-7">
                <div class="ed-kicker ed-kicker-light mb-4">{{ $partnerLabel }}</div>

                <h1 class="ed-display-hero mb-4">
                    @if($isAr)
                        {!! str_replace(e($highlightAr), '<span class="ed-hero-accent-mark">'.e($highlightAr).'</span>', e($headlineAr)) !!}
                    @else
                        {!! str_replace(e($highlightEn), '<span class="ed-hero-accent-mark">'.e($highlightEn).'</span>', e($headlineEn)) !!}
                    @endif
                </h1>

                <p class="ed-lead mb-5" style="color: #D8E2EE; max-width: 54ch;">
                    {{ $faculty->translated('description') }}
                </p>

                <div class="d-flex flex-wrap align-items-center gap-3">
                    <a href="#programs" class="ed-btn-accent">
                        <span>{{ $isAr ? 'استكشف البرامج الأكاديمية' : 'Explore Degree Programs' }}</span>
                        <span>&rarr;</span>
                    </a>
                    <a href="{{ $faculty->publicUrl('about') }}" class="ed-btn-outline ed-btn-outline-light">
                        <span>{{ $isAr ? 'عن الكلية والاعتماد' : 'About the Faculty' }}</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Full-Width Bottom Architectural Telemetry & Scroll Cue --}}
    <div class="ed-hero-footer-bar py-3">
        <div class="container-ed d-flex flex-wrap align-items-center justify-content-between gap-3 small">
            <div class="d-flex flex-wrap align-items-center gap-3">
                <span class="d-inline-flex align-items-center gap-2 text-white fw-semibold">
                    <span style="width:10px;height:10px;border-radius:99px;background:var(--pub-accent);display:inline-block;"></span>
                    <span>{{ $faculty->translated('name') }}</span>
                </span>
                <span class="text-white-50 d-none d-md-inline">&middot;</span>
                <span class="text-white-50 d-none d-md-inline font-monospace">{{ $faculty->code }} // {{ strtoupper($faculty->secondary_color ?: '#DCA127') }}</span>
            </div>
            <a href="#programs" class="text-white-50 text-decoration-none d-inline-flex align-items-center gap-2">
                <span>{{ $isAr ? 'تصفح التخصصات' : 'Scroll to Explore' }}</span>
                <span style="color: var(--pub-accent);">&darr;</span>
            </a>
        </div>
    </div>
</section>

{{-- 2. FULL-WIDTH VERIFIED INSTITUTIONAL METRICS STRIP (Warm Ivory) --}}
<section class="ed-metrics-strip">
    <div class="container-ed">
        <div class="row g-0">
            @foreach($stats as $fact)
                <div class="col-6 col-lg-3 ed-metric-cell">
                    <div class="ed-metric-num" data-count-up="{{ $fact['value'] }}">{{ $fact['value'] }}</div>
                    <div class="ed-metric-accent-bar"></div>
                    <div class="ed-metric-label">{{ $isAr ? $fact['label_ar'] : $fact['label_en'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 3. INTERACTIVE ACADEMIC PROGRAMS EXPLORER (Selecting a Program Cross-Fades BOTH Image & Description!) --}}
<x-pub.program-explorer
    :faculty="$faculty"
    :programs="$programs"
    :eyebrow="$isAr ? 'استكشاف البرامج التفاعلي' : 'Interactive Program Explorer'"
    :heading="$isAr ? 'اختر تخصصك داخل '.$faculty->translated('name') : 'Discover Your Path in '.$faculty->translated('name')"
    :lead="$isAr ? 'انقر أو مرّر المؤشر فوق أي برنامج لمعاينة تفاصيله وصورته ومدة الدراسة والانتقال إلى خطته الأكاديمية الكاملة.' : 'Select or hover over any program to preview its focus, studio photography, and degree structure.'"
    :photoPool="$journeyPhotos"
/>

{{-- 4. SCROLL-DRIVEN STUDENT JOURNEY TIMELINE (Sticky Cross-Fading Photography + Live GSAP Progress Rail) --}}
<section id="journey" class="ed-section ed-section-ivory border-top border-bottom" data-pub-journey>
    <div class="container-ed">
        <div class="row g-4 g-lg-5 align-items-start">
            <div class="col-lg-5 sticky-lg-top" style="top: 96px;" data-pub-reveal>
                <div class="ed-kicker mb-3">{{ $isAr ? 'الرحلة الأكاديمية خطوة بخطوة' : 'Scroll-Driven Student Journey' }}</div>
                <h2 class="ed-h2 mb-3">{{ $isAr ? 'من التأسيس العلمي إلى التميز المهني' : 'From First-Year Foundations to Capstone Mastery' }}</h2>
                <p class="ed-lead mb-4">
                    {{ $isAr ? 'تابع تطور تجربتك الدراسية عامًا بعد عام داخل القاعات والمعامل والمشروعات الميدانية.' : 'Follow how your academic experience evolves year by year across studios, laboratories, and real-world projects.' }}
                </p>

                {{-- Sticky Cross-Fading Photography Stack synced to ScrollTrigger --}}
                <div class="ed-sticky-photo-stack">
                    @foreach($journeyPhotos as $pIdx => $jPhoto)
                        <img src="{{ $jPhoto }}"
                             alt="{{ $faculty->translated('name') }}"
                             class="{{ $pIdx === 0 ? 'is-current' : '' }}"
                             data-pub-journey-photo="{{ $pIdx }}"
                             loading="lazy">
                    @endforeach
                </div>
            </div>

            <div class="col-lg-7">
                <div class="ed-journey-rail">
                    <div class="ed-journey-rail-track" aria-hidden="true">
                        <div class="ed-journey-rail-fill" data-pub-journey-fill></div>
                    </div>

                    @foreach($journeySteps as $idx => $step)
                        <div class="ed-timeline-item {{ $idx === 0 ? 'is-active' : '' }}" data-pub-timeline-step>
                            <div class="d-flex align-items-baseline justify-content-between gap-3 mb-2">
                                <span class="ed-tag">{{ $isAr ? 'المرحلة '.$step['yr'] : 'STAGE '.$step['yr'] }}</span>
                                <span class="ed-timeline-big-num font-monospace">{{ $step['yr'] }}</span>
                            </div>
                            <h3 class="h3 fw-bold mb-2" style="color: var(--ed-ink);">{{ $isAr ? $step['title_ar'] : $step['title_en'] }}</h3>
                            <p class="mb-0" style="color: var(--ed-muted); line-height: 1.78; font-size: 1.02rem;">{{ $isAr ? $step['desc_ar'] : $step['desc_en'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 5. ALTERNATING EDITORIAL LABORATORIES & FACILITIES SHOWCASE (Full-Width Photography) --}}
<section id="facilities" class="ed-section bg-white">
    <div class="container-ed">
        <div class="row g-4 align-items-end mb-5" data-pub-reveal>
            <div class="col-lg-8">
                <div class="ed-kicker mb-3">{{ $isAr ? 'المعامل والاستوديوهات والمرافق' : 'Immersive Laboratories & Facilities' }}</div>
                <h2 class="ed-h2 mb-0">{{ $isAr ? 'مساحات تطبيقية تصنع الخبرة العملية الحقيقية' : 'Purpose-Built Spaces Where Ideas Become Prototypes' }}</h2>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ $faculty->publicUrl('facilities') }}" class="ed-btn-accent">
                    <span>{{ $isAr ? 'استكشف كل المعامل' : 'Explore All Facilities' }}</span>
                    <span>&rarr;</span>
                </a>
            </div>
        </div>

        {{-- Alternating Composition 1: 7/5 Photography + Specialized Labs --}}
        <div class="row g-4 g-lg-5 align-items-center mb-5">
            <div class="col-lg-7">
                <div class="ed-photo-frame" style="aspect-ratio: 16/10;" data-pub-img-reveal>
                    <img src="{{ $heroPhoto }}" alt="{{ $faculty->translated('name') }}" loading="lazy">
                </div>
            </div>
            <div class="col-lg-5" data-pub-stagger>
                @foreach($facilities->take(3) as $fIdx => $lab)
                    <div class="py-4 border-bottom" data-pub-stagger-item>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="ed-tag">{{ $lab->department?->code ?? $faculty->code }} LAB</span>
                            @if($lab->capacity)<span class="small text-muted">{{ $isAr ? 'السعة:' : 'Capacity:' }} <strong>{{ $lab->capacity }}</strong></span>@endif
                        </div>
                        <h3 class="h4 fw-bold mb-2" style="color: var(--ed-ink);">{{ $lab->translated('name') }}</h3>
                        <p class="small text-muted mb-2" style="line-height: 1.7;">{{ $lab->translated('equipment') ?: strip_tags((string) $lab->translated('description')) }}</p>
                        <div class="small fw-semibold" style="color: var(--ed-ink);">{{ $lab->translated('location') }}</div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Alternating Composition 2: 5/7 Student Projects & Research Showcase --}}
        <div class="row g-4 g-lg-5 align-items-center pt-5 border-top">
            <div class="col-lg-5 order-2 order-lg-1" data-pub-reveal>
                <div class="ed-kicker mb-3">{{ $isAr ? 'مشاريع الطلاب والبحث العلمي' : 'Student Showcases & Applied Research' }}</div>
                <h3 class="ed-h2 fs-1 mb-3">{{ $isAr ? 'ابتكارات الخريجين والأبحاث التطبيقية' : 'Capstone Prototypes & Peer-Reviewed Scholarship' }}</h3>
                <p class="ed-lead fs-6 mb-4">
                    {{ $isAr ? 'يقدم طلاب الكلية سنويًا مشروعات تخرج تطبيقية وأبحاثًا علمية بإشراف أساتذة الكلية وبما يتوافق مع المعايير الأكاديمية الدولية.' : 'Graduating cohorts showcase working prototypes, creative portfolios, and applied research guided by faculty mentors.' }}
                </p>

                @if($research->isNotEmpty())
                    <div class="d-flex flex-column gap-3">
                        @foreach($research->take(2) as $paper)
                            <div class="p-3 rounded-3" style="background-color: var(--ed-ivory); border-inline-start: 3px solid var(--pub-accent);">
                                <div class="small font-monospace fw-bold mb-1" style="color: var(--ed-ink);">{{ $paper->publication_year }} @if($paper->doi) &middot; {{ $paper->doi }} @endif</div>
                                <div class="fw-bold small mb-1" style="color: var(--ed-ink);">{{ $paper->translated('title') }}</div>
                                <div class="small text-muted">{{ $paper->translated('authors') }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
            <div class="col-lg-7 order-1 order-lg-2">
                <div class="ed-photo-frame" style="aspect-ratio: 16/10;" data-pub-img-reveal>
                    <img src="{{ $expoPhoto }}" alt="{{ $faculty->translated('name') }}" loading="lazy">
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 6. ACCREDITATION & RECOGNITION BAND (Sophisticated Deep Navy + Gold + Faculty Accent) --}}
@if($accreditations->isNotEmpty())
<section id="accreditation" class="ed-section ed-section-ink">
    <div class="container-ed">
        <div class="row g-4 align-items-end mb-5" data-pub-reveal>
            <div class="col-lg-8">
                <div class="ed-kicker ed-kicker-light mb-3">{{ $isAr ? 'الاعتماد الأكاديمي والاعتراف الدولي' : 'Quality Assurance & Academic Partnerships' }}</div>
                <h2 class="ed-h2 text-white mb-0">{{ $isAr ? 'جودة أكاديمية موثّقة بمعايير محلية ودولية' : 'Globally Benchmarked Academic Recognition' }}</h2>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ $faculty->publicUrl('about') }}#accreditation" class="ed-btn-outline ed-btn-outline-light py-2 px-4 small">
                    {{ $isAr ? 'ملف الاعتماد الكامل' : 'Accreditation Dossier' }} &rarr;
                </a>
            </div>
        </div>

        <div class="row g-4" data-pub-stagger>
            @foreach($accreditations as $acc)
                <div class="col-lg-4" data-pub-stagger-item>
                    <div class="p-4 p-md-5 h-100 rounded-4" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.12); border-top: 3px solid var(--pub-accent);">
                        <div class="mb-3"><span class="ed-tag">{{ $acc->certificate_number ?: 'ACCREDITED' }}</span></div>
                        <h3 class="h4 fw-bold text-white mb-2">{{ $acc->translated('title') }}</h3>
                        <div class="small fw-semibold mb-3" style="color: var(--ed-gold);">{{ $acc->translated('body') }}</div>
                        <p class="small mb-0" style="color: #CFD9E6; line-height: 1.75;">{{ $acc->translated('summary') }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- 7. DIGITAL MAGAZINE NEWSROOM & EVENTS --}}
<x-pub.news-editorial
    :faculty="$faculty"
    :news="$news"
    :events="$events"
    :photoPool="$journeyPhotos"
/>

{{-- 8. ADMISSIONS CALL TO ACTION --}}
<x-pub.admissions-cta :faculty="$faculty" />
@endsection
