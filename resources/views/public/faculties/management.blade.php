@extends('layouts.public-faculty')

@php
    $isAr = app()->getLocale() === 'ar';
    $facultyAccent = $faculty->secondary_color ?: '#08799B';
    $execTracks = [
        ['code' => 'FIN', 'en' => 'Finance & Investment Management', 'ar' => 'التمويل وإدارة الاستثمار'],
        ['code' => 'MKT', 'en' => 'Marketing & Digital Strategy', 'ar' => 'التسويق والاستراتيجية الرقمية'],
        ['code' => 'ACC', 'en' => 'Accounting & Auditing', 'ar' => 'المحاسبة والمراجعة'],
        ['code' => 'MIS', 'en' => 'Management Information Systems', 'ar' => 'نظم المعلومات الإدارية'],
        ['code' => 'ECON', 'en' => 'Economics & Global Markets', 'ar' => 'الاقتصاد والأسواق العالمية'],
        ['code' => 'HRM', 'en' => 'Human Resources & Leadership', 'ar' => 'الموارد البشرية والقيادة'],
    ];
@endphp

@section('content')
{{-- 1. MANAGEMENT SCIENCES EXECUTIVE ANALYTICS HERO --}}
<section class="pub-hero pub-exec-hero">
    @if($faculty->heroImageUrl())<img src="{{ $faculty->heroImageUrl() }}" alt="" class="pub-hero-photo-backdrop" aria-hidden="true">@endif
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-lg-6" data-reveal>
                <div class="pub-hero-eyebrow">
                    <span style="width:8px;height:8px;border-radius:99px;background:#38BDF8;"></span>
                    <span>{{ $isAr ? 'شهادة مزدوجة · جامعة جرينتش — المملكة المتحدة' : 'Dual B.A. (Hons) · University of Greenwich, UK' }}</span>
                </div>

                <h1 class="pub-hero-title">
                    @if($isAr)
                        صناعة <span style="color: #5EEAD4;">قادة الأعمال</span> والاقتصاد الرقمي في الأسواق العالمية
                    @else
                        Shaping <span style="color: #5EEAD4;">Global Leaders</span> in Finance, Strategy &amp; FinTech
                    @endif
                </h1>
                <p class="pub-hero-lead">{{ $faculty->translated('description') }}</p>

                <div class="d-flex flex-wrap gap-3">
                    <a href="#programs" class="pub-btn-gold"><span>{{ $isAr ? 'استكشف تخصصات الإدارة' : 'Explore Business Majors' }}</span><span>&rarr;</span></a>
                    <a href="#facilities" class="pub-btn-ghost-dark"><span>{{ $isAr ? 'معمل التداول المالي' : 'Financial Trading Lab' }}</span></a>
                </div>
            </div>

            <div class="col-lg-6 pub-3d-stage" data-reveal data-reveal-delay="120">
                <div class="pub-hero-3d-canvas" data-tilt-card data-tilt-max="5">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="pub-float-chip">
                            <span style="width:7px;height:7px;border-radius:99px;background:#5EEAD4;"></span>
                            <span>MGT // EXECUTIVE MARKET INDEX</span>
                        </span>
                        <span class="small font-monospace" style="color:#94A3B8;">FINTECH · MBA READY</span>
                    </div>

                    {{-- Bespoke Animated Financial Growth Chart + Global Trade Orbit SVG --}}
                    <div class="pub-hero-svg-frame">
                        <svg viewBox="0 0 560 205" class="w-100" style="height:auto;display:block;" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="MSA Management Sciences Analytics Vector">
                            {{-- Grid Lines --}}
                            <line x1="32" y1="168" x2="528" y2="168" stroke="rgba(255,255,255,0.2)"/>
                            <line x1="32" y1="120" x2="528" y2="120" stroke="rgba(255,255,255,0.08)" stroke-dasharray="4 4"/>
                            <line x1="32" y1="72" x2="528" y2="72" stroke="rgba(255,255,255,0.08)" stroke-dasharray="4 4"/>
                            {{-- Vertical Performance Bars --}}
                            <rect x="60" y="128" width="22" height="40" rx="4" fill="rgba(8,121,155,0.45)"/>
                            <rect x="118" y="110" width="22" height="58" rx="4" fill="rgba(8,121,155,0.55)"/>
                            <rect x="176" y="122" width="22" height="46" rx="4" fill="rgba(8,121,155,0.5)"/>
                            <rect x="234" y="92" width="22" height="76" rx="4" fill="rgba(94,234,212,0.45)"/>
                            <rect x="292" y="78" width="22" height="90" rx="4" fill="rgba(94,234,212,0.55)"/>
                            <rect x="350" y="64" width="22" height="104" rx="4" fill="rgba(226,162,70,0.45)"/>
                            {{-- Trajectory Trend Line --}}
                            <path d="M71 124 L129 102 L187 112 L245 84 L303 68 L361 52 L468 38" stroke="#5EEAD4" stroke-width="2.4" stroke-linecap="round" class="svg-draw"/>
                            <g class="svg-spin-slow">
                                <circle cx="468" cy="100" r="36" stroke="#E2A246" stroke-width="1.5" stroke-dasharray="6 5"/>
                            </g>
                            <circle cx="245" cy="84" r="5" fill="#5EEAD4" class="svg-pulse-node"/>
                            <circle cx="361" cy="52" r="5" fill="#E2A246" class="svg-pulse-node"/>
                            <circle cx="468" cy="38" r="6" fill="#FFFFFF" class="svg-pulse-node"/>
                            <text x="58" y="192" fill="#CBD5E1" font-size="10" font-family="monospace">FINANCE · ACC</text>
                            <text x="235" y="192" fill="#5EEAD4" font-size="10" font-family="monospace">MARKETING · MIS</text>
                            <text x="415" y="192" fill="#E2A246" font-size="10" font-family="monospace">GLOBAL ECON</text>
                        </svg>
                    </div>

                    <div class="row g-2">
                        @foreach($execTracks as $et)
                            <div class="col-6">
                                <div class="pub-index-row">
                                    <span class="small fw-semibold text-truncate">{{ $isAr ? $et['ar'] : $et['en'] }}</span>
                                    <span class="pub-code-pill">{{ $et['code'] }}</span>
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
    'title' => $isAr ? 'قاعة محاكاة البورصة والتداول المالي ومدرجات الأعمال التنفيذية' : 'Executive Business Amphitheater & Financial Trading Lab',
])

{{-- 2. PROGRAMS & TRADING FACILITIES --}}
<section id="programs" class="pub-section">
    <div class="container">
        <div class="mb-4" data-reveal>
            <div class="pub-section-eyebrow">{{ $isAr ? 'تخصصات العلوم الإدارية' : 'Business Specializations' }}</div>
            <h2 class="pub-section-title">{{ $isAr ? 'برامج الإدارة المعتمدة دوليًا' : 'Greenwich-Validated Business Programs' }}</h2>
        </div>
        <div class="row g-4 pub-3d-stage">
            @foreach($programs as $idx => $prog)
                <div class="col-md-6 col-lg-4" data-reveal data-reveal-delay="{{ ($idx % 3) * 80 }}">
                    <a href="{{ $faculty->publicUrl('programs/'.$prog->slug_en) }}" class="pub-program-card text-decoration-none" data-tilt-card data-tilt-max="5">
                        <div>
                            <span class="pub-code-pill-light mb-3 d-inline-block">{{ $prog->code }}</span>
                            <h3 class="h5 fw-bold mb-2" style="color: var(--pub-navy);">{{ $prog->translated('name') }}</h3>
                            <p class="small text-muted mb-3">{{ $prog->translated('summary') }}</p>
                        </div>
                        <span class="small fw-semibold" style="color: var(--pub-accent);">{{ $isAr ? 'تفاصيل التخصص' : 'Program Details' }} &rarr;</span>
                    </a>
                </div>
            @endforeach
        </div>

        @if($facilities->isNotEmpty())
        <div id="facilities" class="mt-5 pt-4 border-top">
            <div class="row g-4">
                @foreach($facilities as $lab)
                    <div class="col-lg-6" data-reveal>
                        <div class="pub-card p-4 pub-accent-top-card">
                            <span class="pub-code-pill-light mb-2 d-inline-block">BUSINESS LAB</span>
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
    'ctaTitle' => $isAr ? 'اصنع مستقبلك القيادي في العلوم الإدارية بجامعة MSA' : 'Lead Global Business With MSA Management',
])
@endsection
