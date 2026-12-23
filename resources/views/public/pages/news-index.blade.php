@extends('layouts.public-faculty')

@php($isAr = app()->getLocale() === 'ar')

@section('meta_title', ($isAr ? 'أخبار الكلية' : 'Faculty Newsroom').' | '.$faculty->translated('name'))

@section('content')
<section class="pub-hero pub-blueprint py-5">
    <div class="container">
        <div class="pub-section-eyebrow" style="color: var(--pub-accent);">{{ $faculty->translated('name') }}</div>
        <h1 class="pub-hero-title mb-2">{{ $isAr ? 'أخبار وإنجازات الكلية' : 'Faculty Newsroom & Announcements' }}</h1>
        <p class="pub-hero-lead mb-0">{{ $isAr ? 'تابع أحدث الأخبار الأكاديمية وإنجازات الطلاب وأعضاء هيئة التدريس.' : 'Stay updated with academic milestones, research awards, and student breakthroughs.' }}</p>
    </div>
</section>

<section class="pub-section">
    <div class="container">
        <div class="row g-4 pub-3d-stage">
            @forelse($articles as $article)
                <div class="col-md-6 col-lg-4">
                    <a href="{{ $faculty->publicUrl('news/'.$article->slug_en) }}" class="pub-card p-4 d-flex flex-column justify-content-between h-100 text-decoration-none pub-accent-top-card" data-tilt-card data-tilt-max="4">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-2 small text-muted">
                                @if($article->category)<span class="pub-code-pill-light">{{ $article->category->translated('name') }}</span>@endif
                                <span>{{ $article->published_at?->format('d M Y') }}</span>
                            </div>
                            <h2 class="h5 fw-bold mb-2" style="color: var(--pub-navy);">{{ $article->translated('title') }}</h2>
                            <p class="small text-muted mb-3">{{ $article->translated('excerpt') }}</p>
                        </div>
                        <span class="small fw-semibold" style="color: var(--pub-accent);">{{ $isAr ? 'اقرأ الخبر كاملًا' : 'Read article' }} &rarr;</span>
                    </a>
                </div>
            @empty
                <div class="col-12"><div class="pub-card p-5 text-center text-muted">{{ $isAr ? 'لا توجد أخبار منشورة حاليًا.' : 'No published news articles yet.' }}</div></div>
            @endforelse
        </div>

        <div class="mt-4">{{ $articles->links() }}</div>
    </div>
</section>
@endsection
