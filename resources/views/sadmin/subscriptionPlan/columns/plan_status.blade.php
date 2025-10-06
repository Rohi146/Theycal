@if (\Carbon\Carbon::parse($value)->isFuture())
    <span class="badge bg-success">Active</span>
@else
    <span class="badge bg-danger">Expired</span>
@endif
