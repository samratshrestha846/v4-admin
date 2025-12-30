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
        Schema::table(DBTables::SITE_ACTIVITIES, function (Blueprint $table) {
            //            $table->dropForeign(sprintf('%s_user_id_foreign', DBTables::SITE_ACTIVITIES));
            $table->dropIndex(sprintf('%s_user_id_foreign', DBTables::SITE_ACTIVITIES));
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {}
};
