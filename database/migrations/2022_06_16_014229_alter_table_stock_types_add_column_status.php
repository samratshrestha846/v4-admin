<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Device\Constants\StockTypes;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('stock_types', function (Blueprint $table) {
            $table->tinyInteger('status')->default(StockTypes::STOCK_TYPE_ACTIVE);
        });
        //        @ToDo: Following code has been removed because it unused for now

        //        StockType::where('slug', StockTypes::PROVISIONED)->update(['status' => StockTypes::STOCK_TYPE_INACTIVE]);
        //
        //        $devices = Device::with('stockType')->whereHas('stockType', function ($query) {
        //            $query->whereHas('stock', function ($query) {
        //                $query->where('name', StockTypes::PROVISIONED);
        //            });
        //        })->get();
        //
        //        foreach ($devices as $device) {
        //            $device->stockType()->update(['stock_type_id' => StockTypes::MAP_STOCK_TYPE_CODE[StockTypes::PRODUCTION]]);
        //        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stock_types', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
