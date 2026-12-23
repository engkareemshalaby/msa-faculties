@extends('layouts.public-faculty')

@php
    $isAr = app()->getLocale() === 'ar';
    $facultyAccent = $faculty->secondary_color ?: '#F15A25';
    $mediaTracks = [
        ['code' => 'BCAST', 'en' => 'Radio & Television Broadcasting', 'ar' => 'الإذاعة والتلفزيون والبث المباشر'],
        ['code' => 'PR', 'en' => 'Advertising & Public Relations', 'ar' => 'الإعلان والعلاقات العامة'],
        ['code' => 'JOUR', 'en' => 'Digital Journalism & Newsroom', 'ar' => 'الصحافة الرقمية وغرفة الأخبار'],
        ['code' => 'DIGI', 'en' => 'New Media & Strategic Storytelling', 'ar' => 'الإعلام الجديد والسرد الرقمي'],
    ];
@endphp

@section('content')
{{-- 1. MASS COMMUNICATION ON-AIR BROADCAST STUDIO HERO --}}
<section class="pub-hero pub-broadcast-hero">
    @if($faculty->heroImageUrl())<img src="{{ $faculty->heroImageUrl() }}" alt="" class="pub-hero-photo-backdrop" aria-hidden="true">@endif
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-lg-6" data-reveal>
                <div class="pub-hero-eyebrow">
                    <span class="pub-onair-dot"></span>
                    <span>{{ $isAr ? 'ON AIR · شهادة مزدوجة من جامعة بيدفوردشير' : 'ON AIR · Validated by University of Bedfordshire, UK' }}</span>
                </div>

                <h1 class="pub-hero-title">
                    @if($isAr)
                        صوت <span style="color: #FF8A5B;">الإعلام الحديث</span> والإنتاج التلفزيوني والسرد الرقمي
                    @else
                        Mastering <span style="color: #FF8A5B;">Live Broadcast</span>, Journalism &amp; Strategic Media
                    @endif
                </h1>
                <p class="pub-hero-lead">{{ $faculty->translated('description') }}</p>

                <div class="d-flex flex-wrap gap-3">
                    <a href="#programs" class="pub-btn-gold"><span>{{ $isAr ? 'تخصصات كلية الإعلام' : 'Explore Media Majors' }}</span><span>&rarr;</span></a>
                    <a href="#facilities" class="pub-btn-ghost-dark"><span>{{ $isAr ? 'استوديوهات البث 4K' : '4K TV & Radio Studios' }}</span></a>
                </div>
            </div>

            <div class="col-lg-6 pub-3d-stage" data-reveal data-reveal-delay="120">
                <div class="pub-hero-3d-canvas" data-tilt-card data-tilt-max="5">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="pub-float-chip">
                            <span class="pub-onair-dot"></span>
                            <span>MC // STUDIO CONTROL ROOM</span>
                        </span>
                        <span class="small font-monospace" style="color:#FF8A5B;">REC ● 4K 60FPS</span>
                    </div>

                    {{-- Bespoke Animated Studio Lens Aperture + Live Acoustic Soundwave SVG --}}
                    <div class="pub-hero-svg-frame">
                        <svg viewBox="0 0 560 210" class="w-100" style="height:auto;display:block;" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="MSA Mass Communication Broadcast Vector">
                            {{-- Viewfinder Corners --}}
                            <path d="M24 34 V18 H44 M536 34 V18 H516 M24 176 V192 H44 M536 176 V192 H516" stroke="rgba(255,138,91,0.65)" stroke-width="1.6"/>
                            {{-- Studio Camera Lens Aperture --}}
                            <g class="svg-spin-slow">
                                <circle cx="150" cy="104" r="48" stroke="#FF8A5B" stroke-width="1.8" stroke-dasharray="10 6"/>
                                <circle cx="150" cy="104" r="30" stroke="#E2A246" stroke-width="1.4"/>
                            </g>
                            <circle cx="150" cy="104" r="12" fill="rgba(241,90,37,0.35)" stroke="#FFFFFF" stroke-width="1.4"/>
                            {{-- Live Acoustic Broadcast Equalizer Waveform --}}
                            <g stroke-linecap="round">
                                <line x1="248" y1="88" x2="248" y2="120" stroke="#FF8A5B" stroke-width="5" class="svg-wave-bar"/>
                                <line x1="268" y1="62" x2="268" y2="146" stroke="#E2A246" stroke-width="5" class="svg-wave-bar"/>
                                <line x1="288" y1="78" x2="288" y2="130" stroke="#FFFFFF" stroke-width="5" class="svg-wave-bar"/>
                                <line x1="308" y1="48" x2="308" y2="160" stroke="#FF8A5B" stroke-width="5" class="svg-wave-bar"/>
                                <line x1="328" y1="70" x2="328" y2="138" stroke="#E2A246" stroke-width="5" class="svg-wave-bar"/>
                                <line x1="348" y1="56" x2="348" y2="152" stroke="#FF8A5B" stroke-width="5" class="svg-wave-bar"/>
                                <line x1="368" y1="84" x2="368" y2="124" stroke="#FFFFFF" stroke-width="5" class="svg-wave-bar"/>
                                <line x1="388" y1="66" x2="388" y2="142" stroke="#E2A246" stroke-width="5" class="svg-wave-bar"/>
                                <line x1="408" y1="90" x2="408" y2="118" stroke="#FF8A5B" stroke-width="5" class="svg-wave-bar"/>
                            </g>
                            {{-- Broadcast Signal Waves --}}
                            <path d="M454 84 C470 96, 470 112, 454 124 M472 70 C496 90, 496 118, 472 138 M490 56 C522 84, 522 124, 490 152" stroke="#FF8A5B" stroke-width="2" stroke-linecap="round" class="svg-draw"/>
                            <text x="108" y="186" fill="#CBD5E1" font-size="10" font-family="monospace">4K STUDIO</text>
                            <text x="278" y="186" fill="#FF8A5B" font-size="10" font-family="monospace">LIVE AUDIO · PR</text>
                            <text x="448" y="186" fill="#E2A246" font-size="10" font-family="monospace">BROADCAST</text>
                        </svg>
                    </div>

                    <div class="row g-2">
                        @foreach($mediaTracks as $mt)
                            <div class="col-6">
                                <div class="pub-index-row">
                                    <span class="small fw-semibold text-truncate">{{ $isAr ? $mt['ar'] : $mt['en'] }}</span>
                                    <span class="pub-code-pill">{{ $mt['code'] }}</span>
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
    'title' => $isAr ? 'استوديوهات البث التلفزيوني 4K وغرف التحكم والراديو' : '4K Television Broadcast Studios & Digital Control Room',
])

{{-- 2. PROGRAMS & BROADCAST STUDIOS --}}
<section id="programs" class="pub-section">
    <div class="container">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-7" data-reveal>
                <div class="pub-section-eyebrow">{{ $isAr ? 'التخصصات الإعلامية' : 'Media Majors' }}</div>
                <h2 class="pub-section-title mb-4">{{ $isAr ? 'بكالوريوس الإعلام بشهادة بريطانية مزدوجة' : 'Bedfordshire-Validated Mass Communication' }}</h2>
                <div class="row g-3">
                    @foreach($programs as $prog)
                        <div class="col-md-6">
                            <a href="{{ $faculty->publicUrl('programs/'.$prog->slug_en) }}" class="pub-program-card text-decoration-none" data-tilt-card data-tilt-max="5">
                                <div>
                                    <span class="pub-code-pill-light mb-2 d-inline-block">{{ $prog->code }}</span>
                                    <h3 class="h5 fw-bold mb-2" style="color: var(--pub-navy);">{{ $prog->translated('name') }}</h3>
                                    <p class="small text-muted mb-3">{{ $prog->translated('summary') }}</p>
                                </div>
                                <span class="small fw-semibold" style="color: var(--pub-accent);">{{ $isAr ? 'تفاصيل المسار' : 'Explore Track' }} &rarr;</span>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-5" id="facilities" data-reveal data-reveal-delay="120">
                <div class="pub-section-eyebrow">{{ $isAr ? 'استوديوهات الكلية' : 'Production Studios' }}</div>
                <h2 class="h4 fw-bold mb-4" style="color: var(--pub-navy);">{{ $isAr ? 'استوديوهات التلفزيون والراديو والبودكاست' : '4K TV, Radio & Podcast Studios' }}</h2>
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
    'ctaTitle' => $isAr ? 'أطلق صوتك الإبداعي في كلية الإعلام بجامعة MSA' : 'Broadcast Your Future at MSA Mass Comm',
])
@endsection
