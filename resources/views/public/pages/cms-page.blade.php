@extends('layouts.public-faculty')

@php($isAr = app()->getLocale() === 'ar')

@section('meta_title', ($page->translated('meta_title') ?: $page->translated('title')).' | '.$faculty->translated('name'))
@section('meta_description', $page->translated('meta_description') ?: $page->translated('excerpt'))
@if($page->no_index)
    @section('meta_robots', 'noindex, nofollow')
@endif

@section('content')
<section class="pub-hero pub-blueprint py-5">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="{{ $faculty->publicUrl() }}" class="text-white-50">{{ $faculty->translated('short_name') ?: $faculty->translated('name') }}</a></li>
                <li class="breadcrumb-item active text-white">{{ $page->translated('title') }}</li>
            </ol>
        </nav>
        <h1 class="pub-hero-title mb-2">{{ $page->translated('title') }}</h1>
        @if($page->translated('excerpt'))
            <p class="pub-hero-lead mb-0">{{ $page->translated('excerpt') }}</p>
        @endif
    </div>
</section>

@forelse($page->sections->where('is_enabled', true) as $section)
    @include('public.partials.section-renderer', ['section' => $section])
@empty
    <section class="pub-section">
        <div class="container" style="max-width: 860px;">
            <div class="pub-card p-4 p-md-5 text-muted">
                {{ $page->translated('excerpt') ?: ($isAr ? 'محتوى الصفحة قيد التحديث من لوحة إدارة الكلية.' : 'This page content is managed via the MSA Page Builder.') }}
            </div>
        </div>
    </section>
@endforelse
@endsection
