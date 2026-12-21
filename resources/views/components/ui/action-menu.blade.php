@props(['align' => 'end'])

<div class="dropdown">
    <button type="button" class="msa-topbar-btn" data-bs-toggle="dropdown" aria-expanded="false" aria-label="{{ __('cms.fields.actions') }}">
        <x-ui.icon name="dots" class="msa-icon" />
    </button>
    <div class="dropdown-menu dropdown-menu-{{ $align }}" style="min-width: 180px;">
        {{ $slot }}
    </div>
</div>
