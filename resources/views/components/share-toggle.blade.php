<div class="share-toggle-container d-flex align-items-center">
    <!-- Share Button -->
    <div class="mx-4">
        <div class="form-check form-switch form-check-custom form-check-solid form-switch-sm">
            <div class="fv-row d-flex align-items-center">
                {{ Form::checkbox('whatsapp_share', 1, $vcard['whatsapp_share'] ?? 0, ['class' => 'form-check-input mt-0', 'id' => 'whatsappShare']) }}
                <label class="form-check-label ms-2" for="whatsappShare">
                    {{ __('Enable WhatsApp Share') }}
                </label>
            </div>
        </div>
    </div>

    <!-- Share Toggle Switch -->
    <label class="switch mb-0">
        <input type="checkbox" id="shareToggle" {{ !empty($vcard->enable_share_button) ? 'checked' : '' }}>
        <span class="slider round"></span>
        <label class="ms-2" for="shareToggle">{{ __('Enable Share Button') }}</label>
    </label>
</div>
