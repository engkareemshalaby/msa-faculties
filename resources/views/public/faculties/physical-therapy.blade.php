@extends('layouts.public-faculty')

@php
    $isAr = app()->getLocale() === 'ar';
    $facultyAccent = $faculty->secondary_color ?: '#718637';
    $rehabPillars = [
        ['code' => 'ORTHO', 'en' => 'Orthopedic & Musculoskeletal', 'ar' => 'تأهيل العظام والعضلات'],
        ['code' => 'NEURO', 'en' => 'Neurological Rehabilitation', 'ar' => 'تأهيل الأعصاب'],
        ['code' => 'SPORT', 'en' => 'Sports Injury & Kinesiology', 'ar' => 'إصابات الملاعب وعلم الحركة'],
        ['code' => 'HYDRO', 'en' => 'Hydrotherapy & Pediatrics', 'ar' => 'العلاج المائي وتأهيل الأطفال'],
    ];
@endphp

@section('content')
{{-- 1. PHYSICAL THERAPY KINETIC BIOMECHANICS HERO --}}
<section class="pub-hero pub-kinetic-hero">
    @if($faculty->heroImageUrl())<img src="{{ $faculty->heroImageUrl() }}" alt="" class="pub-hero-photo-backdrop" aria-hidden="true">@endif
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-lg-6" data-reveal>
                <div class="pub-hero-eyebrow">
                    <span style="width:8px;height:8px;border-radius:99px;background:var(--pub-accent);"></span>
                    <span>{{ $isAr ? 'الميكانيكا الحيوية والتأهيل الإكلينيكي — MSA' : 'Clinical Rehabilitation & Biomechanics — MSA' }}</span>
                </div>

                <h1 class="pub-hero-title">
                    @if($isAr)
                        علم <span style="color: #B4D455;">الحركة البشرية</span> وإعادة التأهيل العلاجي المبني على الأدلة
                    @else
                        Restoring <span style="color: #B4D455;">Human Motion</span> Through Clinical Biomechanics
                    @endif
                </h1>
                <p class="pub-hero-lead">{{ $faculty->translated('description') }}</p>

                <div class="d-flex flex-wrap gap-3">
                    <a href="#programs" class="pub-btn-gold"><span>{{ $isAr ? 'برامج العلاج الطبيعي' : 'Explore PT Programs' }}</span><span>&rarr;</span></a>
                    <a href="#rehab-pillars" class="pub-btn-ghost-dark"><span>{{ $isAr ? 'التخصصات الإكلينيكية' : 'Rehabilitation Tracks' }}</span></a>
                </div>
            </div>

            <div class="col-lg-6 pub-3d-stage" data-reveal data-reveal-delay="120">
                <div class="pub-hero-3d-canvas" data-tilt-card data-tilt-max="5">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="pub-float-chip">
                            <span style="width:7px;height:7px;border-radius:99px;background:#B4D455;"></span>
                            <span>PT // KINETIC GAIT &amp; MOTION LAB</span>
                        </span>
                        <span class="small font-monospace" style="color:#94A3B8;">BPT · 5+1 YRS</span>
                    </div>

                    {{-- Bespoke Animated Kinetic Arcs + Gait Wave + Joint Nodes SVG --}}
                    <div class="pub-hero-svg-frame">
                        <svg viewBox="0 0 560 210" class="w-100" style="height:auto;display:block;" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="MSA Physical Therapy Biomechanics Vector">
                            <line x1="25" y1="180" x2="535" y2="180" stroke="#B4D455" stroke-opacity="0.32" stroke-dasharray="4 4"/>
                            {{-- Gait Kinematics Sine & Force Curve --}}
                            <path d="M35 128 Q 105 42, 175 110 T 315 95 T 455 118 T 530 78" stroke="#B4D455" stroke-width="2.4" class="svg-draw"/>
                            <path d="M35 142 Q 115 168, 195 98 T 355 130 T 525 96" stroke="#E2A246" stroke-width="1.6" stroke-dasharray="6 4" class="svg-draw"/>
                            {{-- Joint Range-of-Motion Goniometer Arc --}}
                            <g class="svg-spin-slow">
                                <circle cx="280" cy="102" r="46" stroke="#B4D455" stroke-opacity="0.6" stroke-width="1.5" stroke-dasharray="9 6"/>
                            </g>
                            <g class="svg-float">
                                <line x1="280" y1="54" x2="280" y2="102" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round"/>
                                <line x1="280" y1="102" x2="324" y2="128" stroke="#B4D455" stroke-width="2.2" stroke-linecap="round"/>
                                <circle cx="280" cy="54" r="6" fill="#E2A246" class="svg-pulse-node"/>
                                <circle cx="280" cy="102" r="8" fill="#B4D455" class="svg-pulse-node"/>
                                <circle cx="324" cy="128" r="6" fill="#FFFFFF" class="svg-pulse-node"/>
                            </g>
                            <text x="48" y="198" fill="#CBD5E1" font-size="10" font-family="monospace">GAIT ANALYSIS</text>
                            <text x="234" y="198" fill="#B4D455" font-size="10" font-family="monospace">BIOMECHANICS</text>
                            <text x="412" y="198" fill="#E2A246" font-size="10" font-family="monospace">HYDROTHERAPY</text>
                        </svg>
                    </div>

                    <div class="row g-2">
                        @foreach($rehabPillars as $rp)
                            <div class="col-6">
                                <div class="pub-index-row">
                                    <span class="small fw-semibold text-truncate">{{ $isAr ? $rp['ar'] : $rp['en'] }}</span>
                                    <span class="pub-code-pill">{{ $rp['code'] }}</span>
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
    'title' => $isAr ? 'مركز الميكانيكا الحيوية وتحليل الحركة والعلاج المائي' : 'Biomechanics, Gait Analysis & Rehabilitation Center',
])

{{-- 2. REHABILITATION PILLARS --}}
<section id="rehab-pillars" class="pub-section border-bottom" style="background: var(--pub-surface-soft);">
    <div class="container">
        <div class="mb-4" data-reveal>
            <div class="pub-section-eyebrow">{{ $isAr ? 'مجالات التأهيل' : 'Clinical Specializations' }}</div>
            <h2 class="pub-section-title">{{ $isAr ? 'تخصصات العلاج الطبيعي والتأهيل الشامل' : 'Comprehensive Rehabilitation & Movement Sciences' }}</h2>
        </div>
        <div class="row g-4 pub-3d-stage">
            @foreach($rehabPillars as $i => $rp)
                <div class="col-sm-6 col-lg-3" data-reveal data-reveal-delay="{{ $i * 70 }}">
                    <div class="pub-card p-4 h-100 pub-accent-top-card" data-tilt-card data-tilt-max="4">
                        <span class="pub-code-pill-light mb-3 d-inline-block">{{ $rp['code'] }}</span>
                        <h3 class="h6 fw-bold mb-0" style="color: var(--pub-navy);">{{ $isAr ? $rp['ar'] : $rp['en'] }}</h3>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 3. PROGRAMS + BIOMECHANICS LABS --}}
<section id="programs" class="pub-section">
    <div class="container">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-6" data-reveal>
                <div class="pub-section-eyebrow">{{ $isAr ? 'البرامج الأكاديمية' : 'Academic Programs' }}</div>
                <h2 class="pub-section-title mb-4">{{ $isAr ? 'برامج بكالوريوس العلاج الطبيعي' : 'Physical Therapy Degree Tracks' }}</h2>
                <div class="d-flex flex-column gap-3">
                    @foreach($programs as $prog)
                        <a href="{{ $faculty->publicUrl('programs/'.$prog->slug_en) }}" class="pub-program-card text-decoration-none" data-tilt-card data-tilt-max="4">
                            <div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="pub-code-pill-light">{{ $prog->code }}</span>
                                    <span class="small text-muted">{{ $prog->duration_years }} {{ $isAr ? 'سنوات' : 'Years' }}</span>
                                </div>
                                <h3 class="h5 fw-bold mb-2" style="color: var(--pub-navy);">{{ $prog->translated('name') }}</h3>
                                <p class="small text-muted mb-2">{{ $prog->translated('summary') }}</p>
                            </div>
                            <span class="small fw-semibold" style="color: var(--pub-accent);">{{ $isAr ? 'تفاصيل المسار' : 'Program Details' }} &rarr;</span>
                        </a>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-6" id="facilities" data-reveal data-reveal-delay="120">
                <div class="pub-section-eyebrow">{{ $isAr ? 'المراكز والمعامل' : 'Rehabilitation Facilities' }}</div>
                <h2 class="pub-section-title mb-4">{{ $isAr ? 'معامل الميكانيكا الحيوية والعلاج المائي' : 'Biomechanics & Hydrotherapy Centers' }}</h2>
                <div class="d-flex flex-column gap-3">
                    @foreach($facilities as $lab)
                        <div class="pub-card p-4" data-tilt-card data-tilt-max="4">
                            <span class="pub-code-pill-light mb-2 d-inline-block">PT CENTER</span>
                            <h3 class="h5 fw-bold mb-2" style="color: var(--pub-navy);">{{ $lab->translated('name') }}</h3>
                            <p class="small text-muted mb-2">{{ $lab->translated('equipment') ?: strip_tags((string) $lab->translated('description')) }}</p>
                            <div class="small fw-semibold" style="color: var(--pub-accent);">{{ $lab->translated('location') }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

@include('public.partials.news-events-research')
@include('public.partials.faq-admissions', [
    'ctaTitle' => $isAr ? 'ابدأ مسيرتك في العلاج الطبيعي بجامعة MSA' : 'Start Your Physical Therapy Journey at MSA',
])
@endsection
