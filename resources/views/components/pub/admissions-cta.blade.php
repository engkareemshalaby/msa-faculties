@props([
    'faculty',
    'title' => null,
    'subtitle' => null,
])
@php($isAr = app()->getLocale() === 'ar')

<section id="apply" class="ed-section ed-section-ink" style="border-top: 4px solid var(--pub-accent);">
    <div class="container-ed">
        <div class="row g-4 g-lg-5 align-items-center" data-pub-reveal>
            <div class="col-lg-7">
                <div class="ed-kicker ed-kicker-light mb-3">{{ $isAr ? 'القبول والتسجيل' : 'Admissions & Campus Visits' }}</div>
                <h2 class="ed-display text-white mb-3" style="font-size: clamp(2rem, 4.2vw, 3.6rem);">
                    {{ $title ?? ($isAr ? 'ابدأ رحلتك الأكاديمية في '.$faculty->translated('name') : 'Shape Your Future at '.$faculty->translated('name')) }}
                </h2>
                <p class="ed-lead mb-4">
                    {{ $subtitle ?? ($isAr ? 'احجز جولة ميدانية داخل المعامل والاستوديوهات أو تواصل مع مكتب القبول للتعرف على شروط الالتحاق والمسارات المعتمدة.' : 'Book a guided tour of our specialized studios and laboratories, or connect with our admissions team regarding degree pathways.') }}
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="mailto:{{ $faculty->email ?: 'admissions@msa.edu.eg' }}" class="ed-btn-accent">
                        <span>{{ $isAr ? 'تواصل مع مكتب القبول' : 'Contact Admissions' }}</span>
                        <span>&rarr;</span>
                    </a>
                    <a href="{{ $faculty->publicUrl('about') }}" class="ed-btn-outline ed-btn-outline-light">
                        {{ $isAr ? 'تعرف أكثر على الكلية' : 'About the Faculty' }}
                    </a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="p-4 p-md-5 rounded-4" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.12);">
                    <div class="small text-uppercase fw-bold mb-3" style="color: var(--pub-accent); letter-spacing: 0.12em;">{{ $isAr ? 'مكتب الكلية والتواصل' : 'Faculty Office' }}</div>
                    <div class="d-flex flex-column gap-3 small" style="color: #E2E8F0;">
                        @if($faculty->email)
                            <div>
                                <div class="text-white-50">{{ $isAr ? 'البريد الإلكتروني' : 'Email' }}</div>
                                <div class="fw-semibold fs-6">{{ $faculty->email }}</div>
                            </div>
                        @endif
                        @if($faculty->phone)
                            <div>
                                <div class="text-white-50">{{ $isAr ? 'الهاتف' : 'Telephone' }}</div>
                                <div class="fw-semibold fs-6">{{ $faculty->phone }}</div>
                            </div>
                        @endif
                        @if($faculty->translated('address'))
                            <div>
                                <div class="text-white-50">{{ $isAr ? 'المقر الجامعي' : 'Campus Location' }}</div>
                                <div class="fw-semibold">{{ $faculty->translated('address') }}</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
