@extends('layouts.master', ['panel' => 'admin'])
@section('title', 'Notices')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Admin /</span> Notices</h4>

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Notices List</h5>
                    <a href="{{ route('admin.notices.create') }}" class="btn btn-primary">Create Notice</a>
                </div>

                <div class="card-body">
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <input type="text" id="search" class="form-control"
                                placeholder="Search by Title or Description">
                        </div>
                    </div>

                    <div class="table-responsive text-nowrap">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th>Event Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="notices-table-body">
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
            fetchNotices();

            $('#search').on('keyup', function (e) {
                if (e.key === 'Enter') fetchNotices();
            });

            $(document).on('click', '.pagination a', function (e) {
                e.preventDefault();
                let page = $(this).attr('href').split('page=')[1];
                fetchNotices(page);
            });

            $(document).on('click', '.delete-notice', function () {
                let id = $(this).data('id');
                let url = "{{ route('admin.notices.destroy', ':id') }}".replace(':id', id);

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
                                fetchNotices();
                            }
                        });
                    }
                });
            });
        });

        function fetchNotices(page = 1) {
            let search = $('#search').val();
            $.ajax({
                url: "{{ route('admin.notices.fetch') }}",
                type: "GET",
                data: { page: page, search: search },
                success: function (response) {
                    $('#notices-table-body').html(response.html);
                    $('#pagination-links').html(response.pagination);
                }
            });
        }
    </script>
@endpush