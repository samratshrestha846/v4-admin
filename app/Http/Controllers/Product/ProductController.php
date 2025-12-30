<?php

namespace App\Http\Controllers\Product;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Product\ProductRequest;
use App\Http\Requests\Product\ProductRequestDTO;
use App\Services\RequestServices\ProductService;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    use ResponseHelper;

    public function __construct(protected ProductService $productService) {}

    /**
     * @OA\Get(
     *     path="/api/dropdown/products",
     *     summary="Get product dropdown list",
     *     description="Retrieves a list of products for dropdown with labels and values.",
     *     tags={"Products"},
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful response with the product dropdown list",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="status", type="string", example="ok"),
     *             @OA\Property(property="message", type="string", example="Operation Successful"),
     *             @OA\Property(
     *                 property="body",
     *                 type="array",
     *
     *                 @OA\Items(
     *                     type="object",
     *
     *                     @OA\Property(property="label", type="string", example="Orange 600kg"),
     *                     @OA\Property(property="value", type="string", example="upro_orange")
     *                 )
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=500,
     *         description="Internal server error",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="status", type="string", example="error"),
     *             @OA\Property(property="message", type="string", example="Internal server error")
     *         )
     *     )
     * )
     */
    public function dropdown(): JsonResponse
    {
        return $this->responseOk($this->productService->getProducts());
    }

    /**
     * @OA\POST(
     *     path="/api/calculate-feed-analysis",
     *     summary="Get Feed Analysis",
     *     description="Returns the feed analysis for a selected product",
     *     tags={"Products"},
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(ref="#/components/schemas/ProductRequest")
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Operation Successful",
     *
     *         @OA\JsonContent(
     *             type="object",
     *
     *             @OA\Property(property="status", type="string", example="ok"),
     *             @OA\Property(property="message", type="string", example="Operation Successful"),
     *             @OA\Property(
     *                 property="body",
     *                 type="object",
     *                 @OA\Property(property="productName", type="string", example="Orange 600kg + uTrace 25L"),
     *                 @OA\Property(property="actualNutrientConsumption", type="number", format="float", example=80),
     *                 @OA\Property(property="nutrientConsumptionPerHeadPerMonth", type="number", format="float", example=2.4),
     *                 @OA\Property(property="nutrientConsumptionPerMonth", type="number", format="float", example=1200),
     *                 @OA\Property(property="quantityInBulkers", type="number", format="float", example=1.2),
     *                 @OA\Property(property="priceInBulkers", type="number", format="float", example=2250),
     *                 @OA\Property(property="costPerMonth", type="number", format="float", example=2700),
     *                 @OA\Property(property="costPerDayPerHead", type="number", format="float", example=0.18),
     *                 @OA\Property(
     *                     property="feedAnalysis",
     *                     type="object",
     *                     description="Feed analysis details (can be empty or contain nested objects)"
     *                 )
     *             )
     *         )
     *     )
     * )
     */
    public function calculateFeedAnalysis(ProductRequest $request)
    {
        $requestDTO = new ProductRequestDTO(
            dosingRate: $request->input('dosing_rate'),
            waterConsumption: $request->input('water_consumption'),
            headCount: $request->input('head_count'),
            product: $request->input('product'),
        );

        return $this->responseOk($this->productService->calculateFeedAnalysis($requestDTO));
    }
}
