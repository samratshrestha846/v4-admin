<?php

namespace Database\Seeders\Seeders;

use App\Constants\RoleConstants;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Modules\Auth\Models\User;

/**
 * @UserSeeder
 */
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'first_name' => 'DIT Admin',
                'email' => 'admin@admin.com',
                'password' => Hash::make('admin123'),
                'status' => 1,
            ],
            // [
            //     'first_name' => 'Customer',
            //     'email' => 'customer@customer.com', // used in site faker
            //     'password' => Hash::make('customer123'),
            //     'status' => 1
            // ]
        ];
        $superAdmin = RoleConstants::ROLE_SUPER_ADMIN;
        foreach ($users as $user) {
            $createUser = User::firstOrCreate(
                ['email' => $user['email']],
                $user
            );
            if ($createUser) {
                $createUser->assignRole($superAdmin);
            }
        }
    }
}
