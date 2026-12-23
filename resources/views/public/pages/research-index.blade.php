@extends('layouts.public-faculty')

@php
    $isAr = app()->getLocale() === 'ar';
    $layout = $faculty->homepage_layout ?? [];
    $resources = $layout['research_resources'] ?? [];
    $journal = $resources['journal'] ?? null;
    $outstandingHub = $resources['outstanding_hub'] ?? null;
    $achievementBooks = $resources['achievement_books'] ?? [];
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
                <p class="ed-body-copy-light fs-5 mb-4">
                    {{ $isAr ? 'استكشف الدورية العلمية والمبادرات البحثية وكتب الإنجازات ومشاريع التخرج داخل '.$faculty->translated('name').'.' : 'Explore scholarly publications, student research initiatives, official achievement books, and graduation capstones across '.$faculty->translated('name').'.' }}
                </p>
                @if(!empty($journal['url']))
                    <a href="{{ $journal['url'] }}" target="_blank" rel="noopener noreferrer" class="ed-btn-accent">
                        {{ $isAr ? ($journal['name_ar'] ?? 'المجلة العلمية') : ($journal['name_en'] ?? 'Official Journal') }} &nearr;
                    </a>
                @endif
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

{{-- Outstanding Hub & Achievement Books Band (When Configured in CMS) --}}
@if($outstandingHub || !empty($achievementBooks))
<section class="ed-section ed-section-ivory border-bottom">
    <div class="container-ed">
        <div class="row g-4 g-lg-5 align-items-start">
            @if($outstandingHub)
                <div class="col-lg-7" data-pub-reveal>
                    <div class="p-4 p-md-5 bg-white rounded-4 border h-100" style="border-top: 4px solid var(--pub-accent) !important;">
                        <div class="row g-4 align-items-center">
                            @if(!empty($outstandingHub['image']) && is_file(public_path($outstandingHub['image'])))
                                <div class="col-sm-5">
                                    <div class="ed-photo-frame" style="aspect-ratio: 1/1;">
                                        <img src="{{ asset($outstandingHub['image']) }}" alt="{{ $outstandingHub['title_en'] ?? 'Outstanding Hub' }}" loading="lazy">
                                    </div>
                                </div>
                            @endif
                            <div class="{{ !empty($outstandingHub['image']) ? 'col-sm-7' : 'col-12' }}">
                                <div class="ed-kicker mb-2">{{ $isAr ? 'مبادرة البحث الطلابي' : 'Student Research Hub' }}</div>
                                <h2 class="h3 fw-bold mb-2" style="color: var(--ed-ink);">{{ $isAr ? ($outstandingHub['title_ar'] ?? $outstandingHub['title_en']) : ($outstandingHub['title_en'] ?? $outstandingHub['title_ar']) }}</h2>
                                <p class="ed-body-copy small mb-3">{{ $isAr ? ($outstandingHub['summary_ar'] ?? $outstandingHub['summary_en']) : ($outstandingHub['summary_en'] ?? $outstandingHub['summary_ar']) }}</p>
                                @if(!empty($outstandingHub['leaders_en']) || !empty($outstandingHub['leaders_ar']))
                                    <div class="small fw-semibold mb-3" style="color: var(--ed-gold);">
                                        {{ $isAr ? ($outstandingHub['leaders_ar'] ?? $outstandingHub['leaders_en']) : ($outstandingHub['leaders_en'] ?? $outstandingHub['leaders_ar']) }}
                                    </div>
                                @endif
                                @if(!empty($outstandingHub['booklet_url']))
                                    <a href="{{ $outstandingHub['booklet_url'] }}" target="_blank" rel="noopener noreferrer" class="ed-btn-outline py-2 px-3 small">
                                        {{ $isAr ? 'تصفح كتيّب المبادرة (PDF)' : 'View Hub Booklet (PDF)' }} &nearr;
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if(!empty($achievementBooks))
                <div class="{{ $outstandingHub ? 'col-lg-5' : 'col-12' }}" data-pub-reveal>
                    <div class="p-4 bg-white rounded-4 border h-100">
                        <div class="ed-kicker mb-2">{{ $isAr ? 'كتب الإنجازات ومشاريع التخرج' : 'Official Archives & PDFs' }}</div>
                        <h3 class="h4 fw-bold mb-3" style="color: var(--ed-ink);">{{ $isAr ? 'إصدارات الإنجازات السنوية' : 'Achievement Books & Capstones' }}</h3>
                        <div class="d-flex flex-column gap-2">
                            @foreach($achievementBooks as $book)
                                <a href="{{ $book['url'] }}" target="_blank" rel="noopener noreferrer"
                                   class="p-3 rounded-3 border d-flex align-items-center justify-content-between gap-3 text-decoration-none"
                                   style="background: var(--ed-ivory); color: var(--ed-ink);">
                                    <div>
                                        <span class="badge rounded-pill mb-1" style="background: var(--ed-ink); color: #FFF;">{{ $book['year'] }}</span>
                                        <div class="small fw-bold">{{ $isAr ? ($book['label_ar'] ?? $book['label_en']) : ($book['label_en'] ?? $book['label_ar']) }}</div>
                                    </div>
                                    <span class="fw-bold" style="color: var(--pub-accent);">&nearr;</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>
@endif

{{-- Editorial Research Index (Clean Hairline Academic Repository Layout) --}}
<section class="ed-section bg-white">
    <div class="container-ed">
        <div class="row g-4 g-lg-5 align-items-start">
            <div class="col-lg-4 sticky-lg-top" style="top: 96px;">
                <div class="ed-kicker mb-3">{{ $isAr ? 'دليل الأبحاث' : 'Research Index' }}</div>
                <h2 class="h2 fw-bold mb-3" style="color: var(--ed-ink);">{{ $isAr ? 'إسهامات ومبادرات علمية موثّقة' : 'Published Research & Portals' }}</h2>
                <p class="ed-body-copy mb-4">
                    {{ $isAr ? 'يُدار أرشيف الأبحاث مباشرة من لوحة التحكم المركزية مع ربطه بالأقسام العلمية والمصادر الرسمية.' : 'Managed centrally via the MSA CMS with department indexing, publication years, and verified external portals.' }}
                </p>
                <div class="p-4 rounded-4" style="background: var(--ed-ivory); border-top: 3px solid var(--pub-accent);">
                    <div class="ed-metric-num">{{ $researchList->total() }}</div>
                    <div class="small fw-semibold mt-1" style="color: var(--ed-muted);">{{ $isAr ? 'سجل بحثي منشور' : 'Published Research Record(s)' }}</div>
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
                            <p class="ed-body-copy mb-3">{{ strip_tags((string) $paper->translated('abstract')) }}</p>
                        @endif
                        @if($paper->research_url)
                            <a href="{{ $paper->research_url }}" target="_blank" rel="noopener noreferrer" class="small fw-bold text-decoration-none" style="color: var(--ed-ink);">
                                {{ $isAr ? 'زيارة المصدر الرسمي' : 'Visit Official Portal' }} &nearr;
                            </a>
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
