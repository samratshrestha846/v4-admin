<?php

declare(strict_types=1);

namespace Modules\Auth\Concern\Client;

use App\Enums\DatabaseConnection;
use Laravel\Passport\Client;

class PassportClient extends Client
{
    protected $connection = DatabaseConnection::AUTH_DB->value;

    protected $table = 'oauth_clients';
}
