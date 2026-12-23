@extends('layouts.public-faculty')

@php
    $isAr = app()->getLocale() === 'ar';
    $undergrad = $programs->where('degree_type', 'bachelor')->values();
    $postgrad = $programs->where('degree_type', '!=', 'bachelor')->values();
    if ($undergrad->isEmpty()) {
        $undergrad = $programs;
        $postgrad = collect();
    }
@endphp

@section('meta_title', ($isAr ? 'البرامج الأكاديمية' : 'Academic Programs').' | '.$faculty->translated('name'))

@section('content')
<section class="ed-hero ed-hero-pattern-architectural_grid">
    <div class="container-ed">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="{{ $faculty->publicUrl() }}" class="text-muted">{{ $faculty->translated('short_name') ?: $faculty->translated('name') }}</a></li>
                <li class="breadcrumb-item active fw-semibold" style="color: var(--ed-ink);">{{ $isAr ? 'البرامج الأكاديمية' : 'Academic Programs' }}</li>
            </ol>
        </nav>
        <div class="ed-kicker mb-3">{{ $faculty->translated('name') }}</div>
        <h1 class="ed-display mb-3">{{ $isAr ? 'دليل البرامج والتخصصات الأكاديمية' : 'Academic Programs & Degree Directory' }}</h1>
        <p class="ed-lead mb-0">{{ $faculty->translated('description') }}</p>
    </div>
</section>

<x-pub.program-explorer :faculty="$faculty" :programs="$undergrad" />

@if($postgrad->isNotEmpty())
<section id="postgraduate" class="ed-section ed-section-ivory border-top">
    <div class="container-ed">
        <div class="mb-5" data-pub-reveal>
            <div class="ed-kicker mb-2">{{ $isAr ? 'الدراسات العليا' : 'Postgraduate Studies' }}</div>
            <h2 class="ed-h2 mb-2">{{ $isAr ? 'برامج الدبلوم والماجستير المتاحة' : 'Postgraduate Diplomas & Master’s Pathways' }}</h2>
            <p class="ed-body-copy mb-0">
                {{ $isAr ? 'مسارات الدراسات العليا المعلنة في التصميم المعماري المستدام (تُراجع اللوائح الحالية وروابط التقديم مع إدارة الدراسات العليا بالكلية).' : 'Published postgraduate pathways in Sustainable Architecture Design. Confirm current study regulations and admissions windows with the Faculty Postgraduate Office.' }}
            </p>
        </div>
        <div class="row g-4" data-pub-stagger>
            @foreach($postgrad as $pg)
                <div class="col-lg-4" data-pub-stagger-item>
                    <div class="p-4 bg-white rounded-4 h-100 border d-flex flex-column justify-content-between" style="border-top: 4px solid var(--pub-accent) !important;">
                        <div>
                            <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                                <span class="ed-tag">{{ $pg->code }}</span>
                                <span class="small font-monospace fw-bold" style="color: var(--ed-muted);">
                                    {{ $pg->credit_hours }} {{ $isAr ? 'ساعة معتمدة' : 'Credits' }}
                                </span>
                            </div>
                            <h3 class="h5 fw-bold mb-2" style="color: var(--ed-ink);">{{ $pg->translated('name') }}</h3>
                            <p class="ed-body-copy small mb-3">{{ $pg->translated('summary') }}</p>
                        </div>
                        <a href="{{ $faculty->publicUrl('programs/'.$pg->slug_en) }}" class="ed-btn-outline py-2 px-3 small justify-content-center">
                            {{ $isAr ? 'عرض شروط ومتطلبات البرنامج' : 'View Requirements & Details' }} &rarr;
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<x-pub.admissions-cta :faculty="$faculty" />
@endsection
