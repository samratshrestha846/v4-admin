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
        if (! Schema::connection(DatabaseConnection::AUTH_DB->value)->hasTable('model_has_roles')) {
            Schema::connection(DatabaseConnection::AUTH_DB->value)->create('model_has_roles', function (Blueprint $table) {
                $table->unsignedBigInteger('role_id');
                $table->morphs('model');
                $table->foreign('role_id')->references('id')->on(DBTables::ROLES);
            });

            $modelRoles = DB::connection(DatabaseConnection::MYSQL->value)->table('model_has_roles')->get();
            foreach ($modelRoles as $role) {
                DB::connection(DatabaseConnection::AUTH_DB->value)->table(
                    'model_has_roles'
                )->insert(['model_type' => $role->model_type, 'model_id' => $role->model_id, 'role_id' => $role->role_id]);
            }

        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('model_has_roles');
    }
};
