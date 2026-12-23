@extends('layouts.public-faculty')

@php
    $isAr = app()->getLocale() === 'ar';
    $coverUrl = $article->featuredImage?->url()
        ?? ($faculty->slug === 'engineering' && is_file(public_path('images/faculties/engineering-expo.webp'))
            ? asset('images/faculties/engineering-expo.webp')
            : $faculty->heroImageUrl());
@endphp

@section('meta_title', ($article->translated('meta_title') ?: $article->translated('title')).' | '.$faculty->translated('name'))
@section('meta_description', $article->translated('meta_description') ?: $article->translated('excerpt'))
@if($article->no_index)
    @section('meta_robots', 'noindex, nofollow')
@endif

@section('content')
{{-- Longform Editorial Magazine Article Header --}}
<section class="ed-hero bg-white">
    <div class="container" style="max-width: 980px;">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="{{ $faculty->publicUrl() }}" class="text-muted">{{ $faculty->translated('short_name') ?: $faculty->translated('name') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ $faculty->publicUrl('news') }}" class="text-muted">{{ $isAr ? 'الأخبار' : 'Newsroom' }}</a></li>
                <li class="breadcrumb-item active text-truncate" style="max-width: 240px; color: var(--ed-ink);">{{ $article->translated('title') }}</li>
            </ol>
        </nav>

        <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
            @if($article->category)<span class="ed-tag">{{ $article->category->translated('name') }}</span>@endif
            <span class="small fw-semibold text-muted">{{ $article->published_at?->format('d F Y') }}</span>
            @if($article->author)<span class="small text-muted">&middot; {{ $isAr ? 'بقلم' : 'By' }} <strong>{{ $article->author->name }}</strong></span>@endif
        </div>

        <h1 class="ed-display mb-4" style="font-size: clamp(2rem, 4.4vw, 3.75rem);">{{ $article->translated('title') }}</h1>
        @if($article->translated('excerpt'))
            <p class="ed-lead mb-0" style="max-width: 68ch;">{{ $article->translated('excerpt') }}</p>
        @endif
    </div>
</section>

<section class="ed-section pt-0 bg-white">
    <div class="container" style="max-width: 1040px;">
        @if($coverUrl)
            <div class="ed-photo-frame mb-5" style="aspect-ratio: 16/9;" data-pub-img-reveal>
                <img src="{{ $coverUrl }}" alt="{{ $article->featuredImage?->translated('alt') ?: $article->translated('title') }}" loading="eager">
            </div>
        @endif

        <div class="mx-auto" style="max-width: 740px;">
            <article class="pub-prose fs-6" style="line-height: 1.9;">
                {!! $article->translated('content') ?: '<p>'.e($article->translated('excerpt')).'</p>' !!}
            </article>

            @if($article->tags->isNotEmpty())
                <div class="d-flex flex-wrap gap-2 mt-5 pt-4 border-top">
                    @foreach($article->tags as $tag)
                        <span class="badge rounded-pill px-3 py-2" style="background: var(--ed-stone); color: var(--ed-ink); border: 1px solid var(--ed-line);">#{{ $tag->translated('name') }}</span>
                    @endforeach
                </div>
            @endif
        </div>

        @if($relatedNews->isNotEmpty())
            <div class="mt-5 pt-5 border-top">
                <div class="d-flex justify-content-between align-items-end mb-4">
                    <div>
                        <div class="ed-kicker mb-2">{{ $isAr ? 'مزيد من القراءة' : 'Continue Reading' }}</div>
                        <h2 class="h3 fw-bold mb-0" style="color: var(--ed-ink);">{{ $isAr ? 'أخبار أخرى من الكلية' : 'More From the Newsroom' }}</h2>
                    </div>
                    <a href="{{ $faculty->publicUrl('news') }}" class="ed-btn-outline py-2 px-3 small">{{ $isAr ? 'الأرشيف الكامل' : 'All News' }} &rarr;</a>
                </div>
                <div class="row g-4">
                    @foreach($relatedNews as $rel)
                        <div class="col-md-4">
                            <a href="{{ $faculty->publicUrl('news/'.$rel->slug_en) }}" class="d-block pt-3 border-top text-decoration-none" style="border-top: 3px solid var(--pub-accent) !important; color: var(--ed-ink);">
                                <div class="small text-muted mb-1">{{ $rel->published_at?->format('d M Y') }}</div>
                                <h3 class="h6 fw-bold mb-1">{{ $rel->translated('title') }}</h3>
                                <p class="small text-muted mb-0">{{ $rel->translated('excerpt') }}</p>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
