<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

use App\Models\Bid;
use App\Models\Watchlist;
use App\Models\Notification;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $totalBids = Bid::where(
            'user_id',
            $user->id
        )->count();

        $watchlistCount = Watchlist::where(
            'user_id',
            $user->id
        )->count();

        $notificationCount = Notification::where(
            'user_id',
            $user->id
        )->where(
            'is_read',
            false
        )->count();

        return view(
            'user.dashboard',
            compact(
                'user',
                'totalBids',
                'watchlistCount',
                'notificationCount'
            )
        );
    }
}