<?php

use App\Constants\DBTables;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create(DBTables::ALARM_TYPES, function (Blueprint $table) {
            $table->id()->primary();
            $table->string('severity_level', 10);
            $table->unsignedSmallInteger('alarm_code');
            $table->string('description', 1000);
            $table->text('potential_actions')->nullable();
            $table->boolean('status')->default(true);
            $table->boolean('visible_to_customers');

            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(DBTables::ALARM_TYPES);
    }
};
