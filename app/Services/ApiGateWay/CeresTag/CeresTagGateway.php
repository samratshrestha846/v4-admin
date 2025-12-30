<?php

namespace App\Services\ApiGateWay\CeresTag;

use GuzzleHttp\Promise\PromiseInterface;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

/**
 * @CeresTagGateway
 */
class CeresTagGateway
{
    public ?CeresTagToken $ceresToken;

    public ?string $baseUrl = '';

    protected string $clientId;

    protected string $domainUrl;

    protected string $clientSecret;

    protected string $basicAuthTokenUrl;

    public function __construct()
    {
        $this->clientId = config('cerestag.client_id');
        $this->clientSecret = config('cerestag.client_secret');
        $this->basicAuthTokenUrl = config('cerestag.auth_url');
        $this->domainUrl = config('cerestag.domain_url');
        $this->ceresToken = new CeresTagToken;
        $this->fetchAccessToken();
    }

    public function fetchAccessToken(): void
    {
        $body = [
            'grant_type' => config('cerestag.grant_type'),
            'scope' => config('cerestag.scope'),
        ];

        $response = Http::withBasicAuth($this->clientId, $this->clientSecret)->asForm()->post($this->basicAuthTokenUrl, $body);
        $responseData = json_decode($response->body(), true);
        $this->ceresToken->setToken($responseData['access_token']);
    }

    public function httpPostWithToken(string $uri, array $data): PromiseInterface|Response
    {
        return Http::withToken($this->ceresToken->getToken())->asJson()->post($this->domainUrl.$uri, $data);
    }

    public function httpGetWithToken(string $uri, array $params): PromiseInterface|Response
    {
        return Http::withToken($this->ceresToken->getToken())->asJson()->get($this->domainUrl.$uri, $params);
    }
}
