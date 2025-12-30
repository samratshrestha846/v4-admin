<?php

declare(strict_types=1);

namespace Modules\Auth\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Constants\Constants;
use App\Constants\Status;
use App\Exceptions\CustomException;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Auth\Enums\Platform;
use Modules\Auth\Http\Requests\User\UserCreateRequest;
use Modules\Auth\Http\Requests\User\UserListRequestDTO;
use Modules\Auth\Http\Requests\User\UserProfileUpdateRequest;
use Modules\Auth\Http\Requests\User\UserUpdatePatchRequest;
use Modules\Auth\Http\Requests\User\UserUpdateRequest;
use Modules\Auth\Models\Concerns\ColumnConstants\UserColumnConstant;
use Modules\Auth\Services\UserRequestService;
use Modules\DITConnect\Http\Requests\Staff\StaffRequestDTO;
use OpenApi\Attributes as OAA;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

class UserController extends Controller
{
    use ResponseHelper;

    public function __construct(private readonly UserRequestService $userRequestService) {}

    #[OAA\Get(
        path: '/api/users',
        description: 'List all users',
        security: [['bearer' => []]],
        tags: ['Users'],
        parameters: [
            new OAA\Parameter(
                name: 'user_id',
                description: 'ID of User',
                in: 'query',
                schema: new OAA\Schema(type: 'integer')
            ),
            new OAA\Parameter(
                name: 'role',
                description: 'Role name',
                in: 'query',
                schema: new OAA\Schema(type: 'string')
            ),
            new OAA\Parameter(
                name: 'status',
                description: 'User Status',
                in: 'query',
                schema: new OAA\Schema(type: 'integer')
            ),
            new OAA\Parameter(
                name: 'per_page',
                description: 'Per Page',
                in: 'query',
                schema: new OAA\Schema(type: 'integer')
            ),
            new OAA\Parameter(
                name: 'customer_id',
                description: 'ID of Customer',
                in: 'query',
                schema: new OAA\Schema(type: 'integer')
            ),
            new OAA\Parameter(
                name: 'customer_property_id',
                description: 'ID of Customer Property',
                in: 'query',
                schema: new OAA\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OAA\Response(
                response: ResponseAlias::HTTP_OK,
                description: 'Operation  Successful'
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_FORBIDDEN,
                description: 'Forbidden Error',
                content: [new OAA\JsonContent(ref: '#/components/schemas/Forbidden')]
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
        $userListRequestDTO = new UserListRequestDTO(
            roleId: $request->has('role_id') ? explode(',', $request->input('role_id')) : null,
            userId: $request->has('user_id') ? (int) $request->input('user_id') : null,
            customerId: $request->has('customer_id') ? (int) $request->input('customer_id') : null,
            customerPropertyId: $request->has('customer_property_id') ? (int) $request->input('customer_property_id') : null,
            search: $request->input('search'),
            status: $request->has('status') ? (int) $request->input('status') : null,
            pageSize: $request->input('per_page', Constants::DEFAULT_PAGE_SIZE),
        );

        return $this->responsePaginate($this->userRequestService->getList($userListRequestDTO));
    }

    /**
     * @throws CustomException
     */
    #[OAA\Post(
        path: '/api/users',
        description: 'Create a New User',
        security: [['bearer' => []]],
        requestBody: new OAA\RequestBody(
            description: 'Create a New User',
            content: new OAA\JsonContent(ref: '#/components/schemas/UserCreateRequest')
        ),
        tags: ['Users'],
        responses: [
            new OAA\Response(
                response: ResponseAlias::HTTP_CREATED,
                description: 'Created Successfully',
                content: new OAA\JsonContent(ref: '#/components/schemas/UserResource')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_FORBIDDEN,
                description: 'Forbidden Error',
                content: new OAA\JsonContent(ref: '#/components/schemas/Forbidden')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNAUTHORIZED,
                description: 'Unauthorized Error',
                content: new OAA\JsonContent(ref: '#/components/schemas/Unauthenticated')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNPROCESSABLE_ENTITY,
                description: 'Validation failed which is unprocessable entity',
                content: new OAA\JsonContent(ref: '#/components/schemas/UnprocessableEntity')
            ),
        ]
    )]
    public function store(UserCreateRequest $request): JsonResponse
    {
        $roleIds = $request->input('role_ids');
        $requestDTO = $request->toDto();

        $staffRequestDTO = $request->input('is_dit_staff', false) ? (new StaffRequestDTO)->fromRequest(
            (new Request)->replace($request->input('dit'))
        ) : null;

        return $this->responseOk(
            $this->userRequestService->create(
                $requestDTO,
                $roleIds,
                $staffRequestDTO,
                isset($request->input('dit')['role_ids']) ? (array) $request->input('dit')['role_ids'] : [],
                $request->input('password')
            )
        );
    }

    #[OAA\Get(
        path: '/api/users/{id}',
        description: 'Get User details',
        security: [['bearer' => []]],
        tags: ['Users'],
        parameters: [
            new OAA\Parameter(
                name: 'id',
                description: 'ID of User',
                in: 'path',
                required: true,
                schema: new OAA\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OAA\Response(
                response: ResponseAlias::HTTP_OK,
                description: 'Successful',
                content: new OAA\JsonContent(ref: '#/components/schemas/UserResource')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_FORBIDDEN,
                description: 'Forbidden Error',
                content: new OAA\JsonContent(ref: '#/components/schemas/Forbidden')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNAUTHORIZED,
                description: 'Unauthorized',
                content: new OAA\JsonContent(ref: '#/components/schemas/Unauthenticated')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_INTERNAL_SERVER_ERROR,
                description: 'Server Error'
            ),
        ]
    )]
    public function show(Request $request, $id): JsonResponse
    {
        return $this->responseOk($this->userRequestService->getById((int) $id));
    }

    /**
     * @throws CustomException
     */
    #[OAA\Put(
        path: '/api/users/{id}',
        security: [['bearer' => []]],
        requestBody: new OAA\RequestBody(
            request: 'UpdateUser',
            description: 'User object to be updated',
            content: new OAA\JsonContent(ref: '#/components/schemas/UserUpdateRequest')
        ),
        tags: ['Users'],
        parameters: [
            new OAA\Parameter(
                name: 'id',
                description: 'ID of User',
                in: 'path',
                required: true,
                schema: new OAA\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OAA\Response(
                response: ResponseAlias::HTTP_OK,
                description: 'Successful',
                content: new OAA\JsonContent(ref: '#/components/schemas/UserResource')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_FORBIDDEN,
                description: 'Forbidden Error',
                content: new OAA\JsonContent(ref: '#/components/schemas/Forbidden')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNAUTHORIZED,
                description: 'Unauthorized',
                content: new OAA\JsonContent(ref: '#/components/schemas/Unauthenticated')
            ),
        ]
    )]
    public function update(UserUpdateRequest $request, $id): JsonResponse
    {
        $staffRequestDTO = $request->input('is_dit_staff', false) ? (new StaffRequestDTO)->fromRequest(
            (new Request)->replace($request->input('dit'))
        ) : null;
        $uhubRoleIds = $request->get('role_ids') ?? [];
        $ditRoleIds = isset($request->input('dit')['role_ids']) ? (array) $request->input('dit')['role_ids'] : [];

        return $this->responseOk(
            $this->userRequestService->update($request->toDto(), $staffRequestDTO, $uhubRoleIds, $ditRoleIds, (int) $id)
        );
    }

    /**
     * @throws CustomException
     */
    #[OAA\Patch(
        path: '/api/users/{id}',
        description: 'Activate/Deactivate User',
        security: [['bearer' => []]],
        requestBody: new OAA\RequestBody(
            description: 'Activate or Deactivate User',
            content: new OAA\JsonContent(
                properties: [
                    new OAA\Property(
                        property: UserColumnConstant::STATUS,
                        description: 'Active/Inactive status of the user',
                        enum: ['Active', 'Inactive']
                    ),
                ]
            )
        ),
        tags: ['Users'],
        parameters: [
            new OAA\Parameter(
                name: 'id',
                description: 'ID of User',
                in: 'path',
                required: true,
                schema: new OAA\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OAA\Response(
                response: 200,
                description: 'Successful'
            ),
            new OAA\Response(
                response: 500,
                description: 'Server Error'
            ),
        ]
    )]
    public function updateStatus(UserUpdatePatchRequest $request, $id): JsonResponse
    {
        return $this->responseUpdated($this->userRequestService->updateStatus($request, (int) $id));
    }

    #[OAA\Post(
        path: '/api/users/profile-picture/update',
        description: 'Update Profile Picture',
        security: [['bearer' => []]],
        requestBody: new OAA\RequestBody(
            required: true,
            content: new OAA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OAA\Schema(
                    properties: [
                        new OAA\Property(
                            property: 'profile_picture',
                            description: 'Profile Picture to upload',
                            type: 'string',
                            format: 'binary'
                        ),
                    ],
                    type: 'object'
                )
            )
        ),
        tags: ['Users'],
        responses: [
            new OAA\Response(
                response: 200,
                description: 'Successful'
            ),
            new OAA\Response(
                response: 500,
                description: 'Server Error'
            ),
        ]
    )]
    public function updateProfilePicture(UserProfileUpdateRequest $request): JsonResponse
    {
        return $this->responseOk($this->userRequestService->updateProfilePicture($request));
    }

    #[OAA\Get(
        path: '/api/dropdown/users',
        description: 'List all users',
        security: [['bearer' => []]],
        tags: ['Dropdown'],
        parameters: [
            new OAA\Parameter(
                name: 'role',
                description: 'Role name',
                in: 'query',
                schema: new OAA\Schema(type: 'string')
            ),
            new OAA\Parameter(
                name: 'user_id',
                description: 'ID of User',
                in: 'query',
                schema: new OAA\Schema(type: 'integer')
            ),
            new OAA\Parameter(
                name: 'status',
                description: 'User Status',
                in: 'query',
                schema: new OAA\Schema(type: 'integer')
            ),
            new OAA\Parameter(
                name: 'customer_id',
                description: 'ID of Customer',
                in: 'query',
                schema: new OAA\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OAA\Response(
                response: ResponseAlias::HTTP_OK,
                description: 'Operation  Successful'
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_FORBIDDEN,
                description: 'Forbidden Error',
                content: [new OAA\JsonContent(ref: '#/components/schemas/Forbidden')]
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNAUTHORIZED,
                description: 'Unauthorized Error',
                content: [new OAA\JsonContent(ref: '#/components/schemas/Unauthenticated')]
            ),
        ]
    )]
    public function dropdown(Request $request): JsonResponse
    {
        $userListRequestDTO = new UserListRequestDTO(
            roleId: $request->has('role_id') ? explode(',', $request->input('role_id')) : null,
            userId: $request->has('user_id') ? (int) $request->input('user_id') : null,
            customerId: $request->has('customer_id') ? (int) $request->input('customer_id') : null,
            search: $request->input('search'),
            status: $request->has('status') ? (int) $request->input('status') : Status::ACTIVE,
            platform: $request->has('platform')
                ? Platform::from($request->input('platform'))
                : null,
        );

        return $this->responseOk($this->userRequestService->getDropdownList($userListRequestDTO));
    }

    /**
     * Ignoring role id from request input
     */
    #[OAA\Post(
        path: '/api/create-neville-user',
        description: 'Create a New Neville User',
        requestBody: new OAA\RequestBody(
            description: 'Create a New Neville User',
            content: new OAA\JsonContent(ref: '#/components/schemas/UserCreateRequest')
        ),
        tags: ['Register Neville User'],
        responses: [
            new OAA\Response(
                response: ResponseAlias::HTTP_CREATED,
                description: 'Created Successfully',
                content: new OAA\JsonContent(ref: '#/components/schemas/UserResource')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_FORBIDDEN,
                description: 'Forbidden Error',
                content: new OAA\JsonContent(ref: '#/components/schemas/Forbidden')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNAUTHORIZED,
                description: 'Unauthorized Error',
                content: new OAA\JsonContent(ref: '#/components/schemas/Unauthenticated')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNPROCESSABLE_ENTITY,
                description: 'Validation failed which is unprocessable entity',
                content: new OAA\JsonContent(ref: '#/components/schemas/UnprocessableEntity')
            ),
        ]
    )]
    public function createNevilleUser(UserCreateRequest $request): JsonResponse
    {
        $requestDTO = $request->toDto();

        return $this->responseOk(
            $this->userRequestService->createNevilleUser(
                $requestDTO,
                $request->input('password'),
            )
        );
    }
}
