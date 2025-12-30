<?php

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
        Schema::table('credit_accounts', function (Blueprint $table) {
            $table->boolean('is_this_a_trust')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('credit_accounts', function (Blueprint $table) {
            $table->dropColumn('is_this_a_trust');
        });
    }
};
