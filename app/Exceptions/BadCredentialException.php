<?php

namespace App\Exceptions;

class BadCredentialException extends BaseException
{
    protected $respCode = 'bad_credential';
}
