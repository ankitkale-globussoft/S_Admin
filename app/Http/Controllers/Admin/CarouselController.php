<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Carousel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class CarouselController extends Controller
{
    public function index()
    {
        return view('admin.carousel.index');
    }

    public function fetch(Request $request)
    {
        $query = Carousel::query();

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where('title', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
        }

        $carousels = $query->orderBy('created_at', 'desc')->paginate(10);

        return response()->json([
            'html' => view('admin.carousel.partials.table_rows', compact('carousels'))->render(),
            'pagination' => (string) $carousels->links('pagination::bootstrap-5')
        ]);
    }

    public function create()
    {
        return view('admin.carousel.create_edit');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->all();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('carousel', 'public');
        }

        Carousel::create($data);

        return response()->json(['success' => 'Carousel item created successfully!']);
    }

    public function edit($id)
    {
        $carousel = Carousel::findOrFail($id);
        return view('admin.carousel.create_edit', compact('carousel'));
    }

    public function update(Request $request, $id)
    {
        $carousel = Carousel::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->all();

        if ($request->hasFile('image')) {
            if ($carousel->image && Storage::disk('public')->exists($carousel->image)) {
                Storage::disk('public')->delete($carousel->image);
            }
            $data['image'] = $request->file('image')->store('carousel', 'public');
        }

        // Handle is_active manually if checkbox is unchecked (it won't be in request)
        $data['is_active'] = $request->has('is_active') ? 1 : 0;

        $carousel->update($data);

        return response()->json(['success' => 'Carousel item updated successfully!']);
    }

    public function destroy($id)
    {
        $carousel = Carousel::findOrFail($id);
        if ($carousel->image && Storage::disk('public')->exists($carousel->image)) {
            Storage::disk('public')->delete($carousel->image);
        }
        $carousel->delete();

        return response()->json(['success' => 'Carousel item deleted successfully!']);
    }
}
