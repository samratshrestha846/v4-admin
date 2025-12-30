<?php

use App\Constants\DBTables;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (app()->runningUnitTests()) {
            return;
        }
        Schema::connection('pgsql')->create(DBTables::SITE_GEO_MULTI_POLYGONS, function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('customer_property_id');
            $table->string('name')->nullable();
            $table->geometry('geom', 'multiPolygon');
            $table->unsignedBigInteger('map_layer_id');
            $table->foreign('map_layer_id')->references('id')->on(DBTables::MAP_LAYERS);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (app()->runningUnitTests()) {
            return;
        }
        Schema::connection('pgsql')->dropIfExists(DBTables::SITE_GEO_MULTI_POLYGONS);
    }
};
