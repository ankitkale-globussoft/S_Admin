@extends('layouts.master', ['panel' => 'admin'])
@section('title', isset($alumni) ? 'Edit Alumni' : 'Create Alumni')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Admin / Alumni /</span>
                {{ isset($alumni) ? 'Edit' : 'Create' }} Alumni</h4>

            <div class="card mb-4">
                <h5 class="card-header">{{ isset($alumni) ? 'Edit' : 'Create New' }} Alumni</h5>
                <div class="card-body">
                    <form id="alumniForm" enctype="multipart/form-data">
                        @csrf
                        @if(isset($alumni))
                            <input type="hidden" name="id" value="{{ $alumni->id }}">
                        @endif

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="name">Name</label>
                                <input type="text" class="form-control" id="name" name="name"
                                    value="{{ $alumni->name ?? '' }}" required>
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="passout_year">Passout Year</label>
                                <input type="number" class="form-control" id="passout_year" name="passout_year"
                                    value="{{ $alumni->passout_year ?? '' }}" required placeholder="YYYY">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="email">Email</label>
                                <input type="email" class="form-control" id="email" name="email"
                                    value="{{ $alumni->email ?? '' }}">
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="phone">Phone</label>
                                <input type="text" class="form-control" id="phone" name="phone"
                                    value="{{ $alumni->phone ?? '' }}">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="current_status">Current Status</label>
                            <input type="text" class="form-control" id="current_status" name="current_status"
                                value="{{ $alumni->current_status ?? '' }}" placeholder="e.g. Software Engineer at Google">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="image">Profile Image</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                            @if(isset($alumni) && $alumni->image)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $alumni->image) }}" alt="Preview" width="100"
                                        class="rounded">
                                </div>
                            @endif
                            <div class="invalid-feedback"></div>
                        </div>

                        <button type="submit" class="btn btn-primary"
                            id="saveBtn">{{ isset($alumni) ? 'Update' : 'Create' }}
                            Alumni</button>
                        <a href="{{ route('admin.alumni.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('ajax')
    <script>
        $(document).ready(function () {
            $('#alumniForm').on('submit', function (e) {
                e.preventDefault();

                let formData = new FormData(this);
                let url = "{{ isset($alumni) ? route('admin.alumni.update', $alumni->id) : route('admin.alumni.store') }}";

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
                            window.location.href = "{{ route('admin.alumni.index') }}";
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