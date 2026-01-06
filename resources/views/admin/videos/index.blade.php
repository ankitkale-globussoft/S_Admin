@extends('layouts.master', ['panel' => 'admin'])
@section('title', 'Videos')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Admin /</span> Videos</h4>

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Videos</h5>
                    <a href="{{ route('admin.videos.create') }}" class="btn btn-primary">Add New Video</a>
                </div>

                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <input type="text" id="search" class="form-control" placeholder="Search by Title">
                        </div>
                        <div class="col-md-4">
                            <select id="category_filter" class="form-select">
                                <option value="">Filter by Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="table-responsive text-nowrap">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Preview</th>
                                    <th>Title</th>
                                    <th>Type</th>
                                    <th>Category</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="videos-table-body">
                                <!-- Rows loaded via AJAX -->
                            </tbody>
                        </table>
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
            fetchVideos();

            $('#search').on('keyup', function () {
                fetchVideos();
            });

            $('#category_filter').on('change', function () {
                fetchVideos();
            });

            $(document).on('click', '.pagination a', function (e) {
                e.preventDefault();
                let page = $(this).attr('href').split('page=')[1];
                fetchVideos(page);
            });

            $(document).on('click', '.delete-video', function () {
                let id = $(this).data('id');
                let url = "{{ route('admin.videos.destroy', ':id') }}".replace(':id', id);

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
                                fetchVideos();
                            }
                        });
                    }
                });
            });
        });

        function fetchVideos(page = 1) {
            let search = $('#search').val();
            let category_id = $('#category_filter').val();

            $.ajax({
                url: "{{ route('admin.videos.fetch') }}",
                type: "GET",
                data: { page: page, search: search, category_id: category_id },
                success: function (response) {
                    $('#videos-table-body').html(response.html);
                    $('#pagination-links').html(response.pagination);
                }
            });
        }
    </script>
@endpush