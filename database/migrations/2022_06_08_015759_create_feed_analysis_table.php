<?php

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
        Schema::create('udose_feed_analysis', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('site_id');
            $table->date('date');
            $table->unsignedBigInteger('udose_record_setting_id');
            $table->unsignedBigInteger('udose_record_twenty_four_hour_id');
            $table->decimal('nutrient_in_gram');
            $table->json('breakdowns');
            $table->timestamp('created_at');

            $table->foreign('site_id')
                ->references('id')
                ->on('sites');

            $table->foreign('udose_record_setting_id')
                ->references('id')
                ->on('udose_record_settings');

            $table->foreign('udose_record_twenty_four_hour_id')
                ->references('id')
                ->on('udose_record_twenty_four_hours');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('udose_feed_analysis');
    }
};
