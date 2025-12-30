<?php

namespace Modules\DITConnect\Model;

use App\Enums\DatabaseConnection;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    protected $table = 'staffs';

    protected $connection = DatabaseConnection::DIT_CONNECT->value;

    protected $fillable = ['department', 'position', 'mobile_number', 'user_id', 'status'];
}
