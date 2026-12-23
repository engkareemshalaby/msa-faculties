@extends('layouts.public-faculty')

@php
    $isAr = app()->getLocale() === 'ar';
    $facultyAccent = $faculty->secondary_color ?: '#AB4C9D';
    $studios = [
        ['code' => 'GRA', 'en' => 'Graphic Design & Media Arts', 'ar' => 'التصميم الجرافيكي وفنون الميديا'],
        ['code' => 'INT', 'en' => 'Interior & Spatial Architecture', 'ar' => 'التصميم الداخلي والعمارة الداخلية'],
        ['code' => 'FASH', 'en' => 'Fashion & Textile Design', 'ar' => 'تصميم الأزياء والمنسوجات'],
        ['code' => 'CINE', 'en' => 'Cinema, Theatre & Animation', 'ar' => 'السينما والمسرح والرسوم المتحركة'],
    ];
@endphp

@section('content')
{{-- 1. ARTS & DESIGN AVANT-GARDE ATELIER GALLERY HERO --}}
<section class="pub-hero pub-arts-atelier">
    @if($faculty->heroImageUrl())<img src="{{ $faculty->heroImageUrl() }}" alt="" class="pub-hero-photo-backdrop" aria-hidden="true">@endif
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-lg-6" data-reveal>
                <div class="pub-hero-eyebrow">
                    <span style="width:8px;height:8px;border-radius:99px;background:#E879F9;"></span>
                    <span>{{ $isAr ? 'بشهادة مزدوجة من جامعة بيدفوردشير — المملكة المتحدة' : 'B.A. (Hons) · University of Bedfordshire, UK' }}</span>
                </div>

                <h1 class="pub-hero-title">
                    @if($isAr)
                        مساحة <span style="color: #F0ABFC;">الإبداع البصري</span> والتصميم المعاصر بمعايير عالمية
                    @else
                        Where <span style="color: #F0ABFC;">Visual Craft</span> Meets Contemporary Studio Design
                    @endif
                </h1>
                <p class="pub-hero-lead">{{ $faculty->translated('description') }}</p>

                <div class="d-flex flex-wrap gap-3">
                    <a href="#programs" class="pub-btn-gold"><span>{{ $isAr ? 'تخصصات الفنون والتصميم' : 'Explore Studio Degrees' }}</span><span>&rarr;</span></a>
                    <a href="#studios" class="pub-btn-ghost-dark"><span>{{ $isAr ? 'استوديوهات الكلية' : 'Creative Ateliers' }}</span></a>
                </div>
            </div>

            <div class="col-lg-6 pub-3d-stage" data-reveal data-reveal-delay="120">
                <div class="pub-hero-3d-canvas" data-tilt-card data-tilt-max="6">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="pub-float-chip">
                            <span style="width:7px;height:7px;border-radius:99px;background:#F0ABFC;"></span>
                            <span>ART // GOLDEN RATIO ATELIER</span>
                        </span>
                        <span class="small font-monospace" style="color:#94A3B8;">φ = 1.618 · UK BA</span>
                    </div>

                    {{-- Bespoke Animated Golden Ratio Spiral + Studio Prism SVG --}}
                    <div class="pub-hero-svg-frame">
                        <svg viewBox="0 0 560 210" class="w-100" style="height:auto;display:block;" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="MSA Arts and Design Studio Vector">
                            {{-- Swiss Editorial Grid Frame --}}
                            <rect x="64" y="34" width="176" height="120" rx="8" stroke="rgba(240,171,252,0.5)" stroke-width="1.4" fill="rgba(171,76,157,0.12)"/>
                            <line x1="174" y1="34" x2="174" y2="154" stroke="rgba(255,255,255,0.3)" stroke-width="1"/>
                            <line x1="174" y1="102" x2="240" y2="102" stroke="rgba(255,255,255,0.3)" stroke-width="1"/>
                            <path d="M64 154 A110 110 0 0 1 174 44 A68 68 0 0 1 240 112 A42 42 0 0 1 198 154" stroke="#F0ABFC" stroke-width="2.2" class="svg-draw"/>
                            {{-- 3D Floating Studio Prism --}}
                            <g class="svg-float">
                                <polygon points="365,36 445,148 285,148" fill="rgba(226,162,70,0.14)" stroke="#E2A246" stroke-width="2" class="svg-draw"/>
                                <polygon points="365,36 485,126 445,148" fill="rgba(240,171,252,0.16)" stroke="#F0ABFC" stroke-width="1.6"/>
                                <line x1="365" y1="36" x2="365" y2="148" stroke="rgba(255,255,255,0.4)" stroke-dasharray="4 4"/>
                            </g>
                            <circle cx="174" cy="44" r="5" fill="#E2A246" class="svg-pulse-node"/>
                            <circle cx="365" cy="36" r="6" fill="#F0ABFC" class="svg-pulse-node"/>
                            <text x="68" y="194" fill="#F0ABFC" font-size="10" font-family="monospace">GRAPHIC · TYPOGRAPHY</text>
                            <text x="292" y="194" fill="#E2A246" font-size="10" font-family="monospace">INTERIOR · FASHION · CINEMA</text>
                        </svg>
                    </div>

                    <div class="row g-2">
                        @foreach($studios as $st)
                            <div class="col-6">
                                <div class="pub-index-row">
                                    <span class="small fw-semibold text-truncate">{{ $isAr ? $st['ar'] : $st['en'] }}</span>
                                    <span class="pub-code-pill">{{ $st['code'] }}</span>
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
    'title' => $isAr ? 'استوديوهات التصميم وجاليري المعرض السنوي لكلية الفنون' : 'Creative Design Ateliers & Annual Exhibition Gallery',
])

{{-- 2. STUDIO DISCIPLINES GALLERY GRID --}}
<section id="studios" class="pub-section border-bottom" style="background: var(--pub-surface-soft);">
    <div class="container">
        <div class="mb-4" data-reveal>
            <div class="pub-section-eyebrow">{{ $isAr ? 'استوديوهات التصميم' : 'Design Studios' }}</div>
            <h2 class="pub-section-title">{{ $isAr ? 'أربعة استوديوهات إبداعية للمعرض السنوي' : 'Four Multidisciplinary Creative Studios' }}</h2>
        </div>
        <div class="row g-4 pub-3d-stage">
            @foreach($studios as $i => $st)
                <div class="col-sm-6 col-lg-3" data-reveal data-reveal-delay="{{ $i * 75 }}">
                    <div class="pub-card p-4 h-100 pub-accent-top-card" data-tilt-card data-tilt-max="5">
                        <span class="pub-code-pill-light font-monospace mb-3 d-inline-block">{{ $st['code'] }}</span>
                        <h3 class="h6 fw-bold mb-0" style="color: var(--pub-navy);">{{ $isAr ? $st['ar'] : $st['en'] }}</h3>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 3. PROGRAMS & EXHIBITION FACILITIES --}}
<section id="programs" class="pub-section">
    <div class="container">
        <div class="mb-4" data-reveal>
            <div class="pub-section-eyebrow">{{ $isAr ? 'البرامج الأكاديمية' : 'B.A. (Hons) Degrees' }}</div>
            <h2 class="pub-section-title">{{ $isAr ? 'تخصصات الفنون والتصميم المعتمدة بريطانيًا' : 'Bedfordshire-Validated Design Majors' }}</h2>
        </div>
        <div class="row g-4 pub-3d-stage">
            @foreach($programs as $idx => $prog)
                <div class="col-md-6 col-lg-4" data-reveal data-reveal-delay="{{ ($idx % 3) * 80 }}">
                    <a href="{{ $faculty->publicUrl('programs/'.$prog->slug_en) }}" class="pub-program-card text-decoration-none" data-tilt-card data-tilt-max="6">
                        <div>
                            <span class="pub-code-pill-light mb-3 d-inline-block">{{ $prog->code }}</span>
                            <h3 class="h5 fw-bold mb-2" style="color: var(--pub-navy);">{{ $prog->translated('name') }}</h3>
                            <p class="small text-muted mb-3">{{ $prog->translated('summary') }}</p>
                        </div>
                        <span class="small fw-semibold" style="color: var(--pub-accent);">{{ $isAr ? 'تفاصيل التخصص' : 'Studio Curriculum' }} &rarr;</span>
                    </a>
                </div>
            @endforeach
        </div>

        @if($facilities->isNotEmpty())
        <div id="facilities" class="mt-5 pt-4 border-top">
            <div class="row g-4">
                @foreach($facilities as $lab)
                    <div class="col-lg-6" data-reveal>
                        <div class="pub-card p-4">
                            <span class="pub-code-pill-light mb-2 d-inline-block">ATELIER</span>
                            <h3 class="h5 fw-bold mb-2" style="color: var(--pub-navy);">{{ $lab->translated('name') }}</h3>
                            <p class="small text-muted mb-2">{{ $lab->translated('equipment') ?: strip_tags((string) $lab->translated('description')) }}</p>
                            <div class="small fw-semibold" style="color: var(--pub-accent);">{{ $lab->translated('location') }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>

@include('public.partials.news-events-research')
@include('public.partials.faq-admissions', [
    'ctaTitle' => $isAr ? 'قدّم ملف أعمالك وانضم إلى فنون وتصميم MSA' : 'Showcase Your Portfolio at MSA Arts & Design',
])
@endsection
