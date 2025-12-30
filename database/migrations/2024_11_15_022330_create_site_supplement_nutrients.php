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
        Schema::create(DBTables::SITE_SUPPLEMENT_NUTRIENTS, function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('site_supplement_id');
            $table->unsignedBigInteger('supplement_id');
            $table->unsignedBigInteger('volume_in_liter');

            $table->foreign('site_supplement_id')->references('id')->on(DBTables::SITE_SUPPLEMENTS)->onDelete('cascade');
            $table->foreign('supplement_id')->references('id')->on(DBTables::SUPPLEMENTS)->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(DBTables::SITE_SUPPLEMENT_NUTRIENTS);
    }
};
