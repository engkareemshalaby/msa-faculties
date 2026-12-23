@extends('layouts.public-faculty')

@php
    $isAr = app()->getLocale() === 'ar';
    $layout = $faculty->homepage_layout ?? [];
    $scene3d = $layout['scene_3d'] ?? 'engineering_robotics';

    $resolveAsset = fn (?string $p) => $p ? (str_starts_with($p, 'images/') ? asset($p) : \Illuminate\Support\Facades\Storage::disk('public')->url($p)) : null;

    $configuredGallery = collect($layout['gallery_images'] ?? [])
        ->filter(fn ($p) => is_string($p) && $p !== '')
        ->map($resolveAsset)
        ->values()
        ->all();

    $heroPhoto = $faculty->heroImageUrl() ?? asset('images/faculties/engineering.webp');

    // Distinct non-repeating imagery per section
    $journeyPhotos = collect($layout['journey_images'] ?? $configuredGallery)
        ->filter(fn ($p) => is_string($p) && $p !== '')
        ->map($resolveAsset)
        ->unique()
        ->values()
        ->all();
    if (empty($journeyPhotos)) {
        $journeyPhotos = [$heroPhoto];
    }

    $labPhoto = $resolveAsset($layout['lab_showcase_image'] ?? null)
        ?? ($faculty->slug === 'engineering' && is_file(public_path('images/faculties/engineering-studio.webp'))
            ? asset('images/faculties/engineering-studio.webp')
            : ($configuredGallery[1] ?? $heroPhoto));

    $storyPhoto = $resolveAsset($layout['story_image'] ?? null)
        ?? (in_array($faculty->slug, ['engineering', 'cs', 'pharmacy', 'biotechnology', 'nutrition'], true) && is_file(public_path('images/faculties/official/msa-greenwich-graduates.webp'))
            ? asset('images/faculties/official/msa-greenwich-graduates.webp')
            : ($configuredGallery[2] ?? $configuredGallery[1] ?? $heroPhoto));

    $newsPool = collect($layout['news_images'] ?? $configuredGallery)
        ->filter(fn ($p) => is_string($p) && $p !== '')
        ->map($resolveAsset)
        ->unique()
        ->values()
        ->all();

    // Verified official partner & accreditation logos
    $isGreenwich = in_array($faculty->slug, ['engineering', 'cs', 'pharmacy', 'biotechnology', 'nutrition', 'management'], true);
    $isBedfordshire = in_array($faculty->slug, ['physical-therapy', 'arts-design', 'mass-communication', 'languages'], true);
    $partnerBadges = [];
    if ($isGreenwich && is_file(public_path('images/branding/partners/university-of-greenwich.webp'))) {
        $partnerBadges[] = [
            'logo' => asset('images/branding/partners/university-of-greenwich.webp'),
            'name' => 'University of Greenwich (UK)',
            'note_en' => 'UK Dual-Degree Academic Validation Partner',
            'note_ar' => 'الشريك الأكاديمي البريطاني لاعتماد الشهادة المزدوجة',
        ];
    }
    if ($isBedfordshire && is_file(public_path('images/branding/partners/university-of-bedfordshire.webp'))) {
        $partnerBadges[] = [
            'logo' => asset('images/branding/partners/university-of-bedfordshire.webp'),
            'name' => 'University of Bedfordshire (UK)',
            'note_en' => 'UK Dual-Degree Academic Validation Partner',
            'note_ar' => 'الشريك الأكاديمي البريطاني لاعتماد الشهادة المزدوجة',
        ];
    }
    if ($faculty->slug === 'engineering' && is_file(public_path('images/branding/partners/federation-arab-engineers.webp'))) {
        $partnerBadges[] = [
            'logo' => asset('images/branding/partners/federation-arab-engineers.webp'),
            'name' => $isAr ? 'اتحاد المهندسين العرب (2026)' : 'Federation of Arab Engineers (2026)',
            'note_en' => 'Regional Engineering Program Accreditation',
            'note_ar' => 'اعتماد البرامج الهندسية على مستوى الوطن العربي',
        ];
    }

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
        ['yr' => '01', 'title_en' => 'Core Disciplinary Foundations', 'title_ar' => 'التأسيس الأكاديمي والعلمي', 'desc_en' => 'Build command over essential theory, scientific methods, and modern digital tools inside '.$faculty->name_en.'.', 'desc_ar' => 'بناء أساس علمي ومعرفي راسخ في مبادئ التخصص والأدوات الرقمية الحديثة داخل '.$faculty->name_ar.'.'],
        ['yr' => '02', 'title_en' => 'Specialized Tracks & Applied Labs', 'title_ar' => 'التخصص الدقيق والمعامل التخصصية', 'desc_en' => 'Translate concepts into hands-on laboratory experiments, clinical or studio practice, and collaborative projects.', 'desc_ar' => 'تحويل النظريات إلى تطبيق عملي داخل المعامل والاستوديوهات والعيادات التخصصية والمشروعات الجماعية.'],
        ['yr' => '03', 'title_en' => 'Field Training & Applied Research', 'title_ar' => 'التدريب الميداني والبحث التطبيقي', 'desc_en' => 'Connect classroom rigor with field placements, industry workshops, and faculty-mentored research.', 'desc_ar' => 'ربط الدراسة بسوق العمل عبر التدريب الميداني المعتمد وورش العمل والأبحاث التطبيقية.'],
        ['yr' => '04', 'title_en' => 'Graduation Capstone & Career Launch', 'title_ar' => 'مشروع التخرج والانطلاق المهني', 'desc_en' => 'Present an externally benchmarked graduation project or portfolio aligned with Egyptian and international quality standards.', 'desc_ar' => 'مناقشة مشروع التخرج وفق المعايير الوطنية والدولية للانطلاق نحو سوق العمل أو الدراسات العليا.'],
    ];
@endphp

@section('content')
{{-- 1. FULL-VIEWPORT IMMERSIVE HERO WITH INTEGRATED MEANINGFUL 3D SCENE --}}
<section class="ed-hero-immersive">
    @if($heroPhoto)
        <img src="{{ $heroPhoto }}" alt="" class="ed-hero-bg-photo" aria-hidden="true" loading="eager">
    @endif
    <div class="ed-hero-bg-scrim" aria-hidden="true"></div>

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
            <div class="col-lg-7 col-xl-6">
                <div class="ed-kicker ed-kicker-light mb-4">{{ $partnerLabel }}</div>

                <h1 class="ed-display-hero mb-4">
                    @if($isAr)
                        {!! str_replace(e($highlightAr), '<span class="ed-hero-accent-mark">'.e($highlightAr).'</span>', e($headlineAr)) !!}
                    @else
                        {!! str_replace(e($highlightEn), '<span class="ed-hero-accent-mark">'.e($highlightEn).'</span>', e($headlineEn)) !!}
                    @endif
                </h1>

                <p class="ed-body-copy-light fs-5 mb-5" style="max-width: 52ch;">
                    {{ $faculty->translated('description') }}
                </p>

                <div class="d-flex flex-wrap align-items-center gap-3">
                    <a href="#programs" class="ed-btn-accent">
                        <span>{{ $isAr ? 'استكشف البرامج الأكاديمية' : 'Explore Degree Programs' }}</span>
                        <span>&rarr;</span>
                    </a>
                    <a href="{{ $faculty->publicUrl('about') }}" class="ed-btn-outline ed-btn-outline-light">
                        <span>{{ $isAr ? 'عن الكلية والاعتماد' : 'About & Accreditation' }}</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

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
            <a href="#programs" class="text-white text-decoration-none d-inline-flex align-items-center gap-2 fw-medium">
                <span>{{ $isAr ? 'تصفح التخصصات' : 'Scroll to Explore' }}</span>
                <span style="color: var(--pub-accent);">&darr;</span>
            </a>
        </div>
    </div>
</section>

{{-- 2. FULL-WIDTH VERIFIED INSTITUTIONAL METRICS STRIP --}}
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

{{-- 3. INTERACTIVE ACADEMIC PROGRAMS EXPLORER (Distinct Official Per-Program Photos) --}}
@php
    $explorerPrograms = $programs->where('degree_type', 'bachelor')->values();
    if ($explorerPrograms->isEmpty()) {
        $explorerPrograms = $programs;
    }
    $hasPostgraduate = $programs->where('degree_type', '!=', 'bachelor')->isNotEmpty();
@endphp
<x-pub.program-explorer
    :faculty="$faculty"
    :programs="$explorerPrograms"
    :eyebrow="$isAr ? 'استكشاف البرامج التفاعلي' : 'Interactive Program Explorer'"
    :heading="$isAr ? 'اختر تخصصك داخل '.$faculty->translated('name') : 'Discover Your Path in '.$faculty->translated('name')"
    :lead="$isAr ? 'اختر أي تخصص لمعاينة تفاصيله وصورته ومدة الدراسة والانتقال إلى خطته الأكاديمية الكاملة.' : 'Select any degree program to inspect its curriculum focus, studio photography, and career pathways.'"
    :photoPool="$journeyPhotos"
/>
@if($hasPostgraduate)
    <div class="bg-white pb-5">
        <div class="container-ed">
            <div class="p-4 rounded-4 d-flex flex-wrap align-items-center justify-content-between gap-3" style="background: var(--ed-ivory); border: 1px solid var(--ed-line); border-inline-start: 4px solid var(--pub-accent);">
                <div>
                    <span class="ed-tag mb-1">{{ $isAr ? 'الدراسات العليا' : 'Postgraduate Studies' }}</span>
                    <div class="fw-bold mt-1" style="color: var(--ed-ink);">
                        {{ $isAr ? 'مسارات الدبلوم الأساسي والمتقدم وماجستير العلوم متاحة أيضًا' : 'Postgraduate Diplomas (FDES / ADES) & Master of Sciences (MSc) Pathways Available' }}
                    </div>
                </div>
                <a href="{{ $faculty->publicUrl('programs') }}#postgraduate" class="ed-btn-outline py-2 px-4 small">
                    {{ $isAr ? 'استعرض مسارات الدراسات العليا' : 'View Postgraduate Pathways' }} &rarr;
                </a>
            </div>
        </div>
    </div>
@endif

{{-- 4. SCROLL-DRIVEN STUDENT JOURNEY TIMELINE (Sticky Cross-Fading Photography + Live Progress Rail) --}}
<section id="journey" class="ed-section ed-section-ivory border-top border-bottom" data-pub-journey>
    <div class="container-ed">
        <div class="row g-4 g-lg-5 align-items-start">
            <div class="col-lg-5 sticky-lg-top" style="top: 96px;" data-pub-reveal>
                <div class="ed-kicker mb-3">{{ $isAr ? 'الرحلة الأكاديمية خطوة بخطوة' : 'Scroll-Driven Student Journey' }}</div>
                <h2 class="ed-h2 mb-3">{{ $isAr ? 'من التأسيس العلمي إلى التميز المهني' : 'From First-Year Foundations to Capstone Mastery' }}</h2>
                <p class="ed-body-copy mb-4">
                    {{ $isAr ? 'تابع تطور تجربتك الدراسية عامًا بعد عام داخل القاعات والمعامل والمشروعات الميدانية حتى مناقشة مشروع التخرج.' : 'Follow how your academic experience evolves year by year across studios, laboratories, field training, and capstone mastery.' }}
                </p>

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
                            <p class="ed-body-copy mb-0">{{ $isAr ? $step['desc_ar'] : $step['desc_en'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 5. ALTERNATING LABORATORIES & DISTINCTIVE GRADUATE / STUDENT SUCCESS STORY --}}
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

        {{-- Row 1: Alternating Laboratories Showcase (Unique Lab Photo) --}}
        <div class="row g-4 g-lg-5 align-items-center mb-5">
            <div class="col-lg-7">
                <div class="ed-photo-frame" style="aspect-ratio: 16/10;" data-pub-img-reveal>
                    <img src="{{ $labPhoto }}" alt="{{ $faculty->translated('name') }} Laboratories" loading="lazy">
                </div>
            </div>
            <div class="col-lg-5" data-pub-stagger>
                @forelse($facilities->take(4) as $lab)
                    <div class="py-3 border-bottom" data-pub-stagger-item>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="ed-tag">{{ $lab->department?->code ?? $faculty->code }}</span>
                            @if($lab->capacity)<span class="small fw-semibold" style="color: var(--ed-muted);">{{ $isAr ? 'السعة:' : 'Capacity:' }} {{ $lab->capacity }}</span>@endif
                        </div>
                        <h3 class="h5 fw-bold mb-1" style="color: var(--ed-ink);">{{ $lab->translated('name') }}</h3>
                        @if($lab->translated('equipment') || strip_tags((string) $lab->translated('description')))
                            <p class="ed-body-copy small mb-1">{{ $lab->translated('equipment') ?: strip_tags((string) $lab->translated('description')) }}</p>
                        @endif
                        @if($lab->translated('location'))
                            <div class="small fw-bold" style="color: var(--ed-ink);">{{ $lab->translated('location') }}</div>
                        @endif
                    </div>
                @empty
                    <div class="p-4 rounded-4 border" style="background: var(--ed-ivory); border-top: 3px solid var(--pub-accent) !important;">
                        <div class="ed-kicker mb-2">{{ $isAr ? 'بيئة التعلم والتطبيق' : 'Applied Learning Environment' }}</div>
                        <p class="ed-body-copy mb-3">{{ $faculty->translated('description') }}</p>
                        <a href="{{ $faculty->publicUrl('about') }}#documents" class="ed-btn-outline py-2 px-3 small">
                            {{ $isAr ? 'الأدلة والوثائق الرسمية' : 'Official Handbooks & Documents' }} &rarr;
                        </a>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Row 2: Distinctive Student Capstone & Graduate Success Story Showcase --}}
        <div class="row g-4 g-lg-5 align-items-center pt-5 border-top">
            <div class="col-lg-5 order-2 order-lg-1" data-pub-reveal>
                <div class="ed-kicker mb-3">{{ $isAr ? 'قصص نجاح الخريجين ومشاريع التخرج' : 'Graduate Success & Student Showcase' }}</div>
                <h3 class="ed-h2 fs-1 mb-3">
                    {{ $isGreenwich
                        ? ($isAr ? 'من حرم جامعة MSA إلى التخرج والتميز الدولي في لندن' : 'From MSA Campus Laboratories to Global Recognition in London')
                        : ($isAr ? 'ابتكارات طلاب الكلية ومشاريع التخرج التطبيقية' : 'Capstone Prototypes & Graduate Impact') }}
                </h3>
                <p class="ed-body-copy mb-4">
                    {{ $isGreenwich
                        ? ($isAr ? 'يمثّل خريجو جامعة MSA قصة نجاح دولية مستمرة؛ حيث تجمع مشاريع التخرج والأبحاث التطبيقية بين معايير الجودة المصرية واعتماد جامعة جرينتش البريطانية.' : 'MSA graduates carry forward a legacy of applied engineering, computing, and scientific excellence—combining Egyptian academic rigor with University of Greenwich UK honours.')
                        : ($isAr ? 'يعرض طلاب السنة النهائية سنويًا مشروعات تطبيقية وأبحاثًا إكلينيكية وإبداعية تعكس جاهزيتهم لسوق العمل الإقليمي والدولي.' : 'Senior cohorts showcase working clinical, creative, and technical capstones demonstrating immediate readiness for regional and international careers.') }}
                </p>

                @if($research->isNotEmpty())
                    <div class="d-flex flex-column gap-3 mb-4">
                        @foreach($research->take(2) as $paper)
                            <div class="p-3 rounded-3" style="background-color: var(--ed-ivory); border-inline-start: 3px solid var(--pub-accent);">
                                <div class="small font-monospace fw-bold mb-1" style="color: var(--ed-ink);">{{ $paper->publication_year }} @if($paper->doi) &middot; {{ $paper->doi }} @endif</div>
                                <div class="fw-bold mb-1" style="color: var(--ed-ink); font-size: 0.94rem;">{{ $paper->translated('title') }}</div>
                                <div class="small" style="color: var(--ed-muted);">{{ $paper->translated('authors') }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ $faculty->publicUrl('research') }}" class="ed-btn-outline">
                        <span>{{ $isAr ? 'الأبحاث ومشاريع التخرج' : 'Explore Research & Projects' }}</span>
                        <span>&rarr;</span>
                    </a>
                    <a href="{{ $faculty->publicUrl('staff') }}" class="ed-btn-outline">
                        <span>{{ $isAr ? 'هيئة التدريس والقيادة' : 'Meet Faculty & Leadership' }}</span>
                    </a>
                </div>
            </div>
            <div class="col-lg-7 order-1 order-lg-2">
                <div class="ed-photo-frame" style="aspect-ratio: 16/10;" data-pub-img-reveal>
                    <img src="{{ $storyPhoto }}" alt="{{ $isAr ? 'خريجو ومشاريع طلاب جامعة MSA' : 'MSA University Graduates and Student Showcase' }}" loading="lazy">
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 6. VERIFIED ACCREDITATION & PARTNERSHIP LOGOS BAND --}}
@if($accreditations->isNotEmpty())
<section id="accreditation" class="ed-section ed-section-ink">
    <div class="container-ed">
        <div class="row g-4 align-items-end mb-4" data-pub-reveal>
            <div class="col-lg-8">
                <div class="ed-kicker ed-kicker-light mb-3">{{ $isAr ? 'الشراكات الدولية والاعتماد الأكاديمي' : 'Verified Partnerships & Accreditation' }}</div>
                <h2 class="ed-h2 text-white mb-0">{{ $isAr ? 'جودة أكاديمية موثّقة بشهادات وشراكات رسمية' : 'Recognized Nationally & Validated Internationally' }}</h2>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ $faculty->publicUrl('about') }}#accreditation" class="ed-btn-outline ed-btn-outline-light">
                    {{ $isAr ? 'شهادات ووثائق الاعتماد' : 'Official Certificates Dossier' }} &rarr;
                </a>
            </div>
        </div>

        {{-- Verified Partner & Accreditation Logos Strip --}}
        @if(!empty($partnerBadges))
            <div class="row g-3 mb-5" data-pub-reveal>
                @foreach($partnerBadges as $pb)
                    <div class="col-md-6 col-lg-5">
                        <div class="p-3 rounded-4 d-flex align-items-center gap-3 h-100" style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.14);">
                            <div class="ed-partner-logo-box flex-shrink-0">
                                <img src="{{ $pb['logo'] }}" alt="{{ $pb['name'] }}" loading="lazy">
                            </div>
                            <div>
                                <div class="fw-bold text-white">{{ $pb['name'] }}</div>
                                <div class="small" style="color: #E2E8F0;">{{ $isAr ? $pb['note_ar'] : $pb['note_en'] }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="row g-4" data-pub-stagger>
            @php($accColClass = $accreditations->count() === 4 ? 'col-md-6 col-xl-3' : 'col-lg-4')
            @foreach($accreditations as $acc)
                <div class="{{ $accColClass }}" data-pub-stagger-item>
                    <div class="p-4 h-100 rounded-4" style="background: rgba(255,255,255,0.045); border: 1px solid rgba(255,255,255,0.13); border-top: 3px solid var(--pub-accent);">
                        <div class="mb-3"><span class="ed-tag">{{ $acc->certificate_number ?: 'ACCREDITED' }}</span></div>
                        <h3 class="h5 fw-bold text-white mb-2">{{ $acc->translated('title') }}</h3>
                        <div class="small fw-semibold mb-3" style="color: var(--ed-gold);">{{ $acc->translated('body') }}</div>
                        <p class="ed-body-copy-light small mb-0">{{ $acc->translated('summary') }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- 7. DIGITAL MAGAZINE NEWSROOM & EVENTS (Distinct Non-Repeating Photography) --}}
<x-pub.news-editorial
    :faculty="$faculty"
    :news="$news"
    :events="$events"
    :photoPool="$newsPool"
/>

{{-- 8. ADMISSIONS CALL TO ACTION --}}
<x-pub.admissions-cta :faculty="$faculty" />
@endsection
