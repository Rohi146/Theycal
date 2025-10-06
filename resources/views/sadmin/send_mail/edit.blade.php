@extends('layouts.app')

@section('title')
    {{ __('Edit Draft Email') }}
@endsection

@section('content')
    <div class="container-fluid">
        <div class="d-flex flex-column">
            @include('flash::message')
            @include('layouts.errors')

            <div class="d-flex justify-content-between align-items-end mb-5">
                <h1>{{ __('Edit Draft Email') }}</h1>
            </div>

            <div class="card">
                <div class="card-body">
                    {{ Form::model($email, ['route' => ['send.mail.update', $email->id], 'method' => 'PUT', 'id' => 'editEmailForm']) }}

                    <div class="form-group mb-3">
                        {{ Form::label('subject', 'Subject:', ['class' => 'form-label required']) }}
                        {{ Form::text('subject', $email->subject, ['class' => 'form-control', 'id' => 'subjectFiled']) }}
                    </div>

                    <div class="form-group mb-3">
                        {{ Form::label('description', 'Description:', ['class' => 'form-label required']) }}
                        <div id="descriptionEdit" class="editor-height" style="height: 200px;" data-turbo="false"></div>
                        {{ Form::hidden('description', null, ['id' => 'sendEmailData']) }}
                    </div>

                    <div class="form-group mb-3">
                        {{ Form::label('email', 'Send Mail:', ['class' => 'form-label required']) }}
                        {{ Form::select('custom_email[]', $newEmail, $email->custom_email, ['class' => 'form-control', 'multiple' => 'multiple', 'id' => 'customEmailSelect']) }}
                    </div>

                    <div class="form-group mb-3">
                        <button type="button" class="btn btn-success" id="sendEmailBtn">Send Email</button>
                    </div>

                    {{ Form::close() }}
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            // Ensure no existing Quill instances are attached to the editor
            const editorElement = document.querySelector('#descriptionEdit');
            if (editorElement) {
                // Remove any existing Quill editor classes to prevent duplication
                editorElement.innerHTML = '';
                editorElement.classList.remove('ql-container', 'ql-snow');
                const toolbarElement = document.querySelector('.ql-toolbar');
                if (toolbarElement) {
                    toolbarElement.remove();
                }
            }

            // Initialize Quill
            const quill = new Quill('#descriptionEdit', {
                theme: 'snow',
                modules: {
                    toolbar: [
                        [{ header: [1, 2, 3, 4, 5, 6, false] }],
                        ['bold', 'italic', 'underline', 'strike'],
                        ['blockquote', 'code-block'],
                        [{ list: 'ordered' }, { list: 'bullet' }],
                        [{ script: 'sub' }, { script: 'super' }],
                        [{ indent: '-1' }, { indent: '+1' }],
                        [{ direction: 'rtl' }],
                        [{ color: [] }, { background: [] }],
                        [{ font: [] }],
                        [{ align: [] }],
                        ['clean']
                    ]
                }
            });

            // Set initial content from Laravel variable
            quill.root.innerHTML = @json($email->description);

            // Initialize Select2
            $('#customEmailSelect').select2({
                tags: true,
                tokenSeparators: [',', ' ']
            }).val(@json($email->custom_email)).trigger('change');

            // Save Draft
            $('#editEmailForm').submit(function (e) {
                e.preventDefault();

                const description = quill.root.innerHTML;
                $('#sendEmailData').val(description);

                const formData = {
                    _token: '{{ csrf_token() }}',
                    subject: $('#subjectFiled').val(),
                    description: description,
                    custom_email: $('#customEmailSelect').val(),
                    status: 'draft'
                };

                $.ajax({
                    url: '{{ route("send.mail.update", $email->id) }}',
                    method: 'PUT',
                    data: formData,
                    success: function () {
                        toastr.success('Email updated successfully!');
                        window.location.href = '{{ route("send.mail.index") }}';
                    },
                    error: function () {
                        toastr.error('Failed to update email.');
                    }
                });
            });

            // Send Email
            $('#sendEmailBtn').on('click', function () {
                const description = quill.root.innerHTML;
                $('#sendEmailData').val(description);

                if ($('#subjectFiled').val().trim() === '') {
                    toastr.error('Subject cannot be empty.');
                    return;
                }

                if (description.trim() === '' || description.trim() === '<p><br></p>') {
                    toastr.error('Description cannot be empty.');
                    return;
                }

                $.ajax({
                    url: '{{ route("send.mail.update", $email->id) }}',
                    method: 'PUT',
                    data: {
                        _token: '{{ csrf_token() }}',
                        subject: $('#subjectFiled').val(),
                        description: description,
                        custom_email: $('#customEmailSelect').val(),
                        status: 'sent'
            },
                    success: function () {
                        toastr.success('Email sent successfully!');
                        window.location.href = '{{ route("send.mail.index") }}';
                    },
                    error: function () {
                        toastr.error('Failed to send email.');
                    }
                });
            });
        });
    </script>
@endpush