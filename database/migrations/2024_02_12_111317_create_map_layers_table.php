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
        Schema::connection('pgsql')
            ->create(DBTables::MAP_LAYERS, function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('feature_type');
                $table->smallInteger('visible_zoom_level')->default(1);
                $table->smallInteger('label_visible_zoom_level')->default(1);
                $table->json('style')->nullable();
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
        Schema::connection('pgsql')->dropIfExists(DBTables::MAP_LAYERS);
    }
};
