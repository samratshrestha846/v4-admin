<?php

namespace App\Exceptions;

class PasswordResetTokenExpired extends BaseException
{
    protected $respCode = 'reset_token_expired';
}
