@extends('layouts.public-faculty')

@php($isAr = app()->getLocale() === 'ar')

@section('meta_title', ($isAr ? 'فعاليات الكلية' : 'Events & Seminars').' | '.$faculty->translated('name'))

@section('content')
<section class="pub-hero pub-blueprint py-5">
    <div class="container">
        <div class="pub-section-eyebrow" style="color: var(--pub-accent);">{{ $faculty->translated('name') }}</div>
        <h1 class="pub-hero-title mb-2">{{ $isAr ? 'الفعاليات والمعارض والندوات' : 'Events, Expos & Academic Seminars' }}</h1>
        <p class="pub-hero-lead mb-0">{{ $isAr ? 'اكتشف المؤتمرات وورش العمل ومعارض مشاريع التخرج القادمة في الكلية.' : 'Explore upcoming conferences, technical workshops, and graduation exhibitions.' }}</p>
    </div>
</section>

<section class="pub-section">
    <div class="container">
        <div class="row g-4">
            @forelse($eventsList as $event)
                <div class="col-md-6">
                    <a href="{{ $faculty->publicUrl('events/'.$event->slug_en) }}" class="pub-card p-4 d-flex align-items-start gap-3 text-decoration-none h-100" data-tilt-card data-tilt-max="4">
                        <div class="pub-event-date">
                            <div class="pub-event-day">{{ $event->starts_at?->format('d') }}</div>
                            <div class="pub-event-mon">{{ $event->starts_at?->format('M') }}</div>
                        </div>
                        <div class="min-w-0">
                            <h2 class="h5 fw-bold mb-1" style="color: var(--pub-navy);">{{ $event->translated('title') }}</h2>
                            <p class="small text-muted mb-2">{{ $event->translated('summary') }}</p>
                            <div class="small fw-semibold" style="color: var(--pub-accent);">{{ $event->translated('location') }}</div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12"><div class="pub-card p-5 text-center text-muted">{{ $isAr ? 'لا توجد فعاليات منشورة حاليًا.' : 'No events scheduled yet.' }}</div></div>
            @endforelse
        </div>
        <div class="mt-4">{{ $eventsList->links() }}</div>
    </div>
</section>
@endsection
