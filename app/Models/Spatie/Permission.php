<?php

namespace App\Models\Spatie;

use App\Enums\DatabaseConnection;
use Spatie\Permission\Models\Permission as SpatiePermission;

class Permission extends SpatiePermission
{
    protected $connection = DatabaseConnection::AUTH_DB->value;

    protected $fillable = ['name', 'guard_name', 'platform', 'module', 'feature'];
}
