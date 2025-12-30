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
        Schema::create(DBTables::SITE_SUPPLEMENTS, function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('site_id');
            $table->unsignedBigInteger('supplement_id');
            $table->float('bulk_bag_weight_in_kg');
            $table->date('message_date')->nullable();
            $table->unsignedInteger('final_solution_volume')->nullable();

            $table->foreign('site_id')->references('id')->on(DBTables::SITES)->onDelete('cascade');
            $table->foreign('supplement_id')->references('id')->on(DBTables::SUPPLEMENTS)->onDelete('cascade');

            $table->timestamps();
        });

        Schema::table(DBTables::SITE_SUPPLEMENTS, function (Blueprint $table) {
            DB::insert(sprintf('INSERT INTO %s (site_id, supplement_id, bulk_bag_weight_in_kg, message_date) SELECT site_id, supplement_id, 1000, message_date FROM %s', DBTables::SITE_SUPPLEMENTS, DBTables::UDOSE_RECORD_SETTINGS));
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(DBTables::SITE_SUPPLEMENTS);
    }
};
