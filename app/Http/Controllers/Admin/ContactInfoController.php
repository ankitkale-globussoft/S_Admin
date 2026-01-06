<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ContactInfoController extends Controller
{
    public function index()
    {
        $contact = ContactInfo::first();
        return view('admin.contact.index', compact('contact'));
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'address' => 'nullable|string',
            'phone' => 'nullable|string',
            'email' => 'nullable|email',
            'map_iframe' => 'nullable|string',
            'facebook' => 'nullable|url',
            'twitter' => 'nullable|url',
            'instagram' => 'nullable|url',
            'youtube' => 'nullable|url',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $contact = ContactInfo::first();

        if ($contact) {
            $contact->update($request->all());
        } else {
            ContactInfo::create($request->all());
        }

        return response()->json(['success' => 'Contact information updated successfully!']);
    }
}
