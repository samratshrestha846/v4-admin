<?php

declare(strict_types=1);

namespace Modules\Auth\Concern\Client;

use App\Enums\DatabaseConnection;

class Token extends \Laravel\Passport\Token
{
    protected $connection = DatabaseConnection::AUTH_DB->value;
}
