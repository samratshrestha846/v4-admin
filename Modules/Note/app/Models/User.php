<?php

namespace Modules\Note\Models;

use App\Enums\DatabaseConnection;
use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $connection = DatabaseConnection::DIT_CONNECT->value;

    protected $hidden = [
        'password', 'remember_token', 'created_at', 'updated_at', 'fcm_topic', 'role', 'department', 'email_verified_at',
    ];
}
