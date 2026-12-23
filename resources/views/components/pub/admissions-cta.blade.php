@props([
    'faculty',
    'title' => null,
    'subtitle' => null,
])
@php
    $isAr = app()->getLocale() === 'ar';
    $applyUrl = $faculty->homepage_layout['apply_url'] ?? null;
@endphp

<section id="apply" class="ed-section ed-section-ink" style="border-top: 4px solid var(--pub-accent);">
    <div class="container-ed">
        <div class="row g-4 g-lg-5 align-items-center" data-pub-reveal>
            <div class="col-lg-7">
                <div class="ed-kicker ed-kicker-light mb-3">{{ $isAr ? 'القبول والتسجيل' : 'Admissions & Campus Visits' }}</div>
                <h2 class="ed-display text-white mb-3" style="font-size: clamp(2rem, 4.2vw, 3.6rem);">
                    {{ $title ?? ($isAr ? 'ابدأ رحلتك الأكاديمية في '.$faculty->translated('name') : 'Shape Your Future at '.$faculty->translated('name')) }}
                </h2>
                <p class="ed-lead mb-4">
                    {{ $subtitle ?? ($isAr ? 'تقدّم إلكترونيًا عبر بوابة القبول الرسمية أو تواصل مع الجامعة للتعرف على شروط الالتحاق والمسارات الأكاديمية المعتمدة.' : 'Apply online through the official MSA Admissions portal or connect with the university regarding accepted certificates and degree pathways.') }}
                </p>
                <div class="d-flex flex-wrap gap-3">
                    @if($applyUrl)
                        <a href="{{ $applyUrl }}" target="_blank" rel="noopener noreferrer" class="ed-btn-accent">
                            <span>{{ $isAr ? 'التقديم الإلكتروني الآن' : 'Apply Online Now' }}</span>
                            <span>&nearr;</span>
                        </a>
                        <a href="mailto:{{ $faculty->email ?: 'info@msa.edu.eg' }}" class="ed-btn-outline ed-btn-outline-light">
                            {{ $isAr ? 'تواصل بالبريد الإلكتروني' : 'Email Admissions' }}
                        </a>
                    @else
                        <a href="mailto:{{ $faculty->email ?: 'admissions@msa.edu.eg' }}" class="ed-btn-accent">
                            <span>{{ $isAr ? 'تواصل مع مكتب القبول' : 'Contact Admissions' }}</span>
                            <span>&rarr;</span>
                        </a>
                        <a href="{{ $faculty->publicUrl('about') }}" class="ed-btn-outline ed-btn-outline-light">
                            {{ $isAr ? 'تعرف أكثر على الكلية' : 'About the Faculty' }}
                        </a>
                    @endif
                </div>
            </div>
            <div class="col-lg-5">
                <div class="p-4 p-md-5 rounded-4" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.12);">
                    <div class="small text-uppercase fw-bold mb-3" style="color: var(--pub-accent); letter-spacing: 0.12em;">{{ $isAr ? 'بيانات التواصل الرسمية' : 'Official University Contacts' }}</div>
                    <div class="d-flex flex-column gap-3 small" style="color: #E2E8F0;">
                        @if($faculty->email)
                            <div>
                                <div class="text-white-50">{{ $isAr ? 'البريد الإلكتروني' : 'Email' }}</div>
                                <div class="fw-semibold fs-6">{{ $faculty->email }}</div>
                            </div>
                        @endif
                        @if($faculty->phone)
                            <div>
                                <div class="text-white-50">{{ $isAr ? 'الخط الساخن / الهاتف' : 'Hotline / Telephone' }}</div>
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
