<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Services\FcmService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::whereNull('user_id')
            ->latest()
            ->paginate(20);

        return view('admin.notifications.index', compact('notifications'));
    }

    public function create()
    {
        return view('admin.notifications.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'type' => 'required|in:info,promo,transaction,course',
        ]);

        $fcmService = new FcmService();
        $fcmService->broadcast(
            $request->title,
            $request->body,
            $request->type,
        );

        activity('admin')
            ->causedBy(Auth::user())
            ->withProperties(['title' => $request->title, 'type' => $request->type])
            ->event('broadcast')
            ->log("Broadcast notification: \"{$request->title}\"");

        return redirect('/admin/notifications')->with('success', 'Notifikasi berhasil dikirim ke semua pengguna');
    }
}
