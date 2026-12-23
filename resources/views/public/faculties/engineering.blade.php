@extends('layouts.public-faculty')

@php
    $isAr = app()->getLocale() === 'ar';
    $layout = $faculty->homepage_layout ?? [];
    $facultyAccent = $faculty->secondary_color ?: '#DCA127';
    $stats = $layout['stats'] ?? [
        ['value' => '6', 'label_en' => 'B.Sc. Engineering Majors', 'label_ar' => 'تخصصات هندسية معتمدة'],
        ['value' => '5 Yrs', 'label_en' => 'Honours Track', 'label_ar' => 'سنوات دراسية'],
        ['value' => '2', 'label_en' => 'Dual Degrees (EG + UK)', 'label_ar' => 'شهادتان (مصرية + بريطانية)'],
        ['value' => '1996', 'label_en' => 'Engineering Heritage', 'label_ar' => 'عراقة منذ'],
    ];
    $majorIcons = [
        'ASE' => '<path d="M3 21h18"/><path d="M6 21V9l6-5 6 5v12"/><path d="M9 21v-6h6v6"/><path d="M12 4V2"/>',
        'CES' => '<path d="M2 18h20"/><path d="M4 18V9c4 0 4 4 8 4s4-4 8-4v9"/><path d="M8 13v5"/><path d="M16 13v5"/>',
        'CSE' => '<rect x="5" y="5" width="14" height="14" rx="2"/><rect x="9" y="9" width="6" height="6"/><path d="M9 1v4M15 1v4M9 19v4M15 19v4M1 9h4M1 15h4M19 9h4M19 15h4"/>',
        'ECE' => '<path d="M4.9 19.1C1 15.2 1 8.8 4.9 4.9"/><path d="M7.8 16.2c-2.3-2.3-2.3-6.1 0-8.5"/><circle cx="12" cy="12" r="2"/><path d="M16.2 7.8c2.3 2.3 2.3 6.1 0 8.5"/><path d="M19.1 4.9C23 8.8 23 15.1 19.1 19"/>',
        'ISE' => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4"/>',
        'MSE' => '<path d="M12 2v4"/><path d="m6.8 15-3.5 2"/><path d="m20.7 17-3.5-2"/><circle cx="12" cy="12" r="4"/><path d="M12 16v6"/><path d="M8 22h8"/>',
    ];
    $journeySteps = [
        ['yr' => '01', 'title_en' => 'Unified Engineering Foundation', 'title_ar' => 'السنة الإعدادية الهندسية الموحدة', 'desc_en' => 'Build command over Engineering Mathematics, Physics, Mechanics, Technical Drafting, and Computing before selecting your specialization.', 'desc_ar' => 'تأسيس هندسي مشترك في الرياضيات والفيزياء والميكانيكا والرسم الهندسي والبرمجة قبل اختيار التخصص الدقيق.'],
        ['yr' => '02', 'title_en' => 'Declare Your Discipline (6 Majors)', 'title_ar' => 'اختيار التخصص الهندسي (6 تخصصات)', 'desc_en' => 'Transition into Architectural, Civil, Computer, Electrical Communication, Industrial, or Mechatronics Systems Engineering.', 'desc_ar' => 'الالتحاق بأحد الأقسام الستة: العمارة، المدني، نظم الحاسب، الاتصالات، النظم الصناعية، أو الميكاترونكس.'],
        ['yr' => '03', 'title_en' => 'Studio, Lab & Simulation Mastery', 'title_ar' => 'التطبيق العملي في المعامل والاستوديوهات', 'desc_en' => 'Design and test real prototypes in BIM studios, Robotics benches, 5G/VLSI labs, and structural materials facilities.', 'desc_ar' => 'تنفيذ نماذج حقيقية داخل استوديوهات BIM ومعامل الروبوتات والـ VLSI واختبار المواد الإنشائية.'],
        ['yr' => '04', 'title_en' => 'Industry Internship & Applied Research', 'title_ar' => 'التدريب الصناعي والبحث التطبيقي', 'desc_en' => 'Bridge campus engineering with corporate internships, competitions, and co-authored IEEE/international publications.', 'desc_ar' => 'الاندماج المبكر في سوق العمل عبر التدريب الصيفي الإلزامي والمسابقات الدولية والأبحاث المحكمة.'],
        ['yr' => '05', 'title_en' => 'Capstone & UK Dual-Degree Graduation', 'title_ar' => 'مشروع التخرج والشهادة البريطانية المزدوجة', 'desc_en' => 'Defend your graduation prototype before University of Greenwich external examiners and graduate with two accredited degrees.', 'desc_ar' => 'مناقشة مشروع التخرج أمام ممتحنين خارجيين من جامعة جرينتش والتخرج بشهادتين معتمدتين (مصرية وبريطانية).'],
    ];
@endphp

@section('content')
{{-- 1. ENGINEERING ARCHITECTURAL BLUEPRINT HERO --}}
<section class="pub-hero pub-blueprint">
    @if($faculty->heroImageUrl())<img src="{{ $faculty->heroImageUrl() }}" alt="" class="pub-hero-photo-backdrop" aria-hidden="true">@endif
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-lg-6" data-reveal>
                <div class="pub-hero-eyebrow">
                    <span style="width:8px;height:8px;border-radius:99px;background:var(--pub-accent);flex-shrink:0;"></span>
                    <span>{{ $isAr ? 'معتمدة من جامعة جرينتش — المملكة المتحدة' : 'Dual-Validated by University of Greenwich, UK' }}</span>
                </div>

                <h1 class="pub-hero-title">
                    @if($isAr)
                        نصمم <span style="color: var(--pub-accent);">البنية التحتية</span> والأنظمة الذكية لمستقبل مستدام
                    @else
                        Engineering <span style="color: var(--pub-accent);">Precision</span>, Intelligent Systems &amp; Sustainable Cities
                    @endif
                </h1>
                <p class="pub-hero-lead">{{ $faculty->translated('description') }}</p>

                <div class="d-flex flex-wrap gap-3">
                    <a href="#programs" class="pub-btn-gold"><span>{{ $isAr ? 'استكشف التخصصات الستة' : 'Explore 6 B.Sc. Majors' }}</span><span>&rarr;</span></a>
                    <a href="#journey" class="pub-btn-ghost-dark"><span>{{ $isAr ? 'رحلة السنوات الخمس' : '5-Year Curriculum Story' }}</span></a>
                </div>
            </div>

            <div class="col-lg-6 pub-3d-stage" data-reveal data-reveal-delay="120">
                <div class="pub-hero-3d-canvas" data-tilt-card data-tilt-max="5">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="pub-float-chip">
                            <span style="width:7px;height:7px;border-radius:99px;background:var(--pub-accent);"></span>
                            <span>ENG // ARCHITECTURAL BLUEPRINT</span>
                        </span>
                        <span class="small font-monospace" style="color:#94A3B8;">30.0131° N, 30.9718° E</span>
                    </div>

                    <div class="pub-hero-svg-frame">
                        <svg viewBox="0 0 560 215" class="w-100" style="height:auto;display:block;" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="MSA Engineering Architectural Blueprint">
                            <line x1="20" y1="185" x2="540" y2="185" stroke="{{ $facultyAccent }}" stroke-opacity="0.38" stroke-dasharray="4 4"/>
                            <line x1="280" y1="12" x2="280" y2="205" stroke="{{ $facultyAccent }}" stroke-opacity="0.22" stroke-dasharray="3 5"/>
                            <g class="svg-float">
                                <polygon points="105,46 155,70 155,172 105,148" fill="rgba(220,161,39,0.16)" stroke="{{ $facultyAccent }}" stroke-width="1.6" class="svg-draw"/>
                                <polygon points="105,46 55,70 55,172 105,148" fill="rgba(255,255,255,0.06)" stroke="#FFFFFF" stroke-width="1.3" class="svg-draw"/>
                                <polygon points="105,46 155,70 105,94 55,70" fill="rgba(226,162,70,0.22)" stroke="{{ $facultyAccent }}" stroke-width="1.4"/>
                                <line x1="55" y1="104" x2="105" y2="128" stroke="rgba(255,255,255,0.45)" stroke-width="1"/>
                                <line x1="155" y1="104" x2="105" y2="128" stroke="{{ $facultyAccent }}" stroke-opacity="0.6" stroke-width="1"/>
                                <line x1="55" y1="138" x2="105" y2="162" stroke="rgba(255,255,255,0.45)" stroke-width="1"/>
                                <line x1="155" y1="138" x2="105" y2="162" stroke="{{ $facultyAccent }}" stroke-opacity="0.6" stroke-width="1"/>
                            </g>
                            <g class="svg-spin-slow">
                                <circle cx="280" cy="108" r="42" stroke="{{ $facultyAccent }}" stroke-width="1.8" stroke-dasharray="8 6"/>
                                <circle cx="280" cy="108" r="28" stroke="rgba(255,255,255,0.65)" stroke-width="1.4"/>
                                <circle cx="280" cy="108" r="9" fill="{{ $facultyAccent }}"/>
                            </g>
                            <g class="svg-spin-reverse">
                                <circle cx="342" cy="64" r="20" stroke="#E2A246" stroke-width="1.5" stroke-dasharray="5 4"/>
                                <circle cx="342" cy="64" r="6" stroke="#FFFFFF" stroke-width="1.4"/>
                            </g>
                            <g>
                                <rect x="415" y="72" width="66" height="66" rx="10" fill="rgba(220,161,39,0.14)" stroke="{{ $facultyAccent }}" stroke-width="1.6" class="svg-draw"/>
                                <rect x="431" y="88" width="34" height="34" rx="5" stroke="#FFFFFF" stroke-width="1.3"/>
                                <path d="M358 108 H415 M481 95 H522 M481 118 H515 M448 72 V42 M448 138 V168" stroke="{{ $facultyAccent }}" stroke-width="1.4" class="svg-draw"/>
                                <circle cx="105" cy="46" r="4" fill="{{ $facultyAccent }}" class="svg-pulse-node"/>
                                <circle cx="448" cy="42" r="4" fill="#FFFFFF" class="svg-pulse-node"/>
                                <circle cx="522" cy="95" r="4" fill="{{ $facultyAccent }}" class="svg-pulse-node"/>
                            </g>
                            <text x="64" y="203" fill="#CBD5E1" font-size="10" font-family="monospace">ASE · CES</text>
                            <text x="248" y="203" fill="{{ $facultyAccent }}" font-size="10" font-family="monospace">MSE · ISE</text>
                            <text x="422" y="203" fill="#CBD5E1" font-size="10" font-family="monospace">CSE · ECE</text>
                        </svg>
                    </div>

                    <div class="row g-2">
                        @foreach($programs->take(6) as $prog)
                            <div class="col-6">
                                <a href="{{ $faculty->publicUrl('programs/'.$prog->slug_en) }}" class="pub-index-row">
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

@include('public.partials.campus-showcase', [
    'title' => $isAr ? 'استوديوهات التصميم المعماري ومعامل الروبوتات والابتكار' : 'Architectural Studios, Robotics & Engineering Innovation Labs',
])

{{-- 3. FILTERABLE 6-MAJOR ENGINEERING EXPLORER --}}
<section id="programs" class="pub-section">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4" data-reveal>
            <div>
                <div class="pub-section-eyebrow">{{ $isAr ? 'التخصصات الهندسية' : 'Engineering Disciplines' }}</div>
                <h2 class="pub-section-title">{{ $isAr ? 'ستة تخصصات هندسية معتمدة لمدة 5 سنوات' : 'Six 5-Year B.Sc. Engineering Majors' }}</h2>
                <p class="pub-section-sub mb-0">{{ $isAr ? 'سنة إعدادية موحدة يعقبها تخصص دقيق وشهادة مزدوجة من مصر وجامعة جرينتش.' : 'Unified foundation year followed by specialized honours engineering validated by the University of Greenwich.' }}</p>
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
                    <a href="{{ $faculty->publicUrl('programs/'.$prog->slug_en) }}" class="pub-program-card text-decoration-none" data-tilt-card data-tilt-max="6">
                        <div>
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span class="pub-major-icon">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">{!! $majorIcons[$prog->code] ?? $majorIcons['MSE'] !!}</svg>
                                </span>
                                <span class="pub-code-pill-light">{{ $prog->code }} &middot; {{ $prog->duration_years }} {{ $isAr ? 'سنوات' : 'Yrs' }}</span>
                            </div>
                            <h3 class="h5 fw-bold mb-2" style="color: var(--pub-navy);">{{ $prog->translated('name') }}</h3>
                            <p class="small text-muted mb-3">{{ $prog->translated('summary') }}</p>
                        </div>
                        <div class="pt-3 border-top d-flex justify-content-between align-items-center small">
                            <span class="text-muted">{{ $prog->credit_hours ? $prog->credit_hours.' '.($isAr ? 'ساعة معتمدة' : 'Credits') : 'B.Sc. (Hons)' }}</span>
                            <span class="fw-semibold" style="color: var(--pub-navy);">{{ $isAr ? 'تفاصيل التخصص' : 'Program Details' }} &rarr;</span>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 4. 5-YEAR ENGINEERING SCROLL STORYTELLING --}}
<section id="journey" class="pub-section border-top border-bottom" style="background-color: var(--pub-surface-soft);">
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-start">
            <div class="col-lg-5 sticky-lg-top" style="top: 100px;" data-reveal>
                <div class="pub-section-eyebrow">{{ $isAr ? 'قصة التميز الهندسي' : 'Curriculum Storytelling' }}</div>
                <h2 class="pub-section-title">{{ $isAr ? 'من السنة الإعدادية إلى مهندس معتمد دوليًا' : 'From Freshman Blueprint to Dual-Degree Engineer' }}</h2>
                <p class="pub-section-sub mb-4">{{ $isAr ? 'مسار دراسي متدرج لمدة 5 سنوات يجمع التصميم المعملي والمحاكاة والتدريب الصناعي ومشروع التخرج المقيّم بريطانيًا.' : 'A 5-year honours pathway uniting mathematical rigor, studio prototyping, corporate internships, and UK-examined capstone design.' }}</p>
                <div class="p-4 rounded-4 pub-blueprint text-white border border-warning-subtle">
                    <div class="small text-uppercase fw-semibold mb-1" style="color: var(--pub-accent);">{{ $isAr ? 'الشهادة المزدوجة' : 'Dual Validation' }}</div>
                    <div class="fw-bold mb-2">{{ $isAr ? 'مصر + المملكة المتحدة' : 'Egypt + United Kingdom' }}</div>
                    <p class="small mb-0" style="color: #CBD5E1;">{{ $isAr ? 'قيد فوري بنقابة المهندسين المصرية وشهادة بريطانية معتمدة من جامعة جرينتش.' : 'Immediate Egyptian Engineers Syndicate registration alongside University of Greenwich UK honours.' }}</p>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="pub-story-track">
                    @foreach($journeySteps as $idx => $step)
                        <div class="pub-story-step" data-tilt-card data-tilt-max="3" data-reveal data-reveal-delay="{{ $idx * 70 }}">
                            <span class="pub-story-marker">{{ $step['yr'] }}</span>
                            <div class="small font-monospace fw-bold mb-1" style="color: var(--pub-gold-deep);">{{ $isAr ? 'السنة '.$step['yr'] : 'YEAR '.$step['yr'] }}</div>
                            <h3 class="h6 fw-bold mb-1" style="color: var(--pub-navy);">{{ $isAr ? $step['title_ar'] : $step['title_en'] }}</h3>
                            <p class="small text-muted mb-0">{{ $isAr ? $step['desc_ar'] : $step['desc_en'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 5. LABORATORIES & STUDIOS --}}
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
                            <span class="pub-code-pill-light">{{ $lab->department?->code ?? 'ENG' }} LAB</span>
                            @if($lab->capacity)<span class="small text-muted">{{ $isAr ? 'السعة:' : 'Capacity:' }} <strong>{{ $lab->capacity }}</strong></span>@endif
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

{{-- 6. ACCREDITATION BAND --}}
@if($accreditations->isNotEmpty())
<section id="accreditation" class="pub-section pub-blueprint text-white">
    <div class="container">
        <div class="mb-5" data-reveal>
            <div class="pub-section-eyebrow" style="color: var(--pub-accent);">{{ $isAr ? 'الاعتماد المحلي والدولي' : 'National & International Recognition' }}</div>
            <h2 class="pub-section-title text-white">{{ $isAr ? 'اعتماد أكاديمي مزدوج يفتح آفاق العالم' : 'Globally Benchmarked Quality & Dual Degrees' }}</h2>
        </div>
        <div class="row g-4 pub-3d-stage">
            @foreach($accreditations as $idx => $acc)
                <div class="col-lg-4" data-reveal data-reveal-delay="{{ $idx * 90 }}">
                    <div class="pub-dark-card" data-tilt-card data-tilt-max="5">
                        <div class="mb-3"><span class="pub-code-pill">{{ $acc->certificate_number ?: 'ACCREDITED' }}</span></div>
                        <h3 class="h5 fw-bold text-white mb-2">{{ $acc->translated('title') }}</h3>
                        <div class="small fw-semibold mb-2" style="color: var(--pub-accent);">{{ $acc->translated('body') }}</div>
                        <p class="small mb-0" style="color: #B8C6DA;">{{ $acc->translated('summary') }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@include('public.partials.news-events-research')
@include('public.partials.faq-admissions', [
    'ctaTitle' => $isAr ? 'صمّم مستقبلك الهندسي في جامعة MSA' : 'Build Your Engineering Future at MSA',
    'ctaDesc' => $isAr ? 'احجز جولة داخل المعامل الهندسية أو تواصل مع مكتب القبول للتعرف على شروط الالتحاق والشهادة البريطانية المزدوجة.' : 'Schedule a guided tour of our engineering studios and laboratories, or speak with an admissions advisor about UK dual-degree pathways.',
])
@endsection
