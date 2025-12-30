<?php

declare(strict_types=1);

namespace Modules\Auth\Concern\Client;

use App\Enums\DatabaseConnection;

class AuthCode extends \Laravel\Passport\AuthCode
{
    protected $connection = DatabaseConnection::AUTH_DB->value;
}
