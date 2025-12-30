<?php

declare(strict_types=1);

namespace Modules\Setting\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Exceptions\CustomException;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Setting\Exports\UdoseStopReasonReportExport;
use Modules\Setting\Http\Requests\UdoseStopReason\UdoseStopReasonListRequest;
use Modules\Setting\Http\Requests\UdoseStopReason\UdoseStopReasonReportRequest;
use Modules\Setting\Http\Requests\UdoseStopReason\UdoseStopReasonRequest;
use Modules\Setting\Services\UdoseStopReasonRequestService;
use OpenApi\Attributes as OAA;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

class UdoseStopReasonController extends Controller
{
    use ResponseHelper;

    public function __construct(private readonly UdoseStopReasonRequestService $service) {}

    #[
        OAA\Get(
            path: '/api/udose-stop-reasons',
            summary: 'Get list of Udose Stop Reasons',
            security: [['bearer' => []]],
            tags: ['Udose Stop Reason'],
        ),
        OAA\Parameter(
            name: 'site_id',
            description: 'ID of the site',
            in: 'query',
            schema: new OAA\Schema(type: 'int', format: 'int64'),
        ),
        OAA\Parameter(
            name: 'customer_property_id',
            description: 'ID of the customer property',
            in: 'query',
            schema: new OAA\Schema(type: 'int', format: 'int64'),
        ),
        OAA\Parameter(
            name: 'customer_id',
            description: 'ID of the customer',
            in: 'query',
            schema: new OAA\Schema(type: 'int', format: 'int64'),
        ),
        OAA\Parameter(
            name: 'sort',
            description: 'Column name',
            in: 'query',
            schema: new OAA\Schema(type: 'string'),
        ),
        OAA\Parameter(
            name: 'direction',
            description: 'Sorting direction',
            in: 'query',
            schema: new OAA\Schema(type: 'string'),
        ),
        OAA\Response(
            response: ResponseAlias::HTTP_OK,
            description: 'Successful operation',
            content: new OAA\JsonContent(
                properties: [
                    new OAA\Property(property: 'status', type: 'string', example: 'Ok'),
                    new OAA\Property(property: 'message', type: 'string', example: 'Operation completed successfully.'),
                    new OAA\Property(property: 'data', type: 'array', items: new OAA\Items(ref: '#/components/schemas/UdoseStopReasonResource')),
                    new OAA\Property(property: 'meta_data', type: 'array', items: new OAA\Items(ref: '#/components/schemas/Pagination')),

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
    public function index(UdoseStopReasonListRequest $request): JsonResponse
    {
        return $this->responsePaginate($this->service->getList($request->toDTO()));
    }

    #[
        OAA\Get(
            path: '/api/udose-stop-reasons/{id}',
            summary: 'Display Udose Stop Reason Details',
            security: [['bearer' => []]],
            tags: ['Udose Stop Reason']
        ),
        OAA\Parameter(
            name: 'id',
            description: 'Id of resource',
            in: 'path',
            schema: new OAA\Schema(type: 'int', format: 'int64'),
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
                        example: 'Ok'
                    ),
                    new OAA\Property(
                        property: 'message',
                        description: 'Item Fetched successfully',
                        type: 'string',
                        example: 'Item fetched successfully'
                    ),
                    new OAA\Property(
                        property: 'body',
                        ref: '#/components/schemas/UdoseStopReasonResource'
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
        return $this->responseOk($this->service->getDetail($request, $id));
    }

    /**
     * @throws CustomException
     */
    #[
        OAA\Post(
            path: '/api/udose-stop-reasons',
            summary: 'Create Udose Stop Reason',
            security: [['bearer' => []]],
            tags: ['Udose Stop Reason']
        ),
        OAA\RequestBody(
            required: true,
            content: new OAA\JsonContent(ref: '#/components/schemas/UdoseStopReasonRequest'),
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
                        ref: '#/components/schemas/UdoseStopReasonResource'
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
    public function store(UdoseStopReasonRequest $request): JsonResponse
    {
        return $this->responseCreated($this->service->create($request));
    }

    #[
        OAA\Delete(
            path: '/api/udose-stop-reasons/{id}',
            summary: 'Delete Udose Stop Reason',
            security: [['bearer' => []]],
            tags: ['Udose Stop Reason']
        ),
        OAA\Parameter(
            name: 'id',
            description: 'Id of resource',
            in: 'path',
            schema: new OAA\Schema(type: 'int', format: 'int64')
        ),
        OAA\Response(
            response: ResponseAlias::HTTP_ACCEPTED,
            description: 'Deleted successfully',
            content: new OAA\JsonContent(
                properties: [
                    new OAA\Property(
                        property: 'status',
                        description: 'status',
                        type: 'string',
                    ),
                    new OAA\Property(
                        property: 'message',
                        description: 'Deleted successfully',
                        type: 'string',
                    ),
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
            content: new OAA\JsonContent(ref: '#/components/schemas/Forbidden')
        )
    ]
    public function destroy(Request $request, int $id): JsonResponse
    {
        $this->service->destroy($id);

        return $this->responseDeleted();
    }

    #[
        OAA\Put(
            path: '/api/udose-stop-reasons/{id}',
            summary: 'Update Udose Stop Reason Details',
            security: [['bearer' => []]],
            tags: ['Udose Stop Reason'],
        ),
        OAA\Parameter(
            name: 'id',
            description: 'Id of resource',
            in: 'path',
            required: true,
            schema: new OAA\Schema(type: 'int', format: 'int64')
        ),
        OAA\RequestBody(
            required: true,
            content: new OAA\JsonContent(ref: '#/components/schemas/UdoseStopReasonRequest'),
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
                        ref: '#/components/schemas/UdoseStopReasonResource'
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
    public function update(UdoseStopReasonRequest $request, int $id): JsonResponse
    {
        return $this->responseUpdated($this->service->update($request->toDTO(), $id));
    }

    #[
        OAA\Get(
            path: '/api/export/udose-stop-reasons',
            summary: 'Export Udose Stop Reason Data',
            security: [['bearer' => []]],
            tags: ['Export'],
        ),
        OAA\Parameter(
            name: 'site_id',
            description: 'ID of the site',
            in: 'query',
            schema: new OAA\Schema(type: 'int', format: 'int64'),
        ),
        OAA\Parameter(
            name: 'customer_property_id',
            description: 'ID of the customer property',
            in: 'query',
            schema: new OAA\Schema(type: 'int', format: 'int64'),
        ),
        OAA\Parameter(
            name: 'customer_id',
            description: 'ID of the customer',
            in: 'query',
            schema: new OAA\Schema(type: 'int'),
        ),
        OAA\Parameter(
            name: 'date_form',
            description: 'Start Date',
            in: 'query',
            schema: new OAA\Schema(type: 'string'),
        ),
        OAA\Parameter(
            name: 'date_to',
            description: 'End Date',
            in: 'query',
            schema: new OAA\Schema(type: 'string', format: 'int64'),
        ),
        OAA\Response(
            response: ResponseAlias::HTTP_OK,
            description: 'Resource fetched successfully',
            content: new OAA\Attachable,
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
    public function export(UdoseStopReasonReportRequest $request): BinaryFileResponse
    {
        $exportable = $this->service->getExportData($request->toDTO());

        return Excel::download(new UdoseStopReasonReportExport($exportable), 'udose-stop-reason.xlsx', \Maatwebsite\Excel\Excel::XLSX);
    }
}
