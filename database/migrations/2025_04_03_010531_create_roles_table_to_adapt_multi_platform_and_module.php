<?php

use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::connection(DatabaseConnection::AUTH_DB->value)->hasTable(DBTables::ROLES)) {
            Schema::connection(DatabaseConnection::AUTH_DB->value)->create(
                DBTables::ROLES,
                function (Blueprint $table) {
                    $table->id();
                    $table->string('name');
                    $table->string('guard_name');
                    $table->string('platform')->nullable();
                    $table->timestamps();
                    $table->unique(['name', 'guard_name', 'platform']);
                }
            );

            $roles = DB::connection(DatabaseConnection::MYSQL->value)->table('roles')->get();
            foreach ($roles as $role) {
                DB::connection(DatabaseConnection::AUTH_DB->value)->table(
                    DBTables::ROLES
                )->insert(['id' => $role->id, 'name' => $role->name, 'guard_name' => $role->guard_name, 'platform' => \Modules\Auth\Enums\Platform::UHUB->value]);
            }
        } else {
            Schema::connection(DatabaseConnection::AUTH_DB->value)->table(
                DBTables::ROLES,
                function (Blueprint $table) {
                    $table->string('platform')->nullable();
                    $table->unique(['name', 'guard_name', 'platform']);
                }
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection(DatabaseConnection::AUTH_DB->value)->dropIfExists(DBTables::ROLES);
    }
};
