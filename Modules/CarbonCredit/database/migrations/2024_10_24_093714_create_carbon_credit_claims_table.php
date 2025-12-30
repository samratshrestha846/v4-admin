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
        Schema::create(DBTables::CARBON_CREDIT_CLAIMS, function (Blueprint $table) {
            $table->id();

            $table->unsignedInteger('claimed_by_id');
            $table->date('claimed_date');
            $table->decimal('claimed_rate_per_ton', 15, 6);
            $table->decimal('claimed_mass_in_ton', 10, 2);
            $table->string('description')->nullable();
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));

            $table->foreign('claimed_by_id')->references('id')->on(DBTables::USERS)->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(DBTables::CARBON_CREDIT_CLAIMS);
    }
};
