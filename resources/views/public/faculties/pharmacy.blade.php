@extends('layouts.public-faculty')

@php
    $isAr = app()->getLocale() === 'ar';
    $facultyAccent = $faculty->secondary_color ?: '#0F8F46';
@endphp

@section('content')
{{-- 1. PHARMACY MOLECULAR LATTICE HERO --}}
<section class="pub-hero pub-pharma-hex">
    @if($faculty->heroImageUrl())<img src="{{ $faculty->heroImageUrl() }}" alt="" class="pub-hero-photo-backdrop" aria-hidden="true">@endif
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-lg-6" data-reveal>
                <div class="pub-hero-eyebrow">
                    <span style="width:8px;height:8px;border-radius:99px;background:#22C55E;"></span>
                    <span>{{ $isAr ? 'PharmD · شهادة مزدوجة من جامعة جرينتش' : 'PharmD · Dual-Validated by University of Greenwich, UK' }}</span>
                </div>

                <h1 class="pub-hero-title">
                    @if($isAr)
                        اكتشاف <span style="color: #34D399;">الدواء</span> والصيدلة الإكلينيكية بمعايير بريطانية
                    @else
                        Advancing <span style="color: #34D399;">Drug Discovery</span> &amp; Clinical PharmD Practice
                    @endif
                </h1>
                <p class="pub-hero-lead">{{ $faculty->translated('description') }}</p>

                <div class="d-flex flex-wrap gap-3">
                    <a href="#programs" class="pub-btn-gold"><span>{{ $isAr ? 'قارن مسارات PharmD' : 'Compare PharmD Tracks' }}</span><span>&rarr;</span></a>
                    <a href="#facilities" class="pub-btn-ghost-dark"><span>{{ $isAr ? 'معامل الصياغة الدوائية' : 'Pharmaceutical Labs' }}</span></a>
                </div>
            </div>

            <div class="col-lg-6 pub-3d-stage" data-reveal data-reveal-delay="120">
                <div class="pub-hero-3d-canvas" data-tilt-card data-tilt-max="5">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="pub-float-chip">
                            <span style="width:7px;height:7px;border-radius:99px;background:#34D399;"></span>
                            <span>PHARM // MOLECULAR SYNTHESIS</span>
                        </span>
                        <span class="small font-monospace" style="color:#94A3B8;">PHARMD · GREENWICH</span>
                    </div>

                    {{-- Bespoke Animated Molecular Benzene Lattice + Pharmaceutical Bonds SVG --}}
                    <div class="pub-hero-svg-frame">
                        <svg viewBox="0 0 560 210" class="w-100" style="height:auto;display:block;" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="MSA Pharmacy Molecular Structure">
                            <line x1="25" y1="180" x2="535" y2="180" stroke="#34D399" stroke-opacity="0.3" stroke-dasharray="4 4"/>
                            <g class="svg-float">
                                {{-- Linked Hexagonal Molecular Rings --}}
                                <polygon points="150,52 192,76 192,124 150,148 108,124 108,76" fill="rgba(15,143,70,0.22)" stroke="#34D399" stroke-width="2" class="svg-draw"/>
                                <polygon points="150,66 180,83 180,117 150,134 120,117 120,83" stroke="rgba(255,255,255,0.4)" stroke-width="1.2"/>
                                <polygon points="234,100 276,124 276,166 234,186 192,166 192,124" fill="rgba(226,162,70,0.12)" stroke="#E2A246" stroke-width="1.8" class="svg-draw"/>
                                <polygon points="318,52 360,76 360,124 318,148 276,124 276,76" fill="rgba(15,143,70,0.18)" stroke="#34D399" stroke-width="2" class="svg-draw"/>
                                <line x1="360" y1="100" x2="420" y2="100" stroke="#FFFFFF" stroke-width="1.8" class="svg-draw"/>
                            </g>
                            {{-- Precision Capsule Icon --}}
                            <g transform="translate(432,68) rotate(-25 32 32)">
                                <rect x="10" y="18" width="62" height="28" rx="14" fill="rgba(52,211,153,0.18)" stroke="#34D399" stroke-width="2"/>
                                <line x1="41" y1="18" x2="41" y2="46" stroke="#E2A246" stroke-width="2"/>
                            </g>
                            <circle cx="150" cy="52" r="5" fill="#34D399" class="svg-pulse-node"/>
                            <circle cx="276" cy="124" r="6" fill="#E2A246" class="svg-pulse-node"/>
                            <circle cx="318" cy="52" r="5" fill="#FFFFFF" class="svg-pulse-node"/>
                            <text x="90" y="198" fill="#CBD5E1" font-size="10" font-family="monospace">PHARMACOLOGY</text>
                            <text x="235" y="198" fill="#34D399" font-size="10" font-family="monospace">CLINICAL PHARMD</text>
                            <text x="422" y="198" fill="#E2A246" font-size="10" font-family="monospace">FORMULATION</text>
                        </svg>
                    </div>

                    <div class="row g-2">
                        @foreach($programs as $prog)
                            <div class="col-6">
                                <a href="{{ $faculty->publicUrl('programs/'.$prog->slug_en) }}" class="pub-index-row">
                                    <span class="small fw-semibold text-truncate">{{ $prog->translated('name') }}</span>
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

@include('public.partials.campus-showcase', [
    'title' => $isAr ? 'معامل الصياغة الدوائية وتحليل الأدوية والبحث الإكلينيكي' : 'Pharmaceutical Formulation, HPLC & Drug Discovery Labs',
])

{{-- 2. PHARMD TRACKS COMPARISON --}}
<section id="programs" class="pub-section">
    <div class="container">
        <div class="mb-4" data-reveal>
            <div class="pub-section-eyebrow">{{ $isAr ? 'مسارات الصيدلة المعتمدة' : 'Accredited Pharmacy Tracks' }}</div>
            <h2 class="pub-section-title">{{ $isAr ? 'اختر مسارك بين الصيدلة والصيدلة الإكلينيكية' : 'PharmD & Clinical Pharmacy Pathways' }}</h2>
        </div>
        <div class="row g-4 pub-3d-stage">
            @foreach($programs as $idx => $prog)
                <div class="col-lg-6" data-reveal data-reveal-delay="{{ $idx * 100 }}">
                    <a href="{{ $faculty->publicUrl('programs/'.$prog->slug_en) }}" class="pub-program-card text-decoration-none p-4" data-tilt-card data-tilt-max="5">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="pub-code-pill-light">{{ $prog->code }}</span>
                                <span class="small fw-semibold" style="color: var(--pub-accent);">{{ $prog->duration_years }} {{ $isAr ? 'سنوات + امتياز' : 'Yrs + Residency' }}</span>
                            </div>
                            <h3 class="h4 fw-bold mb-2" style="color: var(--pub-navy);">{{ $prog->translated('name') }}</h3>
                            <p class="small text-muted mb-3">{{ $prog->translated('summary') }}</p>
                        </div>
                        <div class="pt-3 border-top d-flex justify-content-between small">
                            <span class="text-muted">{{ $isAr ? 'اعتماد جامعة جرينتش — UK' : 'University of Greenwich Validated' }}</span>
                            <span class="fw-semibold" style="color: var(--pub-navy);">{{ $isAr ? 'تفاصيل المسار' : 'Explore Track' }} &rarr;</span>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 3. DRUG DISCOVERY LABS & ACCREDITATIONS --}}
<section id="facilities" class="pub-section border-top border-bottom" style="background: var(--pub-surface-soft);">
    <div class="container">
        <div class="row g-4">
            @foreach($facilities as $lab)
                <div class="col-lg-6" data-reveal>
                    <div class="pub-card p-4 h-100 pub-accent-top-card" data-tilt-card data-tilt-max="4">
                        <span class="pub-code-pill-light mb-2 d-inline-block">PHARMA LAB</span>
                        <h3 class="h5 fw-bold mb-2" style="color: var(--pub-navy);">{{ $lab->translated('name') }}</h3>
                        <p class="small text-muted mb-2">{{ $lab->translated('equipment') ?: strip_tags((string) $lab->translated('description')) }}</p>
                        <div class="small fw-semibold" style="color: var(--pub-accent);">{{ $lab->translated('location') }}</div>
                    </div>
                </div>
            @endforeach
            @foreach($accreditations as $acc)
                <div class="col-lg-6" data-reveal data-reveal-delay="100">
                    <div class="pub-hero-3d-canvas text-white p-4 h-100" data-tilt-card data-tilt-max="4">
                        <span class="pub-code-pill mb-2 d-inline-block">{{ $acc->certificate_number ?: 'VALIDATED' }}</span>
                        <h3 class="h5 fw-bold text-white mb-2">{{ $acc->translated('title') }}</h3>
                        <div class="small fw-semibold mb-2" style="color:#34D399;">{{ $acc->translated('body') }}</div>
                        <p class="small mb-0" style="color:#CBD5E1;">{{ $acc->translated('summary') }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@include('public.partials.news-events-research')
@include('public.partials.faq-admissions', [
    'ctaTitle' => $isAr ? 'انضم إلى كلية الصيدلة بجامعة MSA' : 'Advance Healthcare Through MSA Pharmacy',
])
@endsection
