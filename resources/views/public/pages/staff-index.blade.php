@extends('layouts.public-faculty')

@php
    $isAr = app()->getLocale() === 'ar';
    $layout = $faculty->homepage_layout ?? [];
    $leadership = $layout['leadership'] ?? null;
@endphp

@section('meta_title', ($isAr ? 'القيادة وهيئة التدريس' : 'Leadership & Academic Staff').' | '.$faculty->translated('name'))

@section('content')
{{-- Academic Leadership & Faculty Staff Hero (Warm Ivory + Architectural Grid) --}}
<section class="ed-hero ed-hero-pattern-architectural_grid">
    <div class="container-ed">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="{{ $faculty->publicUrl() }}" class="text-muted">{{ $faculty->translated('short_name') ?: $faculty->translated('name') }}</a></li>
                <li class="breadcrumb-item active fw-semibold" style="color: var(--ed-ink);">{{ $isAr ? 'القيادة وهيئة التدريس' : 'Leadership & Faculty' }}</li>
            </ol>
        </nav>

        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-lg-7">
                <div class="ed-kicker mb-3">{{ $isAr ? 'المجتمع الأكاديمي' : 'Academic Community' }}</div>
                <h1 class="ed-display mb-3">{{ $isAr ? 'القيادة الأكاديمية والأقسام العلمية' : 'Faculty Leadership & Academic Departments' }}</h1>
                <p class="ed-lead mb-0">
                    {{ $isAr ? 'نخبة من الأساتذة والباحثين يقودون الأقسام العلمية والمعامل التخصصية والإشراف على مشاريع التخرج داخل '.$faculty->translated('name').'.' : 'Dedicated professors, researchers, and department leaders mentoring students across laboratories, studios, and UK-validated capstone cohorts.' }}
                </p>
            </div>
            @if(!empty($leadership['image']))
                <div class="col-lg-5">
                    <div class="p-4 rounded-4 bg-white border shadow-sm" style="border-top: 4px solid var(--pub-accent) !important;">
                        <div class="row g-3 align-items-center">
                            <div class="col-5">
                                <div class="ed-photo-frame" style="aspect-ratio: 4/5;">
                                    <img src="{{ asset($leadership['image']) }}" alt="{{ $isAr ? $leadership['name_ar'] : $leadership['name_en'] }}" loading="eager">
                                </div>
                            </div>
                            <div class="col-7">
                                <span class="ed-tag mb-2">{{ $isAr ? 'عمادة الكلية' : 'Leadership' }}</span>
                                <h2 class="h4 fw-bold mb-1" style="color: var(--ed-ink);">{{ $isAr ? $leadership['name_ar'] : $leadership['name_en'] }}</h2>
                                <p class="small mb-0" style="color: var(--ed-muted); line-height: 1.65;">{{ $isAr ? $leadership['role_ar'] : $leadership['role_en'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>

{{-- Academic Departments & Faculty Directory --}}
<section class="ed-section bg-white">
    <div class="container-ed">
        <div class="mb-5" data-pub-reveal>
            <div class="ed-kicker mb-2">{{ $isAr ? 'الهيكل العلمي' : 'Academic Departments' }}</div>
            <h2 class="ed-h2 mb-0">{{ $isAr ? 'الأقسام العلمية وفرق التدريس' : 'Departments & Academic Units' }}</h2>
        </div>

        <div class="row g-4" data-pub-stagger>
            @foreach($departments as $idx => $dept)
                <div class="col-md-6 col-lg-4" data-pub-stagger-item>
                    <div class="p-4 rounded-4 h-100 border" style="background: var(--ed-ivory); border-top: 3px solid var(--pub-accent) !important;">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="ed-program-num">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="badge rounded-pill bg-white border" style="color: var(--ed-ink);">{{ $dept->code }}</span>
                        </div>
                        <h3 class="h5 fw-bold mb-2" style="color: var(--ed-ink);">{{ $dept->translated('name') }}</h3>
                        <p class="ed-body-copy mb-3">{{ strip_tags((string) $dept->translated('description')) }}</p>
                        @if($dept->head_name_en || $dept->head_name_ar)
                            <div class="pt-3 border-top small">
                                <div class="text-muted">{{ $isAr ? 'رئيس القسم' : 'Department Chair' }}</div>
                                <div class="fw-bold" style="color: var(--ed-ink);">{{ $isAr ? ($dept->head_name_ar ?: $dept->head_name_en) : ($dept->head_name_en ?: $dept->head_name_ar) }}</div>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        @if($facultyMembers->isNotEmpty())
            <div class="mt-5 pt-5 border-top">
                <div class="ed-kicker mb-2">{{ $isAr ? 'إدارة المحتوى والأكاديميين' : 'Faculty Representatives' }}</div>
                <h2 class="h3 fw-bold mb-4" style="color: var(--ed-ink);">{{ $isAr ? 'فريق الكلية المسجل بالمنصة' : 'Academic & Editorial Team' }}</h2>
                <div class="row g-4">
                    @foreach($facultyMembers as $member)
                        <div class="col-sm-6 col-lg-3">
                            <div class="p-4 rounded-4 border bg-white h-100">
                                <div class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold mb-3"
                                     style="width: 48px; height: 48px; background: var(--ed-ink); color: #FFF; border: 2px solid var(--pub-accent);">
                                    {{ strtoupper(mb_substr($member->name, 0, 2)) }}
                                </div>
                                <h3 class="h6 fw-bold mb-1" style="color: var(--ed-ink);">{{ $member->name }}</h3>
                                <div class="small" style="color: var(--ed-muted);">{{ ($isAr ? ($member->job_title_ar ?: $member->job_title_en) : ($member->job_title_en ?: $member->job_title_ar)) ?: ($isAr ? 'عضو فريق الكلية' : 'Faculty Team Member') }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>

<x-pub.admissions-cta :faculty="$faculty" />
@endsection
