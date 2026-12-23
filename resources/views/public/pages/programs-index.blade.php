@extends('layouts.public-faculty')

@php($isAr = app()->getLocale() === 'ar')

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

<x-pub.program-explorer :faculty="$faculty" :programs="$programs" />
<x-pub.admissions-cta :faculty="$faculty" />
@endsection
