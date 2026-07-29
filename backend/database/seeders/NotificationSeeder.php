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
            [
                'event_code' => 'membership_application_approved',
                'notification_channel_id' => $emailChannel->id,
                'subject' => 'Your Kiyovu Sports membership application has been approved',
                'body' => '<p>Dear {{full_name}},</p><p>Congratulations — your membership application has been approved. '
                    .'Your membership number is <strong>{{membership_number}}</strong>.</p>',
            ],
            [
                'event_code' => 'membership_application_approved',
                'notification_channel_id' => $smsChannel->id,
                'subject' => null,
                'body' => 'Kiyovu Sports: congratulations {{full_name}}, your membership {{membership_number}} is approved.',
            ],
            [
                'event_code' => 'membership_application_rejected',
                'notification_channel_id' => $emailChannel->id,
                'subject' => 'Update on your Kiyovu Sports membership application',
                'body' => '<p>Dear {{full_name}},</p><p>After review, your membership application was not approved at this time. '
                    .'Please contact the Club Secretary for details.</p>',
            ],
            [
                'event_code' => 'membership_application_rejected',
                'notification_channel_id' => $smsChannel->id,
                'subject' => null,
                'body' => 'Kiyovu Sports: your membership application was not approved. Contact the Club Secretary for details.',
            ],
            [
                'event_code' => 'honorary_membership_conferred',
                'notification_channel_id' => $emailChannel->id,
                'subject' => 'Honorary Membership — Kiyovu Sports',
                'body' => '<p>Dear {{full_name}},</p><p>It is our honor to confer Honorary Membership of Kiyovu Sports upon you '
                    .'in recognition of your contribution.</p>',
            ],
            [
                'event_code' => 'honorary_membership_conferred',
                'notification_channel_id' => $smsChannel->id,
                'subject' => null,
                'body' => 'Kiyovu Sports: congratulations {{full_name}}, you have been conferred Honorary Membership.',
            ],
            [
                'event_code' => 'cro_case_decided',
                'notification_channel_id' => $emailChannel->id,
                'subject' => 'Decision issued — Case {{case_number}}',
                'body' => '<p>Dear {{full_name}},</p><p>A decision has been issued on case {{case_number}} by the Conflict '
                    .'Resolution Organ. Please log in to view the details.</p>',
            ],
            [
                'event_code' => 'cro_case_decided',
                'notification_channel_id' => $smsChannel->id,
                'subject' => null,
                'body' => 'Kiyovu Sports: a decision has been issued on case {{case_number}}. Please log in for details.',
            ],
            [
                'event_code' => 'election_won',
                'notification_channel_id' => $emailChannel->id,
                'subject' => 'Election results — Kiyovu Sports',
                'body' => '<p>Dear {{full_name}},</p><p>Congratulations — you have been elected to the position of '
                    .'{{position_title}}.</p>',
            ],
            [
                'event_code' => 'election_won',
                'notification_channel_id' => $smsChannel->id,
                'subject' => null,
                'body' => 'Kiyovu Sports: congratulations {{full_name}}, you have been elected {{position_title}}.',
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
