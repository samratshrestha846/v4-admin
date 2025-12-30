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
        Schema::table(DBTables::CUSTOMER_PROPERTIES, function (Blueprint $table) {
            $table->integer('identifier')->after('customer_id');
        });

        $customerProperties = DB::table(DBTables::CUSTOMER_PROPERTIES)->get();
        foreach ($customerProperties as $customerProperty) {
            DB::table(DBTables::CUSTOMER_PROPERTIES)->where('id', $customerProperty->id)->update(['identifier' => $customerProperty->id + 1000]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table(DBTables::CUSTOMER_PROPERTIES, function (Blueprint $table) {
            $table->dropColumn('identifier');
        });
    }
};
