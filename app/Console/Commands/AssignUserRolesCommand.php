<?php

namespace App\Console\Commands;

use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Modules\Auth\Models\User;
use Spatie\Permission\Models\Role;

class AssignUserRolesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:roles';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Assign Roles to Users.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(): void
    {
        try {
            DB::transaction(function () {
                foreach (config('static-data.users_roles') as $userRole) {
                    $user = User::where('email', $userRole['email'])->first();
                    if ($user) {
                        $role = Role::findByName($userRole['role'], 'api');
                        $user->assignRole($role);
                    }
                }
            });
            $this->info('User Roles have been assigned Successfully.');
        } catch (Exception $e) {
            $this->warn('An error occurred while assigning user roles. Changes have been rolled back.');
            echo 'Error Message: '.$e->getMessage();
        }
    }
}
