@extends('layouts.master', ['panel' => 'admin'])
@section('title', isset($image) ? 'Edit Image' : 'Upload Images')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Admin / Gallery / Images /</span>
                {{ isset($image) ? 'Edit' : 'Upload' }}</h4>

            <div class="card mb-4">
                <h5 class="card-header">{{ isset($image) ? 'Edit' : 'Upload New' }} {{ isset($image) ? 'Image' : 'Images' }}</h5>
                <div class="card-body">
                    <form id="imageForm" enctype="multipart/form-data">
                        @csrf
                        @if(isset($image))
                            <input type="hidden" name="id" value="{{ $image->id }}">
                        @endif

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label" for="category_id">Category</label>
                                <select class="form-select" id="category_id" name="category_id" required>
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ (isset($image) && $image->category_id == $category->id) ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>

                        <!-- Single edit mode title -->
                        @if(isset($image))
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label" for="title">Title</label>
                                <input type="text" class="form-control" id="title" name="title"
                                    value="{{ $image->title ?? '' }}">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        @else
                            {{-- Hide global title in create mode, we use per-image titles --}}
                        @endif

                        <div class="mb-3">
                            <label class="form-label" for="image">Image(s)</label>
                            @if(isset($image))
                                <input type="file" class="form-control" id="image" name="image" accept="image/*">
                            @else
                                <input type="file" class="form-control" id="image" name="images[]" accept="image/*" multiple required>
                            @endif
                            
                            @if(isset($image) && $image->image)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $image->image) }}" alt="Preview" width="150" class="rounded">
                                </div>
                            @endif
                            <div class="invalid-feedback"></div>
                        </div>

                        <!-- Preview Container for Multiple Uploads -->
                        @if(!isset($image))
                            <div id="previews-container" class="row mb-3"></div>
                        @endif

                        <!-- Progress Bar (Hidden by default) -->
                        <div class="mb-3 d-none" id="progress-container">
                            <label class="form-label">Uploading...</label>
                            <div class="progress">
                                <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%;" id="progress-bar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary" id="saveBtn">{{ isset($image) ? 'Update' : 'Upload' }}</button>
                        <a href="{{ route('admin.gallery-images.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('ajax')
    <script>
        $(document).ready(function () {
            
            // Preview Logic
            $('#image').on('change', function(e) {
                var files = e.target.files;
                var container = $('#previews-container');
                container.empty(); // Clear existing

                if(files.length > 0) {
                    $.each(files, function(i, file) {
                        var reader = new FileReader();
                        reader.onload = function(e) {
                            var html = `
                                <div class="col-md-4 col-sm-6 mb-3">
                                    <div class="card h-100">
                                        <img src="${e.target.result}" class="card-img-top" style="height: 150px; object-fit: cover;">
                                        <div class="card-body p-2">
                                            <input type="text" name="titles[]" class="form-control form-control-sm" placeholder="Title for this image">
                                        </div>
                                    </div>
                                </div>
                            `;
                            container.append(html);
                        }
                        reader.readAsDataURL(file);
                    });
                }
            });

            $('#imageForm').on('submit', function (e) {
                e.preventDefault();

                let formData = new FormData(this);
                let url = "{{ isset($image) ? route('admin.gallery-images.update', $image->id) : route('admin.gallery-images.store') }}";
                let submitBtn = $('#saveBtn');
                let progressContainer = $('#progress-container');
                let progressBar = $('#progress-bar');

                // Reset validation states
                $('.form-control, .form-select').removeClass('is-invalid');
                $('.invalid-feedback').text('');

                // Disable button and show progress
                submitBtn.prop('disabled', true).text('Uploading...');
                progressContainer.removeClass('d-none');
                progressBar.css('width', '0%').text('0%');

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    xhr: function () {
                        var xhr = new window.XMLHttpRequest();
                        xhr.upload.addEventListener("progress", function (evt) {
                            if (evt.lengthComputable) {
                                var percentComplete = Math.round((evt.loaded / evt.total) * 100);
                                progressBar.css('width', percentComplete + '%').text(percentComplete + '%');
                            }
                        }, false);
                        return xhr;
                    },
                    success: function (response) {
                        Swal.fire({
                            title: 'Success!',
                            text: response.success,
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then((result) => {
                            window.location.href = "{{ route('admin.gallery-images.index') }}";
                        });
                    },
                    error: function (xhr) {
                        submitBtn.prop('disabled', false).text("{{ isset($image) ? 'Update' : 'Upload' }}");
                        progressContainer.addClass('d-none');

                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function (key, value) {
                                // Handle array errors like images.0
                                let inputName = key;
                                if (key.includes('images.')) inputName = 'image'; // simpler mapping for file input
                                
                                let input = $('[name="' + inputName + '"], [name="' + inputName + '[]"]');
                                
                                // For titles array we might need to target specific index if we wanted to be super precise
                                // but broadly highlighting or alerting is fine for now
                                
                                if(key.includes('titles.')) {
                                    Swal.fire('Error', 'Invalid title provided.', 'error');
                                } else {
                                    input.addClass('is-invalid');
                                    input.siblings('.invalid-feedback').text(value[0]);
                                }
                            });
                            
                            if(!xhr.responseJSON.errors.hasOwnProperty('titles')) { 
                                Swal.fire('Error!', 'Please fix the validation errors.', 'error');
                            }
                        } else {
                            Swal.fire('Error!', 'Something went wrong.', 'error');
                        }
                    }
                });
            });
        });
    </script>
@endpush