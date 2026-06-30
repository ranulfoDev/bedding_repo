<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\User;

class UserController extends Controller
{
    // USER LIST
    public function index()
    {
        $users = User::latest()
            ->paginate(10);

        return view(
            'admin.users.index',
            compact('users')
        );
    }

    // SHOW USER
    public function show(User $user)
    {
        $user->load([

            'bids.auction',

            'watchlists.auction',

            'wonAuctions'

        ]);

        return view(
            'admin.users.show',
            compact('user')
        );
    }

    // DELETE USER
    public function destroy(User $user)
    {
        // PROTECT ADMIN
        if ($user->role === 'admin') {

            return back()->with(
                'error',
                'Cannot delete admin user.'
            );
        }

        $user->delete();

        return back()->with(
            'success',
            'User deleted successfully.'
        );
    }
}