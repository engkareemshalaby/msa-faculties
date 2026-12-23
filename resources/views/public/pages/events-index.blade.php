@extends('layouts.public-faculty')

@php($isAr = app()->getLocale() === 'ar')

@section('meta_title', ($isAr ? 'فعاليات الكلية' : 'Events & Seminars').' | '.$faculty->translated('name'))

@section('content')
<section class="ed-hero ed-hero-pattern-architectural_grid">
    <div class="container-ed">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="{{ $faculty->publicUrl() }}" class="text-muted">{{ $faculty->translated('short_name') ?: $faculty->translated('name') }}</a></li>
                <li class="breadcrumb-item active fw-semibold" style="color: var(--ed-ink);">{{ $isAr ? 'الفعاليات والندوات' : 'Events & Seminars' }}</li>
            </ol>
        </nav>
        <div class="ed-kicker mb-3">{{ $faculty->translated('name') }}</div>
        <h1 class="ed-display mb-3">{{ $isAr ? 'الفعاليات والمعارض والندوات الأكاديمية' : 'Events, Expos & Academic Seminars' }}</h1>
        <p class="ed-lead mb-0">{{ $isAr ? 'اكتشف المؤتمرات وورش العمل ومعارض مشاريع التخرج القادمة في الكلية.' : 'Explore upcoming conferences, technical workshops, and graduation exhibitions.' }}</p>
    </div>
</section>

<section class="ed-section bg-white">
    <div class="container-ed">
        <div class="row g-4">
            @forelse($eventsList as $event)
                @php($evDate = $event->starts_at ?? $event->published_at)
                <div class="col-lg-6">
                    <a href="{{ $faculty->publicUrl('events/'.$event->slug_en) }}" class="d-flex align-items-start gap-4 p-4 rounded-4 border text-decoration-none h-100" style="background: var(--ed-ivory); border-top: 3px solid var(--pub-accent) !important; color: var(--ed-ink);">
                        <div class="text-center px-3 py-2 rounded-3 bg-white border flex-shrink-0" style="min-width: 78px;">
                            <div class="h3 fw-bold mb-0 lh-1" style="color: var(--ed-ink);">{{ $evDate?->format('d') ?? '—' }}</div>
                            <div class="small text-uppercase fw-bold" style="color: var(--pub-accent);">{{ $evDate?->format('M') ?? '' }}</div>
                            @if(! $event->starts_at && $event->published_at)
                                <div class="text-muted" style="font-size: 0.62rem;">{{ $isAr ? 'أُعلن' : 'Posted' }}</div>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <h2 class="h4 fw-bold mb-2">{{ $event->translated('title') }}</h2>
                            <p class="ed-body-copy mb-2">{{ $event->translated('summary') }}</p>
                            <div class="small fw-semibold" style="color: var(--ed-ink);">{{ $event->translated('location') }}</div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12"><div class="p-5 rounded-4 text-center" style="background: var(--ed-ivory); color: var(--ed-muted);">{{ $isAr ? 'لا توجد فعاليات منشورة حاليًا.' : 'No events scheduled yet.' }}</div></div>
            @endforelse
        </div>
        <div class="mt-5">{{ $eventsList->links() }}</div>
    </div>
</section>
@endsection
