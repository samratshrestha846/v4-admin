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
        Schema::create('credit_accounts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_id')->constrained('customers');
            $table->string('token')->unique();
            $table->timestamp('token_expires_at');
            $table->string('short_url');
            $table->tinyInteger('status');
            $table->string('authorized_representative_name')->nullable();
            $table->string('signature_file_path')->nullable();
            $table->string('legal_entity_name')->nullable();
            $table->string('trading_name')->nullable();
            $table->string('abn')->nullable();
            $table->string('acn')->nullable();
            $table->string('business_structure')->nullable();
            $table->year('year_of_inception')->nullable();
            $table->text('business_address')->nullable();
            $table->text('billing_address')->nullable();
            $table->date('date_of_submission')->nullable();
            $table->unsignedInteger('approved_by_id')->nullable();
            $table->timestamp('approved_at')->nullable();

            $table->foreign('approved_by_id')->references('id')->on('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('credit_accounts');
    }
};
