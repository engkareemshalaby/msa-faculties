@php($isAr = app()->getLocale() === 'ar')
<section id="news" class="pub-section">
    <div class="container">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-7" data-reveal>
                <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
                    <div>
                        <div class="pub-section-eyebrow">{{ $isAr ? 'أخبار الكلية' : 'Faculty Newsroom' }}</div>
                        <h2 class="pub-section-title mb-0">{{ $isAr ? 'أحدث الإنجازات والإعلانات' : 'Latest News & Breakthroughs' }}</h2>
                    </div>
                    <a href="{{ $faculty->publicUrl('news') }}" class="small fw-semibold" style="color: var(--pub-navy);">
                        {{ $isAr ? 'كل الأخبار' : 'View All News' }} &rarr;
                    </a>
                </div>
                <div class="d-flex flex-column gap-3">
                    @forelse($news as $idx => $article)
                        <a href="{{ $faculty->publicUrl('news/'.$article->slug_en) }}" class="pub-card p-4 d-block text-decoration-none" data-tilt-card data-tilt-max="3">
                            <div class="d-flex align-items-center gap-2 mb-2 small text-muted">
                                @if($article->category)<span class="pub-code-pill-light">{{ $article->category->translated('name') }}</span>@endif
                                <span>{{ $article->published_at?->format('d M Y') }}</span>
                            </div>
                            <h3 class="{{ $idx === 0 ? 'h5' : 'h6' }} fw-bold mb-2" style="color: var(--pub-navy);">{{ $article->translated('title') }}</h3>
                            <p class="small text-muted mb-2">{{ $article->translated('excerpt') }}</p>
                            <span class="small fw-semibold" style="color: var(--pub-accent);">{{ $isAr ? 'اقرأ التفاصيل' : 'Read full story' }} &rarr;</span>
                        </a>
                    @empty
                        <div class="pub-card p-4 small text-muted">{{ $isAr ? 'لا توجد أخبار منشورة حاليًا.' : 'No published news articles yet.' }}</div>
                    @endforelse
                </div>
            </div>

            <div class="col-lg-5" data-reveal data-reveal-delay="120">
                <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
                    <div>
                        <div class="pub-section-eyebrow">{{ $isAr ? 'الفعاليات القادمة' : 'Upcoming Events' }}</div>
                        <h2 class="pub-section-title mb-0">{{ $isAr ? 'المعارض والندوات' : 'Expos & Symposiums' }}</h2>
                    </div>
                    <a href="{{ $faculty->publicUrl('events') }}" class="small fw-semibold" style="color: var(--pub-navy);">
                        {{ $isAr ? 'كل الفعاليات' : 'All Events' }} &rarr;
                    </a>
                </div>
                <div class="d-flex flex-column gap-3">
                    @forelse($events as $event)
                        <a href="{{ $faculty->publicUrl('events/'.$event->slug_en) }}" class="pub-card p-3 d-flex align-items-start gap-3 text-decoration-none" data-tilt-card data-tilt-max="4">
                            <div class="pub-event-date">
                                <div class="pub-event-day">{{ $event->starts_at?->format('d') }}</div>
                                <div class="pub-event-mon">{{ $event->starts_at?->format('M') }}</div>
                            </div>
                            <div class="min-w-0">
                                <h3 class="h6 fw-bold mb-1" style="color: var(--pub-navy);">{{ $event->translated('title') }}</h3>
                                <p class="small text-muted mb-1">{{ $event->translated('summary') }}</p>
                                <div class="small fw-medium" style="color: var(--pub-gold-deep);">{{ $event->translated('location') }}</div>
                            </div>
                        </a>
                    @empty
                        <div class="pub-card p-3 small text-muted">{{ $isAr ? 'لا توجد فعاليات مجدولة حاليًا.' : 'No upcoming events scheduled yet.' }}</div>
                    @endforelse
                </div>

                @if($research->isNotEmpty())
                <div id="research" class="mt-5">
                    <div class="pub-section-eyebrow">{{ $isAr ? 'البحث العلمي' : 'Applied Research' }}</div>
                    <h3 class="h5 fw-bold mb-3" style="color: var(--pub-navy);">{{ $isAr ? 'منشورات بحثية محكمة' : 'Featured Publications' }}</h3>
                    <div class="d-flex flex-column gap-2">
                        @foreach($research as $paper)
                            <div class="pub-card p-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="pub-code-pill-light">{{ $paper->publication_year }}</span>
                                    @if($paper->doi)<span class="small font-monospace text-muted">{{ $paper->doi }}</span>@endif
                                </div>
                                <div class="fw-semibold small mb-1" style="color: var(--pub-navy);">{{ $paper->translated('title') }}</div>
                                <div class="small text-muted">{{ $paper->translated('authors') }} &middot; {{ $paper->translated('journal') }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
