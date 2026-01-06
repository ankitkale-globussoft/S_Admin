<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class GalleryCategoryController extends Controller
{
    public function index()
    {
        return view('admin.gallery.categories.index');
    }

    public function fetch(Request $request)
    {
        $query = GalleryCategory::query();

        if ($request->has('search') && !empty($request->search)) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        $categories = $query->orderBy('created_at', 'desc')->paginate(10);

        return response()->json([
            'html' => view('admin.gallery.categories.partials.table_rows', compact('categories'))->render(),
            'pagination' => (string) $categories->links('pagination::bootstrap-5')
        ]);
    }

    public function fetchAll()
    {
        $categories = GalleryCategory::all();
        return response()->json($categories);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:gallery_categories,name',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        GalleryCategory::create($request->all());

        return response()->json(['success' => 'Category created successfully!']);
    }

    public function update(Request $request, $id)
    {
        $category = GalleryCategory::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $category->update($request->all());

        return response()->json(['success' => 'Category updated successfully!']);
    }

    public function destroy($id)
    {
        $category = GalleryCategory::findOrFail($id);
        $category->delete();

        return response()->json(['success' => 'Category deleted successfully!']);
    }
}
