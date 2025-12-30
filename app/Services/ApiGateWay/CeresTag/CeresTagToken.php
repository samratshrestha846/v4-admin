<?php

namespace App\Services\ApiGateWay\CeresTag;

class CeresTagToken
{
    private ?string $token = null;

    public function getToken(): string
    {
        return $this->token;
    }

    public function setToken(string $token): void
    {
        $this->token = $token;
    }

    public function isTokenSet(): bool
    {
        return ! is_null($this->token);
    }
}
