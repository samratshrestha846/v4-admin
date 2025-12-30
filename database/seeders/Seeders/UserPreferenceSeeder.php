<?php

namespace Database\Seeders\Seeders;

use Illuminate\Database\Seeder;
use Modules\Auth\Models\User;

/**
 * @UserPreferenceSeeder
 */
class UserPreferenceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaultPreferences = [
            [
                'key' => 'mfa',
                'value' => 'disabled',
            ],
        ];

        $users = User::query()->with('preferences')->get();

        $users->each(function ($user) use ($defaultPreferences) {
            collect($defaultPreferences)->each(function ($defaultPreference) use ($user) {
                $user->preferences()->where('key', $defaultPreference['key'])->doesntExist() &&
                $user->preferences()->create($defaultPreference);
            });
        });
    }
}
