@extends('layouts.public-faculty')

@php($isAr = app()->getLocale() === 'ar')

@section('meta_title', ($event->translated('meta_title') ?: $event->translated('title')).' | '.$faculty->translated('name'))
@section('meta_description', $event->translated('meta_description') ?: $event->translated('summary'))

@section('content')
<section class="ed-hero ed-section-ink" style="border-bottom: 4px solid var(--pub-accent);">
    <div class="container-ed" style="max-width: 1080px;">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="{{ $faculty->publicUrl() }}" class="text-white-50">{{ $faculty->translated('short_name') ?: $faculty->translated('name') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ $faculty->publicUrl('events') }}" class="text-white-50">{{ $isAr ? 'الفعاليات' : 'Events' }}</a></li>
                <li class="breadcrumb-item active text-white text-truncate" style="max-width:260px;">{{ $event->translated('title') }}</li>
            </ol>
        </nav>
        <div class="d-flex flex-wrap gap-2 mb-3">
            @if($event->starts_at)
                <span class="ed-tag">{{ $event->starts_at->format('d F Y') }}</span>
            @elseif($event->published_at)
                <span class="ed-tag">{{ $isAr ? 'أُعلن بتاريخ:' : 'Announced:' }} {{ $event->published_at->format('d F Y') }}</span>
            @endif
            @if($event->translated('location'))<span class="badge rounded-pill px-3 py-2" style="background: rgba(255,255,255,0.12); color: #FFF;">{{ $event->translated('location') }}</span>@endif
        </div>
        <h1 class="ed-display text-white mb-3">{{ $event->translated('title') }}</h1>
        <p class="ed-body-copy-light fs-5 mb-0">{{ $event->translated('summary') }}</p>
    </div>
</section>

<section class="ed-section bg-white">
    <div class="container-ed" style="max-width: 1080px;">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-8">
                <h2 class="h3 fw-bold mb-3" style="color: var(--ed-ink);">{{ $isAr ? 'تفاصيل الفعالية' : 'Event Overview' }}</h2>
                <div class="pub-prose fs-6" style="line-height: 1.85;">
                    {!! $event->translated('description') ?: '<p>'.e($event->translated('summary')).'</p>' !!}
                </div>
            </div>
            <div class="col-lg-4">
                <div class="p-4 rounded-4 border" style="background: var(--ed-ivory); border-top: 4px solid var(--pub-accent) !important;">
                    <h3 class="h5 fw-bold mb-3" style="color: var(--ed-ink);">{{ $isAr ? 'معلومات الحضور' : 'Schedule & Venue' }}</h3>
                    <dl class="small mb-4">
                        <dt style="color: var(--ed-muted);">{{ $event->starts_at ? ($isAr ? 'موعد الفعالية' : 'Event Date') : ($isAr ? 'تاريخ الإعلان' : 'Announcement Date') }}</dt>
                        <dd class="fw-bold mb-3" style="color: var(--ed-ink);">{{ ($event->starts_at ?? $event->published_at)?->format('d M Y') ?? '—' }}</dd>
                        @if($event->ends_at)
                            <dt style="color: var(--ed-muted);">{{ $isAr ? 'النهاية' : 'Ends' }}</dt>
                            <dd class="fw-bold mb-3" style="color: var(--ed-ink);">{{ $event->ends_at->format('d M Y, H:i') }}</dd>
                        @endif
                        @if($event->translated('location'))
                            <dt style="color: var(--ed-muted);">{{ $isAr ? 'المكان' : 'Location' }}</dt>
                            <dd class="fw-bold mb-3" style="color: var(--ed-ink);">{{ $event->translated('location') }}</dd>
                        @endif
                        @if($event->translated('organizer'))
                            <dt style="color: var(--ed-muted);">{{ $isAr ? 'الجهة المنظمة' : 'Organizer' }}</dt>
                            <dd class="fw-bold mb-0" style="color: var(--ed-ink);">{{ $event->translated('organizer') }}</dd>
                        @endif
                    </dl>
                    @if($event->registration_url)
                        <a href="{{ $event->registration_url }}" target="_blank" rel="noopener" class="ed-btn-accent w-100 justify-content-center">{{ $isAr ? 'سجّل حضورك الآن' : 'Register Now' }} &rarr;</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
