<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class AlumniController extends Controller
{
    public function index()
    {
        return view('admin.alumni.index');
    }

    public function fetchAlumni(Request $request)
    {
        $query = Alumni::query();

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('current_status', 'like', "%{$search}%");
            });
        }

        if ($request->has('passout_year') && !empty($request->passout_year)) {
            $query->where('passout_year', $request->passout_year);
        }

        $alumnis = $query->orderBy('created_at', 'desc')->paginate(10);

        return response()->json([
            'html' => view('admin.alumni.partials.table_rows', compact('alumnis'))->render(),
            'pagination' => (string) $alumnis->links('pagination::bootstrap-5')
        ]);
    }

    public function create()
    {
        return view('admin.alumni.create_edit');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'passout_year' => 'required|string|max:4',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'current_status' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->all();

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('alumni', 'public');
            $data['image'] = $imagePath;
        }

        Alumni::create($data);

        return response()->json(['success' => 'Alumni created successfully!']);
    }

    public function edit($id)
    {
        $alumni = Alumni::findOrFail($id);
        return view('admin.alumni.create_edit', compact('alumni'));
    }

    public function update(Request $request, $id)
    {
        $alumni = Alumni::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'passout_year' => 'required|string|max:4',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'current_status' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->all();

        if ($request->hasFile('image')) {
            if ($alumni->image && Storage::disk('public')->exists($alumni->image)) {
                Storage::disk('public')->delete($alumni->image);
            }
            $imagePath = $request->file('image')->store('alumni', 'public');
            $data['image'] = $imagePath;
        }

        $alumni->update($data);

        return response()->json(['success' => 'Alumni updated successfully!']);
    }

    public function destroy($id)
    {
        $alumni = Alumni::findOrFail($id);
        if ($alumni->image && Storage::disk('public')->exists($alumni->image)) {
            Storage::disk('public')->delete($alumni->image);
        }
        $alumni->delete();

        return response()->json(['success' => 'Alumni deleted successfully!']);
    }
}
