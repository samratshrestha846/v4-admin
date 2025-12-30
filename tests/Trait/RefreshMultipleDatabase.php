<?php

namespace Tests\Trait;

use App\Enums\DatabaseConnection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;

trait RefreshMultipleDatabase
{
    use RefreshDatabase {
        refreshDatabase as parentRefreshDatabase;
    }

    /** @var bool Indicates if the auth DB has been initialized for this test suite */
    private static bool $authDbIsFresh = false;

    /**
     * Refresh both the auth and default databases.
     * The auth DB is wiped and migrated only once per test suite.
     */
    public function refreshDatabase(): void
    {
        if (! static::$authDbIsFresh) {
            $connection = DatabaseConnection::AUTH_DB->value;

            Artisan::call('db:wipe', [
                '--database' => $connection,
                '--force' => true,
            ]);
            static::$authDbIsFresh = true;
        }

        $this->parentRefreshDatabase();
    }
}
