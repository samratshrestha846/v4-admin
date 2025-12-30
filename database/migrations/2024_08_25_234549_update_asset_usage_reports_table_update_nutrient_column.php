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
        Schema::table(DBTables::ASSET_USAGE_REPORTS, function (Blueprint $table) {
            $table->decimal('nutrient_flow', 10, 2)->change();
        });
    }
};
