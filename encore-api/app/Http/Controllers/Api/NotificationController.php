<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DeviceToken;
use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        return $this->handleTryCatch(function () use ($request) {
            $user = auth('api')->user();

            $notifications = Notification::forUser($user->id)
                ->latest()
                ->paginate($request->get('per_page', 20));

            return $this->successResponse($notifications);
        });
    }

    public function markRead($id): JsonResponse
    {
        return $this->handleTryCatch(function () use ($id) {
            $user = auth('api')->user();

            $notification = Notification::forUser($user->id)->findOrFail($id);
            $notification->update(['read_at' => now()]);

            return $this->successResponse(null, 'Notifikasi ditandai telah dibaca');
        });
    }

    public function markAllRead(): JsonResponse
    {
        return $this->handleTryCatch(function () {
            $user = auth('api')->user();

            Notification::forUser($user->id)
                ->unread()
                ->update(['read_at' => now()]);

            return $this->successResponse(null, 'Semua notifikasi ditandai telah dibaca');
        });
    }

    public function unreadCount(): JsonResponse
    {
        return $this->handleTryCatch(function () {
            $user = auth('api')->user();

            $count = Notification::forUser($user->id)->unread()->count();

            return $this->successResponse(['count' => $count]);
        });
    }

    public function registerDevice(Request $request): JsonResponse
    {
        return $this->handleTryCatch(function () use ($request) {
            $request->validate([
                'token' => 'required|string',
                'platform' => 'required|in:android,ios',
            ]);

            $user = auth('api')->user();

            DeviceToken::updateOrCreate(
                ['token' => $request->token],
                [
                    'user_id' => $user->id,
                    'platform' => $request->platform,
                ]
            );

            return $this->successResponse(null, 'Device token registered');
        });
    }
}
