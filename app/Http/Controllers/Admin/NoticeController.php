<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class NoticeController extends Controller
{
    public function index()
    {
        return view('admin.notices.index');
    }

    public function fetchNotices(Request $request)
    {
        $query = Notice::query();

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where('title', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
        }

        $notices = $query->orderBy('created_at', 'desc')->paginate(10);

        return response()->json([
            'html' => view('admin.notices.partials.table_rows', compact('notices'))->render(),
            'pagination' => (string) $notices->links('pagination::bootstrap-5')
        ]);
    }

    public function create()
    {
        return view('admin.notices.create_edit');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'event_date' => 'nullable|date',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->all();

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('notices', 'public');
            $data['image'] = $imagePath;
        }

        Notice::create($data);

        return response()->json(['success' => 'Notice created successfully!']);
    }

    public function edit($id)
    {
        $notice = Notice::findOrFail($id);
        return view('admin.notices.create_edit', compact('notice'));
    }

    public function update(Request $request, $id)
    {
        $notice = Notice::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'event_date' => 'nullable|date',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->all();

        if ($request->hasFile('image')) {
            if ($notice->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($notice->image)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($notice->image);
            }
            $imagePath = $request->file('image')->store('notices', 'public');
            $data['image'] = $imagePath;
        }

        $notice->update($data);

        return response()->json(['success' => 'Notice updated successfully!']);
    }

    public function destroy($id)
    {
        $notice = Notice::findOrFail($id);
        if ($notice->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($notice->image)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($notice->image);
        }
        $notice->delete();

        return response()->json(['success' => 'Notice deleted successfully!']);
    }
}
