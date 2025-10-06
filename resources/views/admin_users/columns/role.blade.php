<div class="text-center">
    <span class="badge bg-primary">
        {{ ucwords(str_replace('_', ' ', $row->roles->first()->name ?? 'Admin')) }}
    </span>
</div>
