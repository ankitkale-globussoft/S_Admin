@forelse($notices as $notice)
    <tr>
        <td>{{ $notice->id }}</td>
        <td>
            @if($notice->image)
                <img src="{{ asset('storage/' . $notice->image) }}" alt="Img" class="rounded-circle" width="40" height="40"
                    style="object-fit:cover;">
            @else
                <span class="badge bg-label-secondary">No Img</span>
            @endif
        </td>
        <td>{{ $notice->title }}</td>
        <td>{{ $notice->event_date ? $notice->event_date->format('d M, Y') : 'N/A' }}</td>
        <td>
            <span class="badge bg-label-{{ $notice->is_active ? 'success' : 'danger' }}">
                {{ $notice->is_active ? 'Active' : 'Inactive' }}
            </span>
        </td>
        <td>
            <a href="{{ route('admin.notices.edit', $notice->id) }}" class="btn btn-sm btn-info"><i
                    class='bx bx-edit-alt'></i></a>
            <button class="btn btn-sm btn-danger delete-notice" data-id="{{ $notice->id }}"><i
                    class='bx bx-trash'></i></button>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="5" class="text-center">No notices found.</td>
    </tr>
@endforelse