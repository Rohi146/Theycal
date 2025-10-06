<div class="row mt-4">
    @foreach ($addOnModules as $addOnModule)
        @if (isModuleInstalled($addOnModule->name))
            <div class="col-md-3 mb-4">
                <div class="card text-center border-primary">
                    <div class="card-body">
                        <h5 class="card-title">{{ $addOnModule->name }}</h5>

                        <button type="button"
                            class="btn {{ $addOnModule->status == 1 ? 'btn-danger' : 'btn-primary' }} btn-sm mt-4 disableModule"
                            data-id="{{ $addOnModule->id }}">
                            {{ $addOnModule->status == 1 ? __('Disable') : __('Enable') }}
                        </button>
                        <a href="javascript:void(0)"
                            title="{{ __('messages.common.delete') }}"
                            class="btn px-1 text-danger fs-3 mt-4 add-on-delete-btn"
                            data-id="{{ $addOnModule->id }}">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                    </div>
                </div>
            </div>
        @endif
    @endforeach
</div>
