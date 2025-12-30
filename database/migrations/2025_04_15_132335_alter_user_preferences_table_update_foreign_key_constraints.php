<?php

use App\Enums\DatabaseConnection;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration
{
    public function getConnection(): string
    {
        return DatabaseConnection::MYSQL->value;
    }

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $tableName = 'user_preferences';
        $constraintName = 'user_preferences_user_id_foreign';

        $foreignKeys = Schema::getConnection()
            ->getSchemaBuilder()
            ->getForeignKeys($tableName);

        foreach ($foreignKeys as $foreignKey) {
            if ($foreignKey['name'] === $constraintName) {
                Schema::table($tableName, function (Blueprint $table) use ($constraintName) {
                    $table->dropForeign($constraintName);
                    $table->dropIndex($constraintName);
                });
                break;
            }
        }
    }
};
