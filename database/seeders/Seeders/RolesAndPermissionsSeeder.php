<?php

namespace Database\Seeders\Seeders;

use App\Constants\PermissionConstants;
use App\Models\Spatie\Permission;
use App\Models\Spatie\Role;
use Illuminate\Database\Seeder;
use Modules\Auth\Enums\Platform;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();
        $roles = config('static-data.rolesandpermissions.roles');
        foreach ($roles as $role) {
            Role::updateOrCreate([
                'name' => $role['name'],
                'guard_name' => 'api',
                'platform' => Platform::UHUB->value,
            ], [
                'name' => $role['name'],
                'guard_name' => 'api',
                'platform' => Platform::UHUB->value,
            ]);
        }

        $permissions = config('static-data.rolesandpermissions.permissions');
        foreach ($permissions as $module => $modulePermissions) {
            foreach ($modulePermissions as $permission) {
                Permission::updateOrCreate(
                    [
                        'name' => $permission['name'],
                        'guard_name' => 'api',
                        'platform' => Platform::UHUB->value,
                    ],
                    [
                        'name' => $permission['name'],
                        'guard_name' => 'api',
                        'platform' => Platform::UHUB->value,
                        'module' => $module,
                        'label' => $permission['label'],
                        'feature' => $permission['feature'],
                    ]);
            }

        }

        foreach (PermissionConstants::ROLES_AND_PERMISSIONS as $role => $permission) {
            $currentRole = Role::whereName($role)->first();
            $currentRole->givePermissionTo($permission);
        }
    }
}
