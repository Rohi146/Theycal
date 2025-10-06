<div class="dropdown d-flex align-items-center me-4 me-md-5" wire:ignore>
    <button class="btn btn btn-icon btn-primary text-white dropdown-toggle hide-arrow ps-2 pe-0" type="button"
        id="dropdownMenuButtonTemplate" data-bs-auto-close="outside" data-bs-toggle="dropdown" aria-expanded="false">
        <i class='fas fa-filter'></i>
    </button>
    <div class="dropdown-menu py-0" aria-labelledby="dropdownMenuButtonTemplate">
        <div class="text-start border-bottom py-4 px-7">
            <h3 class="text-gray-900 mb-0">{{ __('messages.common.filter') }}</h3>
        </div>
        <div class="p-5">
            <div class="mb-5">
                <label for="sortByName" class="form-label">{{ __('messages.common.sort_by_name') }}</label>
                {{ Form::select('sort_by_name', [
                    '' => __('messages.common.none'),
                    'asc' => __('messages.common.a_to_z'),
                    'desc' => __('messages.common.z_to_a')
                ], $sortByName, ['class' => 'form-control form-select', 'data-control' => 'select2', 'id' => 'sortByName', 'wire:change' => 'changeFilter("name", $event.target.value)', 'wire:ignore']) }}
            </div>
            <div class="mb-5">
                <label for="sortByUsage" class="form-label">{{ __('messages.common.sort_by_usage') }}</label>
                {{ Form::select('sort_by_usage', [
                    '' => __('messages.common.none'),
                    'most' => __('messages.common.most_used'),
                    'least' => __('messages.common.least_used')
                ], $sortByUsage, ['class' => 'form-control form-select', 'data-control' => 'select2', 'id' => 'sortByUsage', 'wire:change' => 'changeFilter("used_count", $event.target.value)', 'wire:ignore']) }}
            </div>
            <div class="d-flex justify-content-end">
                <button type="reset" id="templateResetFilter" class="btn btn-secondary" wire:click="resetFilter">{{ __('messages.common.reset') }}</button>
            </div>
        </div>
    </div>
</div>