<?php

namespace App\Listeners;

use App\Events\UserRegistered;
use App\Models\BaseRole;
use App\Models\User;
use App\Services\Notifications\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;

/**
 * Requirement #11: "upon registration ... a relevant email should be sent
 * to the user, and to the admin". This listener is queued so registration
 * itself is never slowed down by an email/SMS provider being slow.
 */
class SendUserRegisteredNotifications implements ShouldQueue
{
    public function __construct(private readonly NotificationService $notifications)
    {
    }

    public function handle(UserRegistered $event): void
    {
        $user = $event->user;

        // 1. Welcome notification to the new user (email + SMS if available)
        $this->notifications->send(
            eventCode: 'user_registered_welcome',
            user: $user,
            placeholders: ['full_name' => $user->full_name],
        );

        // 2. Alert to every Super Admin
        $superAdminRoleId = BaseRole::where('code', 'super_admin')->value('id');
        $admins = User::where('base_role_id', $superAdminRoleId)->get();

        foreach ($admins as $admin) {
            $this->notifications->send(
                eventCode: 'admin_new_user_registered',
                user: $admin,
                placeholders: [
                    'full_name' => $admin->full_name,
                    'new_user_full_name' => $user->full_name,
                    'new_user_phone' => $user->phone,
                ],
            );
        }
    }
}
