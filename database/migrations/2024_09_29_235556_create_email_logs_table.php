<?php

use App\Constants\DBTables;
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
        Schema::create(DBTables::EMAIL_LOGS, function (Blueprint $table) {
            $table->id();
            $table->string('recipient');
            $table->string('subject')->nullable();
            $table->boolean('is_sent')->default(false);
            $table->string('status');
            $table->string('error_message')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(DBTables::EMAIL_LOGS);
    }
};
