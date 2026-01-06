@forelse($images as $image)
    <div class="col-md-3 col-sm-6 mb-4">
        <div class="card h-100">
            <img class="card-img-top" src="{{ asset('storage/' . $image->image) }}" alt="{{ $image->title }}"
                style="object-fit: cover; height: 200px;">
            <div class="card-body">
                <h6 class="card-title">{{ $image->title ?? 'No Title' }}</h6>
                <p class="card-text text-muted small">{{ $image->category->name ?? 'Uncategorized' }}</p>
                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.gallery-images.edit', $image->id) }}" class="btn btn-sm btn-outline-info"><i
                            class='bx bx-edit-alt'></i></a>
                    <button class="btn btn-sm btn-outline-danger delete-img" data-id="{{ $image->id }}"><i
                            class='bx bx-trash'></i></button>
                </div>
            </div>
        </div>
    </div>
@empty
    <div class="col-12 text-center py-5">
        <h4>No images found.</h4>
    </div>
@endforelse