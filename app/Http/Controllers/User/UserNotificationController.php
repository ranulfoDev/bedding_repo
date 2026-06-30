<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Notification;

class UserNotificationController extends Controller
{
    // NOTIFICATIONS PAGE
    public function index()
    {
        $notifications = Notification::where(
            'user_id',
            Auth::id()
        )
        ->latest()
        ->paginate(10);

        return view(
            'user.notifications.index',
            compact('notifications')
        );
    }

    // MARK AS READ
    public function read(Notification $notification)
    {
        // SECURITY
        if (
            $notification->user_id != Auth::id()
        ) {
            abort(403);
        }

        $notification->update([
            'is_read' => true
        ]);

        return back();
    }
}