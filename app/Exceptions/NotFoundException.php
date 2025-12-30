<?php

namespace App\Exceptions;

class NotFoundException extends BaseException
{
    protected $respCode = 'not_found';
}
