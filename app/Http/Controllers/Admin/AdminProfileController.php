<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminProfileController extends Controller
{
    public function profile()
    {
        return view('admin.profile.profile');
    }

    public function updateProfile(Request $request)
    {
        // profile update logic
        return redirect()->back()->with('success', 'Profile updated');
    }

    public function updatePassword(Request $request)
    {
        // password update logic
        return redirect()->back()->with('success', 'Password updated');
    }

    public function settings()
    {
        return view('admin.profile.settings');
    }
}