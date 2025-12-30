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
        Schema::create(DBTables::UDOSE_AG_SESSION_COMMANDS, function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('udose_ag_id');
            $table->enum('type', ['start', 'end'])->default('start');
            $table->json('command_parameters')->nullable();
            $table->unsignedBigInteger('customer_property_id')->nullable();
            $table->unsignedBigInteger('paddock_id')->nullable();
            $table->unsignedBigInteger('block_id')->nullable();
            $table->unsignedBigInteger('sub_block_id')->nullable();
            $table->unsignedBigInteger('fertilizer_id')->nullable();
            $table->unsignedBigInteger('commander_id')->nullable();
            $table->mediumText('request_message')->nullable();

            $table->foreign('udose_ag_id')->references('id')->on(DBTables::UDOSE_AGS)->onDelete('cascade');
            $table->foreign('paddock_id')->references('id')->on(DBTables::PADDOCKS)->onDelete('cascade');
            $table->foreign('block_id')->references('id')->on(DBTables::BLOCKS)->onDelete('cascade');
            $table->foreign('sub_block_id')->references('id')->on(DBTables::SUB_BLOCKS)->onDelete('cascade');
            $table->foreign('fertilizer_id')->references('id')->on(DBTables::FERTILIZERS)->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(DBTables::UDOSE_AG_SESSION_COMMANDS);
    }
};
