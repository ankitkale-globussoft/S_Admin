@extends('layouts.master', ['panel' => 'admin'])
@section('title', isset($carousel) ? 'Edit Slide' : 'Add New Slide')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Admin / Carousel /</span>
                {{ isset($carousel) ? 'Edit' : 'Add New' }}</h4>

            <div class="card mb-4">
                <h5 class="card-header">{{ isset($carousel) ? 'Edit' : 'Add New' }} Slide</h5>
                <div class="card-body">
                    <form id="carouselForm" enctype="multipart/form-data">
                        @csrf
                        @if(isset($carousel))
                            <input type="hidden" name="id" value="{{ $carousel->id }}">
                        @endif

                        <div class="mb-3">
                            <label class="form-label" for="image">Image (Required)</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*" {{ isset($carousel) ? '' : 'required' }}>
                            <div class="form-text">Recommended Size: 1920x600px</div>
                            @if(isset($carousel) && $carousel->image)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $carousel->image) }}" alt="Preview" width="200" class="rounded">
                                </div>
                            @endif
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="title">Title (Optional)</label>
                            <input type="text" class="form-control" id="title" name="title"
                                value="{{ $carousel->title ?? '' }}" placeholder="Enter Slide Title">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="description">Description (Optional)</label>
                            <textarea class="form-control" id="description" name="description" rows="3">{{ $carousel->description ?? '' }}</textarea>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" 
                                    {{ (isset($carousel) && $carousel->is_active) || !isset($carousel) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">Active</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary" id="saveBtn">{{ isset($carousel) ? 'Update' : 'Create' }}</button>
                        <a href="{{ route('admin.carousel.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('ajax')
    <script>
        $(document).ready(function () {
            $('#carouselForm').on('submit', function (e) {
                e.preventDefault();

                let formData = new FormData(this);
                if(!$('#is_active').is(':checked')) {
                    formData.append('is_active', 0);
                }

                let url = "{{ isset($carousel) ? route('admin.carousel.update', $carousel->id) : route('admin.carousel.store') }}";
                let btn = $('#saveBtn');

                btn.prop('disabled', true).text('Saving...');
                $('.form-control').removeClass('is-invalid');
                $('.invalid-feedback').text('');

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function (response) {
                        btn.prop('disabled', false).text('Save');
                        Swal.fire({
                            title: 'Success!',
                            text: response.success,
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then((result) => {
                            window.location.href = "{{ route('admin.carousel.index') }}";
                        });
                    },
                    error: function (xhr) {
                        btn.prop('disabled', false).text('Save');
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
