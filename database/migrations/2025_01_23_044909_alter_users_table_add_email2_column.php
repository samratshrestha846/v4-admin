<?php

use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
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
        Schema::connection(DatabaseConnection::AUTH_DB->value)->table(DBTables::USERS,
            function (Blueprint $table) {
                $table->string('email2')->after('email')->nullable();
            });
        DB::connection(DatabaseConnection::AUTH_DB->value)
            ->update('
                    UPDATE `users` SET `email2` = concat(SUBSTRING(email,length(email)*-1, length(email)-13), "ditagtech.com.au") WHERE email like "%@ditech.net.au"
                        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection(DatabaseConnection::AUTH_DB->value)->table(DBTables::USERS,
            function (Blueprint $table) {
                $table->dropColumn('email2');
            });
    }
};
