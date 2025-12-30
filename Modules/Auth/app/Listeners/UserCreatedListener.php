<?php

declare(strict_types=1);

namespace Modules\Auth\Listeners;

use App\Models\NotificationSetting;
use Modules\Auth\Events\UserCreated;
use Modules\Auth\Models\User;

class UserCreatedListener
{
    /**
     * Create the event listener.
     */
    public function __construct() {}

    /**
     * Handle the event.
     */
    public function handle(UserCreated $event): void
    {
        $user = $event->getUser();
        $roleIds = $event->getRoleIds();

        activity_log('user', $user->id, 'create', $user);

        $this->addDefaultNotificationSettings($user);

        $user->assignRole($roleIds);
    }

    protected function addDefaultNotificationSettings(User $user): void
    {
        NotificationSetting::query()
            ->create([
                'user_id' => $user->id,
                'type' => NotificationSetting::NOTIFICATION_SETTING_TYPE_ALARM,
                'preference' => ['email'],
                'is_turned_on' => false,
            ]);
    }
}
