@extends('layouts.master', ['panel' => 'admin'])
@section('title', isset($notice) ? 'Edit Notice' : 'Create Notice')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Admin / Notices /</span>
                {{ isset($notice) ? 'Edit' : 'Create' }}</h4>

            <div class="card mb-4">
                <h5 class="card-header">{{ isset($notice) ? 'Edit' : 'Create New' }} Notice</h5>
                <div class="card-body">
                    <form id="noticeForm" enctype="multipart/form-data">
                        @csrf
                        @if(isset($notice))
                            <input type="hidden" name="id" value="{{ $notice->id }}">
                        @endif

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="title">Title</label>
                                <input type="text" class="form-control" id="title" name="title"
                                    value="{{ $notice->title ?? '' }}" required>
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="event_date">Event Date (Optional)</label>
                                <input type="date" class="form-control" id="event_date" name="event_date"
                                    value="{{ isset($notice) && $notice->event_date ? $notice->event_date->format('Y-m-d') : '' }}">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="image">Image (Optional)</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                            @if(isset($notice) && $notice->image)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $notice->image) }}" alt="Preview" width="150" class="rounded">
                                </div>
                            @endif
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="description">Description (Content)</label>
                            <input type="hidden" name="description" id="hidden_description">
                            <div id="editor-container" style="height: 200px;">
                                {!! $notice->description ?? '' !!}
                            </div>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" 
                                    {{ (isset($notice) && $notice->is_active) || !isset($notice) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">Active</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary" id="saveBtn">{{ isset($notice) ? 'Update' : 'Create' }}</button>
                        <a href="{{ route('admin.notices.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
@endpush

@push('ajax')
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
    <script>
        var quill;
        $(document).ready(function () {
            // Initialize Quill
            quill = new Quill('#editor-container', {
                theme: 'snow'
            });

            $('#noticeForm').on('submit', function (e) {
                e.preventDefault();

                // Populate hidden input with Quill content
                $('#hidden_description').val(quill.root.innerHTML);

                if (!$('#is_active').is(':checked')) {
                    // If unchecked, we need to handle the value since checkbox won't send anything
                    // But standard form submission is being intercepted by AJAX.
                    // We can just append a 0 if not checked using FormData append if strictly needed.
                    // However serialized works if we handle it right.
                }

                // Since serialize doesn't pick up unchecked checkboxes efficiently for "0",
                // we can just construct data object or rely on hidden input trick or standard Laravel boolean handling
                // Laravel handling: $request->has('is_active') ? 1 : 0.
                // Or better, let's use FormData to be safe with everything.
                let formData = new FormData(this);
                // Manually handle checkbox: if unchecked, it's not in FormData.
                // We want 0 if unchecked.
                if(!$('#is_active').is(':checked')) {
                    formData.append('is_active', 0);
                }

                let url = "{{ isset($notice) ? route('admin.notices.update', $notice->id) : route('admin.notices.store') }}";
                
                $('.form-control').removeClass('is-invalid');
                $('.invalid-feedback').text('');

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function (response) {
                        Swal.fire({
                            title: 'Success!',
                            text: response.success,
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then((result) => {
                            window.location.href = "{{ route('admin.notices.index') }}";
                        });
                    },
                    error: function (xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function (key, value) {
                                let input = $('[name="' + key + '"]');
                                if(key === 'description') {
                                    $('#editor-container').addClass('border-danger');
                                    // Maybe show error below editor
                                } else {
                                    input.addClass('is-invalid');
                                    input.siblings('.invalid-feedback').text(value[0]);
                                }
                            });
                            Swal.fire('Error!', 'Please fix the validation errors.', 'error');
                        } else {
                            Swal.fire('Error!', 'Something went wrong.', 'error');
                        }
                    }
                });
            });
        });
    </script>
@endpush
