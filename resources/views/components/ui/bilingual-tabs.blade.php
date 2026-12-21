@props(['scope' => 'content'])

<div class="msa-tabs" data-msa-lang-tabs="{{ $scope }}" role="tablist">
    <button type="button" class="msa-tab-btn active" data-lang-target="en" role="tab">
        <span>EN</span>
        <span>{{ __('cms.ui.english') }}</span>
    </button>
    <button type="button" class="msa-tab-btn" data-lang-target="ar" role="tab">
        <span>AR</span>
        <span>{{ __('cms.ui.arabic') }}</span>
    </button>
    <button type="button" class="msa-tab-btn" data-lang-target="both" role="tab">
        <span>{{ __('cms.ui.both_languages') }}</span>
    </button>
</div>
