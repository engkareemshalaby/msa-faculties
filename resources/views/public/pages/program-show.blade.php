@extends('layouts.public-faculty')

@php
    $isAr = app()->getLocale() === 'ar';
    $layout = $faculty->homepage_layout ?? [];
    $programMeta = $layout['program_metadata'][$program->code] ?? [];
    $deptPortrait = $layout['department_portraits'][$program->code] ?? null;
    $studyTopics = $programMeta['study_topics'] ?? [];
    $electiveTracks = $programMeta['elective_tracks'] ?? [];
    $documents = $programMeta['documents'] ?? [];
    $accreditationNote = $isAr ? ($programMeta['accreditation_note_ar'] ?? null) : ($programMeta['accreditation_note_en'] ?? null);
    $differentiators = $isAr ? ($programMeta['differentiators_ar'] ?? null) : ($programMeta['differentiators_en'] ?? null);
    $activities = $isAr ? ($programMeta['activities_ar'] ?? null) : ($programMeta['activities_en'] ?? null);
    $applyUrl = $layout['apply_url'] ?? ($faculty->publicUrl().'#apply');
    $applyExternal = str_starts_with($applyUrl, 'http');

    $programPhoto = $program->featuredImage?->url()
        ?? ($faculty->slug === 'engineering' && is_file(public_path('images/faculties/engineering-studio.webp'))
            ? asset('images/faculties/engineering-studio.webp')
            : $faculty->heroImageUrl());
@endphp

@section('meta_title', ($program->translated('meta_title') ?: $program->translated('name')).' | '.$faculty->translated('name'))
@section('meta_description', $program->translated('meta_description') ?: $program->translated('summary'))

@section('content')
{{-- Editorial Academic Degree Hero --}}
<section class="ed-hero ed-hero-pattern-architectural_grid">
    <div class="container-ed">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="{{ $faculty->publicUrl() }}" class="text-muted">{{ $faculty->translated('short_name') ?: $faculty->translated('name') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ $faculty->publicUrl('programs') }}" class="text-muted">{{ $isAr ? 'البرامج الأكاديمية' : 'Programs' }}</a></li>
                <li class="breadcrumb-item active fw-semibold" style="color: var(--ed-ink);">{{ $program->code }}</li>
            </ol>
        </nav>

        <div class="row g-4 g-lg-5 align-items-end">
            <div class="col-lg-8">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <span class="ed-tag">{{ $program->code }}</span>
                    @if($program->degree_type)<span class="badge rounded-pill" style="background: var(--ed-ink); color: #FFF;">{{ strtoupper($program->degree_type) }}</span>@endif
                    @if($program->department)<span class="small fw-semibold text-muted">&middot; {{ $program->department->translated('name') }}</span>@endif
                </div>
                <h1 class="ed-display mb-3">{{ $program->translated('name') }}</h1>
                <p class="ed-lead mb-0">{{ $program->translated('summary') }}</p>
            </div>
            <div class="col-lg-4">
                <div class="p-4 rounded-4 text-white" style="background-color: var(--ed-ink); border-top: 4px solid var(--pub-accent);">
                    <div class="row g-3 text-center mb-3">
                        <div class="col-6 border-end border-secondary-subtle">
                            <div class="h2 fw-bold mb-0" style="color: var(--pub-accent);">{{ $program->duration_years ?: ($program->import_metadata['minimum_years_raw'] ?? '—') }}</div>
                            <div class="small text-white-50">{{ $isAr ? 'سنوات الدراسة' : 'Years' }}</div>
                        </div>
                        <div class="col-6">
                            <div class="h2 fw-bold mb-0 text-white">{{ $program->credit_hours ?: '—' }}</div>
                            <div class="small text-white-50">{{ $isAr ? 'ساعة معتمدة' : 'Credit Hours' }}</div>
                        </div>
                    </div>
                    <a href="{{ $applyUrl }}" @if($applyExternal) target="_blank" rel="noopener noreferrer" @endif class="ed-btn-accent w-100 justify-content-center">
                        {{ $isAr ? 'تقدّم لهذا التخصص' : 'Apply for This Degree' }} {!! $applyExternal ? '&nearr;' : '&rarr;' !!}
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Editorial Degree Syllabus & Photography --}}
<section class="ed-section bg-white">
    <div class="container-ed">
        <div class="row g-4 g-lg-5 align-items-start">
            <div class="col-lg-8">
                @if($programPhoto)
                    <div class="ed-photo-frame mb-4" style="aspect-ratio: 16/9;" data-pub-img-reveal>
                        <img src="{{ $programPhoto }}" alt="{{ $program->translated('name') }}" loading="eager">
                    </div>
                @endif

                @if($accreditationNote)
                    <div class="p-4 rounded-4 mb-5" style="background: var(--ed-ink); color: #FFF; border-inline-start: 4px solid var(--pub-accent);" data-pub-reveal>
                        <div class="small fw-bold text-uppercase mb-1" style="color: var(--pub-accent); letter-spacing: 0.1em;">
                            {{ $isAr ? 'اعتماد دولي خاص بالبرنامج' : 'Program-Specific Validation Milestone' }}
                        </div>
                        <p class="small mb-0" style="color: #E2E8F0; line-height: 1.75;">{{ $accreditationNote }}</p>
                    </div>
                @endif

                <div class="mb-5" data-pub-reveal>
                    <div class="ed-kicker mb-3">{{ $isAr ? 'نظرة أكاديمية شاملة' : 'Program Overview' }}</div>
                    <h2 class="ed-h2 mb-3">{{ $isAr ? 'عن البرنامج والمسار العلمي' : 'Curriculum Focus & Academic Rigor' }}</h2>
                    <div class="pub-prose">
                        {!! $program->translated('overview') ?: '<p>'.e($program->translated('summary')).'</p>' !!}
                    </div>
                </div>

                @if(!empty($studyTopics))
                    <div class="mb-5 pt-4 border-top" data-pub-reveal>
                        <div class="ed-kicker mb-2">{{ $isAr ? 'الموضوعات الدراسية الأساسية' : 'Core Study Areas' }}</div>
                        <h3 class="h4 fw-bold mb-3" style="color: var(--ed-ink);">{{ $isAr ? 'محاور المنهج الدراسي' : 'Key Curriculum Topics' }}</h3>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($studyTopics as $topic)
                                <span class="badge rounded-pill px-3 py-2 fw-semibold" style="background: var(--ed-ivory); color: var(--ed-ink); border: 1px solid var(--ed-line); font-size: 0.84rem;">
                                    {{ $topic }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if($differentiators || $activities)
                    <div class="row g-4 mb-5 pt-4 border-top">
                        @if($differentiators)
                            <div class="col-md-6" data-pub-reveal>
                                <div class="p-4 rounded-4 h-100 border" style="background: var(--ed-ivory); border-top: 3px solid var(--pub-accent) !important;">
                                    <h3 class="h5 fw-bold mb-2" style="color: var(--ed-ink);">{{ $isAr ? 'مقومات التميز بالبرنامج' : 'Program Differentiators' }}</h3>
                                    <p class="small mb-0" style="color: var(--ed-muted); line-height: 1.75;">{{ $differentiators }}</p>
                                </div>
                            </div>
                        @endif
                        @if($activities)
                            <div class="col-md-6" data-pub-reveal>
                                <div class="p-4 rounded-4 h-100 border" style="background: var(--ed-ivory); border-top: 3px solid var(--ed-ink) !important;">
                                    <h3 class="h5 fw-bold mb-2" style="color: var(--ed-ink);">{{ $isAr ? 'الأنشطة والتعاون الصناعي' : 'Department Activities & Industry' }}</h3>
                                    <p class="small mb-0" style="color: var(--ed-muted); line-height: 1.75;">{{ $activities }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                @endif

                @if(!empty($electiveTracks))
                    <div class="mb-5 pt-4 border-top" data-pub-reveal>
                        <div class="ed-kicker mb-2">{{ $isAr ? 'التخصصات الاختيارية' : 'Senior Specialization Tracks' }}</div>
                        <h3 class="h4 fw-bold mb-4" style="color: var(--ed-ink);">{{ $isAr ? 'المسارات الاختيارية والمقررات' : 'Elective Tracks & Course Codes' }}</h3>
                        <div class="row g-3">
                            @foreach($electiveTracks as $track)
                                <div class="col-md-6">
                                    <div class="p-4 rounded-4 h-100 border" style="background: var(--ed-ivory); border-inline-start: 3px solid var(--pub-accent) !important;">
                                        <h4 class="h6 fw-bold mb-3" style="color: var(--ed-ink);">{{ $isAr ? ($track['name_ar'] ?? $track['name_en']) : ($track['name_en'] ?? $track['name_ar']) }}</h4>
                                        <ul class="list-unstyled small mb-0 d-flex flex-column gap-2" style="color: var(--ed-muted);">
                                            @foreach($track['courses'] ?? [] as $course)
                                                <li class="d-flex align-items-start gap-2">
                                                    <span style="color: var(--pub-accent);">&bull;</span>
                                                    <span>{{ $course }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if(!empty($documents))
                    <div class="mb-5 pt-4 border-top" data-pub-reveal>
                        <div class="ed-kicker mb-2">{{ $isAr ? 'الوثائق الرسمية والخطط الدراسية' : 'Official Handbooks & Plans' }}</div>
                        <h3 class="h4 fw-bold mb-3" style="color: var(--ed-ink);">{{ $isAr ? 'دليل الطالب والخطط الدراسية (PDF)' : 'Student Handbooks, Five-Year Plans & Objectives' }}</h3>
                        <div class="d-flex flex-column gap-2">
                            @foreach($documents as $doc)
                                <a href="{{ $doc['url'] }}" target="_blank" rel="noopener noreferrer"
                                   class="p-3 rounded-3 border d-flex align-items-center justify-content-between gap-3 text-decoration-none"
                                   style="background: var(--ed-ivory); color: var(--ed-ink);">
                                    <div class="min-w-0">
                                        <div class="fw-bold small">{{ $isAr ? ($doc['label_ar'] ?? $doc['label_en']) : ($doc['label_en'] ?? $doc['label_ar']) }}</div>
                                        <div class="small font-monospace text-truncate" style="color: var(--ed-muted); font-size: 0.76rem;">{{ $doc['filename'] }}</div>
                                    </div>
                                    <span class="badge rounded-pill flex-shrink-0 px-3 py-2" style="background: var(--ed-ink); color: #FFF;">PDF &nearr;</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="row g-4 pt-4 border-top">
                    @if($program->translated('admission_requirements'))
                        <div class="col-md-6" data-pub-reveal>
                            <div class="p-4 rounded-4 h-100" style="background: var(--ed-stone); border-top: 3px solid var(--pub-accent);">
                                <h3 class="h5 fw-bold mb-2" style="color: var(--ed-ink);">{{ $isAr ? 'شروط الالتحاق والقبول' : 'Admission Requirements' }}</h3>
                                <div class="small text-muted" style="line-height: 1.75;">{!! nl2br(e($program->translated('admission_requirements'))) !!}</div>
                            </div>
                        </div>
                    @endif
                    @if($program->translated('career_opportunities'))
                        <div class="col-md-6" data-pub-reveal>
                            <div class="p-4 rounded-4 h-100" style="background: var(--ed-stone); border-top: 3px solid var(--ed-ink);">
                                <h3 class="h5 fw-bold mb-2" style="color: var(--ed-ink);">{{ $isAr ? 'المسارات المهنية للخريجين' : 'Graduate Career Pathways' }}</h3>
                                <div class="small text-muted" style="line-height: 1.75;">{!! nl2br(e($program->translated('career_opportunities'))) !!}</div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Sticky Sidebar: Department Leader + Adjacent Faculty Programs + Labs Link --}}
            <div class="col-lg-4 sticky-lg-top" style="top: 100px;">
                @if($program->department && ($program->department->head_name_en || $program->department->head_name_ar))
                    <div class="p-4 rounded-4 border mb-4 bg-white" style="border-top: 3px solid var(--pub-accent) !important;">
                        <div class="small fw-bold text-uppercase mb-3" style="letter-spacing: 0.1em; color: var(--ed-muted);">{{ $isAr ? 'قيادة القسم العلمي' : 'Department Leadership' }}</div>
                        <div class="d-flex align-items-center gap-3">
                            @if($deptPortrait && is_file(public_path($deptPortrait)))
                                <img src="{{ asset($deptPortrait) }}" alt="{{ $program->department->head_name_en }}" class="rounded-3 flex-shrink-0" style="width: 64px; height: 74px; object-fit: cover; border: 2px solid var(--pub-accent);" loading="lazy">
                            @else
                                <div class="rounded-3 d-flex align-items-center justify-content-center fw-bold flex-shrink-0" style="width: 56px; height: 56px; background: var(--ed-ink); color: #FFF; border: 2px solid var(--pub-accent);">
                                    {{ $program->code }}
                                </div>
                            @endif
                            <div>
                                <div class="fw-bold" style="color: var(--ed-ink);">{{ $isAr ? ($program->department->head_name_ar ?: $program->department->head_name_en) : ($program->department->head_name_en ?: $program->department->head_name_ar) }}</div>
                                <div class="small text-muted">{{ $program->department->translated('name') }}</div>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="p-4 rounded-4 border mb-4" style="background: var(--ed-stone);">
                    <div class="small fw-bold text-uppercase mb-3" style="letter-spacing: 0.1em; color: var(--ed-muted);">{{ $isAr ? 'برامج أخرى في الكلية' : 'Other Faculty Programs' }}</div>
                    <div class="d-flex flex-column gap-1">
                        @foreach($programs as $other)
                            <a href="{{ $faculty->publicUrl('programs/'.$other->slug_en) }}"
                               class="d-flex justify-content-between align-items-center p-2 rounded-3 text-decoration-none {{ $other->id === $program->id ? 'bg-white fw-bold border' : '' }}"
                               style="color: var(--ed-ink); {{ $other->id === $program->id ? 'border-inline-start: 3px solid var(--pub-accent) !important;' : '' }}">
                                <span class="small text-truncate">{{ $other->translated('name') }}</span>
                                <span class="small font-monospace fw-bold ms-2" style="color: var(--pub-accent);">{{ $other->code }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="p-4 rounded-4 text-white" style="background-color: var(--ed-ink);">
                    <h3 class="h6 fw-bold mb-2">{{ $isAr ? 'تعرّف على المعامل والاستوديوهات' : 'Explore Learning Environments' }}</h3>
                    <p class="small mb-3" style="color: #CBD5E1;">{{ $isAr ? 'اطلع على المعامل والاستوديوهات والورش التي يطبق فيها طلاب الكلية التجارب العملية ومشاريع التخرج.' : 'Discover the laboratories, studios, and applied project environments supporting this degree.' }}</p>
                    <a href="{{ $faculty->publicUrl('facilities') }}" class="ed-btn-outline ed-btn-outline-light py-2 px-3 small w-100 justify-content-center">{{ $isAr ? 'دليل المعامل والمرافق' : 'View Facilities' }} &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
