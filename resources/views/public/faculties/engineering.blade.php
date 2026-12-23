@extends('layouts.public-faculty')

@php
    $isAr = app()->getLocale() === 'ar';
    $layout = $faculty->homepage_layout ?? [];
    $pattern = $layout['visual_pattern'] ?? 'architectural_grid';
    $scene3d = $layout['scene_3d'] ?? 'engineering_robotics';
    $heroPhoto = $faculty->heroImageUrl() ?? asset('images/faculties/engineering.webp');
    $studioPhoto = is_file(public_path('images/faculties/engineering-studio.webp'))
        ? asset('images/faculties/engineering-studio.webp')
        : $heroPhoto;
    $expoPhoto = is_file(public_path('images/faculties/engineering-expo.webp'))
        ? asset('images/faculties/engineering-expo.webp')
        : $heroPhoto;

    // Strictly verified official MSA Faculty of Engineering facts (msa.edu.eg)
    $verifiedFacts = [
        ['value' => (string) max($programs->count(), 6), 'label_en' => 'Specialized B.Sc. Majors', 'label_ar' => 'تخصصات هندسية معتمدة'],
        ['value' => '5', 'label_en' => 'Year Curriculum (Prep + 4)', 'label_ar' => 'سنوات دراسية (إعدادي + 4)'],
        ['value' => '2', 'label_en' => 'Dual Recognition (EG + UK)', 'label_ar' => 'اعتماد مزدوج (مصري + بريطاني)'],
        ['value' => '2021', 'label_en' => 'NAQAAE Quality Accredited', 'label_ar' => 'اعتماد الهيئة القومية للجودة'],
    ];

    $journeySteps = [
        [
            'yr' => '01',
            'title_en' => 'Common Preparatory Engineering Year',
            'title_ar' => 'السنة الإعدادية الهندسية الموحدة',
            'desc_en' => 'All incoming students share a unified engineering foundation covering mathematics, physics, mechanics, technical drafting, and computing before choosing a discipline.',
            'desc_ar' => 'تأسيس هندسي مشترك لجميع الطلاب في الرياضيات والفيزياء والميكانيكا والرسم الهندسي والبرمجة قبل اختيار التخصص الدقيق.',
        ],
        [
            'yr' => '02',
            'title_en' => 'Specialization Across Six Departments',
            'title_ar' => 'التخصص في أحد الأقسام الهندسية الستة',
            'desc_en' => 'Enter Architectural, Civil, Computer Systems, Electrical Communication & Electronics, Industrial Systems, or Mechatronics Systems Engineering.',
            'desc_ar' => 'الالتحاق بأحد الأقسام الستة: النظم المعمارية، المدني، نظم الحاسب، الاتصالات والإلكترونيات، النظم الصناعية، أو الميكاترونكس.',
        ],
        [
            'yr' => '03',
            'title_en' => 'Specialized Laboratories & Design Studios',
            'title_ar' => 'المعامل التخصصية واستوديوهات التصميم',
            'desc_en' => 'Translate theory into real prototypes through curriculum experiments, simulation packages, computer workstations, and multidisciplinary studio critiques.',
            'desc_ar' => 'تحويل النظريات إلى نماذج عملية داخل المعامل المتخصصة واستوديوهات التصميم وبرامج المحاكاة الهندسية.',
        ],
        [
            'yr' => '04',
            'title_en' => 'Field Trips, Projects & Applied Research',
            'title_ar' => 'الرحلات العلمية والمشروعات والبحث التطبيقي',
            'desc_en' => 'Participate in hands-on engineering projects, industrial site visits, scientific trips, and faculty-mentored applied research.',
            'desc_ar' => 'تطبيق المعرفة عبر المشروعات العملية والزيارات الميدانية للمواقع الهندسية والأبحاث التطبيقية المحكمة.',
        ],
        [
            'yr' => '05',
            'title_en' => 'Capstone Graduation Project & Dual Recognition',
            'title_ar' => 'مشروع التخرج والاعتماد المصري والبريطاني',
            'desc_en' => 'Deliver a comprehensive engineering graduation prototype aligned with Supreme Council of Universities, NAQAAE, and University of Greenwich academic standards.',
            'desc_ar' => 'مناقشة مشروع التخرج الهندسي المتكامل وفق معايير المجلس الأعلى للجامعات والهيئة القومية للجودة وجامعة جرينتش البريطانية.',
        ],
    ];
@endphp

@section('content')
{{-- 1. MONUMENTAL EDITORIAL HERO (Large Display Typography + Optional Lazy Three.js 3D + Real Photography Fallback) --}}
<section class="ed-hero ed-hero-pattern-{{ $pattern }}">
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-lg-6">
                <div class="ed-kicker mb-4">
                    {{ $isAr ? 'جامعة أكتوبر للعلوم الحديثة والآداب · معتمدة من NAQAAE' : 'MSA University · NAQAAE Accredited · UK Validated' }}
                </div>

                <h1 class="ed-display mb-4">
                    @if($isAr)
                        هندسة <span class="ed-hero-accent-underline">المستقبل</span> بدقة التصميم والابتكار التطبيقي
                    @else
                        Engineering the <span class="ed-hero-accent-underline">Future</span> Through Design &amp; Systems Craft
                    @endif
                </h1>

                <p class="ed-lead mb-4">
                    {{ $faculty->translated('description') }}
                </p>

                <div class="d-flex flex-wrap align-items-center gap-3">
                    <a href="#programs" class="ed-btn-accent">
                        <span>{{ $isAr ? 'استكشف التخصصات الستة' : 'Explore 6 B.Sc. Majors' }}</span>
                        <span>&rarr;</span>
                    </a>
                    <a href="{{ $faculty->publicUrl('about') }}" class="ed-btn-outline">
                        <span>{{ $isAr ? 'عن كلية الهندسة' : 'About the Faculty' }}</span>
                    </a>
                </div>
            </div>

            <div class="col-lg-6">
                <x-pub.scene-3d
                    :faculty="$faculty"
                    :scene="$scene3d"
                    :fallbackImage="$heroPhoto"
                    :label="$isAr ? 'ENG // نموذج هندسي تفاعلي ثلاثي الأبعاد' : 'ENG // Interactive 3D Systems Model'"
                    :caption="$isAr ? 'حرّك المؤشر للتفاعل مع النموذج الهندسي — استوديوهات ومعامل كلية الهندسة بجامعة MSA' : 'Move pointer to inspect 3D geometry — MSA Faculty of Engineering Studios & Labs'"
                />
            </div>
        </div>
    </div>
</section>

{{-- 2. VERIFIED INSTITUTIONAL METRICS STRIP (Hairline Editorial Rhythm) --}}
<section class="ed-metrics-strip">
    <div class="container">
        <div class="row g-0">
            @foreach($verifiedFacts as $fact)
                <div class="col-6 col-lg-3 ed-metric-cell">
                    <div class="ed-metric-num" data-count-up="{{ $fact['value'] }}">{{ $fact['value'] }}</div>
                    <div class="ed-metric-accent-bar"></div>
                    <div class="ed-metric-label">{{ $isAr ? $fact['label_ar'] : $fact['label_en'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 3. ASYMMETRIC EDITORIAL PROGRAM EXPLORER (Interactive Numbered Index + Sticky Spotlight) --}}
<x-pub.program-explorer
    :faculty="$faculty"
    :programs="$programs"
    :eyebrow="$isAr ? 'الأقسام والتخصصات الهندسية' : 'Six Accredited Engineering Majors'"
    :heading="$isAr ? 'من السنة الإعدادية إلى التخصص الهندسي الدقيق' : 'From Unified Foundation to Six B.Sc. Disciplines'"
    :lead="$isAr ? 'يبدأ جميع الطلاب بسنة إعدادية هندسية موحدة تمنحهم أساسًا علميًا راسخًا قبل اختيار أحد التخصصات الستة المعتمدة.' : 'Every student completes a common preparatory year before entering one of six specialized Bachelor of Science engineering departments.'"
    :spotlightPhoto="$studioPhoto"
/>

{{-- 4. IMMERSIVE 5-YEAR CURRICULUM STORYTELLING (Editorial Split + ScrollTrigger Active Timeline) --}}
<section id="journey" class="ed-section ed-section-stone border-top border-bottom">
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-start">
            <div class="col-lg-5 sticky-lg-top" style="top: 100px;" data-pub-reveal>
                <div class="ed-kicker mb-3">{{ $isAr ? 'الرحلة الأكاديمية (5 سنوات)' : 'The 5-Year Engineering Arc' }}</div>
                <h2 class="ed-h2 mb-3">{{ $isAr ? 'كيف يُبنى المهندس خطوة بخطوة' : 'How an MSA Engineer Is Shaped Year by Year' }}</h2>
                <p class="ed-lead mb-4">
                    {{ $isAr ? 'مسار هندسي متكامل يوازن بين التأصيل الرياضي والفيزيائي، والتطبيق المعملي المباشر، والمشروعات الميدانية حتى مشروع التخرج.' : 'Five progressive years linking analytical fundamentals, studio experimentation, industrial exposure, and externally benchmarked capstone design.' }}
                </p>

                <div class="ed-photo-frame" style="aspect-ratio: 16/10;" data-pub-img-reveal>
                    <img src="{{ $studioPhoto }}" alt="{{ $isAr ? 'استوديو التصميم المعماري بكلية الهندسة' : 'MSA Architectural Systems Engineering Studio' }}" loading="lazy">
                </div>
            </div>

            <div class="col-lg-7">
                @foreach($journeySteps as $step)
                    <div class="ed-timeline-item" data-pub-timeline-step>
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <span class="ed-tag">{{ $isAr ? 'السنة '.$step['yr'] : 'YEAR '.$step['yr'] }}</span>
                        </div>
                        <h3 class="h4 fw-bold mb-2" style="color: var(--ed-ink);">{{ $isAr ? $step['title_ar'] : $step['title_en'] }}</h3>
                        <p class="mb-0" style="color: var(--ed-muted); line-height: 1.75;">{{ $isAr ? $step['desc_ar'] : $step['desc_en'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- 5. IMMERSIVE LABORATORIES, CAPSTONE SHOWCASE & RESEARCH (Asymmetric Photography Bento) --}}
<section id="facilities" class="ed-section bg-white">
    <div class="container">
        <div class="row g-4 align-items-end mb-5" data-pub-reveal>
            <div class="col-lg-7">
                <div class="ed-kicker mb-3">{{ $isAr ? 'المعامل ومشاريع الطلاب' : 'Laboratories & Student Showcase' }}</div>
                <h2 class="ed-h2 mb-0">{{ $isAr ? 'حيث تتحول الأفكار الهندسية إلى نماذج حقيقية' : 'Where Engineering Theory Becomes Working Prototypes' }}</h2>
            </div>
            <div class="col-lg-5 text-lg-end">
                <a href="{{ $faculty->publicUrl('facilities') }}" class="ed-btn-accent">
                    <span>{{ $isAr ? 'استكشف كل المعامل والاستوديوهات' : 'Explore All Labs & Studios' }}</span>
                    <span>&rarr;</span>
                </a>
            </div>
        </div>

        {{-- Row A: 7/5 Asymmetric Photo + Specialized Facilities List --}}
        <div class="row g-4 g-lg-5 align-items-center mb-5">
            <div class="col-lg-7">
                <div class="ed-photo-frame" style="aspect-ratio: 16/10;" data-pub-img-reveal>
                    <img src="{{ $heroPhoto }}" alt="{{ $isAr ? 'معامل الابتكار والروبوتات بكلية الهندسة' : 'MSA Engineering Innovation and Robotics Laboratory' }}" loading="lazy">
                </div>
            </div>
            <div class="col-lg-5" data-pub-stagger>
                <div class="small fw-bold text-uppercase mb-3" style="letter-spacing: 0.12em; color: var(--pub-accent);">{{ $isAr ? 'البنية المعملية' : 'Specialized Infrastructure' }}</div>
                @foreach($facilities->take(3) as $lab)
                    <div class="py-3 border-bottom" data-pub-stagger-item>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="small font-monospace fw-bold" style="color: var(--pub-accent);">{{ $lab->department?->code ?? 'ENG' }} LAB</span>
                            @if($lab->capacity)<span class="small text-muted">{{ $isAr ? 'السعة:' : 'Capacity:' }} {{ $lab->capacity }}</span>@endif
                        </div>
                        <h3 class="h5 fw-bold mb-1" style="color: var(--ed-ink);">{{ $lab->translated('name') }}</h3>
                        <p class="small text-muted mb-1">{{ $lab->translated('equipment') ?: strip_tags((string) $lab->translated('description')) }}</p>
                        <div class="small fw-semibold" style="color: var(--ed-ink);">{{ $lab->translated('location') }}</div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Row B: 5/7 Reversed Asymmetric Student Capstone Exhibition + Peer-Reviewed Research --}}
        <div class="row g-4 g-lg-5 align-items-center pt-4 border-top">
            <div class="col-lg-5 order-2 order-lg-1" data-pub-reveal>
                <div class="ed-kicker mb-3">{{ $isAr ? 'معرض مشاريع التخرج والبحث العلمي' : 'Capstone Exhibition & Research' }}</div>
                <h3 class="h2 fw-bold mb-3" style="color: var(--ed-ink);">{{ $isAr ? 'ابتكارات طلاب الهندسة والأبحاث المحكمة' : 'Student Prototypes & Applied Publications' }}</h3>
                <p class="small text-muted mb-4" style="line-height: 1.75;">
                    {{ $isAr ? 'يعرض طلاب السنة النهائية نماذجهم في الجسور المستدامة والطاقة النظيفة والروبوتات والأنظمة المدمجة ضمن المعرض السنوي للكلية.' : 'Senior engineering cohorts exhibit structural bridge prototypes, renewable microgrids, embedded systems, and robotics solutions at our annual campus capstone showcase.' }}
                </p>

                @if($research->isNotEmpty())
                    <div class="d-flex flex-column gap-3">
                        @foreach($research->take(2) as $paper)
                            <div class="p-3 rounded-3" style="background-color: var(--ed-stone); border-inline-start: 3px solid var(--pub-accent);">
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
                    <img src="{{ $expoPhoto }}" alt="{{ $isAr ? 'معرض مشاريع التخرج بكلية الهندسة' : 'MSA Engineering Capstone Graduation Exhibition' }}" loading="lazy">
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 6. ACCREDITATION & DUAL RECOGNITION EDITORIAL BAND --}}
@if($accreditations->isNotEmpty())
<section id="accreditation" class="ed-section ed-section-ink">
    <div class="container">
        <div class="row g-4 align-items-end mb-5" data-pub-reveal>
            <div class="col-lg-8">
                <div class="ed-kicker ed-kicker-light mb-3">{{ $isAr ? 'الاعتماد الأكاديمي والاعتراف الدولي' : 'Quality Assurance & International Recognition' }}</div>
                <h2 class="ed-h2 text-white mb-0">{{ $isAr ? 'اعتماد محلي وبريطاني يوثّق جودة التعليم الهندسي' : 'Benchmarking Engineering Education Against National & UK Standards' }}</h2>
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
                        <div class="small fw-semibold mb-3" style="color: var(--pub-accent);">{{ $acc->translated('body') }}</div>
                        <p class="small mb-0" style="color: #C7D4E5; line-height: 1.7;">{{ $acc->translated('summary') }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- 7. MAGAZINE EDITORIAL NEWSROOM & EVENTS --}}
<x-pub.news-editorial
    :faculty="$faculty"
    :news="$news"
    :events="$events"
    :leadPhoto="$expoPhoto"
/>

{{-- 8. ADMISSIONS CALL TO ACTION --}}
<x-pub.admissions-cta
    :faculty="$faculty"
    :title="$isAr ? 'صمّم مستقبلك الهندسي في جامعة MSA' : 'Begin Your Engineering Degree at MSA'"
    :subtitle="$isAr ? 'انضم إلى ستة تخصصات هندسية معتمدة تجمع بين المعامل التطبيقية ومعايير الجودة الوطنية والشراكة البريطانية.' : 'Join six accredited engineering disciplines uniting practical laboratories, NAQAAE quality assurance, and UK academic validation.'"
/>
@endsection
