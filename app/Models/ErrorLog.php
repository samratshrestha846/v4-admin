<?php

namespace App\Models;

use App\Constants\Constants;
use Illuminate\Database\Eloquent\Model;

/**
 * @ErrorLog
 */
class ErrorLog extends Model
{
    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected $table = 'error_logs';

    protected $fillable = [
        'model_name',
        'model_id',
        'error',
    ];
}
