@props([
    'faculty',
    'programs',
    'eyebrow' => null,
    'heading' => null,
    'lead' => null,
    'spotlightPhoto' => null,
])
@php
    $isAr = app()->getLocale() === 'ar';
    $first = $programs->first();
    $photo = $spotlightPhoto ?? $faculty->heroImageUrl();
@endphp

<section id="programs" class="ed-section bg-white">
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-end mb-5" data-pub-reveal>
            <div class="col-lg-7">
                <div class="ed-kicker mb-3">{{ $eyebrow ?? ($isAr ? 'التخصصات الأكاديمية' : 'Academic Disciplines') }}</div>
                <h2 class="ed-h2 mb-0">{{ $heading ?? ($isAr ? 'البرامج والتخصصات الدراسية' : 'Undergraduate Degree Programs') }}</h2>
            </div>
            <div class="col-lg-5">
                @if($lead)
                    <p class="ed-lead mb-3">{{ $lead }}</p>
                @endif
                <a href="{{ $faculty->publicUrl('programs') }}" class="ed-btn-outline py-2 px-4 small">
                    {{ $isAr ? 'عرض دليل البرامج الكامل' : 'Full Programs Directory' }} &rarr;
                </a>
            </div>
        </div>

        <div class="row g-4 g-lg-5 align-items-start">
            {{-- Left Column: Asymmetric Editorial Discipline Index (NOT repetitive card wall) --}}
            <div class="col-lg-7" data-pub-stagger>
                @foreach($programs as $idx => $prog)
                    <a href="{{ $faculty->publicUrl('programs/'.$prog->slug_en) }}"
                       class="ed-program-row text-decoration-none {{ $idx === 0 ? 'is-active' : '' }}"
                       data-pub-stagger-item
                       data-program-row
                       data-program-code="{{ $prog->code }}"
                       data-prog-code="{{ $prog->code }}"
                       data-prog-name="{{ $prog->translated('name') }}"
                       data-prog-summary="{{ $prog->translated('summary') }}"
                       data-prog-url="{{ $faculty->publicUrl('programs/'.$prog->slug_en) }}">
                        <div class="d-flex align-items-start gap-3 gap-md-4 min-w-0">
                            <span class="ed-program-num">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                            <div class="min-w-0">
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                    <span class="badge rounded-pill" style="background-color: var(--ed-stone); color: var(--ed-ink); border: 1px solid var(--ed-line);">{{ $prog->code }}</span>
                                    @if($prog->duration_years)
                                        <span class="small text-muted">{{ $prog->duration_years }} {{ $isAr ? 'سنوات' : 'Years' }}</span>
                                    @endif
                                    @if($prog->credit_hours)
                                        <span class="small text-muted">&middot; {{ $prog->credit_hours }} {{ $isAr ? 'ساعة معتمدة' : 'Credits' }}</span>
                                    @endif
                                </div>
                                <h3 class="h4 fw-bold mb-1" style="color: var(--ed-ink);">{{ $prog->translated('name') }}</h3>
                                <p class="small text-muted mb-0">{{ $prog->translated('summary') }}</p>
                            </div>
                        </div>
                        <span class="fs-5 flex-shrink-0 pt-1" style="color: var(--pub-accent);" aria-hidden="true">&rarr;</span>
                    </a>
                @endforeach
            </div>

            {{-- Right Column: Sticky Editorial Program Spotlight --}}
            <div class="col-lg-5 sticky-lg-top" style="top: 100px;" data-pub-reveal>
                <div class="ed-program-spotlight">
                    @if($photo)
                        <div style="aspect-ratio: 16/10; overflow: hidden;" data-pub-img-reveal>
                            <img src="{{ $photo }}" alt="{{ $faculty->translated('name') }}" class="w-100 h-100" style="object-fit: cover;">
                        </div>
                    @endif
                    <div class="p-4 p-md-5">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="ed-tag" data-program-spotlight-code>{{ $first?->code ?? $faculty->code }}</span>
                            <span class="small font-monospace" style="color: #9FB0C8;">B.Sc. · MSA</span>
                        </div>
                        <h3 class="h4 fw-bold text-white mb-2" data-program-spotlight-title>
                            {{ $first?->translated('name') ?? $faculty->translated('name') }}
                        </h3>
                        <p class="small mb-4" style="color: #CBD5E1; line-height: 1.7;" data-program-spotlight-summary>
                            {{ $first?->translated('summary') ?? $faculty->translated('description') }}
                        </p>
                        @if($first)
                            <a href="{{ $faculty->publicUrl('programs/'.$first->slug_en) }}" class="ed-btn-accent w-100 justify-content-center" data-program-spotlight-link>
                                <span>{{ $isAr ? 'استكشف الخطة الدراسية' : 'Explore Degree Details' }}</span>
                                <span>&rarr;</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
