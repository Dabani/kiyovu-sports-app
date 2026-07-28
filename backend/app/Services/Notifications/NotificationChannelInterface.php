<?php

namespace App\Services\Notifications;

interface NotificationChannelInterface
{
    /**
     * @return array{success: bool, provider_reference: ?string, error: ?string}
     */
    public function send(string $recipient, ?string $subject, string $body): array;
}
