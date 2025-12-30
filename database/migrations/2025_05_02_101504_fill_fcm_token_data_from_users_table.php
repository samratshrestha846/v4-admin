<?php

use App\Enums\DatabaseConnection;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Modules\Auth\Models\User;

return new class extends Migration
{
    public function getConnection()
    {
        return DatabaseConnection::AUTH_DB->value;
    }

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::transaction(function () {
            User::whereNull('fcm_topic')
                ->orWhere('fcm_topic', '')
                ->update([
                    'fcm_topic' => DB::raw("LOWER(CONCAT(first_name, '_', last_name, '_', UNIX_TIMESTAMP(created_at)))"),
                ]);
        });
    }
};
