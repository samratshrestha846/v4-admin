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
        Schema::connection(DatabaseConnection::AUTH_DB->value)->table(DBTables::USERS,
            function (Blueprint $table) {
                $table->json('platforms')->after('password')->nullable();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection(DatabaseConnection::AUTH_DB->value)->table(DBTables::USERS,
            function (Blueprint $table) {
                $table->dropColumn('platforms');
            });
    }
};
