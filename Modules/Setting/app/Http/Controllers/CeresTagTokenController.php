<?php

namespace Modules\Setting\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Services\ApiGateWay\CeresTag\CeresTagApi;
use Illuminate\Http\JsonResponse;
use Modules\Setting\Http\Requests\CeresTag\GrantAccessRequest;
use Modules\Setting\Http\Requests\CeresTag\GrantLinkRequest;
use Modules\Setting\Http\Requests\CeresTag\GrantURlRequest;
use Modules\Setting\Http\Requests\CeresTag\PropertyUnlinkRequest;
use OpenApi\Attributes as OAA;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

class CeresTagTokenController extends Controller
{
    use ResponseHelper;

    public function __construct(private CeresTagApi $gateway) {}

    #[OAA\Post(
        path: '/api/ceres-tag/grant-url',
        description: 'Provide the grant URL to integrate with CERES Tag',
        security: [['bearer' => []]],
        requestBody: new OAA\RequestBody(
            description: 'Return URL after completing task',
            required: true,
            content: new OAA\JsonContent(ref: '#/components/schemas/GrantURlRequest')
        ),
        tags: ['CeresTag API'],
        responses: [
            new OAA\Response(
                response: 200,
                description: 'Communicated getting the authentication URL',
                content: new OAA\JsonContent(
                    properties: [
                        new OAA\Property(
                            property: 'status',
                            description: 'Status string of the response',
                            type: 'string'
                        ),
                        new OAA\Property(
                            property: 'message',
                            description: 'Message string of the response',
                            type: 'string'
                        ),
                        new OAA\Property(
                            property: 'body',
                            description: 'Response body',
                            properties: [
                                new OAA\Property(
                                    property: 'linkUrl',
                                    type: 'string',
                                    example: 'https:/extapi.cerestag.com/login'
                                ),
                            ], type: 'object'
                        ),
                    ],
                    type: 'object'
                )
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNPROCESSABLE_ENTITY,
                description: 'Validation failed which is unprocessable entity',
                content: new OAA\JsonContent(ref: '#/components/schemas/UnprocessableEntity')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNAUTHORIZED,
                description: 'Unauthorized Error',
                content: [new OAA\JsonContent(ref: '#/components/schemas/Unauthenticated')]
            ),
        ]
    )]
    public function grantUrl(GrantURlRequest $request): JsonResponse
    {
        return $this->responseOk(['link_url' => $this->gateway->getGrantUrl($request->input('return_url'))]);

    }

    #[OAA\Get(
        path: '/api/ceres-tag/grant-access',
        description: 'Provide the grant URL to integrate with CERES Tag',
        security: [['bearer' => []]],
        tags: ['CeresTag API'],
        parameters: [
            new OAA\Parameter(
                name: 'grant_id',
                description: 'Grant Id issued by ceres tag',
                schema: new OAA\Schema(type: 'string')
            ),
        ],
        responses: [
            new OAA\Response(
                response: 200,
                description: 'Communicated getting the authentication URL',
                content: new OAA\JsonContent(
                    properties: [
                        new OAA\Property(
                            property: 'status',
                            description: 'Status string of the response',
                            type: 'string'
                        ),
                        new OAA\Property(
                            property: 'message',
                            description: 'Message string of the response',
                            type: 'string'
                        ),
                        new OAA\Property(
                            property: 'body',
                            description: 'Response body',
                            properties: [
                                new OAA\Property(
                                    property: 'linkUrl',
                                    type: 'string'
                                ),
                            ], type: 'object'
                        ),
                    ],
                    type: 'object'
                )
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNPROCESSABLE_ENTITY,
                description: 'Validation failed which is unprocessable entity',
                content: new OAA\JsonContent(ref: '#/components/schemas/UnprocessableEntity')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNAUTHORIZED,
                description: 'Unauthorized Error',
                content: [new OAA\JsonContent(ref: '#/components/schemas/Unauthenticated')]
            ),
        ]
    )]
    public function grantAccess(GrantAccessRequest $request): JsonResponse
    {
        return $this->responseOk($this->gateway->getGrantAccess($request->input('grant_id')));
    }

    #[OAA\Post(
        path: '/api/ceres-tag/grant-add-links',
        description: 'Provide the grant URL to integrate with CERES Tag',
        security: [['bearer' => []]],
        requestBody: new OAA\RequestBody(
            description: 'Return URL after completing task',
            required: true,
            content: new OAA\JsonContent(ref: '#/components/schemas/GrantLinkRequest')
        ),
        tags: ['CeresTag API'],
        responses: [
            new OAA\Response(
                response: 200,
                description: 'Communicated getting the authentication URL',
                content: new OAA\JsonContent(
                    properties: [
                        new OAA\Property(
                            property: 'status',
                            description: 'Status string of the response',
                            type: 'string'
                        ),
                        new OAA\Property(
                            property: 'message',
                            description: 'Message string of the response',
                            type: 'string'
                        ),
                        new OAA\Property(
                            property: 'body',
                            description: 'Response body',
                            properties: [
                                new OAA\Property(
                                    property: 'existing',
                                    type: 'array',
                                    items: new OAA\Items(
                                        properties: [
                                            new OAA\Property(
                                                property: 'softwareIdentifier',
                                                description: 'Software Identifier',
                                                type: 'string'
                                            ),
                                            new OAA\Property(
                                                property: 'softwareDisplayName',
                                                description: 'Software Identifier Display Name given in DitAgTech',
                                                type: 'string'
                                            ),
                                            new OAA\Property(
                                                property: 'propertySoftwareId',
                                                description: 'Property software id in CeresTag',
                                                type: 'int'
                                            ),
                                            new OAA\Property(
                                                property: 'propertyName',
                                                description: 'Property name given in CeresTag',
                                                type: 'string'
                                            ),
                                            new OAA\Property(
                                                property: 'dateLinked',
                                                description: 'Link date in CeresTag',
                                                type: 'date'
                                            ),
                                        ],
                                        type: 'object'
                                    )
                                ),
                                new OAA\Property(
                                    property: 'propertiesAccess',
                                    type: 'array',
                                    items: new OAA\Items(
                                        properties: [
                                            new OAA\Property(property: 'name', type: 'string'),
                                            new OAA\Property(property: 'propertyGrantId', type: 'int'),
                                        ],
                                        type: 'object'
                                    )
                                ),
                            ], type: 'object'
                        ),
                    ],
                    type: 'object'
                )
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNPROCESSABLE_ENTITY,
                description: 'Validation failed which is unprocessable entity',
                content: new OAA\JsonContent(ref: '#/components/schemas/UnprocessableEntity')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNAUTHORIZED,
                description: 'Unauthorized Error',
                content: [new OAA\JsonContent(ref: '#/components/schemas/Unauthenticated')]
            ),
        ]
    )]
    public function grantLink(GrantLinkRequest $request): JsonResponse
    {
        return $this->responseOk($this->gateway->grantAddLink($request->input('grantId'), $request->input('links')));
    }

    #[OAA\Post(
        path: '/api/ceres-tag/property-unlinks',
        description: 'Unlink property from CERES Tag',
        security: [['bearer' => []]],
        requestBody: new OAA\RequestBody(
            description: 'Return URL after completing task',
            required: true,
            content: new OAA\JsonContent(ref: '#/components/schemas/PropertyUnlinkRequest')
        ),
        tags: ['CeresTag API'],
        responses: [
            new OAA\Response(
                response: 200,
                description: 'Communicated getting the authentication URL',
                content: new OAA\JsonContent(
                    properties: [
                        new OAA\Property(
                            property: 'status',
                            description: 'Status string of the response',
                            type: 'string'
                        ),
                        new OAA\Property(
                            property: 'message',
                            description: 'Message string of the response',
                            type: 'string'
                        ),
                        new OAA\Property(
                            property: 'body',
                            description: 'Response body',
                            properties: [
                                new OAA\Property(
                                    property: 'notFound',
                                    type: 'array',
                                    items: new OAA\Items(
                                        properties: [
                                            new OAA\Property(
                                                property: 'softwareIdentifier',
                                                description: 'Software Identifier',
                                                type: 'string'
                                            ),
                                            new OAA\Property(
                                                property: 'propertySoftwareId',
                                                description: 'Property software id in CeresTag',
                                                type: 'int'
                                            ),
                                        ],
                                        type: 'object'
                                    )
                                ),
                                new OAA\Property(
                                    property: 'success',
                                    type: 'array',
                                    items: new OAA\Items(
                                        properties: [
                                            new OAA\Property(
                                                property: 'softwareIdentifier',
                                                description: 'Software Identifier',
                                                type: 'string'
                                            ),
                                            new OAA\Property(
                                                property: 'propertySoftwareId',
                                                description: 'Property software id in CeresTag',
                                                type: 'int'
                                            ),
                                        ],
                                        type: 'object'
                                    )
                                ),

                            ], type: 'object'
                        ),
                    ],
                    type: 'object'
                )
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNPROCESSABLE_ENTITY,
                description: 'Validation failed which is unprocessable entity',
                content: new OAA\JsonContent(ref: '#/components/schemas/UnprocessableEntity')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNAUTHORIZED,
                description: 'Unauthorized Error',
                content: [new OAA\JsonContent(ref: '#/components/schemas/Unauthenticated')]
            ),
        ]
    )]
    public function propertyUnlinkFromCeresTag(PropertyUnlinkRequest $request): JsonResponse
    {
        return $this->responseOk($this->gateway->propertyUnlinkFromCeresTag($request->input('removals')));
    }

    #[OAA\Get(
        path: '/api/ceres-tag/property-links',
        description: 'List of linked properties from CERES Tag',
        security: [['bearer' => []]],
        tags: ['CeresTag API'],
        responses: [
            new OAA\Response(
                response: 200,
                description: 'Communicated getting the authentication URL',
                content: new OAA\JsonContent(
                    properties: [
                        new OAA\Property(
                            property: 'status',
                            description: 'Status string of the response',
                            type: 'string'
                        ),
                        new OAA\Property(
                            property: 'message',
                            description: 'Message string of the response',
                            type: 'string'
                        ),
                        new OAA\Property(
                            property: 'body',
                            description: 'Response body',
                            properties: [
                                new OAA\Property(
                                    property: 'softwareIdentifier',
                                    description: 'Software Identifier',
                                    type: 'string'
                                ),
                                new OAA\Property(
                                    property: 'softwareDisplayName',
                                    description: 'Software Display Name',
                                    type: 'string'
                                ),
                                new OAA\Property(
                                    property: 'propertySoftwareId',
                                    description: 'Property software id in CeresTag',
                                    type: 'int'
                                ),
                                new OAA\Property(
                                    property: 'dateLinked',
                                    description: 'Property linked date',
                                    type: 'date'
                                ),

                            ], type: 'object'
                        ),
                    ],
                    type: 'object'
                )
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNPROCESSABLE_ENTITY,
                description: 'Validation failed which is unprocessable entity',
                content: new OAA\JsonContent(ref: '#/components/schemas/UnprocessableEntity')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNAUTHORIZED,
                description: 'Unauthorized Error',
                content: [new OAA\JsonContent(ref: '#/components/schemas/Unauthenticated')]
            ),
        ]
    )]
    public function linkedPropertyList(): JsonResponse
    {
        return $this->responseOk($this->gateway->linkedPropertyList()['linkedProperties']);
    }
}
