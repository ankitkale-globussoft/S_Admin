@forelse($teachers as $teacher)
    <tr>
        <td>{{ $teacher->id }}</td>
        <td>
            @if($teacher->image)
                <img src="{{ asset('storage/' . $teacher->image) }}" alt="Img" width="50" class="rounded">
            @else
                <span class="badge bg-label-secondary">No Image</span>
            @endif
        </td>
        <td>{{ $teacher->name }}</td>
        <td>{{ $teacher->subject ?? 'N/A' }}</td>
        <td>{{ $teacher->qualification ?? 'N/A' }}</td>
        <td>{{ $teacher->experience ?? 'N/A' }}</td>
        <td>{{ $teacher->email ?? 'N/A' }}</td>
        <td>
            <a href="{{ route('admin.teachers.edit', $teacher->id) }}" class="btn btn-sm btn-info"><i
                    class='bx bx-edit-alt'></i></a>
            <button class="btn btn-sm btn-danger delete-teacher" data-id="{{ $teacher->id }}"><i
                    class='bx bx-trash'></i></button>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="8" class="text-center">No teachers found.</td>
    </tr>
@endforelse