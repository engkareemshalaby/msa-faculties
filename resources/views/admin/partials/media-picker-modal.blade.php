<x-ui.modal id="msaMediaPickerModal" :title="__('cms.nav.media')" size="xl">
    <div class="row g-2 mb-3">
        <div class="col-md-7">
            <input type="search" id="msaMediaPickerSearch" class="form-control form-control-sm" placeholder="{{ __('cms.actions.search') }}...">
        </div>
        <div class="col-md-3">
            <select id="msaMediaPickerType" class="form-select form-select-sm">
                <option value="">{{ __('cms.ui.all_types') }}</option>
                <option value="image">{{ __('cms.ui.images') }}</option>
                <option value="document">{{ __('cms.ui.documents') }}</option>
                <option value="video">{{ __('cms.ui.videos') }}</option>
            </select>
        </div>
        <div class="col-md-2">
            <x-ui.button variant="secondary" size="sm" :href="route('admin.media.index')" target="_blank" icon="upload" class="w-100">
                {{ __('cms.actions.upload') }}
            </x-ui.button>
        </div>
    </div>
    <div id="msaMediaPickerGrid"
         class="row g-3"
         data-endpoint="{{ route('admin.media.picker') }}"
         data-empty="{{ __('cms.empty.title') }}">
    </div>
    <x-slot:footer>
        <x-ui.button variant="secondary" size="sm" data-bs-dismiss="modal">{{ __('cms.actions.close') }}</x-ui.button>
    </x-slot:footer>
</x-ui.modal>
