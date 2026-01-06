<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AdminAuthController extends Controller
{
    public function login()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function loginSubmit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'login' => 'required',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $credentials = [
            'email' => $request->login,
            'password' => $request->password,
        ];

        // Attempt to login using email
        if (Auth::guard('admin')->attempt($credentials, $request->remember)) {
            return response()->json([
                'success' => true,
                'redirect' => route('admin.dashboard'),
                'msg' => 'Login successful! Redirecting...'
            ]);
        }

        return response()->json(['errors' => ['login' => ['Invalid credentials']]], 422);
    }

    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login');
    }
}
