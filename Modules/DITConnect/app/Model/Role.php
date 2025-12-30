<?php

namespace Modules\DITConnect\Model;

use App\Concerns\Database\Model\OperationCustomizable;
use App\Enums\DatabaseConnection;
use Deprecated;

#[Deprecated]
class Role extends OperationCustomizable
{
    protected $connection = DatabaseConnection::DIT_CONNECT->value;
}
