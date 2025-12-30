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
        Schema::create(DBTables::ASSET_USAGE_REPORTS, function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('site_id');
            $table->date('report_date');
            $table->integer('active_days');
            $table->decimal('nutrient_flow', 8, 2);
            $table->decimal('adjusted_dose_rate', 8, 2);
            $table->json('monthly_record');
            $table->json('active_days_record');
            $table->timestamps();

            $table->foreign('site_id')->references('id')->on(DBTables::SITES);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(DBTables::ASSET_USAGE_REPORTS);
    }
};
