<?php

namespace App\Enums;

enum DatabaseConnection: string
{
    case MYSQL = 'mysql';
    case PGSQL = 'pgsql';
    case AUTH_DB = 'auth_db';
    case DIT_CONNECT = 'dit_connect';
}
