@extends('layouts.master', ['panel' => 'admin'])
@section('title', 'Alumni Management')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Admin /</span> Alumni</h4>

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Alumni List</h5>
                    <a href="{{ route('admin.alumni.create') }}" class="btn btn-primary">Create New Alumni</a>
                </div>

                <div class="card-body">
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <input type="text" id="search" class="form-control"
                                placeholder="Search by Name, Email, or Status">
                        </div>
                        <div class="col-md-3">
                            <input type="text" id="passout_year" class="form-control" placeholder="Filter by Passout Year">
                        </div>
                        <div class="col-md-2">
                            <button id="filterBtn" class="btn btn-secondary w-100">Filter</button>
                        </div>
                    </div>

                    <div class="table-responsive text-nowrap">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Passout Year</th>
                                    <th>Email</th>
                                    <th>Current Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="alumni-table-body">
                                <!-- Rows will be loaded via AJAX -->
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
            fetchAlumni();

            $('#filterBtn').click(function () {
                fetchAlumni();
            });

            $('#search, #passout_year').on('keyup', function (e) {
                if (e.key === 'Enter') {
                    fetchAlumni();
                }
            });

            $(document).on('click', '.pagination a', function (e) {
                e.preventDefault();
                let page = $(this).attr('href').split('page=')[1];
                fetchAlumni(page);
            });

            $(document).on('click', '.delete-alumni', function () {
                let id = $(this).data('id');
                let url = "{{ route('admin.alumni.destroy', ':id') }}".replace(':id', id);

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
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            success: function (response) {
                                Swal.fire('Deleted!', response.success, 'success');
                                fetchAlumni();
                            },
                            error: function (xhr) {
                                Swal.fire('Error!', 'Something went wrong.', 'error');
                            }
                        });
                    }
                });
            });
        });

        function fetchAlumni(page = 1) {
            let search = $('#search').val();
            let passout_year = $('#passout_year').val();

            $.ajax({
                url: "{{ route('admin.alumni.fetch') }}",
                type: "GET",
                data: {
                    page: page,
                    search: search,
                    passout_year: passout_year
                },
                success: function (response) {
                    $('#alumni-table-body').html(response.html);
                    $('#pagination-links').html(response.pagination);
                },
                error: function (xhr) {
                    console.error(xhr);
                    alert('Failed to fetch data');
                }
            });
        }
    </script>
@endpush