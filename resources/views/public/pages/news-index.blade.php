@extends('layouts.public-faculty')

@php
    $isAr = app()->getLocale() === 'ar';
    $fallbackPhoto = $faculty->heroImageUrl();
@endphp

@section('meta_title', ($isAr ? 'أخبار الكلية' : 'Digital Newsroom').' | '.$faculty->translated('name'))

@section('content')
<section class="ed-hero ed-hero-pattern-architectural_grid">
    <div class="container-ed">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="{{ $faculty->publicUrl() }}" class="text-muted">{{ $faculty->translated('short_name') ?: $faculty->translated('name') }}</a></li>
                <li class="breadcrumb-item active fw-semibold" style="color: var(--ed-ink);">{{ $isAr ? 'المجلة والأخبار' : 'Newsroom' }}</li>
            </ol>
        </nav>
        <div class="ed-kicker mb-3">{{ $faculty->translated('name') }}</div>
        <h1 class="ed-display mb-3">{{ $isAr ? 'أخبار وإنجازات الكلية' : 'Digital Newsroom & Stories' }}</h1>
        <p class="ed-lead mb-0">{{ $isAr ? 'تابع أحدث الأخبار الأكاديمية وإنجازات الطلاب وأعضاء هيئة التدريس.' : 'Academic milestones, research breakthroughs, and campus stories.' }}</p>
    </div>
</section>

<section class="ed-section bg-white">
    <div class="container-ed">
        <div class="row g-4 g-lg-5">
            @forelse($articles as $idx => $article)
                @php($imgUrl = $article->featuredImage?->url() ?? $fallbackPhoto)
                <div class="{{ $idx === 0 ? 'col-lg-8' : 'col-md-6 col-lg-4' }}">
                    @if($idx === 0)
                        <a href="{{ $faculty->publicUrl('news/'.$article->slug_en) }}" class="ed-mag-lead text-decoration-none h-100">
                            @if($imgUrl)<img src="{{ $imgUrl }}" alt="{{ $article->translated('title') }}" loading="eager">@endif
                            <div class="ed-mag-lead-body">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    @if($article->category)<span class="ed-tag">{{ $article->category->translated('name') }}</span>@endif
                                    <span class="small text-white-50">{{ $article->published_at?->format('d F Y') }}</span>
                                </div>
                                <h2 class="h2 fw-bold text-white mb-2">{{ $article->translated('title') }}</h2>
                                <p class="small mb-0" style="color: #E2E8F0;">{{ $article->translated('excerpt') }}</p>
                            </div>
                        </a>
                    @else
                        <a href="{{ $faculty->publicUrl('news/'.$article->slug_en) }}" class="d-flex flex-column h-100 text-decoration-none border-bottom pb-4" style="color: var(--ed-ink);">
                            @if($imgUrl)
                                <div class="ed-photo-frame mb-3" style="aspect-ratio: 16/10;">
                                    <img src="{{ $imgUrl }}" alt="{{ $article->translated('title') }}" loading="lazy">
                                </div>
                            @endif
                            <div class="small text-muted mb-1">
                                {{ $article->published_at?->format('d M Y') }}
                                @if($article->category) &middot; <strong>{{ $article->category->translated('name') }}</strong>@endif
                            </div>
                            <h2 class="h5 fw-bold mb-2">{{ $article->translated('title') }}</h2>
                            <p class="small text-muted mb-3 flex-grow-1">{{ $article->translated('excerpt') }}</p>
                            <span class="small fw-bold" style="color: var(--pub-accent);">{{ $isAr ? 'اقرأ المقال' : 'Read Article' }} &rarr;</span>
                        </a>
                    @endif
                </div>
            @empty
                <div class="col-12"><div class="p-5 rounded-4 text-center text-muted" style="background: var(--ed-ivory);">{{ $isAr ? 'لا توجد أخبار منشورة حاليًا.' : 'No published news articles yet.' }}</div></div>
            @endforelse
        </div>

        <div class="mt-5">{{ $articles->links() }}</div>
    </div>
</section>
@endsection
