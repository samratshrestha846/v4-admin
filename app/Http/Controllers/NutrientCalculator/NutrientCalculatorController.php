<?php

namespace App\Http\Controllers\NutrientCalculator;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\NutrientCalculator\DoseRate\DoseRateCalculatorRequest;
use App\Http\Requests\NutrientCalculator\NutrientCalculatorRequest;
use App\Http\Requests\NutrientCalculator\NutrientCalculatorRequestDTO;
use App\Repositories\NutrientCalculator\NutrientCalculatorInterface;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

class NutrientCalculatorController extends Controller
{
    use ResponseHelper;

    public function __construct(protected NutrientCalculatorInterface $nutrientCalculatorInterface) {}

    #[OA\Post(
        path: '/api/nutritional-cost-analysis',
        description: 'Calculates nutrient based on the given inputs',
        summary: 'Nutritional Cost Analysis',
        security: [['bearer' => []]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(ref: '#/components/schemas/NutrientCalculatorRequest')
        ),
        tags: ['Calculator'],
        responses: [
            new OA\Response(
                response: ResponseAlias::HTTP_CREATED,
                description: 'Created Successfully',
                content: new OA\MediaType(
                    mediaType: 'application/json',
                    schema: new OA\Schema(
                        properties: [
                            new OA\Property(property: 'status', type: 'string', example: 'ok'),
                            new OA\Property(property: 'message', type: 'string', example: 'Operation Successfully'),
                            new OA\Property(property: 'body', properties: [
                                new OA\Property(property: 'supplementName', type: 'string', example: 'uPro Orange'),
                                new OA\Property(property: 'supplementIntake', type: 'number', example: '5.0'),
                                new OA\Property(property: 'costPerHeadPerDay', type: 'number', example: 0.12),
                                new OA\Property(property: 'totalNutrientInGrams', type: 'number', example: 20.5),
                                new OA\Property(property: 'waterIntake', type: 'number', example: 30.0),
                                new OA\Property(property: 'doseRate', type: 'integer', example: 5),
                                new OA\Property(property: 'triggerPoint', type: 'number', example: 30.0),
                                new OA\Property(property: 'concentration', type: 'number', example: 15.2),
                            ], type: 'object'),

                        ],
                        type: 'object'
                    )
                )
            ),
            new OA\Response(
                response: ResponseAlias::HTTP_FORBIDDEN,
                description: 'Forbidden Error',
                content: new OA\JsonContent(ref: '#/components/schemas/Forbidden')
            ),
            new OA\Response(
                response: ResponseAlias::HTTP_UNAUTHORIZED,
                description: 'Unauthorized Error',
                content: new OA\JsonContent(ref: '#/components/schemas/Unauthenticated')
            ),
            new OA\Response(
                response: ResponseAlias::HTTP_UNPROCESSABLE_ENTITY,
                description: 'Validation failed which is unprocessable entity',
                content: new OA\JsonContent(ref: '#/components/schemas/UnprocessableEntity')
            ),
        ]
    )]
    public function index(NutrientCalculatorRequest $request): JsonResponse
    {
        $requestDTO = (new NutrientCalculatorRequestDTO(
            supplementId: (int) $request->input('supplementId'),
            targetMineral: (string) $request->input('target_mineral'),
            targetMineralAmount: (float) $request->input('target_mineral_amount'),
            waterIntake: (float) $request->input('waterIntake'),
            price: (float) $request->input('price'),
        ));

        return $this->responseOk($this->nutrientCalculatorInterface->index($requestDTO));
    }

    #[OA\Post(
        path: '/api/dose-rate-calculators',
        description: 'Calculates cost feed based on the given inputs',
        summary: 'Dose Rate Calculator',
        security: [['bearer' => []]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(ref: '#/components/schemas/DoseRateCalculatorRequest')
        ),
        tags: ['Calculator'],
        responses: [
            new OA\Response(
                response: ResponseAlias::HTTP_CREATED,
                description: 'Created Successfully',
                content: new OA\MediaType(
                    mediaType: 'application/json',
                    schema: new OA\Schema(
                        properties: [
                            new OA\Property(property: 'status', type: 'string', example: 'ok'),
                            new OA\Property(property: 'message', type: 'string', example: 'Operation Successfully'),
                            new OA\Property(property: 'body', properties: [
                                new OA\Property(property: 'supplement_name', type: 'string', example: 'uPro Orange'),
                                new OA\Property(property: 'supplement_intake_in_ml', type: 'number', example: '5.0'),
                                new OA\Property(property: 'total_nutrients_in_g', type: 'number', example: 20.5),
                                new OA\Property(property: 'trigger_point_in_l', type: 'number', example: 30.0),
                                new OA\Property(property: 'concentration', type: 'number', example: 15.2),
                                new OA\Property(property: 'breakdowns', type: 'object',
                                    example: [
                                        'sulphur' => 0.9,
                                        'nitrogen' => 9.207,
                                        'phosphorus' => 2.376,
                                        'crude_protein' => 57.546,
                                        'urea_equivalent' => 20.016,
                                    ],
                                    additionalProperties: new OA\AdditionalProperties(type: 'number', example: 15.2)
                                ),
                            ], type: 'object'),

                        ],
                        type: 'object'
                    )
                )
            ),
            new OA\Response(
                response: ResponseAlias::HTTP_FORBIDDEN,
                description: 'Forbidden Error',
                content: new OA\JsonContent(ref: '#/components/schemas/Forbidden')
            ),
            new OA\Response(
                response: ResponseAlias::HTTP_UNAUTHORIZED,
                description: 'Unauthorized Error',
                content: new OA\JsonContent(ref: '#/components/schemas/Unauthenticated')
            ),
            new OA\Response(
                response: ResponseAlias::HTTP_UNPROCESSABLE_ENTITY,
                description: 'Validation failed which is unprocessable entity',
                content: new OA\JsonContent(ref: '#/components/schemas/UnprocessableEntity')
            ),
        ]
    )]
    public function doseRateCalculators(DoseRateCalculatorRequest $request): JsonResponse
    {
        return $this->responseOk($this->nutrientCalculatorInterface->calculateDoseRate($request->toDTO()));
    }
}
