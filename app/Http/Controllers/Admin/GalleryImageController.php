<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryImage;
use App\Models\GalleryCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class GalleryImageController extends Controller
{
    public function index()
    {
        $categories = GalleryCategory::all();
        return view('admin.gallery.images.index', compact('categories'));
    }

    public function fetch(Request $request)
    {
        $query = GalleryImage::with('category');

        if ($request->has('category_id') && !empty($request->category_id)) {
            $query->where('category_id', $request->category_id);
        }

        $images = $query->orderBy('created_at', 'desc')->paginate(12); // Grid layout, so maybe 12?

        return response()->json([
            'html' => view('admin.gallery.images.partials.image_grid', compact('images'))->render(),
            'pagination' => (string) $images->links('pagination::bootstrap-5')
        ]);
    }

    public function create()
    {
        $categories = GalleryCategory::all();
        return view('admin.gallery.images.create_edit', compact('categories'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category_id' => 'required|exists:gallery_categories,id',
            'titles' => 'nullable|array',
            'titles.*' => 'nullable|string|max:255',
            'images' => 'required|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->except('images');

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $file) {
                $imagePath = $file->store('gallery', 'public');

                // Get title for this specific image index, or null
                $title = isset($request->titles[$index]) ? $request->titles[$index] : null;

                GalleryImage::create([
                    'category_id' => $data['category_id'],
                    'title' => $title,
                    'image' => $imagePath,
                ]);
            }
        }

        return response()->json(['success' => 'Images uploaded successfully!']);
    }

    public function edit($id)
    {
        $image = GalleryImage::findOrFail($id);
        $categories = GalleryCategory::all();
        return view('admin.gallery.images.create_edit', compact('image', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $image = GalleryImage::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'category_id' => 'required|exists:gallery_categories,id',
            'title' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->all();

        if ($request->hasFile('image')) {
            if ($image->image && Storage::disk('public')->exists($image->image)) {
                Storage::disk('public')->delete($image->image);
            }
            $imagePath = $request->file('image')->store('gallery', 'public');
            $data['image'] = $imagePath;
        }

        $image->update($data);

        return response()->json(['success' => 'Image updated successfully!']);
    }

    public function destroy($id)
    {
        $image = GalleryImage::findOrFail($id);
        if ($image->image && Storage::disk('public')->exists($image->image)) {
            Storage::disk('public')->delete($image->image);
        }
        $image->delete();

        return response()->json(['success' => 'Image deleted successfully!']);
    }
}
