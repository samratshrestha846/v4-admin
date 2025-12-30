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
        Schema::table(DBTables::LAB_SAMPLES, function (Blueprint $table) {
            //            $table->dropForeign(sprintf('%s_sample_taken_by_foreign', DBTables::LAB_SAMPLES));
            $table->dropIndex(sprintf('%s_sample_taken_by_foreign', DBTables::LAB_SAMPLES));
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table(DBTables::LAB_SAMPLES, function (Blueprint $table) {
            $table->foreign('sample_taken_by')->references('id')->on(DBTables::USERS);
        });
    }
};
