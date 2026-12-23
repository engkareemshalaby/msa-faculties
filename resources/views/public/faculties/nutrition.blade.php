@extends('layouts.public-faculty')

@php
    $isAr = app()->getLocale() === 'ar';
    $facultyAccent = $faculty->secondary_color ?: '#BC9D85';
    $wellnessTracks = [
        ['code' => 'CLIN', 'en' => 'Clinical Nutrition & Dietetics', 'ar' => 'التغذية العلاجية والإكلينيكية'],
        ['code' => 'FOOD', 'en' => 'Food Technology & Safety', 'ar' => 'تكنولوجيا وسلامة الغذاء'],
        ['code' => 'SENS', 'en' => 'Sensory & Functional Foods', 'ar' => 'الأغذية الوظيفية والتحليل الحسي'],
        ['code' => 'PUB', 'en' => 'Community Nutrition & Health', 'ar' => 'تغذية المجتمع والصحة العامة'],
    ];
@endphp

@section('content')
{{-- 1. NUTRITION & FOOD TECHNOLOGY WELLNESS SCIENCE HERO --}}
<section class="pub-hero pub-nutrition-hero">
    @if($faculty->heroImageUrl())<img src="{{ $faculty->heroImageUrl() }}" alt="" class="pub-hero-photo-backdrop" aria-hidden="true">@endif
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-lg-6" data-reveal>
                <div class="pub-hero-eyebrow">
                    <span style="width:8px;height:8px;border-radius:99px;background:var(--pub-accent);"></span>
                    <span>{{ $isAr ? 'علوم التغذية العلاجية وسلامة الغذاء — MSA' : 'Clinical Nutrition & Food Science — MSA' }}</span>
                </div>

                <h1 class="pub-hero-title">
                    @if($isAr)
                        ابتكار <span style="color: #DFC3AA;">التغذية العلاجية</span> وتكنولوجيا الغذاء المستدام
                    @else
                        Pioneering <span style="color: #DFC3AA;">Clinical Nutrition</span> &amp; Sustainable Food Technology
                    @endif
                </h1>
                <p class="pub-hero-lead">{{ $faculty->translated('description') }}</p>

                <div class="d-flex flex-wrap gap-3">
                    <a href="#programs" class="pub-btn-gold"><span>{{ $isAr ? 'برامج التغذية والغذاء' : 'Explore Nutrition Degrees' }}</span><span>&rarr;</span></a>
                    <a href="#facilities" class="pub-btn-ghost-dark"><span>{{ $isAr ? 'معامل كيمياء الغذاء' : 'Food Innovation Labs' }}</span></a>
                </div>
            </div>

            <div class="col-lg-6 pub-3d-stage" data-reveal data-reveal-delay="120">
                <div class="pub-hero-3d-canvas" data-tilt-card data-tilt-max="5">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="pub-float-chip">
                            <span style="width:7px;height:7px;border-radius:99px;background:#DFC3AA;"></span>
                            <span>NFT // NUTRIENT &amp; FOOD LAB</span>
                        </span>
                        <span class="small font-monospace" style="color:#94A3B8;">B.Sc. · WELLNESS</span>
                    </div>

                    {{-- Bespoke Animated Cellular Nutrient Orbit & Botanical Grain SVG --}}
                    <div class="pub-hero-svg-frame">
                        <svg viewBox="0 0 560 210" class="w-100" style="height:auto;display:block;" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="MSA Nutrition and Food Technology Vector">
                            <g class="svg-spin-slow">
                                <circle cx="280" cy="102" r="58" stroke="#DFC3AA" stroke-width="1.6" stroke-dasharray="8 6"/>
                                <ellipse cx="280" cy="102" rx="92" ry="30" stroke="#E2A246" stroke-opacity="0.7" stroke-width="1.3"/>
                            </g>
                            <g class="svg-float">
                                {{-- Organic Leaf / Grain Geometry --}}
                                <path d="M280 56 C308 72, 314 118, 280 148 C246 118, 252 72, 280 56 Z" fill="rgba(188,157,133,0.22)" stroke="#DFC3AA" stroke-width="2" class="svg-draw"/>
                                <line x1="280" y1="58" x2="280" y2="148" stroke="#FFFFFF" stroke-opacity="0.6" stroke-width="1.3"/>
                            </g>
                            {{-- Left & Right Nutrient Spectrum Bars --}}
                            <g stroke="#DFC3AA" stroke-width="4" stroke-linecap="round" opacity="0.7">
                                <line x1="68" y1="138" x2="68" y2="86"/>
                                <line x1="90" y1="138" x2="90" y2="66"/>
                                <line x1="112" y1="138" x2="112" y2="96"/>
                                <line x1="134" y1="138" x2="134" y2="74"/>
                            </g>
                            <g stroke="#E2A246" stroke-width="4" stroke-linecap="round" opacity="0.7">
                                <line x1="426" y1="138" x2="426" y2="78"/>
                                <line x1="448" y1="138" x2="448" y2="98"/>
                                <line x1="470" y1="138" x2="470" y2="62"/>
                                <line x1="492" y1="138" x2="492" y2="88"/>
                            </g>
                            <circle cx="188" cy="102" r="5" fill="#DFC3AA" class="svg-pulse-node"/>
                            <circle cx="372" cy="102" r="5" fill="#E2A246" class="svg-pulse-node"/>
                            <text x="58" y="196" fill="#CBD5E1" font-size="10" font-family="monospace">DIETETICS</text>
                            <text x="228" y="196" fill="#DFC3AA" font-size="10" font-family="monospace">FOOD CHEMISTRY</text>
                            <text x="415" y="196" fill="#E2A246" font-size="10" font-family="monospace">FOOD SAFETY</text>
                        </svg>
                    </div>

                    <div class="row g-2">
                        @foreach($wellnessTracks as $wt)
                            <div class="col-6">
                                <div class="pub-index-row">
                                    <span class="small fw-semibold text-truncate">{{ $isAr ? $wt['ar'] : $wt['en'] }}</span>
                                    <span class="pub-code-pill">{{ $wt['code'] }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@include('public.partials.campus-showcase', [
    'title' => $isAr ? 'معامل كيمياء الغذاء والتغذية العلاجية والتحليل الحسي' : 'Food Chemistry, Clinical Dietetics & Sensory Labs',
])

{{-- 2. PROGRAMS & FOOD LABS --}}
<section id="programs" class="pub-section">
    <div class="container">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-7" data-reveal>
                <div class="pub-section-eyebrow">{{ $isAr ? 'البرامج الأكاديمية' : 'Degree Programs' }}</div>
                <h2 class="pub-section-title mb-4">{{ $isAr ? 'التغذية العلاجية وتكنولوجيا الغذاء' : 'Clinical Nutrition & Food Tech Degrees' }}</h2>
                <div class="row g-3">
                    @foreach($programs as $prog)
                        <div class="col-md-6">
                            <a href="{{ $faculty->publicUrl('programs/'.$prog->slug_en) }}" class="pub-program-card text-decoration-none" data-tilt-card data-tilt-max="5">
                                <div>
                                    <span class="pub-code-pill-light mb-2 d-inline-block">{{ $prog->code }}</span>
                                    <h3 class="h5 fw-bold mb-2" style="color: var(--pub-navy);">{{ $prog->translated('name') }}</h3>
                                    <p class="small text-muted mb-3">{{ $prog->translated('summary') }}</p>
                                </div>
                                <span class="small fw-semibold" style="color: var(--pub-navy);">{{ $isAr ? 'تفاصيل التخصص' : 'Program Details' }} &rarr;</span>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-5" id="facilities" data-reveal data-reveal-delay="120">
                <div class="pub-section-eyebrow">{{ $isAr ? 'المعامل والتطبيق' : 'Sensory & Chemistry Labs' }}</div>
                <h2 class="h4 fw-bold mb-4" style="color: var(--pub-navy);">{{ $isAr ? 'معامل كيمياء وتحليل الغذاء' : 'Food Science & Analysis Labs' }}</h2>
                @foreach($facilities as $lab)
                    <div class="pub-card p-4 mb-3 pub-accent-top-card">
                        <h3 class="h6 fw-bold mb-2" style="color: var(--pub-navy);">{{ $lab->translated('name') }}</h3>
                        <p class="small text-muted mb-2">{{ $lab->translated('equipment') ?: strip_tags((string) $lab->translated('description')) }}</p>
                        <div class="small fw-semibold" style="color: var(--pub-gold-deep);">{{ $lab->translated('location') }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

@include('public.partials.news-events-research')
@include('public.partials.faq-admissions', [
    'ctaTitle' => $isAr ? 'ابدأ رحلتك في علوم التغذية والغذاء بجامعة MSA' : 'Shape the Future of Nutrition at MSA',
])
@endsection
