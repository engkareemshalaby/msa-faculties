@extends('layouts.public-faculty')

@php
    $isAr = app()->getLocale() === 'ar';
    $facultyAccent = $faculty->secondary_color ?: '#095683';
    $clinicalStages = [
        ['yr' => '01-02', 'en' => 'Biomedical & Dental Sciences', 'ar' => 'العلوم الطبية وطب الأسنان الأساسي', 'desc_en' => 'Oral anatomy, biomaterials, histology, and digital simulation phantom-head training.', 'desc_ar' => 'تشريح الفم، المواد الحيوية، والتدريب المبكر داخل معامل المحاكاة الرقمية.'],
        ['yr' => '03-04', 'en' => 'Supervised Clinical Hospital Practice', 'ar' => 'التدريب الإكلينيكي داخل مستشفى الأسنان', 'desc_en' => 'Hands-on restorative, endodontics, periodontics, prosthodontics, and CAD/CAM workflows.', 'desc_ar' => 'ممارسة علاجية فعلية في التركيبات وعلاج الجذور وتقويم الأسنان والتصوير الرقمي.'],
        ['yr' => '05+1', 'en' => 'Oral Surgery, Implantology & Internship', 'ar' => 'جراحة الفم والزراعة وسنة الامتياز', 'desc_en' => 'Comprehensive clinical cases, laser dentistry, implantology, and mandatory clinical internship.', 'desc_ar' => 'حالات متكاملة في جراحة الفم وزراعة الأسنان والليزر تليها سنة الامتياز الإكلينيكية.'],
    ];
@endphp

@section('content')
{{-- 1. DENTISTRY CLINICAL DIGITAL SCAN HERO --}}
<section class="pub-hero pub-clinical-hero">
    @if($faculty->heroImageUrl())<img src="{{ $faculty->heroImageUrl() }}" alt="" class="pub-hero-photo-backdrop" aria-hidden="true">@endif
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-lg-6" data-reveal>
                <div class="pub-hero-eyebrow">
                    <span style="width:8px;height:8px;border-radius:99px;background:var(--pub-accent);"></span>
                    <span>{{ $isAr ? 'مستشفى وعيادات طب الأسنان الرقمية — MSA' : 'Digital Dentistry Hospital & Clinical Excellence' }}</span>
                </div>

                <h1 class="pub-hero-title">
                    @if($isAr)
                        دقة <span style="color: #67C5F5;">طب الأسنان الرقمي</span> والرعاية الإكلينيكية المتكاملة
                    @else
                        Precision <span style="color: #67C5F5;">Digital Dentistry</span> &amp; Evidence-Based Clinical Care
                    @endif
                </h1>
                <p class="pub-hero-lead">{{ $faculty->translated('description') }}</p>

                <div class="d-flex flex-wrap gap-3">
                    <a href="#programs" class="pub-btn-gold"><span>{{ $isAr ? 'برنامج طب وجراحة الفم والأسنان' : 'Explore BDS Program' }}</span><span>&rarr;</span></a>
                    <a href="#clinical-path" class="pub-btn-ghost-dark"><span>{{ $isAr ? 'مسار التدريب الإكلينيكي' : 'Clinical Hospital Pathway' }}</span></a>
                </div>
            </div>

            <div class="col-lg-6 pub-3d-stage" data-reveal data-reveal-delay="120">
                <div class="pub-hero-3d-canvas" data-tilt-card data-tilt-max="5">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="pub-float-chip">
                            <span style="width:7px;height:7px;border-radius:99px;background:#38BDF8;"></span>
                            <span>DENT // 3D CAD/CAM CLINIC</span>
                        </span>
                        <span class="small font-monospace" style="color:#94A3B8;">BDS · 5+1 YRS</span>
                    </div>

                    {{-- Bespoke Animated Digital Dental Arch + Laser Scan SVG --}}
                    <div class="pub-hero-svg-frame">
                        <svg viewBox="0 0 560 210" class="w-100" style="height:auto;display:block;" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="MSA Digital Dentistry Vector">
                            <line x1="25" y1="180" x2="535" y2="180" stroke="#38BDF8" stroke-opacity="0.3" stroke-dasharray="4 4"/>
                            {{-- Dental Arch & Crown Geometry --}}
                            <g class="svg-float">
                                <path d="M210 56 C210 34, 248 28, 280 42 C312 28, 350 34, 350 56 C350 92, 336 122, 326 154 C320 172, 304 170, 297 148 L288 122 C284 114, 276 114, 272 122 L263 148 C256 170, 240 172, 234 154 C224 122, 210 92, 210 56 Z" fill="rgba(56, 189, 248, 0.14)" stroke="#67C5F5" stroke-width="2" class="svg-draw"/>
                                <path d="M236 62 C254 74, 306 74, 324 62" stroke="#E2A246" stroke-width="1.5" stroke-dasharray="4 4"/>
                            </g>
                            {{-- 3D CAD/CAM Laser Scan Grid --}}
                            <rect x="65" y="54" width="100" height="96" rx="12" fill="rgba(255,255,255,0.04)" stroke="rgba(103,197,245,0.5)" stroke-width="1.2"/>
                            <path d="M78 82 H152 M78 102 H152 M78 122 H152" stroke="#67C5F5" stroke-opacity="0.6" stroke-width="1.2"/>
                            <line x1="180" y1="102" x2="380" y2="102" stroke="#E2A246" stroke-width="1.5" stroke-dasharray="6 4"/>
                            {{-- Diagnostic Telemetry --}}
                            <rect x="395" y="54" width="105" height="96" rx="12" fill="rgba(255,255,255,0.04)" stroke="rgba(226,162,70,0.5)" stroke-width="1.2"/>
                            <path d="M408 112 L426 112 L436 82 L448 128 L460 96 L472 112 L488 112" stroke="#67C5F5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="svg-draw"/>
                            <circle cx="280" cy="42" r="4.5" fill="#E2A246" class="svg-pulse-node"/>
                            <circle cx="210" cy="102" r="4" fill="#67C5F5" class="svg-pulse-node"/>
                            <circle cx="350" cy="102" r="4" fill="#67C5F5" class="svg-pulse-node"/>
                            <text x="72" y="198" fill="#CBD5E1" font-size="10" font-family="monospace">CBCT · SCAN</text>
                            <text x="234" y="198" fill="#67C5F5" font-size="10" font-family="monospace">CAD/CAM CROWN</text>
                            <text x="405" y="198" fill="#E2A246" font-size="10" font-family="monospace">CLINICAL CARE</text>
                        </svg>
                    </div>

                    <div class="row g-2 text-center">
                        <div class="col-4"><div class="p-2 rounded-3" style="background:rgba(255,255,255,0.05);"><div class="fw-bold text-white">5+1</div><div class="small" style="color:#9FB0C8;font-size:0.7rem;">{{ $isAr ? 'سنوات + امتياز' : 'Yrs + Intern' }}</div></div></div>
                        <div class="col-4"><div class="p-2 rounded-3" style="background:rgba(255,255,255,0.05);"><div class="fw-bold" style="color:#67C5F5;">CAD/CAM</div><div class="small" style="color:#9FB0C8;font-size:0.7rem;">{{ $isAr ? 'عيادات رقمية' : 'Digital Labs' }}</div></div></div>
                        <div class="col-4"><div class="p-2 rounded-3" style="background:rgba(255,255,255,0.05);"><div class="fw-bold" style="color:#E2A246;">NAQAAE</div><div class="small" style="color:#9FB0C8;font-size:0.7rem;">{{ $isAr ? 'جودة واعتماد' : 'Accredited' }}</div></div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@include('public.partials.campus-showcase', [
    'title' => $isAr ? 'مستشفى طب الأسنان الرقمي وعيادات المحاكاة CAD/CAM' : 'Digital Dentistry Hospital & CAD/CAM Simulation Clinics',
])

{{-- 2. CLINICAL PROGRESSION HORIZONTAL CARDS --}}
<section id="clinical-path" class="pub-section border-bottom" style="background: var(--pub-surface-soft);">
    <div class="container">
        <div class="mb-4" data-reveal>
            <div class="pub-section-eyebrow">{{ $isAr ? 'المسار الإكلينيكي' : 'Clinical Progression' }}</div>
            <h2 class="pub-section-title">{{ $isAr ? 'من معامل المحاكاة إلى مستشفى الأسنان الجامعي' : 'From Simulation Phantom Labs to Full Dental Hospital Care' }}</h2>
        </div>
        <div class="row g-4 pub-3d-stage">
            @foreach($clinicalStages as $i => $st)
                <div class="col-lg-4" data-reveal data-reveal-delay="{{ $i * 90 }}">
                    <div class="pub-card p-4 h-100 pub-accent-top-card" data-tilt-card data-tilt-max="4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="pub-code-pill-light font-monospace">{{ $isAr ? 'المرحلة '.$st['yr'] : 'YEARS '.$st['yr'] }}</span>
                            <span style="width:10px;height:10px;border-radius:99px;background:var(--pub-accent);"></span>
                        </div>
                        <h3 class="h5 fw-bold mb-2" style="color: var(--pub-navy);">{{ $isAr ? $st['ar'] : $st['en'] }}</h3>
                        <p class="small text-muted mb-0">{{ $isAr ? $st['desc_ar'] : $st['desc_en'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 3. PROGRAMS & FACILITIES --}}
<section id="programs" class="pub-section">
    <div class="container">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-7" data-reveal>
                <div class="pub-section-eyebrow">{{ $isAr ? 'البرامج الأكاديمية' : 'Dental Degrees' }}</div>
                <h2 class="pub-section-title mb-4">{{ $isAr ? 'بكالوريوس ودراسات عليا طب الأسنان' : 'Undergraduate & Postgraduate Programs' }}</h2>
                <div class="row g-3">
                    @foreach($programs as $prog)
                        <div class="col-md-6">
                            <a href="{{ $faculty->publicUrl('programs/'.$prog->slug_en) }}" class="pub-program-card text-decoration-none" data-tilt-card data-tilt-max="5">
                                <div>
                                    <span class="pub-code-pill-light mb-2 d-inline-block">{{ $prog->code }}</span>
                                    <h3 class="h5 fw-bold mb-2" style="color: var(--pub-navy);">{{ $prog->translated('name') }}</h3>
                                    <p class="small text-muted mb-3">{{ $prog->translated('summary') }}</p>
                                </div>
                                <span class="small fw-semibold" style="color: var(--pub-accent);">{{ $isAr ? 'تفاصيل البرنامج' : 'View Curriculum' }} &rarr;</span>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-5" id="facilities" data-reveal data-reveal-delay="120">
                <div class="pub-section-eyebrow">{{ $isAr ? 'العيادات والمعامل' : 'Hospital Facilities' }}</div>
                <h2 class="h4 fw-bold mb-4" style="color: var(--pub-navy);">{{ $isAr ? 'عيادات التدريب والمحاكاة الرقمية' : 'Dental Hospital & Simulation Labs' }}</h2>
                <div class="d-flex flex-column gap-3">
                    @foreach($facilities as $lab)
                        <div class="pub-card p-4">
                            <span class="pub-code-pill-light mb-2 d-inline-block">{{ $faculty->code }} CLINIC</span>
                            <h3 class="h6 fw-bold mb-1" style="color: var(--pub-navy);">{{ $lab->translated('name') }}</h3>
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
    'ctaTitle' => $isAr ? 'انضم إلى كلية طب الأسنان بجامعة MSA' : 'Begin Your Dental Surgery Career at MSA',
])
@endsection
