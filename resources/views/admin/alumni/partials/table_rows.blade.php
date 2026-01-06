@forelse($alumnis as $alumni)
    <tr>
        <td>{{ $alumni->id }}</td>
        <td>
            @if($alumni->image)
                <img src="{{ asset('storage/' . $alumni->image) }}" alt="Img" width="50" class="rounded">
            @else
                <span class="badge bg-label-secondary">No Image</span>
            @endif
        </td>
        <td>{{ $alumni->name }}</td>
        <td>{{ $alumni->passout_year }}</td>
        <td>{{ $alumni->email ?? 'N/A' }}</td>
        <td>{{ $alumni->current_status ?? 'N/A' }}</td>
        <td>
            <a href="{{ route('admin.alumni.edit', $alumni->id) }}" class="btn btn-sm btn-info"><i
                    class='bx bx-edit-alt'></i></a>
            <button class="btn btn-sm btn-danger delete-alumni" data-id="{{ $alumni->id }}"><i
                    class='bx bx-trash'></i></button>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="7" class="text-center">No alumni found.</td>
    </tr>
@endforelse