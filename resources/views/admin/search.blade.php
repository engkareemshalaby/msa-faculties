@extends('layouts.admin')

@section('title', __('cms.actions.search'))
@section('page_title', __('cms.actions.search').': "'.$query.'"')
@section('breadcrumbs') / {{ __('cms.actions.search') }} @endsection

@section('content')
@php($total = collect($results)->sum(fn($c) => $c->count()))
@if($total === 0)
    <div class="card">
        <div class="msa-empty-state">
            <div class="msa-empty-icon"><i class="fa-solid fa-magnifying-glass"></i></div>
            <h5>{{ __('cms.app.no_results') }}</h5>
            <p class="small mb-0">{{ __('cms.empty.subtitle') }}</p>
        </div>
    </div>
@else
    <div class="row g-3">
        @foreach(['pages' => 'admin.pages.edit', 'news' => 'admin.news.edit', 'events' => 'admin.events.edit', 'programs' => 'admin.programs.edit', 'departments' => 'admin.departments.edit'] as $key => $editRoute)
            @if($results[$key]->isNotEmpty())
                <div class="col-lg-6">
                    <div class="card h-100">
                        <div class="card-header"><h3 class="card-title">{{ __('cms.nav.'.$key) }} ({{ $results[$key]->count() }})</h3></div>
                        <div class="list-group list-group-flush">
                            @foreach($results[$key] as $item)
                                <a href="{{ route($editRoute, $item) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-semibold small">{{ $item->translated('title') ?? $item->translated('name') }}</div>
                                        <div class="text-muted" style="font-size:0.74rem;">{{ $item->faculty?->translated('short_name') }}</div>
                                    </div>
                                    <span class="badge badge-status-{{ $item->status }} small">{{ __('cms.status.'.$item->status) }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    </div>
@endif
@endsection
