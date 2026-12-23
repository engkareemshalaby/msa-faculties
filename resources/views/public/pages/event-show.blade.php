@extends('layouts.public-faculty')

@php($isAr = app()->getLocale() === 'ar')

@section('meta_title', ($event->translated('meta_title') ?: $event->translated('title')).' | '.$faculty->translated('name'))
@section('meta_description', $event->translated('meta_description') ?: $event->translated('summary'))

@section('content')
<section class="pub-hero pub-blueprint py-5">
    <div class="container" style="max-width: 960px;">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="{{ $faculty->publicUrl() }}" class="text-white-50">{{ $faculty->translated('short_name') ?: $faculty->translated('name') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ $faculty->publicUrl('events') }}" class="text-white-50">{{ $isAr ? 'الفعاليات' : 'Events' }}</a></li>
                <li class="breadcrumb-item active text-white text-truncate" style="max-width:240px;">{{ $event->translated('title') }}</li>
            </ol>
        </nav>
        <div class="d-flex flex-wrap gap-2 mb-3">
            <span class="pub-code-pill">{{ $event->starts_at?->format('d M Y · H:i') }}</span>
            @if($event->translated('location'))<span class="pub-code-pill">{{ $event->translated('location') }}</span>@endif
        </div>
        <h1 class="pub-hero-title mb-3">{{ $event->translated('title') }}</h1>
        <p class="pub-hero-lead mb-0">{{ $event->translated('summary') }}</p>
    </div>
</section>

<section class="pub-section">
    <div class="container" style="max-width: 960px;">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="pub-card p-4 p-md-5">
                    <h2 class="h5 fw-bold mb-3" style="color: var(--pub-navy);">{{ $isAr ? 'تفاصيل الفعالية' : 'Event Details' }}</h2>
                    <div class="pub-prose">
                        {!! $event->translated('description') ?: '<p>'.e($event->translated('summary')).'</p>' !!}
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="pub-card p-4 pub-accent-top-card">
                    <h3 class="h6 fw-bold mb-3" style="color: var(--pub-navy);">{{ $isAr ? 'معلومات الحضور' : 'Schedule & Venue' }}</h3>
                    <dl class="small mb-3">
                        <dt class="text-muted">{{ $isAr ? 'البداية' : 'Starts' }}</dt>
                        <dd class="fw-semibold">{{ $event->starts_at?->format('d M Y, H:i') ?? '—' }}</dd>
                        @if($event->ends_at)
                            <dt class="text-muted">{{ $isAr ? 'النهاية' : 'Ends' }}</dt>
                            <dd class="fw-semibold">{{ $event->ends_at->format('d M Y, H:i') }}</dd>
                        @endif
                        @if($event->translated('location'))
                            <dt class="text-muted">{{ $isAr ? 'المكان' : 'Location' }}</dt>
                            <dd class="fw-semibold">{{ $event->translated('location') }}</dd>
                        @endif
                        @if($event->translated('organizer'))
                            <dt class="text-muted">{{ $isAr ? 'الجهة المنظمة' : 'Organizer' }}</dt>
                            <dd class="fw-semibold mb-0">{{ $event->translated('organizer') }}</dd>
                        @endif
                    </dl>
                    @if($event->registration_url)
                        <a href="{{ $event->registration_url }}" target="_blank" rel="noopener" class="pub-btn-gold w-100 justify-content-center">{{ $isAr ? 'سجّل حضورك الآن' : 'Register Now' }}</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
