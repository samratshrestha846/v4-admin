<?php

use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function getConnection(): string
    {
        return DatabaseConnection::MYSQL->value;
    }

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table(DBTables::EMAIL_LOGS, function (Blueprint $table) {
            $table->json('user_snapshot')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table(DBTables::EMAIL_LOGS, function (Blueprint $table) {
            $table->dropColumn('user_snapshot');
        });
    }
};
