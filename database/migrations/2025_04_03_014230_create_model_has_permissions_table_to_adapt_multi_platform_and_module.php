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
        if (! Schema::connection(DatabaseConnection::AUTH_DB->value)->hasTable('model_has_permissions')) {
            Schema::connection(DatabaseConnection::AUTH_DB->value)->create('model_has_permissions', function (Blueprint $table) {
                $table->unsignedBigInteger('permission_id');
                $table->morphs('model');
                $table->foreign('permission_id')->on(DBTables::PERMISSIONS)->references('id')->cascadeOnDelete();
            });

            $permissions = DB::connection(DatabaseConnection::MYSQL->value)->table('model_has_permissions')->get();
            foreach ($permissions as $modelPermission) {
                DB::connection(DatabaseConnection::AUTH_DB->value)->table(
                    'model_has_permissions'
                )->insert(['permission_id' => $modelPermission->permission_id, 'model_type' => $modelPermission->model_type, 'model_id' => $modelPermission->model_id]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection(DatabaseConnection::AUTH_DB->value)->dropIfExists('model_has_permissions');
    }
};
