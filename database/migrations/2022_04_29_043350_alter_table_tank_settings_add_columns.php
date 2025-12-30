<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTableTankSettingsAddColumns extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tank_settings', function (Blueprint $table) {
            $table->decimal('distance_empty')->nullable()
                ->after('tank_capacity')
                ->comment('Distance from sensor when tank empty (CentiMetre)');

            $table->decimal('distance_full')->nullable()
                ->after('tank_capacity')
                ->comment('Distance from sensor when tank full (CentiMetre)');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tank_settings', function (Blueprint $table) {
            $table->dropColumn(['distance_empty', 'distance_full']);
        });
    }
}
