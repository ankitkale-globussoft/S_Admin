@forelse($categories as $category)
    <tr>
        <!-- <td>{{ $category->id }}</td> -->
        <td>{{ $category->name }}</td>
        <td>{{ Str::limit($category->description, 50) }}</td>
        <td>
            <button class="btn btn-sm btn-info edit-cat" data-id="{{ $category->id }}" data-name="{{ $category->name }}"
                data-description="{{ $category->description }}">
                <i class='bx bx-edit-alt'></i>
            </button>
            <button class="btn btn-sm btn-danger delete-cat" data-id="{{ $category->id }}">
                <i class='bx bx-trash'></i>
            </button>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="4" class="text-center">No categories found.</td>
    </tr>
@endforelse