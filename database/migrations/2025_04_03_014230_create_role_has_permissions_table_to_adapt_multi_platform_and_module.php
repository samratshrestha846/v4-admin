<?php

use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::connection(DatabaseConnection::AUTH_DB->value)->hasTable('role_has_permissions')) {
            Schema::connection(DatabaseConnection::AUTH_DB->value)->create('role_has_permissions', function (Blueprint $table) {
                $table->unsignedBigInteger('role_id');
                $table->unsignedBigInteger('permission_id');
                $table->foreign('role_id')->references('id')->on(DBTables::ROLES);
                $table->foreign('permission_id')->references('id')->on(DBTables::PERMISSIONS);
            });

            $rolePermissions = DB::connection(DatabaseConnection::MYSQL->value)->table('role_has_permissions')->get();
            foreach ($rolePermissions as $permission) {
                DB::connection(DatabaseConnection::AUTH_DB->value)->table(
                    'role_has_permissions'
                )->insert(['permission_id' => $permission->permission_id, 'role_id' => $permission->role_id]);
            }

        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection(DatabaseConnection::AUTH_DB->value)->dropIfExists('role_has_permissions');
    }
};
