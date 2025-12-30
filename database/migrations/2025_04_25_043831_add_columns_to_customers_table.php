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
        return DatabaseConnection::AUTH_DB->value;
    }

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table(DBTables::CUSTOMERS, function (Blueprint $table) {
            $table->string('trading_name')->nullable()->before('is_active');
            $table->string('abn')->nullable()->after('trading_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table(DBTables::CUSTOMERS, function (Blueprint $table) {
            $table->dropColumn(['trading_name', 'abn']);
        });
    }
};
