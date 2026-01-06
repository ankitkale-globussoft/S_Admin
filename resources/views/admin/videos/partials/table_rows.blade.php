@forelse($videos as $video)
    <tr>
        <td>
            @if($video->type == 'youtube')
                @php
                    preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $video->youtube_link, $matches);
                    $videoId = $matches[1] ?? null;
                @endphp
                @if($videoId)
                    <img src="https://img.youtube.com/vi/{{ $videoId }}/default.jpg" alt="YT" width="80" class="rounded">
                @else
                    <i class='bx bxl-youtube text-danger' style="font-size: 2rem;"></i>
                @endif
            @else
                <i class='bx bx-file-blank text-primary' style="font-size: 2rem;"></i>
            @endif
        </td>
        <td>{{ $video->title ?? 'N/A' }}</td>
        <td>
            <span class="badge bg-label-{{ $video->type == 'youtube' ? 'danger' : 'primary' }}">
                {{ ucfirst($video->type) }}
            </span>
        </td>
        <td>{{ $video->galleryCategory->name ?? 'None' }}</td>
        <td>
            <span class="badge bg-label-{{ $video->is_active ? 'success' : 'secondary' }}">
                {{ $video->is_active ? 'Active' : 'Inactive' }}
            </span>
        </td>
        <td>
            <a href="{{ route('admin.videos.edit', $video->id) }}" class="btn btn-sm btn-info"><i
                    class='bx bx-edit-alt'></i></a>
            <button class="btn btn-sm btn-danger delete-video" data-id="{{ $video->id }}"><i
                    class='bx bx-trash'></i></button>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="6" class="text-center">No videos found.</td>
    </tr>
@endforelse