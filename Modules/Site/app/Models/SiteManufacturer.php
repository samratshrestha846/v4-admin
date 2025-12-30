<?php

declare(strict_types=1);

namespace Modules\Site\Models;

use App\Constants\Constants;
use App\Enums\DatabaseConnection;
use Illuminate\Database\Eloquent\Model;

class SiteManufacturer extends Model
{
    protected $connection = DatabaseConnection::MYSQL->value;

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;
}
