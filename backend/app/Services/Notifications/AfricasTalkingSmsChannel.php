<?php

namespace App\Services\Notifications;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Sends SMS via Africa's Talking — chosen for Rwanda/East-Africa network
 * coverage and a free sandbox tier for development. Production requires a
 * paid top-up per SMS (there is no "unlimited free" SMS provider), but the
 * sandbox lets the whole application be built and tested at zero cost.
 *
 * API docs: https://developers.africastalking.com/docs/sms/sending
 */
class AfricasTalkingSmsChannel implements NotificationChannelInterface
{
    public function send(string $recipient, ?string $subject, string $body): array
    {
        $username = config('services.africastalking.username');
        $apiKey = config('services.africastalking.api_key');

        if (! $username || ! $apiKey) {
            Log::warning('Africa\'s Talking credentials not configured; SMS not sent.', ['recipient' => $recipient]);
            return ['success' => false, 'provider_reference' => null, 'error' => "Africa's Talking credentials not configured"];
        }

        $baseUrl = $username === 'sandbox'
            ? 'https://api.sandbox.africastalking.com/version1/messaging'
            : 'https://api.africastalking.com/version1/messaging';

        $response = Http::asForm()->withHeaders([
            'apiKey' => $apiKey,
            'Accept' => 'application/json',
        ])->post($baseUrl, [
            'username' => $username,
            'to' => $recipient,
            'message' => $body,
            'from' => config('services.africastalking.sender_id'),
        ]);

        if ($response->successful()) {
            $recipients = $response->json('SMSMessageData.Recipients', []);
            $first = $recipients[0] ?? null;

            if ($first && ($first['status'] ?? '') === 'Success') {
                return ['success' => true, 'provider_reference' => $first['messageId'] ?? null, 'error' => null];
            }

            return ['success' => false, 'provider_reference' => null, 'error' => $first['status'] ?? 'Unknown SMS failure'];
        }

        return ['success' => false, 'provider_reference' => null, 'error' => $response->body()];
    }
}
