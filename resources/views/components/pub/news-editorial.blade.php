@props([
    'faculty',
    'news',
    'events',
    'photoPool' => [],
])
@php
    $isAr = app()->getLocale() === 'ar';
    $leadArticle = $news->first();
    $secondaryArticles = $news->slice(1, 2);
    $pool = array_values(array_filter($photoPool ?: [$faculty->heroImageUrl()]));
    $photoFor = fn ($article, $idx) => $article?->featuredImage?->url() ?? ($pool[$idx % max(count($pool), 1)] ?? '');
@endphp

<section id="news" class="ed-section ed-section-ivory border-top">
    <div class="container-ed">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5" data-pub-reveal>
            <div>
                <div class="ed-kicker mb-2">{{ $isAr ? 'المجلة الرقمية وأخبار الكلية' : 'Digital Magazine & Campus News' }}</div>
                <h2 class="ed-h2 mb-0">{{ $isAr ? 'قصص وإنجازات وفعاليات الكلية' : 'Featured Stories, Research & Events' }}</h2>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ $faculty->publicUrl('news') }}" class="ed-btn-outline py-2 px-4 small">{{ $isAr ? 'كل الأخبار' : 'All Stories' }} &rarr;</a>
                <a href="{{ $faculty->publicUrl('events') }}" class="ed-btn-outline py-2 px-4 small">{{ $isAr ? 'الفعاليات' : 'Events Calendar' }} &rarr;</a>
            </div>
        </div>

        <div class="row g-4 g-lg-5 align-items-stretch">
            {{-- Magazine Cover Story (Large Full-Bleed Photograph) --}}
            <div class="col-lg-7" data-pub-reveal>
                @if($leadArticle)
                    <a href="{{ $faculty->publicUrl('news/'.$leadArticle->slug_en) }}" class="ed-mag-lead text-decoration-none h-100">
                        @if($photoFor($leadArticle, 0))
                            <img src="{{ $photoFor($leadArticle, 0) }}" alt="{{ $leadArticle->translated('title') }}" loading="lazy">
                        @endif
                        <div class="ed-mag-lead-body">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                @if($leadArticle->category)
                                    <span class="ed-tag">{{ $leadArticle->category->translated('name') }}</span>
                                @endif
                                <span class="small" style="color: #E2E8F0;">{{ $leadArticle->published_at?->format('d F Y') }}</span>
                            </div>
                            <h3 class="h2 fw-bold text-white mb-2">{{ $leadArticle->translated('title') }}</h3>
                            <p class="small mb-3" style="color: #E2E8F0; max-width: 58ch;">{{ $leadArticle->translated('excerpt') }}</p>
                            <span class="small fw-bold" style="color: var(--ed-gold);">{{ $isAr ? 'اقرأ المقال الكامل' : 'Read Cover Story' }} &rarr;</span>
                        </div>
                    </a>
                @endif
            </div>

            {{-- Editorial Secondary Photo Dispatches + Upcoming Events --}}
            <div class="col-lg-5 d-flex flex-column justify-content-between gap-4" data-pub-stagger>
                @if($secondaryArticles->isNotEmpty())
                    <div class="row g-4">
                        @foreach($secondaryArticles as $sIdx => $article)
                            <div class="col-sm-6 col-lg-12" data-pub-stagger-item>
                                <a href="{{ $faculty->publicUrl('news/'.$article->slug_en) }}" class="ed-mag-secondary text-decoration-none">
                                    <div class="row g-3 align-items-center">
                                        @if($photoFor($article, $sIdx + 1))
                                            <div class="col-5">
                                                <div class="ed-photo-frame" style="aspect-ratio: 4/3;">
                                                    <img src="{{ $photoFor($article, $sIdx + 1) }}" alt="{{ $article->translated('title') }}" loading="lazy">
                                                </div>
                                            </div>
                                        @endif
                                        <div class="{{ $photoFor($article, $sIdx + 1) ? 'col-7' : 'col-12' }}">
                                            <div class="small text-muted mb-1">{{ $article->published_at?->format('d M Y') }}</div>
                                            <h3 class="h6 fw-bold mb-1">{{ $article->translated('title') }}</h3>
                                            <p class="small text-muted mb-0 text-truncate">{{ $article->translated('excerpt') }}</p>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if($events->isNotEmpty())
                <div class="p-4 rounded-4 bg-white border" style="border-top: 3px solid var(--pub-accent) !important;">
                    <div class="small fw-bold text-uppercase mb-3" style="letter-spacing:0.12em; color: var(--ed-muted);">{{ $isAr ? 'الفعاليات القادمة' : 'Upcoming Events' }}</div>
                    <div class="d-flex flex-column gap-3">
                        @foreach($events->take(2) as $event)
                            @php($evDate = $event->starts_at ?? $event->published_at)
                            <a href="{{ $faculty->publicUrl('events/'.$event->slug_en) }}" class="d-flex align-items-start gap-3 text-decoration-none" style="color: var(--ed-ink);">
                                <div class="text-center px-3 py-2 rounded-3 flex-shrink-0" style="background-color: var(--ed-ivory); border-top: 3px solid var(--pub-accent); min-width: 66px;">
                                    <div class="h5 fw-bold mb-0 lh-1">{{ $evDate?->format('d') ?? '—' }}</div>
                                    <div class="small text-uppercase fw-semibold text-muted" style="font-size:0.68rem;">{{ $evDate?->format('M') ?? '' }}</div>
                                </div>
                                <div class="min-w-0">
                                    <div class="fw-bold small mb-1">{{ $event->translated('title') }}</div>
                                    <div class="small text-muted">{{ $event->translated('location') }}</div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
