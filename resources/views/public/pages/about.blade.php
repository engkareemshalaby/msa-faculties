@extends('layouts.public-faculty')

@php
    $isAr = app()->getLocale() === 'ar';
    $layout = $faculty->homepage_layout ?? [];
    $heroPhoto = $faculty->heroImageUrl();
    $leadership = $layout['leadership'] ?? null;
    $certificates = $layout['certificates'] ?? [];
    $studioPhoto = $faculty->slug === 'engineering' && is_file(public_path('images/faculties/engineering-studio.webp'))
        ? asset('images/faculties/engineering-studio.webp')
        : $heroPhoto;
@endphp

@section('meta_title', ($isAr ? 'عن الكلية' : 'About the Faculty').' | '.$faculty->translated('name'))
@section('meta_description', $faculty->translated('description'))

@section('content')
{{-- Internal Editorial Hero: About the Faculty --}}
<section class="ed-hero ed-hero-pattern-architectural_grid">
    <div class="container-ed">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="{{ $faculty->publicUrl() }}" class="text-muted">{{ $faculty->translated('short_name') ?: $faculty->translated('name') }}</a></li>
                <li class="breadcrumb-item active fw-semibold" style="color: var(--ed-ink);">{{ $isAr ? 'عن الكلية' : 'About' }}</li>
            </ol>
        </nav>

        <div class="row g-4 g-lg-5 align-items-end">
            <div class="col-lg-7">
                <div class="ed-kicker mb-3">{{ $isAr ? 'الهوية والرسالة الأكاديمية' : 'Academic Identity & Mission' }}</div>
                <h1 class="ed-display mb-3">{{ $faculty->translated('name') }}</h1>
                <p class="ed-lead mb-0">{{ $faculty->translated('description') }}</p>
            </div>
            <div class="col-lg-5">
                @if($heroPhoto)
                    <div class="ed-photo-frame" style="aspect-ratio: 16/10;" data-pub-img-reveal>
                        <img src="{{ $heroPhoto }}" alt="{{ $faculty->translated('name') }}" loading="eager">
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- Sticky Section Sub-Navigation --}}
<nav class="ed-subnav" aria-label="About section navigation">
    <div class="container d-flex gap-4 overflow-x-auto">
        <a href="#overview" class="ed-subnav-link active">{{ $isAr ? 'نبذة عن الكلية' : 'Overview' }}</a>
        <a href="#departments" class="ed-subnav-link">{{ $isAr ? 'الأقسام العلمية' : 'Departments' }}</a>
        <a href="#accreditation" class="ed-subnav-link">{{ $isAr ? 'الاعتماد الأكاديمي' : 'Accreditations' }}</a>
        <a href="#faqs" class="ed-subnav-link">{{ $isAr ? 'الأسئلة الشائعة' : 'FAQs' }}</a>
    </div>
</nav>

{{-- Editorial Overview & Academic Pillars --}}
<section id="overview" class="ed-section bg-white">
    <div class="container-ed">
        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-lg-6" data-pub-reveal>
                <div class="ed-kicker mb-3">{{ $isAr ? 'منظومة التعليم التطبيقي' : 'Applied Academic Philosophy' }}</div>
                <h2 class="ed-h2 mb-3">{{ $isAr ? 'تأهيل أكاديمي ومهني وفق المعايير العالمية' : 'Rigorous Scholarship Paired With Practical Mastery' }}</h2>
                <p class="ed-lead mb-4">
                    {{ $isAr ? 'تلتزم الكلية بتقديم تعليم جامعي متكامل يربط بين المناهج الحديثة والتدريب المعملي والبحث العلمي التطبيقي لإعداد خريجين قادرين على المنافسة محليًا ودوليًا.' : 'Our academic model unites rigorous foundational theory, modern laboratories, multidisciplinary design projects, and international quality benchmarks.' }}
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ $faculty->publicUrl('programs') }}" class="ed-btn-accent">{{ $isAr ? 'تصفح البرامج الدراسية' : 'Explore Degree Programs' }} &rarr;</a>
                    <a href="{{ $faculty->publicUrl('facilities') }}" class="ed-btn-outline">{{ $isAr ? 'المعامل والمرافق' : 'Labs & Facilities' }}</a>
                </div>
            </div>
            <div class="col-lg-6">
                @if(!empty($leadership['image']))
                    <div class="p-4 p-md-5 rounded-4 border" style="background: var(--ed-ivory); border-top: 4px solid var(--pub-accent) !important;" data-pub-reveal>
                        <div class="row g-4 align-items-center">
                            <div class="col-sm-5">
                                <div class="ed-photo-frame" style="aspect-ratio: 4/5;">
                                    <img src="{{ asset($leadership['image']) }}" alt="{{ $isAr ? $leadership['name_ar'] : $leadership['name_en'] }}" loading="lazy">
                                </div>
                            </div>
                            <div class="col-sm-7">
                                <div class="ed-kicker mb-2">{{ $isAr ? 'القيادة الأكاديمية' : 'Academic Leadership' }}</div>
                                <h3 class="h4 fw-bold mb-2" style="color: var(--ed-ink);">{{ $isAr ? $leadership['name_ar'] : $leadership['name_en'] }}</h3>
                                <p class="small text-muted mb-0" style="line-height: 1.75;">{{ $isAr ? $leadership['role_ar'] : $leadership['role_en'] }}</p>
                            </div>
                        </div>
                    </div>
                @elseif($studioPhoto)
                    <div class="ed-photo-frame" style="aspect-ratio: 16/10;" data-pub-img-reveal>
                        <img src="{{ $studioPhoto }}" alt="{{ $faculty->translated('name') }}" loading="lazy">
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- Departments Directory --}}
@if($departments->isNotEmpty())
<section id="departments" class="ed-section ed-section-stone border-top border-bottom">
    <div class="container-ed">
        <div class="mb-5" data-pub-reveal>
            <div class="ed-kicker mb-2">{{ $isAr ? 'الهيكل الأكاديمي' : 'Academic Structure' }}</div>
            <h2 class="ed-h2 mb-0">{{ $isAr ? 'الأقسام العلمية بالكلية' : 'Academic Departments' }}</h2>
        </div>

        <div class="row g-4" data-pub-stagger>
            @foreach($departments as $idx => $dept)
                <div class="col-md-6 col-lg-4" data-pub-stagger-item>
                    <div class="p-4 bg-white rounded-4 h-100 border" style="border-top: 3px solid var(--pub-accent) !important;">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="ed-program-num">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="badge rounded-pill" style="background: var(--ed-stone); color: var(--ed-ink);">{{ $dept->code }}</span>
                        </div>
                        <h3 class="h5 fw-bold mb-2" style="color: var(--ed-ink);">{{ $dept->translated('name') }}</h3>
                        <p class="small text-muted mb-3">{{ strip_tags((string) $dept->translated('description')) }}</p>
                        <div class="small fw-semibold" style="color: var(--ed-ink);">
                            {{ $dept->academic_programs_count }} {{ $isAr ? 'برنامج أكاديمي' : 'Degree Program(s)' }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Accreditation Dossier --}}
@if($accreditations->isNotEmpty())
<section id="accreditation" class="ed-section ed-section-ink">
    <div class="container-ed">
        <div class="mb-5" data-pub-reveal>
            <div class="ed-kicker ed-kicker-light mb-2">{{ $isAr ? 'الجودة والاعتماد' : 'Accreditation & Validation' }}</div>
            <h2 class="ed-h2 text-white mb-0">{{ $isAr ? 'شهادات الاعتماد والاعتراف الأكاديمي' : 'Official Recognition & Quality Standards' }}</h2>
        </div>
        <div class="row g-4" data-pub-stagger>
            @foreach($accreditations as $acc)
                <div class="col-lg-4" data-pub-stagger-item>
                    <div class="p-4 rounded-4 h-100" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.12); border-top: 3px solid var(--pub-accent);">
                        <span class="ed-tag mb-3">{{ $acc->certificate_number ?: 'ACCREDITED' }}</span>
                        <h3 class="h5 fw-bold text-white mb-2">{{ $acc->translated('title') }}</h3>
                        <div class="small fw-semibold mb-2" style="color: var(--ed-gold);">{{ $acc->translated('body') }}</div>
                        <p class="small mb-0" style="color: #C7D4E5;">{{ $acc->translated('summary') }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        @if(!empty($certificates))
            <div class="mt-5 pt-4 border-top" style="border-color: rgba(255,255,255,0.12) !important;">
                <div class="ed-kicker ed-kicker-light mb-3">{{ $isAr ? 'وثائق وشهادات الاعتماد الرسمية' : 'Official Accreditation Certificates' }}</div>
                <div class="row g-4">
                    @foreach($certificates as $cert)
                        <div class="col-md-6 col-lg-5" data-pub-reveal>
                            <a href="{{ asset($cert['image']) }}" target="_blank" rel="noopener" class="d-block p-3 rounded-4 text-decoration-none" style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.14);">
                                <div class="rounded-3 overflow-hidden mb-3 bg-white">
                                    <img src="{{ asset($cert['image']) }}" alt="{{ $isAr ? $cert['title_ar'] : $cert['title_en'] }}" class="w-100" style="aspect-ratio: 4/3; object-fit: contain;" loading="lazy">
                                </div>
                                <div class="d-flex justify-content-between align-items-center text-white small fw-semibold">
                                    <span>{{ $isAr ? $cert['title_ar'] : $cert['title_en'] }}</span>
                                    <span style="color: var(--pub-accent);">&nearr;</span>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endif

{{-- FAQs & Contact --}}
@if($faqs->isNotEmpty())
<section id="faqs" class="ed-section bg-white">
    <div class="container" style="max-width: 920px;" data-pub-reveal>
        <div class="ed-kicker mb-2">{{ $isAr ? 'إجابات سريعة' : 'Prospective Students' }}</div>
        <h2 class="ed-h2 mb-4">{{ $isAr ? 'الأسئلة الشائعة' : 'Frequently Asked Questions' }}</h2>
        <div class="accordion pub-accordion" id="aboutFaqAccordion">
            @foreach($faqs as $i => $faq)
                <div class="accordion-item">
                    <h3 class="accordion-header">
                        <button class="accordion-button {{ $i > 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#aboutFaq_{{ $faq->id }}">
                            {{ $faq->translated('question') }}
                        </button>
                    </h3>
                    <div id="aboutFaq_{{ $faq->id }}" class="accordion-collapse collapse {{ $i === 0 ? 'show' : '' }}" data-bs-parent="#aboutFaqAccordion">
                        <div class="accordion-body small text-muted">{!! $faq->translated('answer') !!}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<x-pub.admissions-cta :faculty="$faculty" />
@endsection
