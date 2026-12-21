@extends('layouts.admin')

@section('title', __('cms.actions.search'))
@section('page_title', __('cms.actions.search').': "'.$query.'"')
@section('breadcrumbs') <span>/</span> <span>{{ __('cms.actions.search') }}</span> @endsection

@section('content')
@php($total = collect($results)->sum(fn ($c) => $c->count()))
@if($total === 0)
    <div class="card"><x-ui.empty-state icon="search" :title="__('cms.app.no_results')" /></div>
@else
    <div class="row g-3">
        @foreach(['pages' => 'admin.pages.edit', 'news' => 'admin.news.edit', 'events' => 'admin.events.edit', 'programs' => 'admin.programs.edit', 'departments' => 'admin.departments.edit'] as $key => $editRoute)
            @if($results[$key]->isNotEmpty())
                <div class="col-lg-6">
                    <div class="card h-100">
                        <div class="card-header">
                            <h2 class="card-title">{{ __('cms.nav.'.$key) }}</h2>
                            <span class="msa-faculty-chip">{{ $results[$key]->count() }}</span>
                        </div>
                        <div class="list-group list-group-flush">
                            @foreach($results[$key] as $item)
                                <a href="{{ route($editRoute, $item) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center bg-transparent">
                                    <div>
                                        <div class="fw-semibold small text-body">{{ $item->translated('title') ?? $item->translated('name') }}</div>
                                        <div class="text-muted" style="font-size:0.74rem;">{{ $item->faculty?->translated('short_name') }}</div>
                                    </div>
                                    <x-ui.status-badge :status="$item->status" />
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
