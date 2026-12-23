@php
    $isAr = app()->getLocale() === 'ar';
    $campusImg = $faculty->heroImageUrl();
@endphp

@if($campusImg)
<section class="pub-section py-5 border-bottom bg-white">
    <div class="container">
        <div class="pub-campus-frame" data-reveal>
            <img src="{{ $campusImg }}" alt="{{ $faculty->translated('name') }}" class="pub-campus-img" loading="eager">
            <div class="pub-campus-overlay">
                <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 w-100">
                    <div>
                        <span class="pub-code-pill mb-2 d-inline-block">{{ $badge ?? ($faculty->code.' · '.($isAr ? 'جولة داخل الحرم والمعامل' : 'CAMPUS & LABS')) }}</span>
                        <h2 class="h3 fw-bold text-white mb-1">{{ $title ?? ($isAr ? 'بيئة تعليمية ومعملية بمعايير دولية في '.$faculty->translated('name') : 'World-Class Facilities at '.$faculty->translated('name')) }}</h2>
                        <p class="small mb-0" style="color: #E2E8F0; max-width: 64ch;">
                            {{ $subtitle ?? $faculty->translated('description') }}
                        </p>
                    </div>
                    <a href="#facilities" class="pub-btn-gold flex-shrink-0">
                        {{ $isAr ? 'استكشف المعامل' : 'Explore Facilities' }} &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endif
