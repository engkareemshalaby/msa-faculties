@extends('layouts.public-faculty')

@php
    $isAr = app()->getLocale() === 'ar';
    $layout = $faculty->homepage_layout ?? [];
    $heroPhoto = $faculty->heroImageUrl();
    $configuredGallery = collect($layout['gallery_images'] ?? [])
        ->filter(fn ($p) => is_string($p) && $p !== '')
        ->map(fn ($p) => str_starts_with($p, 'images/') ? asset($p) : \Illuminate\Support\Facades\Storage::disk('public')->url($p))
        ->values()
        ->all();
    $studioPhoto = $configuredGallery[1]
        ?? ($faculty->slug === 'engineering' && is_file(public_path('images/faculties/engineering-studio.webp'))
            ? asset('images/faculties/engineering-studio.webp')
            : $heroPhoto);
    $expoPhoto = $configuredGallery[2]
        ?? ($faculty->slug === 'engineering' && is_file(public_path('images/faculties/engineering-expo.webp'))
            ? asset('images/faculties/engineering-expo.webp')
            : $heroPhoto);
    $photoCycle = array_values(array_unique(array_filter(! empty($configuredGallery) ? $configuredGallery : [$heroPhoto, $studioPhoto, $expoPhoto])));
@endphp

@section('meta_title', ($isAr ? 'المعامل والمرافق التعليمية' : 'Laboratories & Facilities').' | '.$faculty->translated('name'))

@section('content')
{{-- Distinct Internal Hero: Immersive Facilities & Labs Showcase --}}
<section class="ed-hero ed-section-ink" style="border-bottom: 4px solid var(--pub-accent);">
    <div class="container-ed">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="{{ $faculty->publicUrl() }}" class="text-white-50">{{ $faculty->translated('short_name') ?: $faculty->translated('name') }}</a></li>
                <li class="breadcrumb-item active text-white">{{ $isAr ? 'المعامل والاستوديوهات' : 'Laboratories & Facilities' }}</li>
            </ol>
        </nav>
        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-lg-6">
                <div class="ed-kicker ed-kicker-light mb-3">{{ $isAr ? 'البنية التطبيقية والمرافق' : 'Applied Campus Infrastructure' }}</div>
                @php
                    $facHeading = match ($faculty->slug) {
                        'dentistry' => $isAr ? 'مستشفى طب الأسنان والعيادات ووحدات التشخيص' : 'Dental Hospital, Clinics & Diagnostic Units',
                        'physical-therapy' => $isAr ? 'مراكز التأهيل ومعامل الميكانيكا الحيوية' : 'Rehabilitation Centers & Biomechanics Labs',
                        'pharmacy', 'biotechnology', 'nutrition' => $isAr ? 'المعامل البحثية والعلمية المتخصصة' : 'Specialized Scientific & Research Laboratories',
                        'mass-communication' => $isAr ? 'استوديوهات البث التلفزيوني والراديو والإنتاج' : 'Broadcast Studios, Radio & Production Spaces',
                        'languages' => $isAr ? 'كابينات الترجمة الفورية ومعامل الصوتيات' : 'Interpretation Booths & Linguistics Labs',
                        'management' => $isAr ? 'قاعات محاكاة الأعمال والتداول المالي' : 'Financial Trading Labs & Executive Spaces',
                        default => $isAr ? 'المعامل المتخصصة واستوديوهات التصميم' : 'Laboratories, Studios & Prototyping Spaces',
                    };
                @endphp
                <h1 class="ed-display text-white mb-3">{{ $facHeading }}</h1>
                <p class="ed-lead mb-0">
                    {{ $isAr ? 'بيئة عملية مجهزة بأحدث أجهزة القياس والمحاكاة والبرمجيات الهندسية والعلمية لدعم التجارب الدراسية ومشروعات التخرج.' : 'Purpose-built laboratories, computing workstations, and studio environments supporting curriculum experiments and student prototypes.' }}
                </p>
            </div>
            <div class="col-lg-6">
                @if($heroPhoto)
                    <div class="ed-photo-frame" style="aspect-ratio: 16/10;" data-pub-img-reveal>
                        <img src="{{ $heroPhoto }}" alt="{{ $faculty->translated('name') }}" loading="eager">
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- Alternating Asymmetric Editorial Lab Showcases (NO repetitive small cards) --}}
<section class="ed-section bg-white">
    <div class="container-ed">
        @forelse($facilities as $idx => $lab)
            @php
                $isReversed = $idx % 2 === 1;
                $labImg = $lab->featuredImage?->url() ?? ($photoCycle[$idx % max(count($photoCycle), 1)] ?? null);
            @endphp
            <div class="row g-4 g-lg-5 align-items-center {{ $idx > 0 ? 'mt-5 pt-5 border-top' : '' }}" data-pub-reveal>
                <div class="col-lg-6 {{ $isReversed ? 'order-lg-2' : '' }}">
                    @if($labImg)
                        <div class="ed-photo-frame" style="aspect-ratio: 16/10;" data-pub-img-reveal>
                            <img src="{{ $labImg }}" alt="{{ $lab->translated('name') }}" loading="lazy">
                        </div>
                    @endif
                </div>
                <div class="col-lg-6 {{ $isReversed ? 'order-lg-1' : '' }}">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                        <span class="ed-program-num">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="ed-tag">{{ $lab->department?->code ?? $faculty->code }} LAB</span>
                        @if($lab->capacity)
                            <span class="small text-muted">{{ $isAr ? 'السعة:' : 'Capacity:' }} <strong>{{ $lab->capacity }}</strong></span>
                        @endif
                    </div>
                    <h2 class="h2 fw-bold mb-3" style="color: var(--ed-ink);">{{ $lab->translated('name') }}</h2>
                    @if($lab->translated('description'))
                        <div class="ed-lead fs-6 mb-3">{!! $lab->translated('description') !!}</div>
                    @endif
                    @if($lab->translated('equipment'))
                        <div class="p-3 rounded-3 mb-3" style="background-color: var(--ed-stone); border-inline-start: 3px solid var(--pub-accent);">
                            <div class="small fw-bold text-uppercase mb-1" style="color: var(--ed-ink); font-size: 0.72rem; letter-spacing: 0.08em;">{{ $isAr ? 'التجهيزات والمعدات' : 'Key Equipment & Systems' }}</div>
                            <div class="small text-muted">{{ $lab->translated('equipment') }}</div>
                        </div>
                    @endif
                    @if($lab->translated('location'))
                        <div class="small fw-semibold" style="color: var(--ed-ink);">
                            {{ $isAr ? 'الموقع:' : 'Location:' }} <span class="text-muted">{{ $lab->translated('location') }}</span>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="p-5 rounded-4 text-center text-muted" style="background: var(--ed-stone);">
                {{ $isAr ? 'سيتم إضافة تفاصيل المعامل من لوحة التحكم قريبًا.' : 'Laboratory profiles are managed directly from the MSA CMS dashboard.' }}
            </div>
        @endforelse
    </div>
</section>

<x-pub.admissions-cta :faculty="$faculty" />
@endsection
