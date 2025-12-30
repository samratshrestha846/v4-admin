<?php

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
        Schema::table('email_logs', function (Blueprint $table) {
            $table->unsignedBigInteger('recipient_id')->nullable()->after('id');
            $table->string('recipient_type')->nullable()->after('recipient_id');
            $table->string('type')->nullable()->after('error_message');
            $table->unsignedInteger('attempt')->default(0)->after('type');
            $table->renameColumn('user_snapshot', 'sender_snapshot');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('email_logs', function (Blueprint $table) {
            $table->dropColumn(['recipient_id', 'recipient_type', 'type', 'attempt']);
            $table->renameColumn('sender_snapshot', 'user_snapshot');
        });
    }
};
