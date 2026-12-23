@extends('layouts.public-faculty')

@php
    $isAr = app()->getLocale() === 'ar';
    $facultyAccent = $faculty->secondary_color ?: '#45499F';
    $frontiers = [
        ['code' => 'MED', 'en' => 'Medical & Cancer Genomics', 'ar' => 'الجينوم الطبي وأبحاث الأورام'],
        ['code' => 'BIOINF', 'en' => 'Bioinformatics & Computational Biology', 'ar' => 'المعلوماتية الحيوية'],
        ['code' => 'IND', 'en' => 'Industrial & Environmental Biotech', 'ar' => 'التكنولوجيا الحيوية الصناعية والبيئية'],
        ['code' => 'AGRI', 'en' => 'Agricultural & Sustainable Genetics', 'ar' => 'الوراثة الزراعية المستدامة'],
    ];
@endphp

@section('content')
{{-- 1. BIOTECHNOLOGY GENOMICS DNA HELIX HERO --}}
<section class="pub-hero pub-biotech-hero">
    @if($faculty->heroImageUrl())<img src="{{ $faculty->heroImageUrl() }}" alt="" class="pub-hero-photo-backdrop" aria-hidden="true">@endif
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-lg-6" data-reveal>
                <div class="pub-hero-eyebrow">
                    <span style="width:8px;height:8px;border-radius:99px;background:#818CF8;"></span>
                    <span>{{ $isAr ? 'الرائدة في التكنولوجيا الحيوية · جامعة جرينتش' : 'First in Egypt · Validated by University of Greenwich, UK' }}</span>
                </div>

                <h1 class="pub-hero-title">
                    @if($isAr)
                        فك شفرة <span style="color: #A5B4FC;">الجينوم</span> والهندسة الوراثية لصناعة الغد
                    @else
                        Decoding <span style="color: #A5B4FC;">Genomics</span>, Molecular Science &amp; Bio-Innovation
                    @endif
                </h1>
                <p class="pub-hero-lead">{{ $faculty->translated('description') }}</p>

                <div class="d-flex flex-wrap gap-3">
                    <a href="#programs" class="pub-btn-gold"><span>{{ $isAr ? 'تخصصات التكنولوجيا الحيوية' : 'Explore Biotech Degrees' }}</span><span>&rarr;</span></a>
                    <a href="#frontiers" class="pub-btn-ghost-dark"><span>{{ $isAr ? 'مجالات البحث الجيني' : '4 Research Frontiers' }}</span></a>
                </div>
            </div>

            <div class="col-lg-6 pub-3d-stage" data-reveal data-reveal-delay="120">
                <div class="pub-hero-3d-canvas" data-tilt-card data-tilt-max="5">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="pub-float-chip">
                            <span style="width:7px;height:7px;border-radius:99px;background:#A5B4FC;"></span>
                            <span>BIOT // DNA HELIX SEQUENCER</span>
                        </span>
                        <span class="small font-monospace" style="color:#94A3B8;">ATCG · GENOMICS</span>
                    </div>

                    {{-- Bespoke Animated Double-Helix DNA + Base Pair Rungs SVG --}}
                    <div class="pub-hero-svg-frame">
                        <svg viewBox="0 0 560 210" class="w-100" style="height:auto;display:block;" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="MSA Biotechnology DNA Double Helix">
                            <path d="M35 64 C 105 18, 175 162, 245 104 C 315 46, 385 162, 455 104 C 485 78, 510 74, 530 88" stroke="#A5B4FC" stroke-width="2.6" class="svg-draw"/>
                            <path d="M35 144 C 105 190, 175 46, 245 104 C 315 162, 385 46, 455 104 C 485 130, 510 134, 530 120" stroke="#E2A246" stroke-width="2.4" class="svg-draw"/>
                            {{-- Base-Pair Nucleotide Rungs --}}
                            <g stroke="rgba(255,255,255,0.45)" stroke-width="1.6" stroke-dasharray="3 3">
                                <line x1="95" y1="54" x2="95" y2="154"/>
                                <line x1="145" y1="74" x2="145" y2="134"/>
                                <line x1="200" y1="118" x2="200" y2="90"/>
                                <line x1="295" y1="74" x2="295" y2="134"/>
                                <line x1="350" y1="68" x2="350" y2="140"/>
                                <line x1="410" y1="118" x2="410" y2="90"/>
                            </g>
                            <circle cx="95" cy="54" r="5" fill="#A5B4FC" class="svg-pulse-node"/>
                            <circle cx="245" cy="104" r="7" fill="#E2A246" class="svg-pulse-node"/>
                            <circle cx="350" cy="68" r="5" fill="#FFFFFF" class="svg-pulse-node"/>
                            <circle cx="455" cy="104" r="7" fill="#A5B4FC" class="svg-pulse-node"/>
                            <text x="48" y="198" fill="#CBD5E1" font-size="10" font-family="monospace">PCR · CRISPR</text>
                            <text x="228" y="198" fill="#A5B4FC" font-size="10" font-family="monospace">DNA SEQUENCING</text>
                            <text x="415" y="198" fill="#E2A246" font-size="10" font-family="monospace">BIOINFORMATICS</text>
                        </svg>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        @foreach($frontiers as $fr)
                            <span class="pub-code-pill">{{ $fr['code'] }} &middot; {{ $isAr ? $fr['ar'] : $fr['en'] }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@include('public.partials.campus-showcase', [
    'title' => $isAr ? 'مركز الجينوم وتقنيات PCR وزراعة الأنسجة الجزيئية' : 'Genomics, PCR Sequencing & Molecular Research Center',
])

{{-- 2. FOUR BIOTECH FRONTIERS --}}
<section id="frontiers" class="pub-section border-bottom" style="background: var(--pub-surface-soft);">
    <div class="container">
        <div class="mb-4" data-reveal>
            <div class="pub-section-eyebrow">{{ $isAr ? 'آفاق التكنولوجيا الحيوية' : 'Biotech Frontiers' }}</div>
            <h2 class="pub-section-title">{{ $isAr ? 'أربعة مسارات بحثية وتطبيقية رائدة' : 'Four Applied Molecular & Genomics Frontiers' }}</h2>
        </div>
        <div class="row g-4 pub-3d-stage">
            @foreach($frontiers as $i => $fr)
                <div class="col-md-6 col-lg-3" data-reveal data-reveal-delay="{{ $i * 75 }}">
                    <div class="pub-card p-4 h-100 pub-accent-top-card" data-tilt-card data-tilt-max="4">
                        <span class="pub-code-pill-light font-monospace mb-3 d-inline-block">{{ $fr['code'] }}</span>
                        <h3 class="h6 fw-bold mb-0" style="color: var(--pub-navy);">{{ $isAr ? $fr['ar'] : $fr['en'] }}</h3>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 3. PROGRAMS & GENOMICS LABS --}}
<section id="programs" class="pub-section">
    <div class="container">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-7" data-reveal>
                <div class="pub-section-eyebrow">{{ $isAr ? 'البرامج الأكاديمية' : 'Degree Programs' }}</div>
                <h2 class="pub-section-title mb-4">{{ $isAr ? 'بكالوريوس التكنولوجيا الحيوية المعتمدة' : 'Accredited Biotechnology Programs' }}</h2>
                <div class="row g-3">
                    @foreach($programs as $prog)
                        <div class="col-md-6">
                            <a href="{{ $faculty->publicUrl('programs/'.$prog->slug_en) }}" class="pub-program-card text-decoration-none" data-tilt-card data-tilt-max="5">
                                <div>
                                    <span class="pub-code-pill-light mb-2 d-inline-block">{{ $prog->code }}</span>
                                    <h3 class="h5 fw-bold mb-2" style="color: var(--pub-navy);">{{ $prog->translated('name') }}</h3>
                                    <p class="small text-muted mb-3">{{ $prog->translated('summary') }}</p>
                                </div>
                                <span class="small fw-semibold" style="color: var(--pub-accent);">{{ $isAr ? 'استكشف البرنامج' : 'Explore Program' }} &rarr;</span>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-5" id="facilities" data-reveal data-reveal-delay="120">
                <div class="pub-section-eyebrow">{{ $isAr ? 'معامل الأبحاث' : 'Genomics Facilities' }}</div>
                <h2 class="h4 fw-bold mb-4" style="color: var(--pub-navy);">{{ $isAr ? 'معامل الـ PCR وزراعة الأنسجة' : 'PCR, Genomics & Cell Culture Labs' }}</h2>
                @foreach($facilities as $lab)
                    <div class="pub-card p-4 mb-3">
                        <h3 class="h6 fw-bold mb-2" style="color: var(--pub-navy);">{{ $lab->translated('name') }}</h3>
                        <p class="small text-muted mb-2">{{ $lab->translated('equipment') ?: strip_tags((string) $lab->translated('description')) }}</p>
                        <div class="small fw-semibold" style="color: var(--pub-accent);">{{ $lab->translated('location') }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

@include('public.partials.news-events-research')
@include('public.partials.faq-admissions', [
    'ctaTitle' => $isAr ? 'كن جزءًا من مستقبل التكنولوجيا الحيوية في MSA' : 'Pioneer Molecular Science at MSA Biotechnology',
])
@endsection
