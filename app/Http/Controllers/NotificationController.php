<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Auth::user()->notifications()->paginate(20);
        return view('notifications.index', compact('notifications'));
    }

    public function read(Notification $notification)
    {
        abort_unless($notification->user_id === Auth::id(), 403);
        $notification->is_read = true;
        $notification->save();
        return back();
    }

    public function readAll()
    {
        Notification::where('user_id', Auth::id())->where('is_read', false)->update(['is_read' => true]);
        return back()->with('success', 'Все уведомления отмечены как прочитанные.');
    }
}
