<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class TeacherController extends Controller
{
    public function index()
    {
        return view('admin.teachers.index');
    }

    public function fetchTeachers(Request $request)
    {
        $query = Teacher::query();

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhere('qualification', 'like', "%{$search}%");
            });
        }

        if ($request->has('subject') && !empty($request->subject)) {
            $query->where('subject', 'like', "%{$request->subject}%");
        }

        $teachers = $query->orderBy('created_at', 'desc')->paginate(10);

        return response()->json([
            'html' => view('admin.teachers.partials.table_rows', compact('teachers'))->render(),
            'pagination' => (string) $teachers->links('pagination::bootstrap-5')
        ]);
    }

    public function create()
    {
        return view('admin.teachers.create_edit');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'qualification' => 'nullable|string|max:255',
            'experience' => 'nullable|string|max:255',
            'subject' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->all();

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('teachers', 'public');
            $data['image'] = $imagePath;
        }

        Teacher::create($data);

        return response()->json(['success' => 'Teacher created successfully!']);
    }

    public function edit($id)
    {
        $teacher = Teacher::findOrFail($id);
        return view('admin.teachers.create_edit', compact('teacher'));
    }

    public function update(Request $request, $id)
    {
        $teacher = Teacher::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'qualification' => 'nullable|string|max:255',
            'experience' => 'nullable|string|max:255',
            'subject' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->all();

        if ($request->hasFile('image')) {
            if ($teacher->image && Storage::disk('public')->exists($teacher->image)) {
                Storage::disk('public')->delete($teacher->image);
            }
            $imagePath = $request->file('image')->store('teachers', 'public');
            $data['image'] = $imagePath;
        }

        $teacher->update($data);

        return response()->json(['success' => 'Teacher updated successfully!']);
    }

    public function destroy($id)
    {
        $teacher = Teacher::findOrFail($id);
        if ($teacher->image && Storage::disk('public')->exists($teacher->image)) {
            Storage::disk('public')->delete($teacher->image);
        }
        $teacher->delete();

        return response()->json(['success' => 'Teacher deleted successfully!']);
    }
}
