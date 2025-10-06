@if($row->url_alias)
    <a href="{{ $row->url_alias }}" target="_blank" class="btn btn-primary">
        {{ __('Preview') }}
    </a>
@else
    <span class="text-muted">{{ __('No URL') }}</span>
@endif
