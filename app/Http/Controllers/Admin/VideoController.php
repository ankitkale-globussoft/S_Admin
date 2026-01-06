<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Video;
use App\Models\GalleryCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class VideoController extends Controller
{
    public function index()
    {
        $categories = GalleryCategory::all();
        return view('admin.videos.index', compact('categories'));
    }

    public function fetch(Request $request)
    {
        $query = Video::with('galleryCategory');

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where('title', 'like', "%{$search}%");
        }

        if ($request->has('category_id') && !empty($request->category_id)) {
            $query->where('gallery_category_id', $request->category_id);
        }

        $videos = $query->orderBy('created_at', 'desc')->paginate(10);

        return response()->json([
            'html' => view('admin.videos.partials.table_rows', compact('videos'))->render(),
            'pagination' => (string) $videos->links('pagination::bootstrap-5')
        ]);
    }

    public function create()
    {
        $categories = GalleryCategory::all();
        return view('admin.videos.create_edit', compact('categories'));
    }

    public function store(Request $request)
    {
        $rules = [
            'type' => 'required|in:file,youtube',
            'title' => 'nullable|string|max:255',
            'gallery_category_id' => 'nullable|exists:gallery_categories,id',
            'is_active' => 'boolean',
        ];

        if ($request->type == 'file') {
            $rules['video_file'] = 'required|mimes:mp4,mov,ogg,qt|max:200000'; // 200MB max
        } else {
            $rules['youtube_link'] = 'required|url';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->all();

        if ($request->hasFile('video_file') && $request->type == 'file') {
            $data['video_file'] = $request->file('video_file')->store('videos', 'public');
            $data['youtube_link'] = null; // Ensure logic consistency
        } elseif ($request->type == 'youtube') {
            $data['video_file'] = null; // Ensure logic consistency
        }

        Video::create($data);

        return response()->json(['success' => 'Video added successfully!']);
    }

    public function edit($id)
    {
        $video = Video::findOrFail($id);
        $categories = GalleryCategory::all();
        return view('admin.videos.create_edit', compact('video', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $video = Video::findOrFail($id);

        $rules = [
            'type' => 'required|in:file,youtube',
            'title' => 'nullable|string|max:255',
            'gallery_category_id' => 'nullable|exists:gallery_categories,id',
            'is_active' => 'boolean',
        ];

        if ($request->type == 'file') {
            $rules['video_file'] = 'nullable|mimes:mp4,mov,ogg,qt|max:200000'; // Nullable on update
        } else {
            $rules['youtube_link'] = 'required|url';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->all();

        if ($request->type == 'file') {
            if ($request->hasFile('video_file')) {
                if ($video->video_file && Storage::disk('public')->exists($video->video_file)) {
                    Storage::disk('public')->delete($video->video_file);
                }
                $data['video_file'] = $request->file('video_file')->store('videos', 'public');
            }
            $data['youtube_link'] = null;
        } elseif ($request->type == 'youtube') {
            // Clean up old file if switching type
            if ($video->type == 'file' && $video->video_file && Storage::disk('public')->exists($video->video_file)) {
                Storage::disk('public')->delete($video->video_file);
            }
            $data['video_file'] = null;
        }

        $data['is_active'] = $request->has('is_active') ? 1 : 0; // Handle unchecked checkbox

        $video->update($data);

        return response()->json(['success' => 'Video updated successfully!']);
    }

    public function destroy($id)
    {
        $video = Video::findOrFail($id);
        if ($video->video_file && Storage::disk('public')->exists($video->video_file)) {
            Storage::disk('public')->delete($video->video_file);
        }
        $video->delete();

        return response()->json(['success' => 'Video deleted successfully!']);
    }
}
