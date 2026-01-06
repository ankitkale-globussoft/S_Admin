@forelse($carousels as $carousel)
    <tr>
        <td>
            <img src="{{ asset('storage/' . $carousel->image) }}" alt="Img" class="rounded" width="100" height="60"
                style="object-fit:cover;">
        </td>
        <td>{{ $carousel->title ?? 'N/A' }}</td>
        <td>{{ Str::limit($carousel->description, 50) }}</td>
        <td>
            <span class="badge bg-label-{{ $carousel->is_active ? 'success' : 'danger' }}">
                {{ $carousel->is_active ? 'Active' : 'Inactive' }}
            </span>
        </td>
        <td>
            <a href="{{ route('admin.carousel.edit', $carousel->id) }}" class="btn btn-sm btn-info"><i
                    class='bx bx-edit-alt'></i></a>
            <button class="btn btn-sm btn-danger delete-carousel" data-id="{{ $carousel->id }}"><i
                    class='bx bx-trash'></i></button>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="5" class="text-center">No slider images found.</td>
    </tr>
@endforelse