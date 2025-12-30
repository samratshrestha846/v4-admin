<?php

declare(strict_types=1);

namespace Modules\Auth\Concern\Client;

use App\Enums\DatabaseConnection;

class RefreshToken extends \Laravel\Passport\RefreshToken
{
    protected $connection = DatabaseConnection::AUTH_DB->value;
}
