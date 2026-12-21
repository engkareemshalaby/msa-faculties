@props(['paginator' => null])

<div {{ $attributes->merge(['class' => 'msa-table-wrap']) }}>
    <div class="table-responsive">
        <table class="table msa-data-table">
            {{ $slot }}
        </table>
    </div>
    @if($paginator)
        <x-ui.pagination :paginator="$paginator" />
    @endif
</div>
