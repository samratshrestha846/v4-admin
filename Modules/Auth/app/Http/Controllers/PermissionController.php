<?php

namespace Modules\Auth\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Auth\Services\RequestServices\PermissionRequestService;
use OpenApi\Attributes as OAA;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

class PermissionController extends Controller
{
    use ResponseHelper;

    public function __construct(private PermissionRequestService $requestService) {}

    #[OAA\Get(
        path: '/api/permissions',
        description: 'Allows users to create roles.',
        summary: 'Create Role',
        requestBody: new OAA\RequestBody(
            required: true,
            content: new OAA\JsonContent(ref: '#/components/schemas/RoleRequest')
        ),
        tags: ['Role'],
        responses: [
            new OAA\Response(
                response: 200,
                description: 'Password changed successfully',
                content: new OAA\JsonContent(
                    properties: [
                        new OAA\Property(
                            property: 'success',
                            type: 'boolean',
                            example: true
                        ),
                        new OAA\Property(
                            property: 'message',
                            type: 'string',
                            example: 'Password updated successfully.'
                        ),
                        new OAA\Property(property: 'body',
                            type: 'array',
                            items: new OAA\Items(ref: '#/components/schemas/RoleResource')),
                    ]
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
    public function index(Request $request)
    {
        return $this->responseOk($this->requestService->getList());
    }
}
