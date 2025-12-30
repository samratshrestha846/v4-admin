<?php

namespace App\Services\ApiGateWay\CeresTag;

use App\Exceptions\CustomException;
use GuzzleHttp\Promise\PromiseInterface;
use Illuminate\Http\Client\Response;

class CeresTagApi extends CeresTagGateway
{
    public function getGrantUrl(string $returnUrl): string
    {
        $response = $this->httpPostWithToken('/v1/UserLink/Grants/Url', ['returnUrl' => $returnUrl]);
        $this->handleResponse($response);
        $responseData = json_decode($response->body(), true);

        return $responseData['linkUrl'];
    }

    private function handleResponse(PromiseInterface|Response $response)
    {
        if ($response->failed()) {
            $responseData = json_decode($response->body(), true);
            $errors = '';
            foreach ($responseData['errors'] as $key => $error) {
                $errors .= $key.'-'.implode(', ', $error);
            }
            throw new CustomException($errors, 500);
        }
    }

    public function getGrantAccess(string $grantId): array
    {
        $response = $this->httpGetWithToken('/v1/UserLink/Grants/Access', ['grantId' => $grantId]);
        $this->handleResponse($response);

        return json_decode($response->body(), true);

    }

    public function grantAddLink(string $grantId, array $data): array
    {
        $response = $this->httpPostWithToken('/v1/UserLink/Grants/AddLinks', ['grantId' => $grantId, 'links' => $data]);
        $this->handleResponse($response);

        return json_decode($response->body(), true);
    }

    public function propertyUnlinkFromCeresTag(array $removals): array
    {
        $response = $this->httpPostWithToken('/v1/PropertyLink/Remove', ['removals' => $removals]);
        $this->handleResponse($response);

        return json_decode($response->body(), true);
    }

    public function linkedPropertyList()
    {
        $response = $this->httpGetWithToken('/v1/PropertyLink/GetAll', []);
        $this->handleResponse($response);

        return json_decode($response->body(), true);
    }
}
