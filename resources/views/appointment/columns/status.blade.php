
<div>
    @if ($row->status == \App\Models\ScheduleAppointment::COMPLETED)
        <span class="badge bg-success" title="{{ __('messages.common.completed') }}">
            {{ __('messages.common.completed') }}
        </span>
    @else
        <a href="javascript:void(0)" data-id="{{ $row->id }}" class="completed-appointment" data-turbolinks="false">
            <span class="badge bg-warning" title="{{ __('messages.common.pending') }} - {{ __('messages.appointment.mark_as_completed') }}">
                {{ __('messages.common.pending') }} <i class="fa fa-check" aria-hidden="true"></i>
            </span>
        </a>
    @endif
</div>