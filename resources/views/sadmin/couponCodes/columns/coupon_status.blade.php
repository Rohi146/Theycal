@if (\Carbon\Carbon::parse($row->expire_at)->isFuture())
    <span class="badge bg-success">Active</span>
@else
    <span class="badge bg-danger">Expired</span>
@endif
