<?php

namespace Modules\CarbonCredit\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\CarbonCredit\Http\Requests\CarbonCredit\CarbonCreditPerformerListRequest;
use Modules\CarbonCredit\Services\CarbonCreditRequestService;
use OpenApi\Attributes as OAA;
use OpenApi\Attributes\JsonContent;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

class CarbonCreditController extends Controller
{
    use ResponseHelper;

    public function __construct(
        protected readonly CarbonCreditRequestService $carbonCreditRequestService
    ) {}

    #[OAA\Get(
        path: '/api/sites/{id}/carbon-credits',
        summary: 'Get Carbon Credit Details',
        security: [['bearer' => []]],
        tags: ['Carbon Credit'],
        parameters: [
            new OAA\Parameter(
                name: 'id',
                description: 'ID of the Site',
                in: 'path',
                required: true,
                schema: new OAA\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OAA\Response(
                response: ResponseAlias::HTTP_OK,
                description: 'Successful',
                content: new JsonContent(
                    properties: [
                        new OAA\Property(
                            property: 'status',
                            description: 'Status of the response',
                            type: 'string',
                            example: 'Ok'
                        ),
                        new OAA\Property(
                            property: 'message',
                            description: 'Message describing the outcome of the operation',
                            type: 'string',
                            example: 'Operation completed successfully.'
                        ),
                        new OAA\Property(
                            property: 'body',
                            description: 'List of claimed data items',
                            type: 'array',
                            items: new OAA\Items(
                                properties: [
                                    new OAA\Property(
                                        property: 'total',
                                        description: 'Total',
                                        type: 'float',
                                        example: 1.09
                                    ),
                                    new OAA\Property(
                                        property: 'last_six_months',
                                        description: 'Emissions in the last six months, rounded to two decimals',
                                        type: 'float',
                                        example: 2.45
                                    ),
                                    new OAA\Property(
                                        property: 'last_three_months',
                                        description: 'Emissions in the last three months, rounded to two decimals',
                                        type: 'float',
                                        example: 1.87
                                    ),
                                    new OAA\Property(
                                        property: 'last_month',
                                        description: 'Emissions in the last month, rounded to two decimals',
                                        type: 'float',
                                        example: 0.92
                                    ),
                                    new OAA\Property(
                                        property: 'last_seven_days',
                                        description: 'Emissions in the last seven days, rounded to two decimals',
                                        type: 'float',
                                        example: 0.34
                                    ),
                                    new OAA\Property(
                                        property: 'baseline_emission_in_last_seven_days',
                                        description: 'Baseline emissions in the last seven days, rounded to two decimals',
                                        type: 'float',
                                        example: 0.30
                                    ),
                                    new OAA\Property(
                                        property: 'project_emission_in_last_seven_days',
                                        description: 'Project emissions in the last seven days, rounded to two decimals',
                                        type: 'float',
                                        example: 0.42
                                    ),
                                ])
                        ),
                    ],

                )
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_FORBIDDEN,
                description: 'Forbidden Error',
                content: new JsonContent(ref: '#/components/schemas/Forbidden')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNAUTHORIZED,
                description: 'Unauthorized',
                content: new JsonContent(ref: '#/components/schemas/Unauthenticated')
            ),
        ]
    )]
    public function carbonCredits(Request $request, int $id): JsonResponse
    {
        return $this->responseOk($this->carbonCreditRequestService->getCarbonCreditDetails($request, $id));
    }

    #[OAA\Get(
        path: '/api/kpis/carbon-credits',
        summary: 'Get carbon credit aggregate values',
        security: [['bearer' => []]],
        tags: ['Carbon Credit KPI'],
        parameters: [
            new OAA\Parameter(
                name: 'customer_id',
                description: 'ID of the Customer',
                in: 'path',
                schema: new OAA\Schema(type: 'integer')
            ),
            new OAA\Parameter(
                name: 'customer_property_id',
                description: 'ID of the Customer Property',
                in: 'path',
                schema: new OAA\Schema(type: 'integer')
            ),
            new OAA\Parameter(
                name: 'site_id',
                description: 'ID of the Site',
                in: 'path',
                schema: new OAA\Schema(type: 'integer')
            ),
            new OAA\Parameter(
                name: 'date_from',
                description: 'Date from',
                in: 'path',
                schema: new OAA\Schema(type: 'string', format: 'date')
            ),
            new OAA\Parameter(
                name: 'date_to',
                description: 'Date To',
                in: 'path',
                schema: new OAA\Schema(type: 'string', format: 'date')
            ),

        ],
        responses: [
            new OAA\Response(
                response: ResponseAlias::HTTP_OK,
                description: 'Successful',
                content: new JsonContent(
                    properties: [
                        new OAA\Property(
                            property: 'status',
                            description: 'Status of the response',
                            type: 'string',
                            example: 'Ok'
                        ),
                        new OAA\Property(
                            property: 'message',
                            description: 'Message describing the outcome of the operation',
                            type: 'string',
                            example: 'Operation completed successfully.'
                        ),
                        new OAA\Property(
                            property: 'body',
                            description: 'List of claimed data items',
                            type: 'array',
                            items: new OAA\Items(
                                properties: [])
                        ),
                    ],

                )
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_FORBIDDEN,
                description: 'Forbidden Error',
                content: new JsonContent(ref: '#/components/schemas/Forbidden')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNAUTHORIZED,
                description: 'Unauthorized',
                content: new JsonContent(ref: '#/components/schemas/Unauthenticated')
            ),
        ]
    )]
    public function carbonCreditKpi(CarbonCreditPerformerListRequest $request): JsonResponse
    {
        return $this->responseOk($this->carbonCreditRequestService->getCarbonCreditAggregateValues($request->toDto()));
    }

    #[OAA\Get(
        path: '/api/kpis/carbon-emission-reductions',
        summary: 'Get carbon credit aggregate values',
        security: [['bearer' => []]],
        tags: ['Carbon Credit KPI'],
        responses: [
            new OAA\Response(
                response: ResponseAlias::HTTP_OK,
                description: 'Successful',
                content: new JsonContent(
                    properties: [
                        new OAA\Property(
                            property: 'status',
                            description: 'Status of the response',
                            type: 'string',
                            example: 'Ok'
                        ),
                        new OAA\Property(
                            property: 'message',
                            description: 'Message describing the outcome of the operation',
                            type: 'string',
                            example: 'Operation completed successfully.'
                        ),
                        new OAA\Property(
                            property: 'body',
                            description: 'List of claimed data items',
                            type: 'array',
                            items: new OAA\Items(
                                properties: [])
                        ),
                    ],

                )
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_FORBIDDEN,
                description: 'Forbidden Error',
                content: new JsonContent(ref: '#/components/schemas/Forbidden')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNAUTHORIZED,
                description: 'Unauthorized',
                content: new JsonContent(ref: '#/components/schemas/Unauthenticated')
            ),
        ]
    )]
    public function carbonCreditEmissions(CarbonCreditPerformerListRequest $request): JsonResponse
    {
        return $this->responseOk($this->carbonCreditRequestService->getCarbonCreditAggregateValuesJByAYear($request->toDto()));
    }
}
