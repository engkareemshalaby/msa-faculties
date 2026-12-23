@props([
    'faculty',
    'news',
    'events',
    'leadPhoto' => null,
])
@php
    $isAr = app()->getLocale() === 'ar';
    $leadArticle = $news->first();
    $otherArticles = $news->slice(1, 3);
    $fallbackPhoto = $leadPhoto ?? $faculty->heroImageUrl();
@endphp

<section id="news" class="ed-section bg-white border-top">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5" data-pub-reveal>
            <div>
                <div class="ed-kicker mb-2">{{ $isAr ? 'غرفة الأخبار والفعاليات' : 'Editorial Newsroom & Calendar' }}</div>
                <h2 class="ed-h2 mb-0">{{ $isAr ? 'قصص وإنجازات الكلية' : 'Stories, Research & Campus Events' }}</h2>
            </div>
            <div class="d-flex gap-3">
                <a href="{{ $faculty->publicUrl('news') }}" class="ed-btn-outline py-2 px-4 small">{{ $isAr ? 'كل الأخبار' : 'All News' }} &rarr;</a>
                <a href="{{ $faculty->publicUrl('events') }}" class="ed-btn-outline py-2 px-4 small">{{ $isAr ? 'الفعاليات' : 'Events' }} &rarr;</a>
            </div>
        </div>

        <div class="row g-4 g-lg-5 align-items-stretch">
            {{-- Editorial Featured Lead Story with Cinematic Photography --}}
            <div class="col-lg-7" data-pub-reveal>
                @if($leadArticle)
                    <a href="{{ $faculty->publicUrl('news/'.$leadArticle->slug_en) }}" class="ed-news-lead text-decoration-none h-100">
                        @if($leadArticle->featuredImage?->url() || $fallbackPhoto)
                            <img src="{{ $leadArticle->featuredImage?->url() ?? $fallbackPhoto }}" alt="{{ $leadArticle->translated('title') }}" loading="lazy">
                        @endif
                        <div class="ed-news-lead-body">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                @if($leadArticle->category)
                                    <span class="ed-tag">{{ $leadArticle->category->translated('name') }}</span>
                                @endif
                                <span class="small" style="color: #CBD5E1;">{{ $leadArticle->published_at?->format('d M Y') }}</span>
                            </div>
                            <h3 class="h2 fw-bold text-white mb-2">{{ $leadArticle->translated('title') }}</h3>
                            <p class="small mb-3" style="color: #E2E8F0; max-width: 58ch;">{{ $leadArticle->translated('excerpt') }}</p>
                            <span class="small fw-bold" style="color: var(--pub-accent);">{{ $isAr ? 'اقرأ القصة الكاملة' : 'Read Full Story' }} &rarr;</span>
                        </div>
                    </a>
                @endif
            </div>

            {{-- Asymmetric Editorial Column: Secondary Stories + Upcoming Events --}}
            <div class="col-lg-5 d-flex flex-column justify-content-between" data-pub-stagger>
                <div>
                    <div class="small fw-bold text-uppercase mb-2" style="letter-spacing:0.1em; color: var(--ed-muted);">{{ $isAr ? 'أحدث المقالات' : 'Latest Dispatches' }}</div>
                    @forelse($otherArticles as $article)
                        <a href="{{ $faculty->publicUrl('news/'.$article->slug_en) }}" class="ed-news-list-row text-decoration-none" data-pub-stagger-item>
                            <div class="small text-muted mb-1">
                                {{ $article->published_at?->format('d M Y') }}
                                @if($article->category) &middot; <strong>{{ $article->category->translated('name') }}</strong>@endif
                            </div>
                            <h3 class="h5 fw-bold mb-1">{{ $article->translated('title') }}</h3>
                            <p class="small text-muted mb-0">{{ $article->translated('excerpt') }}</p>
                        </a>
                    @empty
                        <p class="small text-muted">{{ $isAr ? 'تابع المزيد من أخبار الكلية في الأرشيف.' : 'Explore more faculty updates in the newsroom archive.' }}</p>
                    @endforelse
                </div>

                @if($events->isNotEmpty())
                <div class="mt-4 pt-4 border-top">
                    <div class="small fw-bold text-uppercase mb-3" style="letter-spacing:0.1em; color: var(--ed-muted);">{{ $isAr ? 'الفعاليات القادمة' : 'Upcoming Events' }}</div>
                    <div class="d-flex flex-column gap-3">
                        @foreach($events->take(2) as $event)
                            <a href="{{ $faculty->publicUrl('events/'.$event->slug_en) }}" class="d-flex align-items-start gap-3 text-decoration-none" style="color: var(--ed-ink);" data-pub-stagger-item>
                                <div class="text-center px-3 py-2 rounded-3 flex-shrink-0" style="background-color: var(--ed-stone); border-top: 3px solid var(--pub-accent); min-width: 64px;">
                                    <div class="h5 fw-bold mb-0 lh-1">{{ $event->starts_at?->format('d') }}</div>
                                    <div class="small text-uppercase fw-semibold text-muted" style="font-size:0.68rem;">{{ $event->starts_at?->format('M') }}</div>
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
