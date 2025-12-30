<?php

namespace Modules\Note\Models;

use App\Enums\DatabaseConnection;
use Illuminate\Database\Eloquent\Model;

class StorageTank extends Model
{
    protected $connection = DatabaseConnection::DIT_CONNECT->value;
}
