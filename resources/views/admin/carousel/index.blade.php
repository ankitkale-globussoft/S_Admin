@extends('layouts.master', ['panel' => 'admin'])
@section('title', 'Carousel Slider')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Admin /</span> Carousel Slider</h4>

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Slider Images</h5>
                    <a href="{{ route('admin.carousel.create') }}" class="btn btn-primary">Add New Slide</a>
                </div>

                <div class="card-body">
                    <!-- Search could be added here if needed -->

                    <div class="table-responsive text-nowrap">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="carousel-table-body">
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
            fetchCarousel();

            $(document).on('click', '.pagination a', function (e) {
                e.preventDefault();
                let page = $(this).attr('href').split('page=')[1];
                fetchCarousel(page);
            });

            $(document).on('click', '.delete-carousel', function () {
                let id = $(this).data('id');
                let url = "{{ route('admin.carousel.destroy', ':id') }}".replace(':id', id);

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
                                fetchCarousel();
                            }
                        });
                    }
                });
            });
        });

        function fetchCarousel(page = 1) {
            $.ajax({
                url: "{{ route('admin.carousel.fetch') }}",
                type: "GET",
                data: { page: page },
                success: function (response) {
                    $('#carousel-table-body').html(response.html);
                    $('#pagination-links').html(response.pagination);
                }
            });
        }
    </script>
@endpush