<?php

namespace App\Models\Spatie;

use App\Enums\DatabaseConnection;
use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    protected $connection = DatabaseConnection::AUTH_DB->value;

    protected $fillable = ['name', 'guard_name', 'platform'];
}
