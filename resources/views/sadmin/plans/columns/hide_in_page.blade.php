@php
    $checked = $row->hide_in_page == 1 ? 'checked' : '';
@endphp

<label class="form-check form-switch form-check-custom form-check-solid form-switch-sm d-flex justify-content-center cursor-pointer">
    <input type="checkbox"
           name="hide_in_page"
           class="form-check-input cursor-pointer hide-in-page-toggle"
           data-id="{{ $row->id }}"
           {{ $checked }}>
    <span class="custom-switch-indicator"></span>
</label>
