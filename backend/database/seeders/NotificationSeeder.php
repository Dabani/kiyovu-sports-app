<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\NotificationChannel;
use App\Models\NotificationStatus;
use App\Models\NotificationTemplate;
use Illuminate\Database\Seeder;

class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['code' => 'email', 'name_en' => 'Email'],
            ['code' => 'sms', 'name_en' => 'SMS'],
        ] as $channel) {
            NotificationChannel::updateOrCreate(['code' => $channel['code']], $channel);
        }

        foreach ([
            ['code' => 'queued', 'name_en' => 'Queued'],
            ['code' => 'sent', 'name_en' => 'Sent'],
            ['code' => 'delivered', 'name_en' => 'Delivered'],
            ['code' => 'failed', 'name_en' => 'Failed'],
        ] as $status) {
            NotificationStatus::updateOrCreate(['code' => $status['code']], $status);
        }

        $english = Language::where('code', 'en')->firstOrFail();
        $emailChannel = NotificationChannel::where('code', 'email')->firstOrFail();
        $smsChannel = NotificationChannel::where('code', 'sms')->firstOrFail();

        $templates = [
            [
                'event_code' => 'user_registered_welcome',
                'notification_channel_id' => $emailChannel->id,
                'subject' => 'Welcome to Kiyovu Sports',
                'body' => '<p>Dear {{full_name}},</p><p>Your Kiyovu Sports account has been created and is pending verification. '
                    .'You will be notified once it is activated.</p><p>Kiyovu Sports — Agrée en 1964</p>',
            ],
            [
                'event_code' => 'user_registered_welcome',
                'notification_channel_id' => $smsChannel->id,
                'subject' => null,
                'body' => 'Kiyovu Sports: welcome {{full_name}}! Your account is pending verification.',
            ],
            [
                'event_code' => 'admin_new_user_registered',
                'notification_channel_id' => $emailChannel->id,
                'subject' => 'New user registration — Kiyovu Sports',
                'body' => '<p>Dear {{full_name}},</p><p>A new user has registered: {{new_user_full_name}} '
                    .'({{new_user_phone}}). Please review and activate the account.</p>',
            ],
            [
                'event_code' => 'admin_new_user_registered',
                'notification_channel_id' => $smsChannel->id,
                'subject' => null,
                'body' => 'Kiyovu Sports: new registration - {{new_user_full_name}} ({{new_user_phone}}). Please review.',
            ],
        ];

        foreach ($templates as $template) {
            NotificationTemplate::updateOrCreate(
                [
                    'event_code' => $template['event_code'],
                    'notification_channel_id' => $template['notification_channel_id'],
                    'language_id' => $english->id,
                ],
                [
                    'subject' => $template['subject'],
                    'body' => $template['body'],
                    'is_active' => true,
                ]
            );
        }
    }
}
