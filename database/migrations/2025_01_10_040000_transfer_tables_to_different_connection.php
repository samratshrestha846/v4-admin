<?php

use App\Enums\DatabaseConnection;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * List all tables you want to move from source → target.
     */
    protected array $tables = [
        'customer_properties',
        'customer_property_users',
        'customers',
        'login_platforms',
        'model_has_permissions',
        'model_has_roles',
        'oauth_access_tokens',
        'oauth_auth_codes',
        'oauth_clients',
        'oauth_personal_access_clients',
        'oauth_refresh_tokens',
        'password_resets',
        'permissions',
        'role_has_permissions',
        'roles',
        'user_verifications',
        'users',
    ];

    protected string $sourceConnection = DatabaseConnection::MYSQL->value;

    protected string $targetConnection = DatabaseConnection::AUTH_DB->value;

    /**
     * Run the migrations.
     *
     * In this method, we:
     *  1. Disable foreign key checks on the target.
     *  2. For each table:
     *     • Skip it on the target (if exists).
     *     • Get the raw CREATE TABLE statement from the source.
     *     • Execute that CREATE TABLE on the target.
     *     • Copy all rows from source → target in chunks.
     *  3. Re‐enable foreign key checks on the target.
     */
    public function up(): void
    {
        if (app()->runningUnitTests()) {
            DB::connection($this->targetConnection)->statement('SET FOREIGN_KEY_CHECKS=0;');

            foreach ($this->tables as $table) {

                DB::connection($this->targetConnection)->statement('SET FOREIGN_KEY_CHECKS=0;');

                $row = DB::connection($this->sourceConnection)
                    ->selectOne("SHOW CREATE TABLE `{$table}`;");

                $createDdl = $row->{'Create Table'};

                DB::connection($this->targetConnection)->statement($createDdl);
            }

            DB::connection($this->targetConnection)->statement('SET FOREIGN_KEY_CHECKS=1;');
        }

    }

    /**
     * Reverse the migrations.
     *
     * In this method, we simply drop each of the moved tables from the target connection.
     */
    public function down(): void
    {
        //        DB::connection($this->targetConnection)->statement('SET FOREIGN_KEY_CHECKS=0;');
        //
        //        foreach ($this->tables as $table) {
        //            DB::connection($this->targetConnection)
        //                ->statement("DROP TABLE IF EXISTS `{$table}`;");
        //        }
        //
        //        DB::connection($this->targetConnection)->statement('SET FOREIGN_KEY_CHECKS=1;');
    }
};
