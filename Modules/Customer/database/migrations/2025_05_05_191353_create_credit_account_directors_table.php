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
        Schema::create('credit_account_directors', function (Blueprint $table) {
            $table->id();

            $table->foreignId('credit_account_id')->constrained('credit_accounts');
            $table->string('name');
            $table->date('date_of_birth');
            $table->string('driving_license_number');
            $table->string('position');
            $table->string('registered_address');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('credit_account_directors');
    }
};
