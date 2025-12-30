<?php

namespace Database\Seeders\Fakers;

use App\Models\NotificationSetting;
use Illuminate\Database\Seeder;
use Modules\Auth\Models\User;

class NotificationSettingFaker extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $users = User::all();

        foreach ($users as $user) {
            NotificationSetting::firstOrcreate([
                'user_id' => $user->id,
                'type' => NotificationSetting::NOTIFICATION_SETTING_TYPE_ALARM,
                'preference' => ['email'],
                'is_turned_on' => false,
            ]);
        }
    }
}
