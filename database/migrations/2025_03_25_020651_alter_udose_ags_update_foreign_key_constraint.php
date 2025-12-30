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
        Schema::table(DBTables::UDOSE_AGS, function (Blueprint $table) {
            //            $table->dropForeign(sprintf('%s_customer_id_foreign', DBTables::UDOSE_AGS));
            $table->dropIndex(sprintf('%s_customer_id_foreign', DBTables::UDOSE_AGS));
        });
    }
};
