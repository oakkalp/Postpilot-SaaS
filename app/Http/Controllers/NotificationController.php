<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function markAllRead()
    {
        Auth::user()->unreadNotifications->markAsRead();
        return back()->with('success', 'Tüm bildirimler okundu.');
    }

    public function markRead(string $id)
    {
        $notif = Auth::user()->notifications()->find($id);
        if ($notif) {
            $notif->markAsRead();
        }
        $redirectUrl = request('redirect', route('home'));
        return redirect($redirectUrl);
    }
}
