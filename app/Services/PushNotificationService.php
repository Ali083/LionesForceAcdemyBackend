<?php

namespace App\Services;

use App\Models\CustomNotification;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Contract\Messaging;
use Kreait\Firebase\Exception\Messaging\NotFound;
use Kreait\Firebase\Messaging\CloudMessage;

class PushNotificationService
{
    public function __construct(private Messaging $messaging)
    {
    }

    public function sendToUser(User $user, string $title, string $body, array $meta = []): void
    {
        if (empty($user->device_token)) {
            return;
        }

        try {
            $this->deliver($user->device_token, $title, $body);
            $this->storeNotification($user->id, $title, $body, $meta);
        } catch (NotFound $e) {
            Log::error("Invalid FCM token for user {$user->id}: {$e->getMessage()}");
            $user->update(['device_token' => null]);
        } catch (\Throwable $e) {
            Log::error("Push notification failed for user {$user->id}: {$e->getMessage()}");
        }
    }

    public function broadcast(string $title, string $body, array $meta = []): void
    {
        $tokens = User::whereNotNull('device_token')->pluck('device_token');

        foreach ($tokens as $token) {
            if (empty($token) || ! is_string($token)) {
                continue;
            }

            try {
                $this->deliver($token, $title, $body);
            } catch (NotFound $e) {
                Log::error("Invalid FCM token {$token}: {$e->getMessage()}");
                User::where('device_token', $token)->update(['device_token' => null]);
            } catch (\Throwable $e) {
                Log::error("Push notification failed for token {$token}: {$e->getMessage()}");
            }
        }

        $this->storeNotification(null, $title, $body, $meta);
    }

    private function deliver(string $token, string $title, string $body): void
    {
        $this->messaging->send(CloudMessage::fromArray([
            'token' => $token,
            'notification' => [
                'title' => $title,
                'body' => $body,
            ],
        ]));
    }

    private function storeNotification(?int $userId, string $title, string $body, array $meta = []): void
    {
        CustomNotification::create([
            'user_id' => $userId,
            'banner_id' => $meta['banner_id'] ?? null,
            'type' => $meta['type'] ?? CustomNotification::PRIVATE,
            'message' => json_encode([
                'title' => $title,
                'body' => $body,
            ]),
        ]);
    }
}
