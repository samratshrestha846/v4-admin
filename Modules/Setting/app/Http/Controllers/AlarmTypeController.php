<?php

declare(strict_types=1);

namespace Modules\Setting\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Setting\Http\Requests\AlarmType\AlarmTypeListRequest;
use Modules\Setting\Http\Requests\AlarmType\AlarmTypeRequest;
use Modules\Setting\Services\AlarmTypeRequestService;
use OpenApi\Attributes as OAA;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

class AlarmTypeController extends Controller
{
    use ResponseHelper;

    public function __construct(public readonly AlarmTypeRequestService $service) {}

    #[
        OAA\Get(
            path: '/api/alarm-types',
            summary: 'Get list of alarm types',
            security: [['bearer' => []]],
            tags: ['AlarmType'],
        ),
        OAA\Parameter(
            name: 'severity_level',
            description: 'Severity level',
            in: 'query',
            schema: new OAA\Schema(type: 'string', enum: ['Caution' => 'Caution', 'Alert' => 'Alert', 'Alarm' => 'Alarm'])
        ),
        OAA\Parameter(
            name: 'status',
            description: 'status',
            in: 'query',
            schema: new OAA\Schema(type: 'bool', enum: ['0' => '0-Inactive', '1' => '1-Active']),
        ),
        OAA\Parameter(
            name: 'visible_to_customers',
            description: 'visible_to_customers',
            in: 'query',
            schema: new OAA\Schema(type: 'bool', enum: ['0' => '0-Internal Access Only', '1' => '1-Yes, Visible to Customer']),
        ),
        OAA\Response(
            response: ResponseAlias::HTTP_OK,
            description: 'Successful operation',
            content: new OAA\JsonContent(
                properties: [
                    new OAA\Property(property: 'status', type: 'string', example: 'Ok'),
                    new OAA\Property(property: 'message', type: 'string', example: 'Operation completed successfully.'),
                    new OAA\Property(property: 'body', type: 'array', items: new OAA\Items(ref: '#/components/schemas/AlarmTypeResource')),

                ]
            ),
        ),
        OAA\Response(
            response: ResponseAlias::HTTP_UNAUTHORIZED,
            description: 'Unauthenticated',
            content: new OAA\JsonContent(ref: '#/components/schemas/Unauthenticated'),
        ),
        OAA\Response(
            response: ResponseAlias::HTTP_FORBIDDEN,
            description: 'Forbidden',
            content: new OAA\JsonContent(ref: '#/components/schemas/Forbidden'),
        )
    ]
    public function index(AlarmTypeListRequest $request): JsonResponse
    {
        return $this->responsePaginate(
            $this->service->getList($request->toDto()),
            trans('responses.general.list', ['resource' => 'Alarm Type'])
        );
    }

    #[
        OAA\Get(
            path: '/api/dropdown/alarm-types',
            summary: 'Get list of alarm types',
            security: [['bearer' => []]],
            tags: ['AlarmType'],
        ),
        OAA\Response(
            response: ResponseAlias::HTTP_OK,
            description: 'Successful operation',
            content: new OAA\JsonContent(
                properties: [
                    new OAA\Property(property: 'status', type: 'string', example: 'Ok'),
                    new OAA\Property(property: 'message', type: 'string', example: 'Operation completed successfully.'),
                    new OAA\Property(property: 'body', type: 'array', items: new OAA\Items(ref: '#/components/schemas/AlarmTypeShortResource')),

                ]
            ),
        ),
        OAA\Response(
            response: ResponseAlias::HTTP_UNAUTHORIZED,
            description: 'Unauthenticated',
            content: new OAA\JsonContent(ref: '#/components/schemas/Unauthenticated'),
        ),
        OAA\Response(
            response: ResponseAlias::HTTP_FORBIDDEN,
            description: 'Forbidden',
            content: new OAA\JsonContent(ref: '#/components/schemas/Forbidden'),
        )
    ]
    public function dropdown(AlarmTypeListRequest $request): JsonResponse
    {
        return $this->responseOk(
            $this->service->getDropdown($request->toDto()),
            trans('responses.general.list', ['resource' => 'Alarm Type Dropdown'])
        );
    }

    #[
        OAA\Post(
            path: '/api/alarm-types',
            summary: 'Create Alarm Type',
            security: [['bearer' => []]],
            tags: ['AlarmType']
        ),
        OAA\RequestBody(
            required: true,
            content: new OAA\JsonContent(ref: '#/components/schemas/AlarmTypeRequest'),
        ),
        OAA\Response(
            response: ResponseAlias::HTTP_CREATED,
            description: 'Successful operation',
            content: new OAA\JsonContent(
                properties: [
                    new OAA\Property(
                        property: 'status',
                        description: 'status',
                        type: 'string',
                    ),
                    new OAA\Property(
                        property: 'message',
                        description: 'Item Created successfully',
                        type: 'string',
                    ),
                    new OAA\Property(
                        property: 'body',
                        ref: '#/components/schemas/AlarmTypeResource'
                    ),
                ]
            ),
        ),
        OAA\Response(
            response: ResponseAlias::HTTP_UNPROCESSABLE_ENTITY,
            description: 'Validation failed which is unprocessable entity',
            content: new OAA\JsonContent(ref: '#/components/schemas/UnprocessableEntity'),
        ),
        OAA\Response(
            response: ResponseAlias::HTTP_UNAUTHORIZED,
            description: 'Unauthenticated',
            content: new OAA\JsonContent(ref: '#/components/schemas/Unauthenticated'),
        ),
        OAA\Response(
            response: ResponseAlias::HTTP_FORBIDDEN,
            description: 'Forbidden',
            content: new OAA\JsonContent(ref: '#/components/schemas/Forbidden'),
        )
    ]
    public function store(AlarmTypeRequest $request): JsonResponse
    {
        return $this->responseCreated(
            $this->service->create($request->toDto()),
            trans('responses.general.create', ['resource' => 'Alarm Type'])
        );
    }

    #[
        OAA\Get(
            path: '/api/alarm-types/{id}',
            summary: 'Display Alarm Type Details',
            security: [['bearer' => []]],
            tags: ['AlarmType']
        ),
        OAA\Parameter(
            name: 'id',
            description: 'Id of resource',
            in: 'path',
            schema: new OAA\Schema(type: 'mixed')
        ),
        OAA\Response(
            response: ResponseAlias::HTTP_OK,
            description: 'Resource fetched successfully',
            content: new OAA\JsonContent(
                properties: [
                    new OAA\Property(
                        property: 'status',
                        description: 'status',
                        type: 'string',
                    ),
                    new OAA\Property(
                        property: 'message',
                        description: 'Item Created successfully',
                        type: 'string',
                    ),
                    new OAA\Property(
                        property: 'body',
                        ref: '#/components/schemas/AlarmTypeResource'
                    ),
                ]
            ),
        ),
        OAA\Response(
            response: ResponseAlias::HTTP_NOT_FOUND,
            description: 'Not found',
            content: new OAA\JsonContent(ref: '#/components/schemas/NotFound'),
        ),
        OAA\Response(
            response: ResponseAlias::HTTP_UNAUTHORIZED,
            description: 'Unauthenticated',
            content: new OAA\JsonContent(ref: '#/components/schemas/Unauthenticated'),
        ),
        OAA\Response(
            response: ResponseAlias::HTTP_FORBIDDEN,
            description: 'Forbidden',
            content: new OAA\JsonContent(ref: '#/components/schemas/Forbidden'),
        )
    ]
    public function show(Request $request, int $id): JsonResponse
    {
        return $this->responseOk(
            $this->service->getById($id),
            trans('responses.general.detail', ['resource' => 'Alarm Type'])
        );
    }

    #[
        OAA\Put(
            path: '/api/alarm-types/{id}',
            summary: 'Update Alarm Type Details',
            security: [['bearer' => []]],
            tags: ['AlarmType'],
        ),
        OAA\Parameter(
            name: 'id',
            description: 'Id of resource',
            in: 'path',
            required: true,
            schema: new OAA\Schema(type: 'mixed')
        ),
        OAA\RequestBody(
            required: true,
            content: new OAA\JsonContent(ref: '#/components/schemas/AlarmTypeRequest'),
        ),
        OAA\Response(
            response: ResponseAlias::HTTP_OK,
            description: 'Resource fetched successfully',
            content: new OAA\JsonContent(
                properties: [
                    new OAA\Property(
                        property: 'status',
                        description: 'status',
                        type: 'string',
                    ),
                    new OAA\Property(
                        property: 'message',
                        description: 'Item Created successfully',
                        type: 'string',
                    ),
                    new OAA\Property(
                        property: 'body',
                        ref: '#/components/schemas/AlarmTypeResource'
                    ),
                ]
            ),
        ),
        OAA\Response(
            response: ResponseAlias::HTTP_NOT_FOUND,
            description: 'Not found',
            content: new OAA\JsonContent(ref: '#/components/schemas/NotFound'),
        ),
        OAA\Response(
            response: ResponseAlias::HTTP_UNPROCESSABLE_ENTITY,
            description: 'Validation failed which is unprocessable entity',
            content: new OAA\JsonContent(ref: '#/components/schemas/UnprocessableEntity'),
        ),
        OAA\Response(
            response: ResponseAlias::HTTP_UNAUTHORIZED,
            description: 'Unauthenticated',
            content: new OAA\JsonContent(ref: '#/components/schemas/Unauthenticated'),
        ),
        OAA\Response(
            response: ResponseAlias::HTTP_FORBIDDEN,
            description: 'Forbidden',
            content: new OAA\JsonContent(ref: '#/components/schemas/Forbidden'),
        )
    ]
    public function update(AlarmTypeRequest $request, int $id): JsonResponse
    {
        return $this->responseUpdated(
            $this->service->update($request->toDto(), $id),
            trans('responses.general.update', ['resource' => 'Alarm Type'])
        );
    }
}
