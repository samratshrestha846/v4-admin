<?php

namespace Modules\Note\Models;

use App\Enums\DatabaseConnection;
use Illuminate\Database\Eloquent\Model;

class SupplementManufacture extends Model
{
    protected $connection = DatabaseConnection::DIT_CONNECT->value;
}
