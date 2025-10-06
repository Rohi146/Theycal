<div class="overflow-auto">
    <div class="table-striped w-100">
        <livewire:vcard-facebook-embed-table lazy :vcard-id="$vcard->id"/>
    </div>
</div>
@include('vcards.facebook-embed.templates.templates')
@include('vcards.facebook-embed.create')
@include('vcards.facebook-embed.edit')
@include('vcards.facebook-embed.guide_facebook_embed_modal')

<script src="{{ asset('../resources/assets/js/vcards/facebook-embed/facebook-embed.js') }}"></script>