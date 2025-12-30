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
        Schema::create(DBTables::UDOSE_STOP_REASONS, function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('site_id');
            $table->string('reason');
            $table->string('notes')->nullable();
            $table->tinyInteger('status');
            $table->timestamp('command_sent_at')->nullable();
            $table->timestamp('acknowledge_at')->nullable();
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));

            $table->foreign('site_id')->references('id')->on(DBTables::SITES);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(DBTables::UDOSE_STOP_REASONS);
    }
};
