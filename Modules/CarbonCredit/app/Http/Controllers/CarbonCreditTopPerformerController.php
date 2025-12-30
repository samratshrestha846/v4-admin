<?php

namespace Modules\CarbonCredit\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Modules\CarbonCredit\Http\Requests\CarbonCredit\CarbonCreditPerformerListRequest;
use Modules\CarbonCredit\Services\CarbonCreditRequestService;
use OpenApi\Attributes as OAA;

class CarbonCreditTopPerformerController extends Controller
{
    use ResponseHelper;

    public function __construct(private readonly CarbonCreditRequestService $carbonCreditRequestService) {}

    #[
        OAA\Get(
            path: '/api/kpis/carbon-credits/top-performers/sites',
            summary: 'Get list of top performers by sites',
            security: [['bearer' => []]],
            tags: ['CarbonCreditTopPerformer'],
            parameters: [
                new OAA\Parameter(
                    name: 'customer_id',
                    description: 'Customer Id',
                    in: 'query',
                    schema: new OAA\Schema(type: 'integer', format: 'int')
                ),
                new OAA\Parameter(
                    name: 'customer_property_id',
                    description: 'Customer Property Id',
                    in: 'query',
                    schema: new OAA\Schema(type: 'integer', format: 'int')
                ),
                new OAA\Parameter(
                    name: 'date_from',
                    description: 'Search From ',
                    in: 'query',
                    schema: new OAA\Schema(type: 'string', format: 'date')
                ),
                new OAA\Parameter(
                    name: 'date_to',
                    description: 'Search Date To',
                    in: 'query',
                    schema: new OAA\Schema(type: 'string', format: 'date')
                ),
                new OAA\Parameter(
                    name: 'page_size',
                    description: 'Page Size',
                    in: 'query',
                    schema: new OAA\Schema(type: 'integer', format: 'int')
                ),
                new OAA\Parameter(
                    name: 'page',
                    description: 'Page Number',
                    in: 'query',
                    schema: new OAA\Schema(type: 'integer', format: 'int')
                ),

            ]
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
    public function siteCarbonCreditPerformer(CarbonCreditPerformerListRequest $request): JsonResponse
    {
        return $this->responsePaginate(
            $this->carbonCreditRequestService->topSitePerformer($request->toDto()),
            trans('responses.general.list', ['resource' => 'Carbon Credit Claims list'])
        );
    }

    #[
        OAA\Get(
            path: '/api/kpis/carbon-credits/top-performers/customer-properties',
            summary: 'Get list of top performers by customer properties',
            security: [['bearer' => []]],
            tags: ['CarbonCreditTopPerformer'],
            parameters: [
                new OAA\Parameter(
                    name: 'customer_id',
                    description: 'Customer Id',
                    in: 'query',
                    schema: new OAA\Schema(type: 'integer', format: 'int')
                ),
                new OAA\Parameter(
                    name: 'date_from',
                    description: 'Search From ',
                    in: 'query',
                    schema: new OAA\Schema(type: 'string', format: 'date')
                ),
                new OAA\Parameter(
                    name: 'date_to',
                    description: 'Search Date To',
                    in: 'query',
                    schema: new OAA\Schema(type: 'string', format: 'date')
                ),
                new OAA\Parameter(
                    name: 'page_size',
                    description: 'Page Size',
                    in: 'query',
                    schema: new OAA\Schema(type: 'integer', format: 'int')
                ),
                new OAA\Parameter(
                    name: 'page',
                    description: 'Page Number',
                    in: 'query',
                    schema: new OAA\Schema(type: 'integer', format: 'int')
                ),

            ]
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
    public function customerPropertyCarbonCreditPerformer(CarbonCreditPerformerListRequest $request): JsonResponse
    {
        return $this->responsePaginate(
            $this->carbonCreditRequestService->topCustomerPropertyPerformer($request->toDto()),
            trans('responses.general.list', ['resource' => 'Carbon Credit Claims list'])
        );
    }

    #[
        OAA\Get(
            path: '/api/kpis/carbon-credits/top-performers/customers',
            summary: 'Get list of top performers by sites',
            security: [['bearer' => []]],
            tags: ['CarbonCreditTopPerformer'],
            parameters: [
                new OAA\Parameter(
                    name: 'date_from',
                    description: 'Search From ',
                    in: 'query',
                    schema: new OAA\Schema(type: 'string', format: 'date')
                ),
                new OAA\Parameter(
                    name: 'date_to',
                    description: 'Search Date To',
                    in: 'query',
                    schema: new OAA\Schema(type: 'string', format: 'date')
                ),
                new OAA\Parameter(
                    name: 'page_size',
                    description: 'Page Size',
                    in: 'query',
                    schema: new OAA\Schema(type: 'integer', format: 'int')
                ),
                new OAA\Parameter(
                    name: 'page',
                    description: 'Page Number',
                    in: 'query',
                    schema: new OAA\Schema(type: 'integer', format: 'int')
                ),

            ]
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
    public function customerCarbonCreditPerformer(CarbonCreditPerformerListRequest $request): JsonResponse
    {
        return $this->responsePaginate(
            $this->carbonCreditRequestService->topCustomerPerformer($request->toDto()),
            trans('responses.general.list', ['resource' => 'Carbon Credit Claims list'])
        );
    }
}
