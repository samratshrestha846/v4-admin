<?php

namespace Modules\CarbonCredit\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\CarbonCredit\Http\Requests\CarbonCreditClaim\CarbonCreditClaimListRequest;
use Modules\CarbonCredit\Http\Requests\CarbonCreditClaim\CarbonCreditClaimRequest;
use Modules\CarbonCredit\Services\CarbonCreditClaimRequestService;
use OpenApi\Attributes as OAA;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

class CarbonCreditClaimController extends Controller
{
    use ResponseHelper;

    public function __construct(private readonly CarbonCreditClaimRequestService $creditClaimRequestService) {}

    #[
        OAA\Get(
            path: '/api/carbon-credit-claims',
            summary: 'Get list of alarm types',
            security: [['bearer' => []]],
            tags: ['CarbonCreditClaim']
        ),
        OAA\Response(
            response: Response::HTTP_OK,
            description: 'Successful operation',
            content: new OAA\JsonContent(
                properties: [
                    new OAA\Property(property: 'status', type: 'string', example: 'Ok'),
                    new OAA\Property(property: 'message', type: 'string', example: 'Operation completed successfully.'),
                    new OAA\Property(property: 'body', type: 'array', items: new OAA\Items(ref: '#/components/schemas/CarbonCreditClaimResource')),

                ]
            ),
        ),
        OAA\Response(
            response: Response::HTTP_UNAUTHORIZED,
            description: 'Unauthenticated',
            content: new OAA\JsonContent(ref: '#/components/schemas/Unauthenticated'),
        ),
        OAA\Response(
            response: Response::HTTP_FORBIDDEN,
            description: 'Forbidden',
            content: new OAA\JsonContent(ref: '#/components/schemas/Forbidden'),
        )
    ]
    public function index(CarbonCreditClaimListRequest $request): JsonResponse
    {
        return $this->responsePaginate(
            $this->creditClaimRequestService->getList($request->toDto()),
            trans('responses.general.list', ['resource' => 'Carbon Credit Claims list'])
        );
    }

    #[
        OAA\Post(
            path: '/api/carbon-credit-claims',
            summary: 'Create Carbon Credit Claims',
            security: [['bearer' => []]],
            tags: ['CarbonCreditClaim']
        ),
        OAA\RequestBody(
            required: true,
            content: new OAA\JsonContent(ref: '#/components/schemas/CarbonCreditClaimRequest'),
        ),
        OAA\Response(
            response: Response::HTTP_CREATED,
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
                        ref: '#/components/schemas/CarbonCreditClaimResource'
                    ),
                ]
            ),
        ),
        OAA\Response(
            response: Response::HTTP_UNPROCESSABLE_ENTITY,
            description: 'Validation failed which is unprocessable entity',
            content: new OAA\JsonContent(ref: '#/components/schemas/UnprocessableEntity'),
        ),
        OAA\Response(
            response: Response::HTTP_UNAUTHORIZED,
            description: 'Unauthenticated',
            content: new OAA\JsonContent(ref: '#/components/schemas/Unauthenticated'),
        ),
        OAA\Response(
            response: Response::HTTP_FORBIDDEN,
            description: 'Forbidden',
            content: new OAA\JsonContent(ref: '#/components/schemas/Forbidden'),
        )
    ]
    public function store(CarbonCreditClaimRequest $carbonCreditClaimRequest): JsonResponse
    {
        return $this->responseCreated($this->creditClaimRequestService->create($carbonCreditClaimRequest->toDto()));
    }

    #[
        OAA\Get(
            path: '/api/carbon-credit-claims/{id}',
            summary: 'Display Carbon Credit Claim Details',
            security: [['bearer' => []]],
            tags: ['CarbonCreditClaim']
        ),
        OAA\Parameter(
            name: 'id',
            description: 'Id of resource',
            in: 'path',
            schema: new OAA\Schema(type: 'mixed')
        ),
        OAA\Response(
            response: Response::HTTP_OK,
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
                        ref: '#/components/schemas/CarbonCreditClaimResource'
                    ),
                ]
            ),
        ),
        OAA\Response(
            response: Response::HTTP_NOT_FOUND,
            description: 'Not found',
            content: new OAA\JsonContent(ref: '#/components/schemas/NotFound'),
        ),
        OAA\Response(
            response: Response::HTTP_UNAUTHORIZED,
            description: 'Unauthenticated',
            content: new OAA\JsonContent(ref: '#/components/schemas/Unauthenticated'),
        ),
        OAA\Response(
            response: Response::HTTP_FORBIDDEN,
            description: 'Forbidden',
            content: new OAA\JsonContent(ref: '#/components/schemas/Forbidden'),
        )
    ]
    public function show(Request $request, int $id): JsonResponse
    {
        return $this->responseOk(
            $this->creditClaimRequestService->getById($id),
            trans('responses.general.detail', ['resource' => 'Carbon credit claim details'])
        );
    }

    #[
        OAA\Put(
            path: '/api/carbon-credit-claims/{id}',
            summary: 'Update Carbon Credit Claim Details',
            security: [['bearer' => []]],
            tags: ['CarbonCreditClaim'],
        ),
        OAA\Parameter(
            name: 'id',
            description: 'Id of resource',
            in: 'path',
            required: true,
            schema: new OAA\Schema(type: 'integer')
        ),
        OAA\RequestBody(
            required: true,
            content: new OAA\JsonContent(ref: '#/components/schemas/CarbonCreditClaimRequest'),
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
                        description: 'Item Updated successfully',
                        type: 'string',
                    ),
                    new OAA\Property(
                        property: 'body',
                        ref: '#/components/schemas/CarbonCreditClaimResource'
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
    public function update(CarbonCreditClaimRequest $request, int $id): JsonResponse
    {
        return $this->responseUpdated(
            $this->creditClaimRequestService->update($request->toDto(), $id),
            trans('responses.general.update', ['resource' => 'Alarm Type'])
        );
    }

    #[
        OAA\Delete(
            path: '/api/carbon-credit-claims/{id}',
            summary: 'Update Carbon Credit Claim Details',
            security: [['bearer' => []]],
            tags: ['CarbonCreditClaim'],
        ),
        OAA\Parameter(
            name: 'id',
            description: 'Id of resource',
            in: 'path',
            required: true,
            schema: new OAA\Schema(type: 'mixed')
        ),
        OAA\Response(
            response: ResponseAlias::HTTP_OK,
            description: 'Resource Deleted successfully',
            content: new OAA\JsonContent(
                properties: [
                    new OAA\Property(
                        property: 'status',
                        description: 'status',
                        type: 'string',
                    ),
                    new OAA\Property(
                        property: 'message',
                        description: 'Item Updated successfully',
                        type: 'string',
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
    public function delete(Request $request, int $id): JsonResponse
    {
        $this->creditClaimRequestService->delete($id);

        return $this->responseUpdated(
            [],
            trans('responses.general.delete', ['resource' => 'Carbon Credit Claim Deleted successfully']),
        );
    }
}
