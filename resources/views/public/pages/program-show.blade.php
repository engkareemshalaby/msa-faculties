@extends('layouts.public-faculty')

@php
    $isAr = app()->getLocale() === 'ar';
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
                            <div class="h2 fw-bold mb-0" style="color: var(--pub-accent);">{{ $program->duration_years ?: 4 }}</div>
                            <div class="small text-white-50">{{ $isAr ? 'سنوات الدراسة' : 'Years' }}</div>
                        </div>
                        <div class="col-6">
                            <div class="h2 fw-bold mb-0 text-white">{{ $program->credit_hours ?: '—' }}</div>
                            <div class="small text-white-50">{{ $isAr ? 'ساعة معتمدة' : 'Credit Hours' }}</div>
                        </div>
                    </div>
                    <a href="{{ $faculty->publicUrl() }}#apply" class="ed-btn-accent w-100 justify-content-center">{{ $isAr ? 'تقدّم لهذا التخصص' : 'Apply for This Degree' }} &rarr;</a>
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
                    <div class="ed-photo-frame mb-5" style="aspect-ratio: 16/9;" data-pub-img-reveal>
                        <img src="{{ $programPhoto }}" alt="{{ $program->translated('name') }}" loading="eager">
                    </div>
                @endif

                <div class="mb-5" data-pub-reveal>
                    <div class="ed-kicker mb-3">{{ $isAr ? 'نظرة أكاديمية شاملة' : 'Program Overview' }}</div>
                    <h2 class="ed-h2 mb-3">{{ $isAr ? 'عن البرنامج والمسار العلمي' : 'Curriculum Focus & Academic Rigor' }}</h2>
                    <div class="pub-prose">
                        {!! $program->translated('overview') ?: '<p>'.e($program->translated('summary')).'</p>' !!}
                    </div>
                </div>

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

            {{-- Sticky Sidebar: Adjacent Faculty Programs + Related Labs Link --}}
            <div class="col-lg-4 sticky-lg-top" style="top: 100px;">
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
                    <h3 class="h6 fw-bold mb-2">{{ $isAr ? 'تعرّف على المعامل والاستوديوهات' : 'Explore Specialized Laboratories' }}</h3>
                    <p class="small mb-3" style="color: #CBD5E1;">{{ $isAr ? 'اطلع على المعامل التخصصية التي يطبق فيها طلاب البرنامج التجارب العملية ومشاريع التخرج.' : 'Discover the dedicated laboratories and workstations supporting this degree.' }}</p>
                    <a href="{{ $faculty->publicUrl('facilities') }}" class="ed-btn-outline ed-btn-outline-light py-2 px-3 small w-100 justify-content-center">{{ $isAr ? 'دليل المعامل' : 'View Facilities' }} &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
