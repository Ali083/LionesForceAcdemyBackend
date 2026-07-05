<?php

namespace App\Jobs;

use App\Models\CustomNotification;
use App\Services\PushNotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendPushNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        protected string $title,
        protected string $messageBody,
        protected array $meta = []
    ) {
    }

    public function handle(PushNotificationService $pushNotifications): void
    {
        $pushNotifications->broadcast($this->title, $this->messageBody, array_merge(
            ['type' => CustomNotification::PUBLIC],
            $this->meta
        ));
    }
}
