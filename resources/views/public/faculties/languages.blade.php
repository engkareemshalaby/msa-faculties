@extends('layouts.public-faculty')

@php
    $isAr = app()->getLocale() === 'ar';
    $facultyAccent = $faculty->secondary_color ?: '#AB1F24';
    $langTracks = [
        ['code' => 'TRANS', 'en' => 'Simultaneous & Conference Interpretation', 'ar' => 'الترجمة الفورية والمؤتمرات الدولية'],
        ['code' => 'LING', 'en' => 'Applied & Computational Linguistics', 'ar' => 'اللغويات التطبيقية والحاسوبية'],
        ['code' => 'LIT', 'en' => 'Comparative Literature & Cultural Studies', 'ar' => 'الأدب المقارن والدراسات الثقافية'],
        ['code' => 'TEFL', 'en' => 'Global Communication & TEFL', 'ar' => 'التواصل الدولي وتدريس الإنجليزية'],
    ];
@endphp

@section('content')
{{-- 1. LANGUAGES GLOBAL MERIDIAN & TRANSLATION HERO --}}
<section class="pub-hero pub-languages-hero">
    @if($faculty->heroImageUrl())<img src="{{ $faculty->heroImageUrl() }}" alt="" class="pub-hero-photo-backdrop" aria-hidden="true">@endif
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-lg-6" data-reveal>
                <div class="pub-hero-eyebrow">
                    <span style="width:8px;height:8px;border-radius:99px;background:#F87171;"></span>
                    <span>{{ $isAr ? 'شهادة مزدوجة من جامعة بيدفوردشير — المملكة المتحدة' : 'B.A. (Hons) · University of Bedfordshire, UK' }}</span>
                </div>

                <h1 class="pub-hero-title">
                    @if($isAr)
                        جسور <span style="color: #FCA5A5;">اللغات والترجمة الفورية</span> وحوار الثقافات العالمية
                    @else
                        Bridging <span style="color: #FCA5A5;">Global Languages</span>, Linguistics &amp; Simultaneous Translation
                    @endif
                </h1>
                <p class="pub-hero-lead">{{ $faculty->translated('description') }}</p>

                <div class="d-flex flex-wrap gap-3">
                    <a href="#programs" class="pub-btn-gold"><span>{{ $isAr ? 'برامج كلية اللغات' : 'Explore Language Degrees' }}</span><span>&rarr;</span></a>
                    <a href="#facilities" class="pub-btn-ghost-dark"><span>{{ $isAr ? 'معامل الترجمة الفورية' : 'Interpretation Booths' }}</span></a>
                </div>
            </div>

            <div class="col-lg-6 pub-3d-stage" data-reveal data-reveal-delay="120">
                <div class="pub-hero-3d-canvas" data-tilt-card data-tilt-max="5">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="pub-float-chip">
                            <span style="width:7px;height:7px;border-radius:99px;background:#FCA5A5;"></span>
                            <span>LANG // GLOBAL MERIDIAN &amp; INTERPRETATION</span>
                        </span>
                        <span class="small font-monospace" style="color:#94A3B8;">EN · AR · FR · DE · ES</span>
                    </div>

                    {{-- Bespoke Animated Meridian Globe + Translation Voice Curves SVG --}}
                    <div class="pub-hero-svg-frame">
                        <svg viewBox="0 0 560 210" class="w-100" style="height:auto;display:block;" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="MSA Faculty of Languages Global Meridian">
                            {{-- Global Meridian Globe --}}
                            <g class="svg-spin-slow">
                                <circle cx="280" cy="102" r="58" stroke="#FCA5A5" stroke-width="1.8"/>
                                <ellipse cx="280" cy="102" rx="28" ry="58" stroke="rgba(255,255,255,0.45)" stroke-width="1.3"/>
                                <ellipse cx="280" cy="102" rx="58" ry="22" stroke="#E2A246" stroke-width="1.3"/>
                            </g>
                            {{-- Left & Right Simultaneous Interpretation Booth Waves --}}
                            <path d="M40 102 Q 80 54, 120 102 T 200 102" stroke="#FCA5A5" stroke-width="2" class="svg-draw"/>
                            <path d="M360 102 Q 400 150, 440 102 T 520 102" stroke="#E2A246" stroke-width="2" class="svg-draw"/>
                            <circle cx="280" cy="44" r="5" fill="#E2A246" class="svg-pulse-node"/>
                            <circle cx="222" cy="102" r="5" fill="#FCA5A5" class="svg-pulse-node"/>
                            <circle cx="338" cy="102" r="5" fill="#FFFFFF" class="svg-pulse-node"/>
                            <text x="58" y="194" fill="#CBD5E1" font-size="10" font-family="monospace">TRANSLATION</text>
                            <text x="234" y="194" fill="#FCA5A5" font-size="10" font-family="monospace">WORLD CULTURES</text>
                            <text x="415" y="194" fill="#E2A246" font-size="10" font-family="monospace">LINGUISTICS</text>
                        </svg>
                    </div>

                    <div class="row g-2">
                        @foreach($langTracks as $lt)
                            <div class="col-6">
                                <div class="pub-index-row">
                                    <span class="small fw-semibold text-truncate">{{ $isAr ? $lt['ar'] : $lt['en'] }}</span>
                                    <span class="pub-code-pill">{{ $lt['code'] }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@include('public.partials.campus-showcase', [
    'title' => $isAr ? 'مركز المؤتمرات الدولية وكابينات الترجمة الفورية ومعامل الصوتيات' : 'International Conference Hall & Simultaneous Interpretation Booths',
])

{{-- 2. PROGRAMS & INTERPRETATION LABS --}}
<section id="programs" class="pub-section">
    <div class="container">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-7" data-reveal>
                <div class="pub-section-eyebrow">{{ $isAr ? 'البرامج الأكاديمية' : 'Language & Translation Degrees' }}</div>
                <h2 class="pub-section-title mb-4">{{ $isAr ? 'بكالوريوس اللغات والترجمة المعتمد دوليًا' : 'Bedfordshire-Validated Languages Programs' }}</h2>
                <div class="row g-3">
                    @foreach($programs as $prog)
                        <div class="col-md-6">
                            <a href="{{ $faculty->publicUrl('programs/'.$prog->slug_en) }}" class="pub-program-card text-decoration-none" data-tilt-card data-tilt-max="5">
                                <div>
                                    <span class="pub-code-pill-light mb-2 d-inline-block">{{ $prog->code }}</span>
                                    <h3 class="h5 fw-bold mb-2" style="color: var(--pub-navy);">{{ $prog->translated('name') }}</h3>
                                    <p class="small text-muted mb-3">{{ $prog->translated('summary') }}</p>
                                </div>
                                <span class="small fw-semibold" style="color: var(--pub-accent);">{{ $isAr ? 'تفاصيل التخصص' : 'Program Details' }} &rarr;</span>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-5" id="facilities" data-reveal data-reveal-delay="120">
                <div class="pub-section-eyebrow">{{ $isAr ? 'معامل الترجمة والصوتيات' : 'Interpretation Facilities' }}</div>
                <h2 class="h4 fw-bold mb-4" style="color: var(--pub-navy);">{{ $isAr ? 'كابينات الترجمة الفورية ومعامل الصوتيات' : 'UN-Standard Interpretation Booths' }}</h2>
                @foreach($facilities as $lab)
                    <div class="pub-card p-4 mb-3 pub-accent-top-card">
                        <h3 class="h6 fw-bold mb-2" style="color: var(--pub-navy);">{{ $lab->translated('name') }}</h3>
                        <p class="small text-muted mb-2">{{ $lab->translated('equipment') ?: strip_tags((string) $lab->translated('description')) }}</p>
                        <div class="small fw-semibold" style="color: var(--pub-accent);">{{ $lab->translated('location') }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

@include('public.partials.news-events-research')
@include('public.partials.faq-admissions', [
    'ctaTitle' => $isAr ? 'انطلق نحو العالمية مع كلية اللغات بجامعة MSA' : 'Speak to the World With MSA Languages',
])
@endsection
