<?php

namespace App\Services\Notifications;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Sends transactional email via Brevo's (formerly Sendinblue) REST API.
 * Free tier: 300 emails/day, no credit card required — chosen per
 * requirement #11 ("a free of charge solution is the most welcome").
 *
 * API docs: https://developers.brevo.com/reference/sendtransacemail
 */
class BrevoEmailChannel implements NotificationChannelInterface
{
    public function send(string $recipient, ?string $subject, string $body): array
    {
        $apiKey = config('services.brevo.api_key');

        if (! $apiKey) {
            Log::warning('Brevo API key not configured; email not sent.', ['recipient' => $recipient]);
            return ['success' => false, 'provider_reference' => null, 'error' => 'Brevo API key not configured'];
        }

        $response = Http::withHeaders([
            'api-key' => $apiKey,
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ])->post('https://api.brevo.com/v3/smtp/email', [
            'sender' => [
                'name' => config('app.name'),
                'email' => config('mail.from.address'),
            ],
            'to' => [['email' => $recipient]],
            'subject' => $subject ?? config('app.name'),
            'htmlContent' => $body,
        ]);

        if ($response->successful()) {
            return [
                'success' => true,
                'provider_reference' => $response->json('messageId'),
                'error' => null,
            ];
        }

        return [
            'success' => false,
            'provider_reference' => null,
            'error' => $response->body(),
        ];
    }
}
