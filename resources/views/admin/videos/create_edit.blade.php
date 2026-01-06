@extends('layouts.master', ['panel' => 'admin'])
@section('title', isset($video) ? 'Edit Video' : 'Add New Video')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Admin / Videos /</span>
                {{ isset($video) ? 'Edit' : 'Add New' }}</h4>

            <div class="card mb-4">
                <h5 class="card-header">{{ isset($video) ? 'Edit' : 'Add New' }} Video</h5>
                <div class="card-body">
                    <form id="videoForm" enctype="multipart/form-data">
                        @csrf
                        @if(isset($video))
                            <input type="hidden" name="id" value="{{ $video->id }}">
                        @endif

                        <div class="mb-3">
                            <label class="form-label" for="title">Title (Optional)</label>
                            <input type="text" class="form-control" id="title" name="title"
                                value="{{ $video->title ?? '' }}" placeholder="Enter Video Title">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="category">Gallery Category (Optional)</label>
                            <select class="form-select" id="gallery_category_id" name="gallery_category_id">
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ (isset($video) && $video->gallery_category_id == $category->id) ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label d-block">Video Type</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="type" id="type_file" value="file"
                                    {{ (isset($video) && $video->type == 'file') || !isset($video) ? 'checked' : '' }}>
                                <label class="form-check-label" for="type_file">Upload File</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="type" id="type_youtube" value="youtube"
                                    {{ (isset($video) && $video->type == 'youtube') ? 'checked' : '' }}>
                                <label class="form-check-label" for="type_youtube">YouTube Link</label>
                            </div>
                        </div>

                        <div class="mb-3 video-input" id="input_file">
                            <label class="form-label" for="video_file">Video File</label>
                            <input type="file" class="form-control" id="video_file" name="video_file" accept="video/*">
                            <div class="form-text">Max size: 200MB. Supported: mp4, mov, ogg, qt.</div>
                            @if(isset($video) && $video->type == 'file' && $video->video_file)
                                <div class="mt-2">
                                    <a href="{{ asset('storage/' . $video->video_file) }}" target="_blank">View Current Video</a>
                                </div>
                            @endif
                            <div class="invalid-feedback"></div>
                            
                            <!-- Progress Bar -->
                            <div class="progress mt-3 d-none" id="uploadProgressContainer">
                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" role="progressbar" style="width: 0%" id="uploadProgressBar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
                            </div>
                        </div>

                        <div class="mb-3 video-input d-none" id="input_youtube">
                            <label class="form-label" for="youtube_link">YouTube Link</label>
                            <input type="url" class="form-control" id="youtube_link" name="youtube_link"
                                value="{{ $video->youtube_link ?? '' }}" placeholder="https://www.youtube.com/watch?v=...">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" 
                                    {{ (isset($video) && $video->is_active) || !isset($video) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">Active</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary" id="saveBtn">{{ isset($video) ? 'Update' : 'Create' }}</button>
                        <a href="{{ route('admin.videos.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('ajax')
    <script>
        $(document).ready(function () {
            // Toggle Inputs
            function toggleInputs() {
                if ($('#type_file').is(':checked')) {
                    $('#input_file').removeClass('d-none');
                    $('#input_youtube').addClass('d-none');
                } else {
                    $('#input_file').addClass('d-none');
                    $('#input_youtube').removeClass('d-none');
                }
            }

            $('input[name="type"]').on('change', toggleInputs);
            toggleInputs(); // Run on load

            $('#videoForm').on('submit', function (e) {
                e.preventDefault();

                let formData = new FormData(this);
                if(!$('#is_active').is(':checked')) {
                    formData.append('is_active', 0);
                }

                let url = "{{ isset($video) ? route('admin.videos.update', $video->id) : route('admin.videos.store') }}";
                let btn = $('#saveBtn');
                let progressBar = $('#uploadProgressBar');
                let progressContainer = $('#uploadProgressContainer');

                // Don't show progress for just YT link updates unless we want to standardize UI, 
                // but specifically requested for file upload.
                let isFileUpload = $('#type_file').is(':checked') && ($('#video_file').val() !== '');

                
                $('.form-control').removeClass('is-invalid');
                $('.invalid-feedback').text('');

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    xhr: function () {
                        var xhr = new window.XMLHttpRequest();
                        if (isFileUpload) {
                            xhr.upload.addEventListener("progress", function (evt) {
                                if (evt.lengthComputable) {
                                    var percentComplete = Math.round((evt.loaded / evt.total) * 100);
                                    progressBar.width(percentComplete + '%');
                                    progressBar.text(percentComplete + '%');
                                }
                            }, false);
                        }
                        return xhr;
                    },
                    beforeSend: function () {
                        btn.prop('disabled', true).text('Saving...');
                        if (isFileUpload) {
                            progressContainer.removeClass('d-none');
                            progressBar.width('0%');
                            progressBar.text('0%');
                        }
                    },
                    success: function (response) {
                        btn.prop('disabled', false).text('Save');
                        if (isFileUpload) {
                            progressContainer.addClass('d-none');
                        }
                        Swal.fire({
                            title: 'Success!',
                            text: response.success,
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then((result) => {
                            window.location.href = "{{ route('admin.videos.index') }}";
                        });
                    },
                    error: function (xhr) {
                        btn.prop('disabled', false).text('Save');
                        if (isFileUpload) {
                            progressContainer.addClass('d-none');
                        }
                        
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
