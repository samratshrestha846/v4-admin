<?php

namespace Modules\Dashboard\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Constants\Status;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Horticulture\Models\Concerns\ColumnConstants\UdoseAgEndOfRunColumnConstant;
use Modules\Horticulture\Models\UDoseAg;
use Modules\Horticulture\Repositories\EndOfRunMessage\EndOfRunRepositoryInterface;
use Modules\Horticulture\Repositories\UDoseAgRepositoryInterface;
use OpenApi\Attributes as OAA;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

class UdoseAgDashboardController extends Controller
{
    use ResponseHelper;

    public function __construct(
        private UDoseAgRepositoryInterface $UDoseAgRepository,
        private EndOfRunRepositoryInterface $endOfRunRepository,
    ) {}

    public function getUDoseAgDashboard(Request $request): JsonResponse
    {

        return $this->responseOk([
            'udose-ag' => $this->udoseAgCount(),
            'fluid_flow' => $this->fluidFlowCountAndBreakdown(),
        ]);
    }

    #[OAA\Get(
        path: '/api/dashboard/udose-ags',
        description: 'Udose Ag dashboard API',
        security: [['bearer' => []]],
        tags: ['Dashboard'],
        responses: [
            new OAA\Response(
                response: ResponseAlias::HTTP_OK,
                description: 'Operation  Successful',
                content: new OAA\JsonContent(
                    properties: [
                        new OAA\Property(
                            property: 'status',
                            description: 'Status string of the response',
                            type: 'string'
                        ),
                        new OAA\Property(
                            property: 'message',
                            description: 'Message string of the response',
                            type: 'string'
                        ),
                        new OAA\Property(
                            property: 'body',
                            description: 'Response body',
                            properties: [
                                new OAA\Property(
                                    property: 'udose-ags',
                                    type: 'array',
                                    items: new OAA\Items(
                                        properties: [
                                            new OAA\Property(property: 'total_count', type: 'number'),
                                            new OAA\Property(property: 'active_count', type: 'number'),
                                            new OAA\Property(property: 'inactive_count', type: 'number'),
                                        ]
                                    )

                                ),
                                new OAA\Property(
                                    'fluid_flow',
                                    properties: [
                                        new OAA\Property(property: 'water', properties: [
                                            new OAA\Property(property: 'flow', type: 'number'),
                                            new OAA\Property(
                                                property: 'breakdown',
                                                type: 'array',
                                                items: new OAA\Items(properties: [
                                                    new OAA\Property(property: 'message_date', type: 'string', format: 'date'),
                                                    new OAA\Property(property: 'total_flow', type: 'string', format: 'date'),
                                                ])
                                            ),
                                        ], type: 'object'),
                                        new OAA\Property(property: 'fertilizer', properties: [
                                            new OAA\Property(property: 'flow', type: 'number'),
                                            new OAA\Property(
                                                property: 'breakdown',
                                                type: 'array',
                                                items: new OAA\Items(properties: [
                                                    new OAA\Property(property: 'message_date', type: 'string', format: 'date'),
                                                    new OAA\Property(property: 'total_flow', type: 'string', format: 'date'),
                                                ])
                                            ),
                                        ], type: 'object'),
                                    ],
                                    type: 'object'
                                ),
                            ], type: 'object'
                        ),
                    ],
                    type: 'object'
                )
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
    private function udoseAgCount(): array
    {
        $totalUDoseAgCount = $this->UDoseAgRepository->count();
        $activeUDoseAgCount = $this->UDoseAgRepository->count(function (Builder $builder) {
            $builder->where(UDoseAg::STATUS, Status::ACTIVE);
        });

        return [
            'total_count' => $totalUDoseAgCount,
            'active_count' => $activeUDoseAgCount,
            'inactive_count' => $totalUDoseAgCount - $activeUDoseAgCount,
        ];
    }

    private function fluidFlowCountAndBreakdown(): array
    {

        $totalWaterFlow = $this->endOfRunRepository->sum(UdoseAgEndOfRunColumnConstant::FERTIGATION_LITRES_WATER);
        $totalFertilizerFlow = $this->endOfRunRepository->sum('fertigation_litres_fertiliser');
        $lastFourteenDaysDate = Carbon::now()->subDays(14)->format('Y-m-d');

        return [
            'water' => [
                'flow' => $totalWaterFlow,
                'breakdown' => $this->endOfRunRepository->getMessageDateWiseSum(UdoseAgEndOfRunColumnConstant::FERTIGATION_LITRES_WATER, function (Builder $builder) use ($lastFourteenDaysDate) {
                    $builder->where(UdoseAgEndOfRunColumnConstant::MESSAGE_DATE, '>=', $lastFourteenDaysDate);
                }),
            ],
            'fertilizer' => [
                'flow' => $totalFertilizerFlow,
                'breakdown' => $this->endOfRunRepository->getMessageDateWiseSum(UdoseAgEndOfRunColumnConstant::FERTIGATION_LITRES_FERTILISER, function (Builder $builder) use ($lastFourteenDaysDate) {
                    $builder->where(UdoseAgEndOfRunColumnConstant::MESSAGE_DATE, '>=', $lastFourteenDaysDate);
                }),
            ],

        ];
    }
}
