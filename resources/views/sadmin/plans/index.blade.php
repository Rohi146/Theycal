@extends('layouts.app')
@section('title')
    {{__('messages.plans')}}
@endsection
@section('content')
    <div class="container-fluid">
        <div class="d-flex flex-column table-striped">
            @include('flash::message')
            <livewire:plan-table lazy/>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function attachHideToggleListener() {
    $(document).off('change', '.hide-in-page-toggle'); // Clean up old bindings

    $(document).on('change', '.hide-in-page-toggle', function () {
        const id = $(this).data('id');
        const isChecked = $(this).is(':checked') ? 1 : 0;

        $.ajax({
            url: route("plan.update.hide"),
            type: "POST",
            data: {
                id: id,
                hide_in_page: isChecked,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                displaySuccessMessage(response.message || 'Visibility updated.');
                Livewire.dispatch("refresh");
            },
            error: function (xhr) {
                console.error(xhr.responseText);
                displayErrorMessage("Failed to update. Please try again.");
                // Revert toggle
                $(event.currentTarget).prop('checked', !isChecked);
                Livewire.dispatch("refresh");
            }
        });
    });
}

// Attach once and on Livewire updates
document.addEventListener("DOMContentLoaded", attachHideToggleListener);
Livewire.hook("message.processed", attachHideToggleListener);

</script>
@endpush


