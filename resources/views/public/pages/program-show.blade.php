@extends('layouts.public-faculty')

@php($isAr = app()->getLocale() === 'ar')

@section('meta_title', ($program->translated('meta_title') ?: $program->translated('name')).' | '.$faculty->translated('name'))
@section('meta_description', $program->translated('meta_description') ?: $program->translated('summary'))

@section('content')
<section class="pub-hero pub-blueprint py-5">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="{{ $faculty->publicUrl() }}" class="text-white-50">{{ $faculty->translated('short_name') ?: $faculty->translated('name') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ $faculty->publicUrl() }}#programs" class="text-white-50">{{ $isAr ? 'البرامج الأكاديمية' : 'Programs' }}</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">{{ $program->code }}</li>
            </ol>
        </nav>

        <div class="row g-4 align-items-center">
            <div class="col-lg-8">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <span class="pub-code-pill">{{ $program->code }}</span>
                    @if($program->degree_type)<span class="pub-code-pill">{{ strtoupper($program->degree_type) }}</span>@endif
                    @if($program->department)<span class="badge text-bg-dark border border-secondary">{{ $program->department->translated('name') }}</span>@endif
                </div>
                <h1 class="pub-hero-title mb-3">{{ $program->translated('name') }}</h1>
                <p class="pub-hero-lead mb-0">{{ $program->translated('summary') }}</p>
            </div>
            <div class="col-lg-4">
                <div class="pub-dark-card">
                    <div class="row g-3 text-center">
                        <div class="col-6">
                            <div class="h3 fw-bold mb-0" style="color: var(--pub-accent);">{{ $program->duration_years ?: 4 }}</div>
                            <div class="small text-white-50">{{ $isAr ? 'سنوات الدراسة' : 'Duration (Years)' }}</div>
                        </div>
                        <div class="col-6">
                            <div class="h3 fw-bold mb-0 text-white">{{ $program->credit_hours ?: '—' }}</div>
                            <div class="small text-white-50">{{ $isAr ? 'الساعات المعتمدة' : 'Credit Hours' }}</div>
                        </div>
                    </div>
                    <hr class="border-secondary-subtle my-3">
                    <a href="{{ $faculty->publicUrl() }}#apply" class="pub-btn-gold w-100 justify-content-center">{{ $isAr ? 'تقدّم لهذا البرنامج' : 'Apply for This Program' }}</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="pub-section">
    <div class="container">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-8">
                @if($program->translated('overview'))
                    <div class="pub-card p-4 p-md-5 mb-4">
                        <div class="pub-section-eyebrow">{{ $isAr ? 'نظرة شاملة' : 'Program Overview' }}</div>
                        <h2 class="h4 fw-bold mb-3" style="color: var(--pub-navy);">{{ $isAr ? 'عن البرنامج الدراسي' : 'About This Degree' }}</h2>
                        <div class="pub-prose text-muted">{!! $program->translated('overview') !!}</div>
                    </div>
                @endif

                <div class="row g-4">
                    @if($program->translated('admission_requirements'))
                        <div class="col-md-6">
                            <div class="pub-card p-4 h-100 pub-accent-top-card">
                                <h3 class="h6 fw-bold mb-2" style="color: var(--pub-navy);">{{ $isAr ? 'شروط القبول والالتحاق' : 'Admission Requirements' }}</h3>
                                <div class="small text-muted">{!! nl2br(e($program->translated('admission_requirements'))) !!}</div>
                            </div>
                        </div>
                    @endif
                    @if($program->translated('career_opportunities'))
                        <div class="col-md-6">
                            <div class="pub-card p-4 h-100 pub-accent-top-card">
                                <h3 class="h6 fw-bold mb-2" style="color: var(--pub-navy);">{{ $isAr ? 'فرص العمل والمسار المهني' : 'Career Opportunities' }}</h3>
                                <div class="small text-muted">{!! nl2br(e($program->translated('career_opportunities'))) !!}</div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-lg-4">
                <div class="pub-card p-4 mb-4">
                    <h3 class="h6 fw-bold mb-3" style="color: var(--pub-navy);">{{ $isAr ? 'برامج أخرى في الكلية' : 'Other Faculty Programs' }}</h3>
                    <div class="d-flex flex-column gap-2">
                        @foreach($programs as $other)
                            <a href="{{ $faculty->publicUrl('programs/'.$other->slug_en) }}" class="d-flex justify-content-between align-items-center p-2 rounded-3 {{ $other->id === $program->id ? 'bg-light fw-bold' : '' }}" style="color: var(--pub-navy);">
                                <span class="small text-truncate">{{ $other->translated('name') }}</span>
                                <span class="pub-code-pill-light">{{ $other->code }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
