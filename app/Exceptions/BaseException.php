<?php

namespace App\Exceptions;

use RuntimeException;
use Throwable;

class BaseException extends RuntimeException
{
    protected $code = 500;

    protected $respCode = 'runtime_error';

    protected $respBody = '';

    public function __construct($message = '', $respCode = '', $respBody = '', $code = 0, ?Throwable $previous = null)
    {
        if ($respCode) {
            $this->respCode = $respCode;
        }
        $this->respBody = $respBody;
        parent::__construct($message, $code, $previous);
    }

    /**
     * @return mixed|string
     */
    public function getResponseCode()
    {
        return $this->respCode;
    }

    /**
     * @param  mixed|string  $respCode
     */
    public function setResponseCode($respCode): void
    {
        $this->respCode = $respCode;
    }

    /**
     * @return mixed|string
     */
    public function getResponseBody()
    {
        return $this->respBody;
    }

    /**
     * @param  mixed|string  $respBody
     */
    public function setResponseBody($respBody): void
    {
        $this->respBody = $respBody;
    }
}
