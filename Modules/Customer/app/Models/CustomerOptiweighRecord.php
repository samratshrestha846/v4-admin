<?php

namespace Modules\Customer\Models;

use App\Constants\Constants;
use App\Enums\DatabaseConnection;
use Illuminate\Database\Eloquent\Model;

class CustomerOptiweighRecord extends Model
{
    protected $connection = DatabaseConnection::MYSQL->value;

    protected $table = 'customer_optiweigh_records';

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;
}
