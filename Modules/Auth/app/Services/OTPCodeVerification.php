<?php

declare(strict_types=1);

namespace Modules\Auth\Services;

/**
 * @OTPCodeVerification
 */
class OTPCodeVerification
{
    protected static ?OTPCodeVerification $instance = null;

    protected bool $isVerified = false;

    protected function __construct() {}

    public static function getInstance(): OTPCodeVerification
    {
        if (static::$instance === null) {
            static::$instance = new self;
        }

        return static::$instance;
    }

    public function isVerified(): bool
    {
        return $this->isVerified;
    }

    public function setIsVerified(bool $isVerified): void
    {
        $this->isVerified = $isVerified;
    }
}
