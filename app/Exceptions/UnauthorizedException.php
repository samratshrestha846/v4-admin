<?php

namespace App\Exceptions;

use Throwable;

class UnauthorizedException extends BaseException
{
    protected $respCode = 'unauthorized_access';

    protected $code = 403;

    public function __construct($message = '', $respCode = '', $respBody = '', $code = 0, ?Throwable $previous = null)
    {
        $finalMessage = $message ?: __('appconstant.'.($respCode ?: $this->respCode));
        $finalRespCode = $respCode ?: $this->respCode;
        $finalCode = $code ?: $this->code;

        parent::__construct($finalMessage, $finalRespCode, $respBody, $finalCode, $previous);
    }
}
