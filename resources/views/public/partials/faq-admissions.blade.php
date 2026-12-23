@php($isAr = app()->getLocale() === 'ar')
<section id="faqs" class="pub-section bg-white border-top">
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-start">
            <div class="col-lg-7" data-reveal>
                <div class="pub-section-eyebrow">{{ $isAr ? 'إجابات سريعة' : 'Prospective Students' }}</div>
                <h2 class="pub-section-title mb-4">{{ $isAr ? 'الأسئلة الشائعة حول '.$faculty->translated('name') : 'Frequently Asked Questions' }}</h2>
                <div class="accordion pub-accordion" id="pubFaqAccordion">
                    @foreach($faqs as $idx => $faq)
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button {{ $idx > 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse_{{ $faq->id }}">
                                    {{ $faq->translated('question') }}
                                </button>
                            </h3>
                            <div id="faqCollapse_{{ $faq->id }}" class="accordion-collapse collapse {{ $idx === 0 ? 'show' : '' }}" data-bs-parent="#pubFaqAccordion">
                                <div class="accordion-body small text-muted">{!! $faq->translated('answer') !!}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="col-lg-5" id="apply" data-reveal data-reveal-delay="100">
                <div class="pub-hero-3d-canvas text-white p-4 p-md-5" data-tilt-card data-tilt-max="4">
                    <div class="pub-section-eyebrow" style="color: var(--pub-gold-bright);">{{ $isAr ? 'القبول والتسجيل' : 'Admissions Open' }}</div>
                    <h2 class="h3 fw-bold mb-3">{{ $ctaTitle ?? ($isAr ? 'انضم إلى '.$faculty->translated('name') : 'Join '.$faculty->translated('name')) }}</h2>
                    <p class="small mb-4" style="color:#C3D0E2;">
                        {{ $ctaDesc ?? ($isAr ? 'تواصل مع مكتب القبول والتسجيل للتعرف على متطلبات الالتحاق والبرامج الدراسية والجولات التعريفية داخل الحرم الجامعي.' : 'Speak with an admissions advisor to learn about entry requirements, specialized programs, and guided campus facility tours.') }}
                    </p>
                    <div class="d-flex flex-column gap-2 small mb-4" style="color:#E2E8F0;">
                        @if($faculty->email)<div>{{ $isAr ? 'البريد:' : 'Email:' }} <strong>{{ $faculty->email }}</strong></div>@endif
                        @if($faculty->phone)<div>{{ $isAr ? 'الهاتف:' : 'Phone:' }} <strong>{{ $faculty->phone }}</strong></div>@endif
                        @if($faculty->translated('address'))<div>{{ $faculty->translated('address') }}</div>@endif
                    </div>
                    <a href="mailto:{{ $faculty->email ?: 'admissions@msa.edu.eg' }}" class="pub-btn-gold w-100 justify-content-center">
                        {{ $isAr ? 'تواصل مع القبول الآن' : 'Contact Admissions' }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
