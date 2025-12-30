<?php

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
        Schema::connection(DatabaseConnection::AUTH_DB->value)->table('permissions', function (Blueprint $table) {
            $table->string('feature')->after('module')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection(DatabaseConnection::AUTH_DB->value)->table('permissions', function (Blueprint $table) {
            $table->dropColumn('feature');
        });
    }
};
