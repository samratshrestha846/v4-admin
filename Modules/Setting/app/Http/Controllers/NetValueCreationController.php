<?php

declare(strict_types=1);

namespace Modules\Setting\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Modules\Setting\Http\Requests\NetValue\NetValueCreationRequest;
use OpenApi\Attributes as OAA;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

class NetValueCreationController extends Controller
{
    use ResponseHelper;

    public function __construct() {}

    #[OAA\Post(path: '/api/net-value-creations', summary: 'Get the net value creations data', security: [['bearer' => []]], tags: ['Net Value Creations'], ), OAA\RequestBody(required: true, content: new OAA\JsonContent(
        properties: [
            new OAA\Property(property: 'dosing_rate', type: 'number'),
            new OAA\Property(property: 'water_consumption_per_day', type: 'number'),
            new OAA\Property(property: 'supplement_id', type: 'number'),
            new OAA\Property(property: 'price_per_litre', type: 'number'),
            new OAA\Property(property: 'days_of_supplementing', type: 'number'),
            new OAA\Property(property: 'livestock_head_count', type: 'number'),
            new OAA\Property(property: 'cattle_price_per_kg', type: 'number'),
            new OAA\Property(property: 'increase_in_average_daily_gain_in_gm', type: 'number'),
            new OAA\Property(property: 'price_per_cattle', type: 'number'),
            new OAA\Property(property: 'fertility_rate_increase_percentage', type: 'number'),
        ]
    ), ), OAA\Response(response: ResponseAlias::HTTP_OK, description: 'Successful operation', content: new OAA\JsonContent(
        properties: [
            new OAA\Property(property: 'status', type: 'string', example: 'Ok'),
            new OAA\Property(property: 'message', type: 'string', example: 'Operation completed successfully.'),
            new OAA\Property(
                property: 'body',
                properties: [
                    new OAA\Property(property: 'cost_per_head_per_day', type: 'number', example: '0.16'),
                    new OAA\Property(property: 'total_cost_per_season', type: 'number', example: '32000'),
                    new OAA\Property(property: 'value_from_weight_gain', type: 'number', example: '64000'),
                    new OAA\Property(property: 'value_from_fertility', type: 'number', example: '64000'),
                    new OAA\Property(property: 'total_value_creation', type: 'number', example: '96000'),
                    new OAA\Property(property: 'increase_in_average_daily_gain_in_gm', type: 'number', example: '96000'),
                    new OAA\Property(property: 'fertility_rate_increase_percentage', type: 'number', example: '96000'),
                    new OAA\Property(property: 'average_cattle_weight_in_kg', type: 'number', example: '96000'),
                ], type: 'object'
            ),
            new OAA\Property(
                property: 'meta_data', type: 'array', items: new OAA\Items(
                    ref: '#/components/schemas/Pagination'
                )),

        ]
    ), ), OAA\Response(response: ResponseAlias::HTTP_UNAUTHORIZED, description: 'Unauthenticated', content: new OAA\JsonContent(
        ref: '#/components/schemas/Unauthenticated'
    ), ), OAA\Response(response: ResponseAlias::HTTP_FORBIDDEN, description: 'Forbidden', content: new OAA\JsonContent(
        ref: '#/components/schemas/Forbidden'
    ), )]
    public function createNetValue(NetValueCreationRequest $request): JsonResponse
    {
        $costPerHeadPerDay = $request->input('dosing_rate') * $request->input('price_per_litre') * $request->input(
            'water_consumption_per_day'
        ) / (30 * 1000);

        $totalCostForTheSeason = $costPerHeadPerDay * $request->input('days_of_supplementing') * $request->input(
            'livestock_head_count'
        );

        $valueFromWeightGain = 0;
        if (! is_null($request->input('increase_in_average_daily_gain_in_gm'))) {
            $valueFromWeightGain = $request->input('livestock_head_count') * $request->input(
                'days_of_supplementing'
            ) * ($request->input('increase_in_average_daily_gain_in_gm') / 1000) * $request->input('cattle_price_per_kg');
        }

        $valueFromFertilityGain = 0;
        if (! is_null($request->input('fertility_rate_increase_percentage')) && $request->input('price_per_cattle')) {
            $valueFromFertilityGain = $request->input('livestock_head_count') * ($request->input('fertility_rate_increase_percentage') / 100) * $request->input('price_per_cattle');
        }

        $totalValueCreation = $valueFromWeightGain + $valueFromFertilityGain;

        return $this->responseOk([
            'cost_per_head_per_day' => $costPerHeadPerDay,
            'total_cost_per_season' => $totalCostForTheSeason,
            'value_from_weight_gain' => $valueFromWeightGain,
            'value_from_fertility' => $valueFromFertilityGain,
            'total_value_creation' => $totalValueCreation,
            'net_value_creation' => $totalValueCreation - $totalCostForTheSeason,
            'increase_in_average_daily_gain_in_gm' => $request->input('increase_in_average_daily_gain_in_gm'),
            'fertility_rate_increase_percentage' => $request->input('fertility_rate_increase_percentage'),
            'price_per_cattle' => $request->input('price_per_cattle'),
        ]);
    }
}
