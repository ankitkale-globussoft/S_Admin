@extends('layouts.master', ['panel' => 'admin'])
@section('title', 'Admin Profile')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Admin /</span> Profile
    </h4>

    <div class="row">
        <div class="col-md-12">

            <div class="card mb-4">
                <h5 class="card-header">Profile Details</h5>

                <div class="card-body">
                    <div id="alertBox"></div>

                    <form id="profileForm">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input class="form-control" type="email" name="email" value="{{ $admin->email }}" required>
                            <span class="text-danger error-text email_error"></span>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary me-2">Update Email</button>
                        </div>
                    </form>

                    <hr class="my-4" />

                    <form id="passwordForm">
                        @csrf
                        <h6 class="mb-3">Change Password</h6>

                        <div class="row">
                            <div class="mb-3 col-md-4">
                                <label class="form-label">Old Password</label>
                                <input class="form-control" type="password" name="old_password" required>
                                <span class="text-danger error-text old_password_error"></span>
                            </div>

                            <div class="mb-3 col-md-4">
                                <label class="form-label">New Password</label>
                                <input class="form-control" type="password" name="password" required>
                                <span class="text-danger error-text password_error"></span>
                            </div>

                            <div class="mb-3 col-md-4">
                                <label class="form-label">Confirm Password</label>
                                <input class="form-control" type="password" name="password_confirmation" required>
                                <span class="text-danger error-text password_confirmation_error"></span>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary me-2">Change Password</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('ajax')
<script>
$(function () {

    // Profile (Email) Update Submission
    $('#profileForm').submit(function (e) {
        e.preventDefault();

        $('.error-text').text('');
        
        let formData = new FormData(this);
        let btn = $(this).find('button[type="submit"]');

        $.ajax({
            url: "{{ route('admin.profile.update') }}",
            method: "POST",
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function () {
                btn.prop('disabled', true).text('Updating...');
            },
            success: function (res) {
                btn.prop('disabled', false).text('Update Email');
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: res.message,
                    timer: 2000,
                    showConfirmButton: false
                });
            },
            error: function (xhr) {
                btn.prop('disabled', false).text('Update Email');
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    $.each(errors, function (key, value) {
                        $('.' + key + '_error').text(value[0]);
                    });
                } else {
                    Swal.fire('Error', 'Something went wrong.', 'error');
                }
            }
        });
    });

    // Password Update Submission
    $('#passwordForm').submit(function (e) {
        e.preventDefault();

        $('.error-text').text('');
        
        let formData = new FormData(this);
        let btn = $(this).find('button[type="submit"]');

        $.ajax({
            url: "{{ route('admin.profile.password') }}",
            method: "POST",
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function () {
                btn.prop('disabled', true).text('Updating...');
            },
            success: function (res) {
                btn.prop('disabled', false).text('Change Password');
                $('#passwordForm')[0].reset();
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: res.message,
                    timer: 2000,
                    showConfirmButton: false
                });
            },
            error: function (xhr) {
                btn.prop('disabled', false).text('Change Password');
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    $.each(errors, function (key, value) {
                        $('.' + key + '_error').text(value[0]);
                    });
                } else {
                    Swal.fire('Error', 'Something went wrong.', 'error');
                }
            }
        });
    });

});
</script>
@endpush
