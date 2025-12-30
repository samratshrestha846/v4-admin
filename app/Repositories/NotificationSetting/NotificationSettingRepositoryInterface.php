<?php

namespace App\Repositories\NotificationSetting;

use App\Repositories\BaseDBRepositoryInterface;

interface NotificationSettingRepositoryInterface extends BaseDBRepositoryInterface
{
    public function updateNotification(array $attributes);
}
