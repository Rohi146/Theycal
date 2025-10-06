<div class="overflow-auto">
    <div class="table-striped w-100">
        @if (isset($vcard) && $vcard->id)
            <livewire:vcard-youtube-embed-table lazy :vcard-id="$vcard->id"/>
        @else
            <p class="text-danger">Vcard ID not available. Please contact support.</p>
        @endif
    </div>
</div>
@include('vcards.youtube-embed.templates.templates')
@include('vcards.youtube-embed.create')
@include('vcards.youtube-embed.edit')
@include('vcards.youtube-embed.guide_youtube_embed_modal')