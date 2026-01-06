@extends('layouts.master', ['panel' => 'admin'])
@section('title', isset($teacher) ? 'Edit Teacher' : 'Create Teacher')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Admin / Teachers /</span>
                {{ isset($teacher) ? 'Edit' : 'Create' }} Teacher</h4>

            <div class="card mb-4">
                <h5 class="card-header">{{ isset($teacher) ? 'Edit' : 'Create New' }} Teacher</h5>
                <div class="card-body">
                    <form id="teacherForm" enctype="multipart/form-data">
                        @csrf
                        @if(isset($teacher))
                            <input type="hidden" name="id" value="{{ $teacher->id }}">
                        @endif

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="name">Name</label>
                                <input type="text" class="form-control" id="name" name="name"
                                    value="{{ $teacher->name ?? '' }}" required>
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="subject">Subject</label>
                                <input type="text" class="form-control" id="subject" name="subject"
                                    value="{{ $teacher->subject ?? '' }}" placeholder="e.g. Mathematics">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="qualification">Qualification</label>
                                <input type="text" class="form-control" id="qualification" name="qualification"
                                    value="{{ $teacher->qualification ?? '' }}" placeholder="e.g. M.Sc.">
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="experience">Experience</label>
                                <input type="text" class="form-control" id="experience" name="experience"
                                    value="{{ $teacher->experience ?? '' }}" placeholder="e.g. 5 Years">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="email">Email</label>
                                <input type="email" class="form-control" id="email" name="email"
                                    value="{{ $teacher->email ?? '' }}">
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="phone">Phone</label>
                                <input type="text" class="form-control" id="phone" name="phone"
                                    value="{{ $teacher->phone ?? '' }}">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="image">Profile Image</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                            @if(isset($teacher) && $teacher->image)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $teacher->image) }}" alt="Preview" width="100"
                                        class="rounded">
                                </div>
                            @endif
                            <div class="invalid-feedback"></div>
                        </div>

                        <button type="submit" class="btn btn-primary"
                            id="saveBtn">{{ isset($teacher) ? 'Update' : 'Create' }}
                            Teacher</button>
                        <a href="{{ route('admin.teachers.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('ajax')
    <script>
        $(document).ready(function () {
            $('#teacherForm').on('submit', function (e) {
                e.preventDefault();

                let formData = new FormData(this);
                let url = "{{ isset($teacher) ? route('admin.teachers.update', $teacher->id) : route('admin.teachers.store') }}";

                // Clear previous errors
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
                            window.location.href = "{{ route('admin.teachers.index') }}";
                        });
                    },
                    error: function (xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function (key, value) {
                                let input = $('[name="' + key + '"]');
                                input.addClass('is-invalid');
                                input.siblings('.invalid-feedback').text(value[0]);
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