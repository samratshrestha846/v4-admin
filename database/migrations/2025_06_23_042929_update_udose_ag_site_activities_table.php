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
        Schema::table(DBTables::UDOSE_AG_SITE_ACTIVITIES, function (Blueprint $table) {
            $table->unsignedBigInteger('udose_ag_session_command_id')->after('status')->nullable()->comment('UDose AG Session Command ID');
            $table->unsignedBigInteger('message_id')->after('udose_ag_session_command_id')->nullable()->comment('Message id returned by the skywave server');
            $table->foreign('udose_ag_session_command_id')->references('id')->on(DBTables::UDOSE_AG_SESSION_COMMANDS)->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table(DBTables::UDOSE_AG_SITE_ACTIVITIES, function (Blueprint $table) {
            $table->dropForeign(['udose_ag_session_command_id']);
            $table->dropColumn(['udose_ag_session_command_id', 'message_id']);
        });
    }
};
