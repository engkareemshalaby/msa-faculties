@props([
    'faculty',
    'programs',
    'eyebrow' => null,
    'heading' => null,
    'lead' => null,
    'photoPool' => [],
])
@php
    $isAr = app()->getLocale() === 'ar';
    $first = $programs->first();
    $fallbackPool = array_values(array_filter($photoPool ?: [
        $faculty->heroImageUrl(),
        is_file(public_path('images/faculties/engineering-studio.webp')) ? asset('images/faculties/engineering-studio.webp') : null,
        is_file(public_path('images/faculties/engineering-expo.webp')) ? asset('images/faculties/engineering-expo.webp') : null,
    ]));
    $resolvePhoto = function ($prog, $idx) use ($fallbackPool) {
        if ($prog->featuredImage?->url()) {
            return $prog->featuredImage->url();
        }
        return $fallbackPool[$idx % max(count($fallbackPool), 1)] ?? '';
    };
    $firstPhoto = $first ? $resolvePhoto($first, 0) : ($fallbackPool[0] ?? '');
@endphp

<section id="programs" class="ed-section bg-white">
    <div class="container-ed">
        <div class="row g-4 g-lg-5 align-items-end mb-5" data-pub-reveal>
            <div class="col-lg-7">
                <div class="ed-kicker mb-3">{{ $eyebrow ?? ($isAr ? 'التخصصات الأكاديمية' : 'Academic Disciplines') }}</div>
                <h2 class="ed-h2 mb-0">{{ $heading ?? ($isAr ? 'البرامج والتخصصات الدراسية' : 'Undergraduate Degree Programs') }}</h2>
            </div>
            <div class="col-lg-5">
                @if($lead)
                    <p class="ed-lead fs-6 mb-3">{{ $lead }}</p>
                @endif
                <a href="{{ $faculty->publicUrl('programs') }}" class="ed-btn-outline py-2 px-4 small">
                    {{ $isAr ? 'دليل البرامج الكامل' : 'Full Programs Directory' }} &rarr;
                </a>
            </div>
        </div>

        <div class="row g-4 g-lg-5 align-items-start">
            {{-- Left Column: Interactive Numbered Program Index (Click or Hover Switches Preview Image + Description) --}}
            <div class="col-lg-6" data-pub-stagger>
                @foreach($programs as $idx => $prog)
                    @php
                        $progPhoto = $resolvePhoto($prog, $idx);
                        $progMeta = ($prog->duration_years ? $prog->duration_years.' '.($isAr ? 'سنوات' : 'Years') : 'B.Sc.')
                            .($prog->credit_hours ? ' · '.$prog->credit_hours.' '.($isAr ? 'ساعة' : 'Credits') : '');
                    @endphp
                    <div class="ed-program-row {{ $idx === 0 ? 'is-active' : '' }}"
                         role="button"
                         tabindex="0"
                         data-pub-stagger-item
                         data-program-row
                         data-program-code="{{ $prog->code }}"
                         data-prog-code="{{ $prog->code }}"
                         data-prog-name="{{ $prog->translated('name') }}"
                         data-prog-summary="{{ $prog->translated('summary') }}"
                         data-prog-meta="{{ $progMeta }}"
                         data-prog-img="{{ $progPhoto }}"
                         data-prog-url="{{ $faculty->publicUrl('programs/'.$prog->slug_en) }}">
                        <div class="d-flex align-items-start gap-3 gap-md-4 min-w-0">
                            <span class="ed-program-num">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                            <div class="min-w-0">
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                    <span class="badge rounded-pill" style="background-color: var(--ed-ivory); color: var(--ed-ink); border: 1px solid var(--ed-line);">{{ $prog->code }}</span>
                                    <span class="small text-muted">{{ $progMeta }}</span>
                                </div>
                                <h3 class="h4 fw-bold mb-1" style="color: var(--ed-ink);">{{ $prog->translated('name') }}</h3>
                                <p class="small text-muted mb-0">{{ $prog->translated('summary') }}</p>
                            </div>
                        </div>
                        <a href="{{ $faculty->publicUrl('programs/'.$prog->slug_en) }}"
                           class="fs-5 flex-shrink-0 pt-1 text-decoration-none"
                           style="color: var(--pub-accent);"
                           data-prog-direct-link
                           aria-label="{{ $prog->translated('name') }}">&rarr;</a>
                    </div>
                @endforeach
            </div>

            {{-- Right Column: Sticky Live Interactive Visual Preview Stage --}}
            <div class="col-lg-6 sticky-lg-top" style="top: 96px;" data-pub-reveal>
                <div class="ed-program-spotlight">
                    @if($firstPhoto)
                        <div class="ed-program-stage-media" data-program-spotlight-media>
                            <img src="{{ $firstPhoto }}" alt="{{ $first?->translated('name') ?? $faculty->translated('name') }}" data-program-spotlight-img loading="lazy">
                        </div>
                    @endif
                    <div class="p-4 p-md-5">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="ed-tag" data-program-spotlight-code>{{ $first?->code ?? $faculty->code }}</span>
                            <span class="small font-monospace" style="color: #E2A246;" data-program-spotlight-meta>
                                {{ $first?->duration_years ? $first->duration_years.' '.($isAr ? 'سنوات' : 'Years') : 'MSA' }}
                            </span>
                        </div>
                        <h3 class="h3 fw-bold text-white mb-2" data-program-spotlight-title>
                            {{ $first?->translated('name') ?? $faculty->translated('name') }}
                        </h3>
                        <p class="small mb-4" style="color: #CFD9E6; line-height: 1.75;" data-program-spotlight-summary>
                            {{ $first?->translated('summary') ?? $faculty->translated('description') }}
                        </p>
                        @if($first)
                            <a href="{{ $faculty->publicUrl('programs/'.$first->slug_en) }}" class="ed-btn-accent w-100 justify-content-center" data-program-spotlight-link>
                                <span>{{ $isAr ? 'استكشف الخطة الدراسية الكاملة' : 'View Full Degree Details' }}</span>
                                <span>&rarr;</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
