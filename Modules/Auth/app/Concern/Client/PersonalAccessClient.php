<?php

declare(strict_types=1);

namespace Modules\Auth\Concern\Client;

use App\Enums\DatabaseConnection;

class PersonalAccessClient extends \Laravel\Passport\PersonalAccessClient
{
    protected $connection = DatabaseConnection::AUTH_DB->value;
}
