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
        Schema::table(DBTables::DEVICES, function (Blueprint $table) {
            $table->tinyInteger('is_refurbished')->default(0)->after('device_configuration_id');
            $table->tinyInteger('has_telemetry')->default(0)->after('is_refurbished');
            $table->tinyInteger('has_flow_meter')->default(0)->after('has_telemetry');
            $table->string('variant', 50)->nullable()->default(null)->after('has_flow_meter');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table(DBTables::DEVICES, function (Blueprint $table) {
            $table->dropColumn(['is_refurbished', 'has_telemetry', 'has_flow_meter', 'variant']);
        });
    }
};
