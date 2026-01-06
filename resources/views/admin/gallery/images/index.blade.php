@extends('layouts.master', ['panel' => 'admin'])
@section('title', 'Gallery Images')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Admin / Gallery /</span> Images</h4>

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Images Gallery</h5>
                    <a href="{{ route('admin.gallery-images.create') }}" class="btn btn-primary">Upload New Image</a>
                </div>

                <div class="card-body">
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <select id="category_filter" class="form-select">
                                <option value="">All Categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row" id="images-grid">
                        <!-- Images loaded via AJAX -->
                    </div>

                    <div class="d-flex justify-content-center mt-3" id="pagination-links">
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('ajax')
    <script>
        $(document).ready(function () {
            fetchImages();

            $('#category_filter').change(function () {
                fetchImages();
            });

            $(document).on('click', '.pagination a', function (e) {
                e.preventDefault();
                let page = $(this).attr('href').split('page=')[1];
                fetchImages(page);
            });

            $(document).on('click', '.delete-img', function () {
                let id = $(this).data('id');
                let url = "{{ route('admin.gallery-images.destroy', ':id') }}".replace(':id', id);

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: url,
                            type: 'DELETE',
                            data: { _token: '{{ csrf_token() }}' },
                            success: function (response) {
                                Swal.fire('Deleted!', response.success, 'success');
                                fetchImages();
                            }
                        });
                    }
                });
            });
        });

        function fetchImages(page = 1) {
            let category_id = $('#category_filter').val();
            $.ajax({
                url: "{{ route('admin.gallery-images.fetch') }}",
                type: "GET",
                data: { page: page, category_id: category_id },
                success: function (response) {
                    $('#images-grid').html(response.html);
                    $('#pagination-links').html(response.pagination);
                }
            });
        }
    </script>
@endpush