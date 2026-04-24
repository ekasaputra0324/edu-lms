<?php

namespace App\Services;

use App\Models\DeviceToken;
use App\Models\Notification as NotificationModel;
use App\Models\User;
use Google\Auth\Credentials\ServiceAccountCredentials;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FcmService
{
    private ?string $accessToken = null;

    private function getAccessToken(): string
    {
        if ($this->accessToken) {
            return $this->accessToken;
        }

        $serviceAccountPath = storage_path('app/firebase/service-account.json');

        if (!file_exists($serviceAccountPath)) {
            throw new \RuntimeException('Firebase service account JSON not found');
        }

        $credentials = new ServiceAccountCredentials(
            'https://www.googleapis.com/auth/firebase.messaging',
            json_decode(file_get_contents($serviceAccountPath), true)
        );

        $token = $credentials->fetchAuthToken();
        $this->accessToken = $token['access_token'];

        return $this->accessToken;
    }

    private function getProjectId(): string
    {
        $serviceAccountPath = storage_path('app/firebase/service-account.json');
        $config = json_decode(file_get_contents($serviceAccountPath), true);
        return $config['project_id'];
    }

    public function sendToUser(User $user, string $title, string $body, array $data = []): void
    {
        $tokens = DeviceToken::where('user_id', $user->id)->pluck('token');

        foreach ($tokens as $token) {
            $this->sendToToken($token, $title, $body, $data);
        }
    }

    public function sendToAll(string $title, string $body, array $data = []): void
    {
        $tokens = DeviceToken::pluck('token')->unique();

        foreach ($tokens as $token) {
            $this->sendToToken($token, $title, $body, $data);
        }
    }

    private function sendToToken(string $token, string $title, string $body, array $data = []): void
    {
        try {
            $accessToken = $this->getAccessToken();
            $projectId = $this->getProjectId();

            $payload = [
                'message' => [
                    'token' => $token,
                    'notification' => [
                        'title' => $title,
                        'body' => $body,
                    ],
                ],
            ];

            if (!empty($data)) {
                $payload['message']['data'] = array_map('strval', $data);
            }

            $response = Http::withToken($accessToken)
                ->post("https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send", $payload);

            if ($response->failed()) {
                Log::warning('FCM send failed', [
                    'token' => substr($token, 0, 20) . '...',
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                // Remove invalid token
                if ($response->status() === 404 || str_contains($response->body(), 'UNREGISTERED')) {
                    DeviceToken::where('token', $token)->delete();
                }
            }
        } catch (\Exception $e) {
            Log::error('FCM send error: ' . $e->getMessage());
        }
    }

    public function createNotification(?int $userId, string $title, string $body, string $type = 'info', ?array $data = null): NotificationModel
    {
        return NotificationModel::create([
            'user_id' => $userId,
            'title' => $title,
            'body' => $body,
            'type' => $type,
            'data' => $data,
        ]);
    }

    public function notifyUser(User $user, string $title, string $body, string $type = 'info', ?array $data = null): void
    {
        $this->createNotification($user->id, $title, $body, $type, $data);
        $this->sendToUser($user, $title, $body, $data ?? []);
    }

    public function broadcast(string $title, string $body, string $type = 'info', ?array $data = null): void
    {
        $this->createNotification(null, $title, $body, $type, $data);
        $this->sendToAll($title, $body, $data ?? []);
    }
}
