<?php

declare(strict_types=1);

namespace Modules\Device\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Modules\Device\Constants\StockTypes;
use Modules\Device\Models\Concerns\ColumnConstants\StockTypeColumnConstant;
use Modules\Device\Repositories\StockType\StockTypeInterface;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

class StockTypeController extends Controller
{
    use ResponseHelper;

    public function __construct(
        protected StockTypeInterface $stockTypeInterface
    ) {}

    #[OA\Get(
        path: '/api/stock-types',
        security: [['bearer' => []]],
        tags: ['Stock Types'],
        responses: [
            new OA\Response(
                response: ResponseAlias::HTTP_OK,
                description: 'Successful',
                content: new OA\JsonContent(ref: '#/components/schemas/StockTypeResources')
            ),
            new OA\Response(
                response: ResponseAlias::HTTP_FORBIDDEN,
                description: 'Forbidden Error',
                content: new OA\JsonContent(ref: '#/components/schemas/Forbidden')
            ),
            new OA\Response(
                response: ResponseAlias::HTTP_UNAUTHORIZED,
                description: 'Unauthorized',
                content: new OA\JsonContent(ref: '#/components/schemas/Unauthenticated')
            ),
        ]
    )]
    public function index(): JsonResponse
    {
        return $this->responseOk($this->stockTypeInterface->getAll(
            function ($builder) {
                $builder->where(StockTypeColumnConstant::STATUS, StockTypes::STOCK_TYPE_ACTIVE);
            }
        ));
    }
}
