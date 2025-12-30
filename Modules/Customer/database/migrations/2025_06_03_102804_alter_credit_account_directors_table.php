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
        Schema::table('credit_account_directors', function (Blueprint $table) {
            $table->string('name')->nullable()->change();
            $table->date('date_of_birth')->nullable()->change();
            $table->string('driving_license_number')->nullable()->change();
            $table->string('position')->nullable()->change();
            $table->string('registered_address')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('credit_account_directors', function (Blueprint $table) {
            $table->string('name')->nullable(false)->change();
            $table->date('date_of_birth')->nullable(false)->change();
            $table->string('driving_license_number')->nullable(false)->change();
            $table->string('position')->nullable(false)->change();
            $table->string('registered_address')->nullable(false)->change();
        });
    }
};
