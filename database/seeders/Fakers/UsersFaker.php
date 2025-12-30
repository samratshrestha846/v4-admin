<?php

namespace Database\Seeders\Fakers;

use Illuminate\Database\Seeder;
use Modules\Auth\Models\User;
use Random\RandomException;

/**
 * @UsersFaker
 */
class UsersFaker extends Seeder
{
    /**
     * @throws RandomException
     */
    public function run(): void
    {
        dd(User::factory()->count(1));
        $users = User::count();
        if ($users < 3) {
            User::factory()->count(random_int(25, 50))
                ->create();
        }
    }
}
