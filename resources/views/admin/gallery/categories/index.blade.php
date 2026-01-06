@extends('layouts.master', ['panel' => 'admin'])
@section('title', 'Gallery Categories')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Admin / Gallery /</span> Categories</h4>

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Categories List</h5>
                    <button type="button" class="btn btn-primary" onclick="openModal()">
                        Create New Category
                    </button>
                </div>

                <div class="card-body">
                    <!-- <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <input type="text" id="search" class="form-control" placeholder="Search by Category Name">
                        </div>
                    </div> -->

                    <div class="table-responsive text-nowrap">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <!-- <th>ID</th> -->
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="categories-table-body">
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

    <!-- Create/Edit Modal -->
    <div class="modal fade" id="categoryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Create Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="categoryForm">
                        @csrf
                        <input type="hidden" id="cat_id" name="id">
                        <div class="row">
                            <div class="col mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" id="name" name="name" class="form-control" placeholder="Enter Name">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea id="description" name="description" class="form-control" rows="3"></textarea>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="saveCategoryBtn">Save Changes</button>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('ajax')
    <script>
        $(document).ready(function () {
            fetchCategories();

            $('#search').on('keyup', function (e) {
                if (e.key === 'Enter') fetchCategories();
            });

            $('#saveCategoryBtn').click(function () {
                let id = $('#cat_id').val();
                let url = id ? "{{ route('admin.gallery-categories.update', ':id') }}".replace(':id', id) : "{{ route('admin.gallery-categories.store') }}";
                let type = id ? 'PUT' : 'POST';
                // Note: Standard PUT might not work with FormData if we had files, but here it's simple JSON capable data.
                // However, jQuery ajax data object sends as x-www-form-urlencoded by default which is fine for PUT.

                $.ajax({
                    url: url,
                    type: type, // For update we need to spoof if using FormData, but simple data is fine.
                    data: $('#categoryForm').serialize(),
                    success: function (response) {
                        $('#categoryModal').modal('hide');
                        Swal.fire('Success', response.success, 'success');
                        fetchCategories();
                    },
                    error: function (xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function (key, value) {
                                $('#' + key).addClass('is-invalid');
                                $('#' + key).siblings('.invalid-feedback').text(value[0]);
                            });
                        }
                    }
                });
            });

            $(document).on('click', '.edit-cat', function () {
                let id = $(this).data('id');
                let name = $(this).data('name');
                let description = $(this).data('description');

                $('#modalTitle').text('Edit Category');
                $('#cat_id').val(id);
                $('#name').val(name);
                $('#description').val(description);
                $('#categoryModal').modal('show');
            });

            $(document).on('click', '.delete-cat', function () {
                let id = $(this).data('id');
                let url = "{{ route('admin.gallery-categories.destroy', ':id') }}".replace(':id', id);

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!, Deleteing the Category would also delete all the images in this category",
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
                                fetchCategories();
                            }
                        });
                    }
                });
            });
        });

        function openModal() {
            $('#modalTitle').text('Create Category');
            $('#categoryForm')[0].reset();
            $('#cat_id').val('');
            $('#categoryModal').modal('show');
        }

        function fetchCategories(page = 1) {
            let search = $('#search').val();
            $.ajax({
                url: "{{ route('admin.gallery-categories.fetch') }}",
                type: "GET",
                data: { page: page, search: search },
                success: function (response) {
                    $('#categories-table-body').html(response.html);
                    $('#pagination-links').html(response.pagination);
                }
            });
        }
    </script>
@endpush