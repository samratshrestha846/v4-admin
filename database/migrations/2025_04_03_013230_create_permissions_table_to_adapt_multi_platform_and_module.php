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
        if (! Schema::connection(DatabaseConnection::AUTH_DB->value)->hasTable(DBTables::PERMISSIONS)) {
            Schema::connection(DatabaseConnection::AUTH_DB->value)->create(DBTables::PERMISSIONS, function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('label')->nullable();
                $table->string('guard_name');
                $table->string('platform')->nullable();
                $table->string('module')->nullable();
                $table->timestamps();
                $table->unique(['name', 'guard_name', 'platform']);
            });

            $permissions = DB::connection(DatabaseConnection::MYSQL->value)->table(DBTables::PERMISSIONS)->get();
            foreach ($permissions as $permission) {
                DB::connection(DatabaseConnection::AUTH_DB->value)->table(
                    DBTables::PERMISSIONS
                )->insert(['id' => $permission->id, 'name' => $permission->name, 'guard_name' => $permission->guard_name, 'platform' => \Modules\Auth\Enums\Platform::UHUB->value]);
            }
        } else {
            Schema::connection(DatabaseConnection::AUTH_DB->value)->table(DBTables::PERMISSIONS, function (Blueprint $table) {
                $table->string('platform')->nullable();
                $table->string('module')->nullable();
                $table->unique(['name', 'guard_name', 'platform']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection(DatabaseConnection::AUTH_DB->value)->dropIfExists(DBTables::PERMISSIONS);
    }
};
