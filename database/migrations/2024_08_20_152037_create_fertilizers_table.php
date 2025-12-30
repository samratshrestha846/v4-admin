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
        Schema::create(DBTables::FERTILIZERS, function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->json('nutrition_combination');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**\
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists(DBTables::FERTILIZERS);
    }
};
