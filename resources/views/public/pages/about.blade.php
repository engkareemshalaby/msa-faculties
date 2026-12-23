@extends('layouts.public-faculty')

@php
    $isAr = app()->getLocale() === 'ar';
    $layout = $faculty->homepage_layout ?? [];
    $heroPhoto = $faculty->heroImageUrl();
    $leadership = $layout['leadership'] ?? null;
    $certificates = $layout['certificates'] ?? [];
    $vision = $isAr ? ($layout['vision_ar'] ?? null) : ($layout['vision_en'] ?? null);
    $mission = $isAr ? ($layout['mission_ar'] ?? null) : ($layout['mission_en'] ?? null);
    $values = $layout['values'] ?? [];
    $strategicGoals = $layout['strategic_goals'] ?? [];
    $admissionCerts = $layout['admission_certificates'] ?? [];
    $fieldsOfStudy = $layout['fields_of_study'] ?? [];
    $facultyDocuments = $layout['faculty_documents'] ?? [];
    $studentActivities = $layout['student_activities'] ?? [];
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
        @if($vision || $mission)
            <a href="#vision-mission" class="ed-subnav-link">{{ $isAr ? 'الرؤية والرسالة' : 'Vision & Mission' }}</a>
        @endif
        <a href="#departments" class="ed-subnav-link">{{ $isAr ? 'الأقسام العلمية' : 'Departments' }}</a>
        @if(!empty($admissionCerts))
            <a href="#admissions" class="ed-subnav-link">{{ $isAr ? 'شروط القبول' : 'Admissions' }}</a>
        @endif
        @if(!empty($facultyDocuments))
            <a href="#documents" class="ed-subnav-link">{{ $isAr ? 'الأدلة والوثائق' : 'Handbooks & PDFs' }}</a>
        @endif
        <a href="#accreditation" class="ed-subnav-link">{{ $isAr ? 'الاعتماد الأكاديمي' : 'Accreditations' }}</a>
        <a href="#faqs" class="ed-subnav-link">{{ $isAr ? 'الأسئلة الشائعة' : 'FAQs' }}</a>
    </div>
</nav>

{{-- Editorial Overview & Dean's Welcome Note --}}
<section id="overview" class="ed-section bg-white">
    <div class="container-ed">
        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-lg-6" data-pub-reveal>
                <div class="ed-kicker mb-3">{{ $isAr ? 'منظومة التعليم التطبيقي' : 'Applied Academic Philosophy' }}</div>
                <h2 class="ed-h2 mb-3">{{ $isAr ? 'تأهيل أكاديمي ومهني وفق المعايير العالمية' : 'Rigorous Scholarship Paired With Practical Mastery' }}</h2>
                <p class="ed-body-copy mb-4">
                    {{ $faculty->translated('description') }}
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ $faculty->publicUrl('programs') }}" class="ed-btn-accent">{{ $isAr ? 'تصفح البرامج الدراسية' : 'Explore Degree Programs' }} &rarr;</a>
                    <a href="{{ $faculty->publicUrl('staff') }}" class="ed-btn-outline">{{ $isAr ? 'القيادة وهيئة التدريس' : 'Leadership & Staff' }}</a>
                </div>
            </div>
            <div class="col-lg-6">
                @if(!empty($leadership['name_en']) || !empty($leadership['name_ar']))
                    <div class="p-4 p-md-5 rounded-4 border" style="background: var(--ed-ivory); border-top: 4px solid var(--pub-accent) !important;" data-pub-reveal>
                        <div class="row g-4 align-items-center">
                            @if(!empty($leadership['image']) && is_file(public_path($leadership['image'])))
                                <div class="col-sm-4">
                                    <div class="ed-photo-frame" style="aspect-ratio: 4/5;">
                                        <img src="{{ asset($leadership['image']) }}" alt="{{ $isAr ? ($leadership['name_ar'] ?? $leadership['name_en']) : ($leadership['name_en'] ?? $leadership['name_ar']) }}" loading="lazy">
                                    </div>
                                </div>
                            @endif
                            <div class="{{ !empty($leadership['image']) && is_file(public_path($leadership['image'])) ? 'col-sm-8' : 'col-12' }}">
                                <div class="ed-kicker mb-2">{{ $isAr ? 'كلمة عمادة الكلية' : 'Dean’s Welcome Note' }}</div>
                                <h3 class="h4 fw-bold mb-1" style="color: var(--ed-ink);">{{ $isAr ? ($leadership['name_ar'] ?? $leadership['name_en']) : ($leadership['name_en'] ?? $leadership['name_ar']) }}</h3>
                                <p class="small fw-semibold mb-2" style="color: var(--ed-gold);">{{ $isAr ? ($leadership['role_ar'] ?? '') : ($leadership['role_en'] ?? '') }}</p>
                                @if(!empty($leadership['welcome_en']) || !empty($leadership['welcome_ar']))
                                    <p class="small mb-0" style="color: var(--ed-muted); line-height: 1.75;">
                                        {{ $isAr ? ($leadership['welcome_ar'] ?? $leadership['welcome_en']) : ($leadership['welcome_en'] ?? $leadership['welcome_ar']) }}
                                    </p>
                                @endif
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

{{-- Vision, Mission, Core Values & Strategic Goals --}}
@if($vision || $mission || !empty($values) || !empty($strategicGoals))
<section id="vision-mission" class="ed-section ed-section-ivory border-top">
    <div class="container-ed">
        <div class="row g-4 mb-4">
            @if($vision)
                <div class="col-lg-6" data-pub-reveal>
                    <div class="p-4 p-md-5 bg-white rounded-4 h-100 border" style="border-top: 4px solid var(--pub-accent) !important;">
                        <div class="ed-kicker mb-2">{{ $isAr ? 'الرؤية المؤسسية' : 'Faculty Vision' }}</div>
                        <h3 class="h4 fw-bold mb-3" style="color: var(--ed-ink);">{{ $isAr ? 'رؤية الكلية' : 'Our Vision' }}</h3>
                        <p class="ed-body-copy mb-0">{{ $vision }}</p>
                    </div>
                </div>
            @endif
            @if($mission)
                <div class="col-lg-6" data-pub-reveal>
                    <div class="p-4 p-md-5 bg-white rounded-4 h-100 border" style="border-top: 4px solid var(--ed-ink) !important;">
                        <div class="ed-kicker mb-2">{{ $isAr ? 'الرسالة الأكاديمية' : 'Faculty Mission' }}</div>
                        <h3 class="h4 fw-bold mb-3" style="color: var(--ed-ink);">{{ $isAr ? 'رسالة الكلية' : 'Our Mission' }}</h3>
                        <p class="ed-body-copy mb-0">{{ $mission }}</p>
                    </div>
                </div>
            @endif
        </div>

        @if(!empty($values) || !empty($strategicGoals))
            <div class="row g-4">
                @if(!empty($values))
                    <div class="col-lg-5" data-pub-reveal>
                        <div class="p-4 bg-white rounded-4 h-100 border">
                            <div class="ed-kicker mb-3">{{ $isAr ? 'القيم الجوهرية' : 'Core Institutional Values' }}</div>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($values as $val)
                                    <span class="badge rounded-pill px-3 py-2 fw-semibold" style="background: var(--ed-ivory); color: var(--ed-ink); border: 1px solid var(--ed-line); font-size: 0.84rem;">
                                        {{ $isAr ? ($val['ar'] ?? $val['en']) : ($val['en'] ?? $val['ar']) }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
                @if(!empty($strategicGoals))
                    <div class="col-lg-7" data-pub-reveal>
                        <div class="p-4 bg-white rounded-4 h-100 border">
                            <div class="ed-kicker mb-3">{{ $isAr ? 'الأهداف الاستراتيجية' : 'Strategic Goals' }}</div>
                            <div class="row g-2">
                                @foreach($strategicGoals as $gIdx => $goal)
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-start gap-2 small" style="color: var(--ed-ink); line-height: 1.65;">
                                            <span class="font-monospace fw-bold" style="color: var(--pub-accent);">{{ str_pad((string) ($gIdx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                            <span>{{ $isAr ? ($goal['ar'] ?? $goal['en']) : ($goal['en'] ?? $goal['ar']) }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        @endif
    </div>
</section>
@endif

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
                        @if($dept->head_name_en || $dept->head_name_ar)
                            <div class="small mb-2" style="color: var(--ed-muted);">
                                <span class="fw-semibold" style="color: var(--ed-ink);">{{ $isAr ? ($dept->head_name_ar ?: $dept->head_name_en) : ($dept->head_name_en ?: $dept->head_name_ar) }}</span>
                            </div>
                        @endif
                        @if($dept->academic_programs_count > 0)
                            <div class="small fw-semibold" style="color: var(--ed-gold);">
                                {{ $dept->academic_programs_count }} {{ $isAr ? 'برنامج أكاديمي' : 'Degree Program(s)' }}
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Academic Fields of Study (Explicitly Distinguished From Organizational Departments) --}}
@if(!empty($fieldsOfStudy))
<section id="fields-of-study" class="ed-section bg-white border-bottom">
    <div class="container-ed" data-pub-reveal>
        <div class="ed-kicker mb-2">{{ $isAr ? 'المجالات والتخصصات العلمية' : 'Academic Study Areas' }}</div>
        <h2 class="ed-h2 mb-3">{{ $isAr ? 'مجالات الدراسة داخل الكلية' : 'Core Fields of Study' }}</h2>
        <p class="ed-body-copy mb-4">
            {{ $isAr ? 'تمثل هذه المجالات المحاور العلمية التي يغطيها البرنامج الدراسي (وهي مجالات دراسية وليست درجات بكالوريوس مستقلة).' : 'Core disciplinary areas covered within the faculty’s curriculum (academic study fields, distinct from standalone degree awards).' }}
        </p>
        <div class="d-flex flex-wrap gap-2">
            @foreach($fieldsOfStudy as $fs)
                <span class="badge rounded-pill px-4 py-2 fw-semibold" style="background: var(--ed-ivory); color: var(--ed-ink); border: 1px solid var(--ed-line); font-size: 0.9rem;">
                    {{ $isAr ? ($fs['ar'] ?? $fs['en']) : ($fs['en'] ?? $fs['ar']) }}
                </span>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Official Faculty Handbooks, Bylaws & Specifications --}}
@if(!empty($facultyDocuments))
<section id="documents" class="ed-section ed-section-ivory border-bottom">
    <div class="container-ed" data-pub-reveal>
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <div class="ed-kicker mb-2">{{ $isAr ? 'الوثائق الرسمية واللوائح' : 'Official Handbooks & Bylaws' }}</div>
                <h2 class="ed-h2 mb-0">{{ $isAr ? 'الأدلة الدراسية والخطط واللوائح (PDF)' : 'Student Handbooks, Plans & Specifications' }}</h2>
            </div>
            <span class="badge rounded-pill px-3 py-2" style="background: var(--ed-ink); color: #FFF;">{{ count($facultyDocuments) }} {{ $isAr ? 'وثيقة رسمية' : 'Official Document(s)' }}</span>
        </div>
        <div class="row g-3">
            @foreach(array_slice($facultyDocuments, 0, 12) as $doc)
                <div class="col-md-6 col-lg-4">
                    <a href="{{ $doc['url'] }}" target="_blank" rel="noopener noreferrer"
                       class="p-3 bg-white rounded-3 border d-flex align-items-center justify-content-between gap-3 text-decoration-none h-100"
                       style="color: var(--ed-ink); border-inline-start: 3px solid var(--pub-accent) !important;">
                        <div class="min-w-0">
                            <div class="fw-bold small text-truncate">{{ $isAr ? ($doc['label_ar'] ?? $doc['label_en']) : ($doc['label_en'] ?? $doc['label_ar']) }}</div>
                            <div class="small font-monospace text-truncate" style="color: var(--ed-muted); font-size: 0.74rem;">{{ $doc['filename'] ?? 'PDF' }}</div>
                        </div>
                        <span class="badge rounded-pill flex-shrink-0" style="background: var(--ed-ink); color: #FFF;">PDF &nearr;</span>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Student Activities & Clubs --}}
@if(!empty($studentActivities))
<section class="ed-section bg-white border-bottom">
    <div class="container-ed" data-pub-reveal>
        <div class="ed-kicker mb-2">{{ $isAr ? 'الحياة الجامعية والأنشطة' : 'Student Life & Initiatives' }}</div>
        <h2 class="h3 fw-bold mb-4" style="color: var(--ed-ink);">{{ $isAr ? 'الأنشطة الطلابية والمسابقات' : 'Student Activities, Models & Competitions' }}</h2>
        <div class="d-flex flex-wrap gap-2">
            @foreach($studentActivities as $act)
                <a href="{{ $act['url'] ?: '#' }}" @if(!empty($act['url'])) target="_blank" rel="noopener noreferrer" @endif
                   class="badge rounded-pill px-4 py-2 text-decoration-none fw-semibold"
                   style="background: var(--ed-ivory); color: var(--ed-ink); border: 1px solid var(--ed-line); font-size: 0.88rem;">
                    {{ $isAr ? ($act['ar'] ?? $act['en']) : ($act['en'] ?? $act['ar']) }} @if(!empty($act['url'])) &nearr; @endif
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Published Admission Requirements by Certificate --}}
@if(!empty($admissionCerts))
<section id="admissions" class="ed-section bg-white border-bottom">
    <div class="container-ed">
        <div class="row g-4 align-items-end mb-4" data-pub-reveal>
            <div class="col-lg-8">
                <div class="ed-kicker mb-2">{{ $isAr ? 'متطلبات القبول المنشورة' : 'Published Admission Requirements' }}</div>
                <h2 class="ed-h2 mb-2">{{ $isAr ? 'الشهادات المقبولة للالتحاق بالكلية' : 'Accepted Secondary Qualifications' }}</h2>
                <p class="ed-body-copy mb-0">
                    {{ $isAr ? 'ملخص الشروط المنشورة عبر دليل القبول الرسمي؛ يُرجى التأكد من شروط الدفعة السارية مع مكتب القبول بجامعة MSA.' : 'Summary of requirements published on the official faculty admission guide; verify current intake rules and score equivalences with the MSA Admission Office.' }}
                </p>
            </div>
            @if(!empty($layout['apply_url']))
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ $layout['apply_url'] }}" target="_blank" rel="noopener noreferrer" class="ed-btn-accent">
                        {{ $isAr ? 'بوابة التقديم الإلكتروني' : 'Online Admissions Portal' }} &nearr;
                    </a>
                </div>
            @endif
        </div>

        <div class="row g-3" data-pub-stagger>
            @foreach($admissionCerts as $cert)
                <div class="col-md-6 col-lg-3" data-pub-stagger-item>
                    <div class="p-4 rounded-4 h-100 border" style="background: var(--ed-ivory); border-top: 3px solid var(--pub-accent) !important;">
                        <h3 class="h6 fw-bold mb-2" style="color: var(--ed-ink);">{{ $isAr ? ($cert['name_ar'] ?? $cert['name_en']) : ($cert['name_en'] ?? $cert['name_ar']) }}</h3>
                        <p class="small mb-0" style="color: var(--ed-muted); line-height: 1.65;">{{ $isAr ? ($cert['summary_ar'] ?? $cert['summary_en']) : ($cert['summary_en'] ?? $cert['summary_ar']) }}</p>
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
            @php($accCol = $accreditations->count() === 4 ? 'col-md-6 col-xl-3' : 'col-lg-4')
            @foreach($accreditations as $acc)
                <div class="{{ $accCol }}" data-pub-stagger-item>
                    <div class="p-4 rounded-4 h-100" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.12); border-top: 3px solid var(--pub-accent);">
                        <span class="ed-tag mb-3">{{ $acc->certificate_number ?: 'ACCREDITED' }}</span>
                        <h3 class="h5 fw-bold text-white mb-2">{{ $acc->translated('title') }}</h3>
                        <div class="small fw-semibold mb-2" style="color: var(--ed-gold);">{{ $acc->translated('body') }}</div>
                        <p class="small mb-0" style="color: #C7D4E5; line-height: 1.7;">{{ $acc->translated('summary') }}</p>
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
                            <a href="{{ asset($cert['image']) }}" target="_blank" rel="noopener" class="d-block p-3 rounded-4 text-decoration-none h-100" style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.14);">
                                <div class="rounded-3 overflow-hidden mb-3 bg-white">
                                    <img src="{{ asset($cert['image']) }}" alt="{{ $isAr ? $cert['title_ar'] : $cert['title_en'] }}" class="w-100" style="aspect-ratio: 4/3; object-fit: contain;" loading="lazy">
                                </div>
                                <div class="d-flex justify-content-between align-items-center text-white small fw-semibold gap-2">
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
