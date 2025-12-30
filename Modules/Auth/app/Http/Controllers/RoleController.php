<?php

namespace Modules\Auth\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Auth\Http\Requests\Role\RoleRequest;
use Modules\Auth\Http\Requests\Role\RoleRequestDTO;
use Modules\Auth\Services\RequestServices\RoleRequestService;
use OpenApi\Attributes as OAA;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

class RoleController extends Controller
{
    use ResponseHelper;

    public function __construct(private RoleRequestService $requestService) {}

    #[OAA\Get(
        path: '/api/roles',
        description: 'Allows users to get role detail.',
        summary: 'Get Role Details',
        tags: ['Role'],
        parameters: [
            new OAA\Parameter(name: 'id', description: 'Role ID', required: true),
        ],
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
    public function index(Request $request): JsonResponse
    {
        return $this->responseOk($this->requestService->getList($request->input('platform', null)));
    }

    #[OAA\Post(
        path: '/api/roles',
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
                            example: 'Role created successfully.'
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
    public function store(RoleRequest $request): JsonResponse
    {
        $requestDTO = (new RoleRequestDTO)->fromRequest($request);

        return $this->responseCreated($this->requestService->create($requestDTO, $request->input('permission_ids', [])));
    }

    #[OAA\Put(
        path: '/api/roles/{id}',
        description: 'Allows users to create roles.',
        summary: 'Update Role',
        requestBody: new OAA\RequestBody(
            required: true,
            content: new OAA\JsonContent(ref: '#/components/schemas/RoleRequest')
        ),
        tags: ['Role'],
        parameters: [
            new OAA\Parameter(name: 'id', description: 'Role ID', required: true),
        ],
        responses: [
            new OAA\Response(
                response: 200,
                description: 'Role changed successfully',
                content: new OAA\JsonContent(
                    properties: [
                        new OAA\Property(
                            property: 'success',
                            type: 'string',
                            example: 'Ok'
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
    public function update(RoleRequest $request, int $roleId): JsonResponse
    {
        $requestDTO = (new RoleRequestDTO)->fromRequest($request);
        $permissionIds = ($request->input('permission_ids', []));

        return $this->responseOk($this->requestService->update($roleId, $requestDTO, $permissionIds), 'Role permission has been updated successfully');
    }

    #[OAA\Get(
        path: '/api/roles/{id}',
        description: 'Allows users to get role detail.',
        summary: 'Get Role Details',
        tags: ['Role'],
        parameters: [
            new OAA\Parameter(name: 'id', description: 'Role ID', required: true),
        ],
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
    public function show(Request $request, int $roleId): JsonResponse
    {
        return $this->responseOk($this->requestService->getById($roleId), 'Role permission detail fetched successfully');
    }
}
