@extends('layouts.app')
@section('title')
{{ __('messages.send_mail.send_mail') }}
@endsection
@section('content')
    <div class="container-fluid">
        <div class="d-flex flex-column">
            @include('flash::message')
            @include('layouts.errors')
            <div class="d-flex justify-content-between align-items-end mb-5">
                <h1>{{ __('messages.send_mail.send_mail') }}</h1>
            </div>
            <div class="card">
                <div class="card-body">
                    {{ Form::open(['route' => ['send.mail.store'], 'method' => 'post', 'id' => 'emailForm']) }}
                    <div class="form-group mb-3">
                        {{ Form::label('subject', __('messages.send_mail.subject') . ':', ['class' => 'form-label required']) }}
                        {{ Form::text('subject', null, ['class' => 'form-control', 'id' => 'subjectFiled', 'placeholder' => __('messages.send_mail.subject')]) }}
                    </div>

                    <div class="form-group mb-3">
                        <div class="col-lg-12">
                            <div class="mb-5">
                                {{ Form::label('description', __('messages.send_mail.description') .':', ['class' => 'form-label required']) }}
                                <div id="descriptionEditor" class="editor-height" style="height: 200px" data-turbo="false"></div>
                                {{ Form::hidden('description', null, ['id' => 'sendEmailData']) }}
                            </div>
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        {{ Form::label('email', __('messages.send_mail.send_mail') . ':', ['class' => 'form-label required']) }}
                        {{ Form::select('custom_email[]', $newEmail, null, ['class' => 'form-control', 'data-control' => 'select2', 'multiple' => 'multiple', 'id'=> 'customEmailSelect']) }}
                    </div>
                    <div class="form-group mb-3">
                        {{ Form::submit(__('messages.common.save'), ['class' => 'btn btn-primary me-3', 'id' => 'submitSendMailBtn']) }}
                        <button type="button" class="btn btn-secondary" id="saveDraftBtn">Save Draft</button>
                    </div>
                    {{ Form::close() }}
                </div>
            </div>
             <!-- Email Logs Table -->
            <div class="card mt-5">
                <div class="card-header">
                    <h3>{{ __('Email Logs') }}</h3>
                </div>
                <div class="card-body">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Subject</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Sent/Draft At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($emailLogs as $log)
                                <tr>
                                    <td>{{ $log->id }}</td>
                                    <td>{{ $log->subject }}</td>
                                    <td>{!! $log->description !!}</td>
                                    <td>
                                        @if($log->status === 'draft')
                                            <span class="badge bg-warning">Draft</span>
                                        @else
                                            <span class="badge bg-success">Sent</span>
                                        @endif
                                    </td>
                                    <td>{{ $log->created_at->format('d M Y H:i:s') }}</td>
                                    <td>
                                        @if($log->status === 'draft')
                                            <a href="{{ route('send.mail.edit', $log->id) }}" class="btn btn-sm btn-info">Edit</a>
                                        @endif

                                        <!-- Delete Button with data-id -->
                                        <button type="button" class="btn btn-sm btn-danger deleteEmailBtn"
                                            data-id="{{ $log->id }}">
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
@once
@push('scripts')
    <script>
        $(document).ready(function () {
            // Ensure no existing Quill instances are attached to the editor
            const editorElement = document.querySelector('#descriptionEditor');
            if (editorElement) {
                // Remove any existing Quill editor classes to prevent duplication
                editorElement.innerHTML = '';
                editorElement.classList.remove('ql-container', 'ql-snow');
                const toolbarElement = document.querySelector('.ql-toolbar');
                if (toolbarElement) {
                    toolbarElement.remove();
                }
            }

            // Initialize Quill with the extended toolbar configuration
            const quill = new Quill('#descriptionEditor', {
                theme: 'snow',
                modules: {
                    toolbar: [
                        [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
                        ['bold', 'italic', 'underline', 'strike'],
                        ['blockquote', 'code-block'],
                        [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                        [{ 'script': 'sub' }, { 'script': 'super' }],
                        [{ 'indent': '-1' }, { 'indent': '+1' }],
                        [{ 'direction': 'rtl' }],
                        [{ 'color': [] }, { 'background': [] }],
                        [{ 'font': [] }],
                        [{ 'align': [] }],
                        ['clean']
                    ]
                }
            });

            // Initialize Select2
            $('#customEmailSelect').select2({
                tags: true,
                tokenSeparators: [',', ' ']
            });

            // Handle Send Email (Submit Form)
            $('#emailForm').submit(function (e) {
                e.preventDefault();

                const description = quill.root.innerHTML;
                $('#sendEmailData').val(description);

                // Validate inputs silently (no toast messages)
                let hasError = false;

                if ($('#subjectFiled').val().trim() === '') {
                    hasError = true;
                }

                if (description.trim() === '' || description.trim() === '<p><br></p>') {
                    hasError = true;
                }

                if ($('#customEmailSelect').val() === null || $('#customEmailSelect').val().length === 0) {
                    hasError = true;
                }

                // If there are errors, stop the submission silently
                if (hasError) {
                    return;
                }

                const formData = {
                    _token: '{{ csrf_token() }}',
                    subject: $('#subjectFiled').val(),
                    description: description,
                    custom_email: $('#customEmailSelect').val(),
                    status: 'sent'
                };

                $.ajax({
                    url: '{{ route("send.mail.store") }}',
                    method: 'POST',
                    data: formData,
                    success: function (response) {
                        if (response.success) {
                            toastr.success('Mail sent successfully!');
                            setTimeout(() => {
                                location.reload();
                            }, 1000);
                        }
                    },
                    error: function () {
                        // Do not show any error message
                    }
                });
            });

            // Handle Save Draft
            $('#saveDraftBtn').on('click', function () {
                const description = quill.root.innerHTML;
                $('#sendEmailData').val(description);

                // Validate inputs silently for draft
                let hasError = false;

                if ($('#subjectFiled').val().trim() === '') {
                    hasError = true;
                }

                if (description.trim() === '' || description.trim() === '<p><br></p>') {
                    hasError = true;
                }

                // If there are errors, stop the submission silently
                if (hasError) {
                    return;
                }

                const formData = {
                    _token: '{{ csrf_token() }}',
                    subject: $('#subjectFiled').val(),
                    description: description,
                    custom_email: $('#customEmailSelect').val(),
                    status: 'draft'
                };

                $.ajax({
                    url: '{{ route("send.mail.store") }}',
                    method: 'POST',
                    data: formData,
                    success: function (response) {
                        if (response.success) {
                            toastr.success(response.message);
                            setTimeout(() => {
                                location.reload();
                            }, 1000);
                        }
                    },
                    error: function () {
                        // Do not show any error message
                    }
                });
            });

            // Handle Delete Email button click
            $('.deleteEmailBtn').on('click', function () {
                let emailId = $(this).data('id');
                let deleteUrl = '{{ route("send.mail.delete", ":id") }}'.replace(':id', emailId);

                $.ajax({
                    url: deleteUrl,
                    type: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function (response) {
                        if (response.success) {
                            toastr.success(response.message);
                            setTimeout(() => {
                                location.reload();
                            }, 1000);
                        }
                    },
                    error: function () {
                        // Do not show any error message
                    }
                });
            });
        });
    </script>
@endpush
@endonce