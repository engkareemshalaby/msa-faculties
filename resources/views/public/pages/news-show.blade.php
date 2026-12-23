@extends('layouts.public-faculty')

@php($isAr = app()->getLocale() === 'ar')

@section('meta_title', ($article->translated('meta_title') ?: $article->translated('title')).' | '.$faculty->translated('name'))
@section('meta_description', $article->translated('meta_description') ?: $article->translated('excerpt'))
@if($article->no_index)
    @section('meta_robots', 'noindex, nofollow')
@endif

@section('content')
<section class="pub-hero pub-blueprint py-5">
    <div class="container" style="max-width: 960px;">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="{{ $faculty->publicUrl() }}" class="text-white-50">{{ $faculty->translated('short_name') ?: $faculty->translated('name') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ $faculty->publicUrl('news') }}" class="text-white-50">{{ $isAr ? 'الأخبار' : 'News' }}</a></li>
                <li class="breadcrumb-item active text-white text-truncate" style="max-width:240px;">{{ $article->translated('title') }}</li>
            </ol>
        </nav>
        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
            @if($article->category)<span class="pub-code-pill">{{ $article->category->translated('name') }}</span>@endif
            <span class="small text-white-50">{{ $article->published_at?->format('d M Y') }}</span>
            @if($article->author)<span class="small text-white-50">&middot; {{ $article->author->name }}</span>@endif
        </div>
        <h1 class="pub-hero-title mb-3">{{ $article->translated('title') }}</h1>
        @if($article->translated('excerpt'))
            <p class="pub-hero-lead mb-0">{{ $article->translated('excerpt') }}</p>
        @endif
    </div>
</section>

<section class="pub-section">
    <div class="container" style="max-width: 960px;">
        <article class="pub-card p-4 p-md-5 mb-5">
            @if($article->featuredImage)
                <img src="{{ $article->featuredImage->url() }}" alt="{{ $article->featuredImage->translated('alt') ?: $article->translated('title') }}" class="img-fluid rounded-4 mb-4 w-100" style="max-height: 440px; object-fit: cover;">
            @endif
            <div class="pub-prose">
                {!! $article->translated('content') ?: '<p>'.e($article->translated('excerpt')).'</p>' !!}
            </div>

            @if($article->tags->isNotEmpty())
                <div class="d-flex flex-wrap gap-2 mt-4 pt-4 border-top">
                    @foreach($article->tags as $tag)
                        <span class="pub-code-pill-light">#{{ $tag->translated('name') }}</span>
                    @endforeach
                </div>
            @endif
        </article>

        @if($relatedNews->isNotEmpty())
            <div class="mb-3"><h2 class="h5 fw-bold" style="color: var(--pub-navy);">{{ $isAr ? 'أخبار أخرى من الكلية' : 'More Faculty News' }}</h2></div>
            <div class="row g-3">
                @foreach($relatedNews as $rel)
                    <div class="col-md-4">
                        <a href="{{ $faculty->publicUrl('news/'.$rel->slug_en) }}" class="pub-card p-3 d-block text-decoration-none h-100">
                            <div class="small text-muted mb-1">{{ $rel->published_at?->format('d M Y') }}</div>
                            <div class="fw-semibold small" style="color: var(--pub-navy);">{{ $rel->translated('title') }}</div>
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
