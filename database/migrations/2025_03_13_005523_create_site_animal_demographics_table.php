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
        Schema::create(DBTables::SITE_ANIMAL_DEMOGRAPHICS, function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('site_id');
            $table->string('animal_category');
            $table->integer('head_count')->nullable();
            $table->integer('age')->nullable();
            $table->timestamps();

            $table->foreign('site_id')->references('id')->on(DBTables::SITES)->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(DBTables::SITE_ANIMAL_DEMOGRAPHICS);
    }
};
