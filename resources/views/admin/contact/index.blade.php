@extends('layouts.master', ['panel' => 'admin'])
@section('title', 'Contact Information')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Admin /</span> Contact Info & Settings</h4>

            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-4">
                        <h5 class="card-header">Website Contact Details</h5>
                        <div class="card-body">
                            <form id="contactForm">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label" for="phone">Phone Number</label>
                                        <div class="input-group input-group-merge">
                                            <span class="input-group-text"><i class="bx bx-phone"></i></span>
                                            <input type="text" class="form-control" id="phone" name="phone"
                                                value="{{ $contact->phone ?? '' }}" placeholder="Enter Phone Number" />
                                        </div>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label" for="email">Email Address</label>
                                        <div class="input-group input-group-merge">
                                            <span class="input-group-text"><i class="bx bx-envelope"></i></span>
                                            <input type="text" class="form-control" id="email" name="email"
                                                value="{{ $contact->email ?? '' }}" placeholder="Enter Email Address" />
                                        </div>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" for="address">Address</label>
                                    <div class="input-group input-group-merge">
                                        <span class="input-group-text"><i class="bx bx-buildings"></i></span>
                                        <textarea class="form-control" id="address" name="address" rows="3"
                                            placeholder="Enter Physical Address">{{ $contact->address ?? '' }}</textarea>
                                    </div>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" for="map_iframe">Google Map Iframe (Embed Code)</label>
                                    <textarea class="form-control" id="map_iframe" name="map_iframe" rows="3"
                                        placeholder='<iframe src="..."></iframe>'>{{ $contact->map_iframe ?? '' }}</textarea>
                                    <div class="form-text">Paste the full iframe code from Google Maps here.</div>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <hr class="my-4" />
                                <h6 class="fw-bold"><i class="bx bx-share-alt me-1"></i> Social Media Links</h6>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label" for="facebook">Facebook</label>
                                        <div class="input-group input-group-merge">
                                            <span class="input-group-text"><i class="bx bxl-facebook"></i></span>
                                            <input type="text" class="form-control" id="facebook" name="facebook"
                                                value="{{ $contact->facebook ?? '' }}"
                                                placeholder="https://facebook.com/..." />
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label" for="twitter">Twitter (X)</label>
                                        <div class="input-group input-group-merge">
                                            <span class="input-group-text"><i class="bx bxl-twitter"></i></span>
                                            <input type="text" class="form-control" id="twitter" name="twitter"
                                                value="{{ $contact->twitter ?? '' }}"
                                                placeholder="https://twitter.com/..." />
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label" for="instagram">Instagram</label>
                                        <div class="input-group input-group-merge">
                                            <span class="input-group-text"><i class="bx bxl-instagram"></i></span>
                                            <input type="text" class="form-control" id="instagram" name="instagram"
                                                value="{{ $contact->instagram ?? '' }}"
                                                placeholder="https://instagram.com/..." />
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label" for="youtube">YouTube</label>
                                        <div class="input-group input-group-merge">
                                            <span class="input-group-text"><i class="bx bxl-youtube"></i></span>
                                            <input type="text" class="form-control" id="youtube" name="youtube"
                                                value="{{ $contact->youtube ?? '' }}"
                                                placeholder="https://youtube.com/..." />
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <button type="submit" class="btn btn-primary" id="saveBtn">Save Changes</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('ajax')
    <script>
        $(document).ready(function () {
            $('#contactForm').on('submit', function (e) {
                e.preventDefault();

                let formData = new FormData(this);
                let url = "{{ route('admin.contact.update') }}";
                let btn = $('#saveBtn');

                btn.prop('disabled', true).text('Saving...');
                $('.form-control').removeClass('is-invalid');
                $('.invalid-feedback').text('');

                $.ajax({
                    url: url,
                    type: 'POST', // Using POST for update logic in controller
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function (response) {
                        btn.prop('disabled', false).text('Save Changes');
                        Swal.fire({
                            title: 'Success!',
                            text: response.success,
                            icon: 'success',
                            confirmButtonText: 'OK'
                        });
                    },
                    error: function (xhr) {
                        btn.prop('disabled', false).text('Save Changes');
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function (key, value) {
                                let input = $('[name="' + key + '"]');
                                input.addClass('is-invalid');
                                input.parents('.input-group').next('.invalid-feedback').text(value[0]);
                                // Fallback if not inside input-group directly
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