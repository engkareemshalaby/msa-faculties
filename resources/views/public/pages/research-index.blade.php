@extends('layouts.public-faculty')

@php
    $isAr = app()->getLocale() === 'ar';
    $storyPhoto = in_array($faculty->slug, ['engineering', 'cs', 'pharmacy', 'biotechnology', 'nutrition'], true) && is_file(public_path('images/faculties/official/msa-greenwich-graduates.webp'))
        ? asset('images/faculties/official/msa-greenwich-graduates.webp')
        : $faculty->heroImageUrl();
@endphp

@section('meta_title', ($isAr ? 'البحث العلمي ومشاريع التخرج' : 'Applied Research & Student Projects').' | '.$faculty->translated('name'))

@section('content')
{{-- Creative Research Repository Hero (Deep Navy + Gold + Faculty Accent) --}}
<section class="ed-hero ed-section-ink" style="border-bottom: 4px solid var(--pub-accent);">
    <div class="container-ed">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="{{ $faculty->publicUrl() }}" class="text-white-50">{{ $faculty->translated('short_name') ?: $faculty->translated('name') }}</a></li>
                <li class="breadcrumb-item active text-white">{{ $isAr ? 'البحث العلمي والمشاريع' : 'Research & Projects' }}</li>
            </ol>
        </nav>

        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-lg-7">
                <div class="ed-kicker ed-kicker-light mb-3">{{ $isAr ? 'الابتكار والبحث التطبيقي' : 'Applied Scholarship & Innovation' }}</div>
                <h1 class="ed-display text-white mb-3">{{ $isAr ? 'الأبحاث المحكمة ومشاريع التخرج' : 'Research Publications & Capstone Projects' }}</h1>
                <p class="ed-body-copy-light fs-5 mb-0">
                    {{ $isAr ? 'استكشف المنشورات البحثية لأعضاء هيئة التدريس وإبداعات طلاب السنة النهائية داخل '.$faculty->translated('name').'.' : 'Explore peer-reviewed faculty publications, interdisciplinary laboratories, and graduating student capstones across '.$faculty->translated('name').'.' }}
                </p>
            </div>
            <div class="col-lg-5">
                @if($storyPhoto)
                    <div class="ed-photo-frame" style="aspect-ratio: 16/10;" data-pub-img-reveal>
                        <img src="{{ $storyPhoto }}" alt="{{ $faculty->translated('name') }}" loading="eager">
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- Editorial Research Index (Clean Hairline Academic Repository Layout) --}}
<section class="ed-section bg-white">
    <div class="container-ed">
        <div class="row g-4 g-lg-5 align-items-start">
            <div class="col-lg-4 sticky-lg-top" style="top: 96px;">
                <div class="ed-kicker mb-3">{{ $isAr ? 'دليل الأبحاث' : 'Research Index' }}</div>
                <h2 class="h2 fw-bold mb-3" style="color: var(--ed-ink);">{{ $isAr ? 'إسهامات علمية تطبيقية' : 'Published Faculty & Student Research' }}</h2>
                <p class="ed-body-copy mb-4">
                    {{ $isAr ? 'يُدار أرشيف الأبحاث مباشرة من لوحة التحكم المركزية مع ربطه بالأقسام العلمية وأرقام DOI.' : 'Managed centrally via the MSA CMS with department indexing, publication years, and external DOI references.' }}
                </p>
                <div class="p-4 rounded-4" style="background: var(--ed-ivory); border-top: 3px solid var(--pub-accent);">
                    <div class="ed-metric-num">{{ $researchList->total() }}</div>
                    <div class="small fw-semibold mt-1" style="color: var(--ed-muted);">{{ $isAr ? 'بحث منشور وموثّق' : 'Published Research Record(s)' }}</div>
                </div>
            </div>

            <div class="col-lg-8" data-pub-stagger>
                @forelse($researchList as $idx => $paper)
                    <article class="py-4 border-bottom" data-pub-stagger-item>
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                            <span class="ed-tag">{{ $paper->publication_year ?: date('Y') }}</span>
                            @if($paper->department)
                                <span class="badge rounded-pill" style="background: var(--ed-ivory); color: var(--ed-ink); border: 1px solid var(--ed-line);">{{ $paper->department->translated('name') }}</span>
                            @endif
                            @if($paper->doi)
                                <span class="small font-monospace" style="color: var(--ed-muted);">DOI: {{ $paper->doi }}</span>
                            @endif
                        </div>
                        <h3 class="h4 fw-bold mb-2" style="color: var(--ed-ink);">{{ $paper->translated('title') }}</h3>
                        <div class="small fw-semibold mb-2" style="color: var(--ed-gold);">{{ $paper->translated('authors') }}</div>
                        @if($paper->translated('journal'))
                            <div class="small mb-2" style="color: var(--ed-muted);">{{ $paper->translated('journal') }}</div>
                        @endif
                        @if($paper->translated('abstract'))
                            <p class="ed-body-copy mb-0">{{ strip_tags((string) $paper->translated('abstract')) }}</p>
                        @endif
                    </article>
                @empty
                    <div class="p-5 rounded-4 text-center" style="background: var(--ed-ivory); color: var(--ed-muted);">
                        {{ $isAr ? 'سيتم نشر المزيد من الأبحاث العلمية قريبًا عبر لوحة إدارة الكلية.' : 'Research publications will appear here as soon as published from the CMS.' }}
                    </div>
                @endforelse

                <div class="mt-4">{{ $researchList->links() }}</div>
            </div>
        </div>
    </div>
</section>

<x-pub.admissions-cta :faculty="$faculty" />
@endsection
