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
        Schema::connection(DatabaseConnection::AUTH_DB->value)->table(DBTables::CUSTOMERS, function (Blueprint $table) {
            $table->dropForeign(sprintf('%s_referrer_id_foreign', DBTables::CUSTOMERS));
            $table->dropIndex(sprintf('%s_referrer_id_foreign', DBTables::CUSTOMERS));
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection(DatabaseConnection::AUTH_DB->value)->table(DBTables::CUSTOMERS, function (Blueprint $table) {
            $table->foreign('referrer_id')->references('id')->on(DBTables::CUSTOMERS);
        });
    }
};
