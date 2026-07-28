<?php

namespace App\Services\Notifications;

use App\Models\NotificationChannel;
use App\Models\NotificationLog;
use App\Models\NotificationStatus;
use App\Models\NotificationTemplate;
use App\Models\User;
use Illuminate\Support\Facades\Log;

/**
 * Requirement #11: "upon registration or after any key operation, a
 * relevant email should be sent to the user, and to the admin ... the
 * application should be able to send short message to the telephone of
 * the user as feedback."
 *
 * Every module dispatches notifications the same way:
 *
 *   app(NotificationService::class)->send(
 *       eventCode: 'member_application_submitted',
 *       user: $member->user,
 *       placeholders: ['full_name' => $member->user->full_name],
 *   );
 *
 * The service looks up the DB-driven template for the user's preferred
 * language + each active channel, fills placeholders, sends via the right
 * provider, and logs the outcome to `notification_logs` (used by the
 * Bundle 8 admin "notification history" screen).
 */
class NotificationService
{
    public function __construct(
        private readonly BrevoEmailChannel $emailChannel,
        private readonly AfricasTalkingSmsChannel $smsChannel,
    ) {
    }

    public function send(string $eventCode, User $user, array $placeholders = [], ?array $onlyChannels = null): void
    {
        $languageCode = $user->preferredLanguage?->code ?? 'en';

        $channels = NotificationChannel::where('is_active', true)
            ->when($onlyChannels, fn ($q) => $q->whereIn('code', $onlyChannels))
            ->get();

        foreach ($channels as $channel) {
            $recipient = match ($channel->code) {
                'email' => $user->email,
                'sms' => $user->phone,
                default => null,
            };

            if (! $recipient) {
                continue; // e.g. user has no email — skip email channel silently
            }

            $template = NotificationTemplate::where('event_code', $eventCode)
                ->where('notification_channel_id', $channel->id)
                ->whereHas('language', fn ($q) => $q->where('code', $languageCode))
                ->where('is_active', true)
                ->first()
                ?? NotificationTemplate::where('event_code', $eventCode)
                    ->where('notification_channel_id', $channel->id)
                    ->whereHas('language', fn ($q) => $q->where('code', 'en'))
                    ->where('is_active', true)
                    ->first();

            if (! $template) {
                Log::warning("No notification template for event={$eventCode} channel={$channel->code}");
                continue;
            }

            $subject = $this->fill($template->subject, $placeholders);
            $body = $this->fill($template->body, $placeholders);

            $result = match ($channel->code) {
                'email' => $this->emailChannel->send($recipient, $subject, $body),
                'sms' => $this->smsChannel->send($recipient, null, $body),
                default => ['success' => false, 'provider_reference' => null, 'error' => 'Unsupported channel'],
            };

            NotificationLog::create([
                'user_id' => $user->id,
                'notification_channel_id' => $channel->id,
                'event_code' => $eventCode,
                'recipient' => $recipient,
                'subject' => $subject,
                'body' => $body,
                'status_id' => NotificationStatus::where('code', $result['success'] ? 'sent' : 'failed')->value('id'),
                'provider' => $channel->code === 'email' ? 'brevo' : 'africastalking',
                'provider_reference' => $result['provider_reference'],
                'error_message' => $result['error'],
                'sent_at' => $result['success'] ? now() : null,
            ]);
        }
    }

    private function fill(?string $template, array $placeholders): ?string
    {
        if ($template === null) {
            return null;
        }
        foreach ($placeholders as $key => $value) {
            $template = str_replace('{{'.$key.'}}', (string) $value, $template);
        }
        return $template;
    }
}
