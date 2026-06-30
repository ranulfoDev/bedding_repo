<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UserProfileController extends Controller
{
    // PROFILE PAGE
    public function index()
    {
        return view(
            'user.profile.index'
        );
    }

    // UPDATE PROFILE
    public function update(
        Request $request
    ) {

        $user = Auth::user();

        $request->validate([

            'name' => 'required|max:255',

            'phone' => 'nullable|max:50',

            'avatar' => 'nullable|image'

        ]);

        $avatar = $user->avatar;

        if (
            $request->hasFile('avatar')
        ) {

            // DELETE OLD
            if ($user->avatar) {

                Storage::disk('public')
                    ->delete($user->avatar);
            }

            $avatar = $request
                ->file('avatar')
                ->store(
                    'avatars',
                    'public'
                );
        }

        $user->update([

            'name' => $request->name,

            'phone' => $request->phone,

            'avatar' => $avatar

        ]);

        return back()->with(
            'success',
            'Profile updated successfully.'
        );
    }
}