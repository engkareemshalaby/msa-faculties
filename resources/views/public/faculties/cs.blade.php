@extends('layouts.public-faculty')

@php
    $isAr = app()->getLocale() === 'ar';
    $facultyAccent = $faculty->secondary_color ?: '#6FCCDD';
    $csPillars = [
        ['tag' => 'AI / ML', 'en' => 'Artificial Intelligence & Deep Learning', 'ar' => 'الذكاء الاصطناعي والتعلم العميق', 'desc_en' => 'LLMs, computer vision, autonomous agents, and GPU-accelerated research labs.', 'desc_ar' => 'نماذج اللغة الكبيرة، الرؤية الحاسوبية، والأنظمة الذكية عبر معامل GPU.'],
        ['tag' => 'SEC', 'en' => 'Cybersecurity & Digital Forensics', 'ar' => 'الأمن السيبراني والأدلة الرقمية', 'desc_en' => 'Defensive operations, penetration testing, cryptography, and cloud security.', 'desc_ar' => 'اختبار الاختراق، التشفير، الدفاع السيبراني، وأمن الحوسبة السحابية.'],
        ['tag' => 'SWE', 'en' => 'Software & Cloud Engineering', 'ar' => 'هندسة البرمجيات والحوسبة السحابية', 'desc_en' => 'Distributed systems, DevOps pipelines, scalable full-stack architectures.', 'desc_ar' => 'الأنظمة الموزعة، بنية السحابة، وهندسة البرمجيات على نطاق المؤسسات.'],
        ['tag' => 'DATA', 'en' => 'Data Science & Analytics', 'ar' => 'علوم البيانات والتحليلات الضخمة', 'desc_en' => 'Predictive modeling, big data pipelines, and visual decision intelligence.', 'desc_ar' => 'النمذجة التنبؤية، هندسة البيانات الضخمة، وذكاء الأعمال المتقدم.'],
    ];
@endphp

@section('content')
{{-- 1. COMPUTER SCIENCE NEURAL MATRIX + TERMINAL HERO --}}
<section class="pub-hero pub-cs-matrix">
    @if($faculty->heroImageUrl())<img src="{{ $faculty->heroImageUrl() }}" alt="" class="pub-hero-photo-backdrop" aria-hidden="true">@endif
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-lg-6" data-reveal>
                <div class="pub-hero-eyebrow">
                    <span style="width:8px;height:8px;border-radius:99px;background:var(--pub-accent);"></span>
                    <span>{{ $isAr ? 'معتمدة من جامعة جرينتش — المملكة المتحدة' : 'B.Sc. (Hons) · University of Greenwich, UK' }}</span>
                </div>

                <h1 class="pub-hero-title">
                    @if($isAr)
                        نبني عقول <span style="color: var(--pub-accent);">الذكاء الاصطناعي</span> وهندسة البرمجيات للمستقبل
                    @else
                        Architecting <span style="color: var(--pub-accent);">AI Systems</span>, Cybersecurity &amp; Next-Gen Software
                    @endif
                </h1>
                <p class="pub-hero-lead">{{ $faculty->translated('description') }}</p>

                <div class="d-flex flex-wrap gap-3">
                    <a href="#programs" class="pub-btn-gold"><span>{{ $isAr ? 'تصفح برامج الحاسب' : 'Explore CS Tracks' }}</span><span>&rarr;</span></a>
                    <a href="#tech-stack" class="pub-btn-ghost-dark"><span>{{ $isAr ? 'مسارات التخصص' : 'Core Research Pillars' }}</span></a>
                </div>
            </div>

            <div class="col-lg-6 pub-3d-stage" data-reveal data-reveal-delay="120">
                <div class="pub-hero-3d-canvas pub-terminal-card" data-tilt-card data-tilt-max="5">
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom border-secondary-subtle">
                        <div class="d-flex align-items-center gap-2">
                            <span style="width:10px;height:10px;border-radius:99px;background:#EF4444;"></span>
                            <span style="width:10px;height:10px;border-radius:99px;background:#F59E0B;"></span>
                            <span style="width:10px;height:10px;border-radius:99px;background:#10B981;"></span>
                            <span class="small font-monospace ms-2" style="color:var(--pub-accent);">msa-cs://neural-core</span>
                        </div>
                        <span class="small font-monospace" style="color:#94A3B8;">B.Sc. HONS</span>
                    </div>

                    {{-- Animated Neural Network + Quantum Compute SVG --}}
                    <div class="pub-hero-svg-frame">
                        <svg viewBox="0 0 560 205" class="w-100" style="height:auto;display:block;" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="MSA Computer Science Neural Network">
                            <g stroke="{{ $facultyAccent }}" stroke-opacity="0.45" stroke-width="1.3">
                                <line x1="75" y1="50" x2="195" y2="38" class="svg-draw"/>
                                <line x1="75" y1="50" x2="195" y2="100" class="svg-draw"/>
                                <line x1="75" y1="100" x2="195" y2="100" class="svg-draw"/>
                                <line x1="75" y1="150" x2="195" y2="100" class="svg-draw"/>
                                <line x1="75" y1="150" x2="195" y2="162" class="svg-draw"/>
                                <line x1="195" y1="38" x2="335" y2="68" class="svg-draw"/>
                                <line x1="195" y1="100" x2="335" y2="68" class="svg-draw"/>
                                <line x1="195" y1="100" x2="335" y2="132" class="svg-draw"/>
                                <line x1="195" y1="162" x2="335" y2="132" class="svg-draw"/>
                                <line x1="335" y1="68" x2="465" y2="100" class="svg-draw"/>
                                <line x1="335" y1="132" x2="465" y2="100" class="svg-draw"/>
                            </g>
                            <g class="svg-spin-slow">
                                <circle cx="465" cy="100" r="38" stroke="{{ $facultyAccent }}" stroke-width="1.6" stroke-dasharray="6 5"/>
                                <circle cx="465" cy="100" r="22" stroke="#E2A246" stroke-width="1.4"/>
                            </g>
                            <circle cx="75" cy="50" r="7" fill="{{ $facultyAccent }}" class="svg-pulse-node"/>
                            <circle cx="75" cy="100" r="6" fill="#FFFFFF"/>
                            <circle cx="75" cy="150" r="7" fill="{{ $facultyAccent }}" class="svg-pulse-node"/>
                            <circle cx="195" cy="38" r="6" fill="#E2A246"/>
                            <circle cx="195" cy="100" r="9" fill="{{ $facultyAccent }}" class="svg-pulse-node"/>
                            <circle cx="195" cy="162" r="6" fill="#FFFFFF"/>
                            <circle cx="335" cy="68" r="8" fill="#E2A246" class="svg-pulse-node"/>
                            <circle cx="335" cy="132" r="8" fill="{{ $facultyAccent }}"/>
                            <circle cx="465" cy="100" r="9" fill="#E2A246"/>
                            <text x="48" y="194" fill="#CBD5E1" font-size="10" font-family="monospace">INPUT LAYER</text>
                            <text x="218" y="194" fill="{{ $facultyAccent }}" font-size="10" font-family="monospace">DEEP NEURAL NET</text>
                            <text x="425" y="194" fill="#E2A246" font-size="10" font-family="monospace">INFERENCE</text>
                        </svg>
                    </div>

                    <div class="font-monospace small p-3 rounded-3" style="background: rgba(4, 22, 40, 0.78); border: 1px solid rgba(111, 204, 221, 0.22); color: #CBD5E1;">
                        <div><span style="color:var(--pub-accent);">$</span> msa-cs --status <span class="text-white">validated:greenwich-uk</span></div>
                        <div><span style="color:#E2A246;">&gt;</span> tracks: [AI, Software_Eng, Cybersecurity, Data_Science]</div>
                        <div><span style="color:#34D399;">✓</span> 4-Year Dual Honours · ACM ICPC &amp; Hackathon Ready<span class="pub-cursor">_</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@include('public.partials.campus-showcase', [
    'title' => $isAr ? 'معامل الذكاء الاصطناعي والأمن السيبراني والحوسبة الفائقة' : 'AI Research Labs, Cyber Range & High-Performance Computing',
])

{{-- 2. TECH RESEARCH PILLARS BENTO --}}
<section id="tech-stack" class="pub-section border-bottom" style="background: var(--pub-surface-soft);">
    <div class="container">
        <div class="mb-4" data-reveal>
            <div class="pub-section-eyebrow">{{ $isAr ? 'محاور الابتكار التقني' : 'Computing Frontiers' }}</div>
            <h2 class="pub-section-title">{{ $isAr ? 'أربعة مسارات تقنية تصنع مهندس المستقبل' : 'Four High-Impact Technology Frontiers' }}</h2>
        </div>
        <div class="row g-4 pub-3d-stage">
            @foreach($csPillars as $i => $pillar)
                <div class="col-md-6 col-lg-3" data-reveal data-reveal-delay="{{ $i * 70 }}">
                    <div class="pub-card p-4 h-100 pub-accent-top-card" data-tilt-card data-tilt-max="5">
                        <span class="pub-code-pill-light font-monospace mb-3 d-inline-block">{{ $pillar['tag'] }}</span>
                        <h3 class="h6 fw-bold mb-2" style="color: var(--pub-navy);">{{ $isAr ? $pillar['ar'] : $pillar['en'] }}</h3>
                        <p class="small text-muted mb-0">{{ $isAr ? $pillar['desc_ar'] : $pillar['desc_en'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 3. DEGREE PROGRAMS --}}
<section id="programs" class="pub-section">
    <div class="container">
        <div class="mb-4" data-reveal>
            <div class="pub-section-eyebrow">{{ $isAr ? 'البرامج الدراسية' : 'Degree Programs' }}</div>
            <h2 class="pub-section-title">{{ $isAr ? 'برامج بكالوريوس علوم الحاسب المعتمدة' : 'Accredited Computer Science Degree Programs' }}</h2>
        </div>
        <div class="row g-4 pub-3d-stage">
            @foreach($programs as $idx => $prog)
                <div class="col-md-6 col-lg-4" data-reveal data-reveal-delay="{{ ($idx % 3) * 80 }}">
                    <a href="{{ $faculty->publicUrl('programs/'.$prog->slug_en) }}" class="pub-program-card text-decoration-none" data-tilt-card data-tilt-max="6">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="pub-major-icon font-monospace fw-bold">{{ $prog->code }}</span>
                                <span class="pub-code-pill-light">{{ $prog->duration_years }} {{ $isAr ? 'سنوات' : 'Yrs' }}</span>
                            </div>
                            <h3 class="h5 fw-bold mb-2" style="color: var(--pub-navy);">{{ $prog->translated('name') }}</h3>
                            <p class="small text-muted mb-3">{{ $prog->translated('summary') }}</p>
                        </div>
                        <div class="pt-3 border-top d-flex justify-content-between small">
                            <span class="text-muted">{{ $prog->credit_hours ? $prog->credit_hours.' '.($isAr ? 'ساعة' : 'Credits') : 'B.Sc. (Hons)' }}</span>
                            <span class="fw-semibold" style="color: var(--pub-navy);">{{ $isAr ? 'عرض الخطة' : 'Explore Program' }} &rarr;</span>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 4. COMPUTING LABS & ACCREDITATION --}}
@if($facilities->isNotEmpty() || $accreditations->isNotEmpty())
<section id="facilities" class="pub-section pub-cs-matrix text-white">
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-start">
            <div class="col-lg-7" data-reveal>
                <div class="pub-section-eyebrow" style="color: var(--pub-accent);">{{ $isAr ? 'معامل الحوسبة والذكاء الاصطناعي' : 'AI, GPU & Cyber Labs' }}</div>
                <h2 class="pub-section-title text-white mb-4">{{ $isAr ? 'بيئة تطوير ومعامل فائقة الأداء' : 'High-Performance Computing Infrastructure' }}</h2>
                <div class="row g-3">
                    @foreach($facilities as $lab)
                        <div class="col-md-6">
                            <div class="pub-dark-card" data-tilt-card data-tilt-max="4">
                                <span class="pub-code-pill mb-2 d-inline-block">{{ $lab->department?->code ?? 'CS' }} LAB</span>
                                <h3 class="h6 fw-bold text-white mb-2">{{ $lab->translated('name') }}</h3>
                                <p class="small mb-2" style="color:#B8C6DA;">{{ $lab->translated('equipment') ?: strip_tags((string) $lab->translated('description')) }}</p>
                                <div class="small font-monospace" style="color:var(--pub-accent);">{{ $lab->translated('location') }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-5" data-reveal data-reveal-delay="120">
                <div class="pub-section-eyebrow" style="color: var(--pub-gold-bright);">{{ $isAr ? 'الاعتماد الدولي' : 'Global Validation' }}</div>
                <h2 class="h4 fw-bold text-white mb-4">{{ $isAr ? 'شهادتان معتمدتان من مصر وبريطانيا' : 'Dual Recognition & Partnerships' }}</h2>
                <div class="d-flex flex-column gap-3">
                    @foreach($accreditations as $acc)
                        <div class="pub-dark-card">
                            <div class="small fw-semibold mb-1" style="color: var(--pub-accent);">{{ $acc->translated('body') }}</div>
                            <h3 class="h6 fw-bold text-white mb-1">{{ $acc->translated('title') }}</h3>
                            <p class="small mb-0" style="color:#B8C6DA;">{{ $acc->translated('summary') }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endif

@include('public.partials.news-events-research')
@include('public.partials.faq-admissions', [
    'ctaTitle' => $isAr ? 'ابدأ مسيرتك في علوم الحاسب والذكاء الاصطناعي' : 'Launch Your Tech Career at MSA CS',
])
@endsection
