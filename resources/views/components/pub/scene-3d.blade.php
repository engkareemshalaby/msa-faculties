@props([
    'faculty',
    'scene' => null,
    'fallbackImage' => null,
    'label' => null,
    'caption' => null,
])
@php
    $isAr = app()->getLocale() === 'ar';
    $sceneKey = $scene ?? ($faculty->homepage_layout['scene_3d'] ?? 'none');
    $fallback = $fallbackImage ?? $faculty->heroImageUrl();
    $accent = $faculty->secondary_color ?: '#DCA127';
    $navy = $faculty->primary_color ?: '#062B4B';
@endphp

<div class="ed-3d-shell"
     @if($sceneKey !== 'none')
         data-pub-3d-scene="{{ $sceneKey }}"
         data-pub-accent="{{ $accent }}"
         data-pub-navy="{{ $navy }}"
     @endif>
    @if($fallback)
        <img src="{{ $fallback }}" alt="{{ $faculty->translated('name') }}" class="ed-3d-fallback" loading="eager">
    @endif

    <div class="ed-3d-badge">
        <span class="ed-3d-badge-dot"></span>
        <span>{{ $label ?? ($faculty->code.' · '.($sceneKey !== 'none' ? ($isAr ? 'مشهد ثلاثي الأبعاد تفاعلي' : 'Interactive 3D Model') : ($isAr ? 'معاينة الكلية' : 'Campus View'))) }}</span>
    </div>

    <div class="ed-3d-canvas-host" data-pub-3d-canvas aria-label="{{ $faculty->translated('name') }} 3D Interactive Visualization"></div>

    @if($caption)
        <div class="ed-hero-stage-caption" style="z-index: 3;">
            <div class="small" style="color: #E2E8F0;">{{ $caption }}</div>
        </div>
    @endif
</div>
