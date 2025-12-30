<?php

use App\Constants\DBTables;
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
        Schema::table(DBTables::UDOSE_AG_SESSION_SUMMARY, function (Blueprint $table) {
            $table->unsignedBigInteger('fertilizer_id')->nullable();
            $table->unsignedBigInteger('paddock_id')->nullable();
            $table->unsignedBigInteger('block_id')->nullable();
            $table->unsignedBigInteger('sub_block_id')->nullable();
            $table->unsignedBigInteger('customer_property_id')->nullable();

            $table->foreign('fertilizer_id')->references('id')->on(DBTables::FERTILIZERS)->nullOnDelete();
            $table->foreign('paddock_id')->references('id')->on(DBTables::PADDOCKS)->nullOnDelete();
            $table->foreign('block_id')->references('id')->on(DBTables::BLOCKS);
            $table->foreign('sub_block_id')->references('id')->on(DBTables::SUB_BLOCKS)->nullOnDelete();
            $table->foreign('customer_property_id')->references('id')->on(DBTables::CUSTOMER_PROPERTIES)->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table(DBTables::UDOSE_AG_SESSION_SUMMARY, function (Blueprint $table) {
            $table->dropForeign(sprintf('%s_fertilizer_id_foreign', DBTables::UDOSE_AG_SESSION_SUMMARY));
            $table->dropForeign(sprintf('%s_paddock_id_foreign', DBTables::UDOSE_AG_SESSION_SUMMARY));
            $table->dropForeign(sprintf('%s_block_id_foreign', DBTables::UDOSE_AG_SESSION_SUMMARY));
            $table->dropForeign(sprintf('%s_sub_block_id_foreign', DBTables::UDOSE_AG_SESSION_SUMMARY));
            $table->dropForeign(sprintf('%s_customer_property_id_foreign', DBTables::UDOSE_AG_SESSION_SUMMARY));

            $table->dropColumn(['fertilizer_id', 'paddock_id', 'block_id', 'sub_block_id', 'customer_property_id']);
        });
    }
};
