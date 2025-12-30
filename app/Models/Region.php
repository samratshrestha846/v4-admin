<?php

namespace App\Models;

use App\Constants\Constants;
use App\Enums\DatabaseConnection;
use Illuminate\Database\Eloquent\Model;

/**
 * @Region
 *
 * @property int $id
 * @property string $name
 * @property string $state
 */
class Region extends Model
{
    public $timestamps = false;

    protected $connection = DatabaseConnection::MYSQL->value;

    protected $fillable = ['name', 'state'];

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;
}
