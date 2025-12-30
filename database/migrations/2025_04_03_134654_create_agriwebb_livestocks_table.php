<?php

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
        Schema::create('agriwebb_livestocks', function (Blueprint $table) {
            $table->id();
            $table->uuid('farm_id')->index();
            $table->unsignedInteger('customer_property_id');

            $table->string('breed');
            $table->string('age_class');
            $table->string('tag_colour');
            $table->string('management_tag');
            $table->string('name');

            $table->integer('head');
            $table->float('weight_kg_head');
            $table->float('load_ae');
            $table->float('load_ae_per_head');

            $table->uuid('reported_paddock_id')->nullable();
            $table->string('reported_paddock_name')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agriwebb_livestocks');
    }
};
