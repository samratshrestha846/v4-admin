<?php

declare(strict_types=1);

namespace Modules\Site\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Constants\Constants;
use App\Exceptions\CustomException;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Site\Http\Requests\SiteSupplement\SiteSupplementListRequest;
use Modules\Site\Http\Requests\SiteSupplement\SiteSupplementListRequestDTO;
use Modules\Site\Http\Requests\SiteSupplement\SiteSupplementRequest;
use Modules\Site\Services\RequestServices\SiteSupplementRequestService;
use OpenApi\Attributes as OAA;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

/**
 * @SiteSupplementController
 */
class SiteSupplementController extends Controller
{
    use ResponseHelper;

    public function __construct(protected SiteSupplementRequestService $siteSupplementRequestService) {}

    /**
     * List of Site Supplements
     *
     * @OAA\Get(
     *     path="/api/udose-sites/{id}/supplements",
     *     tags={"UDose Site"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Filter by site Id",
     *         required=true,
     *
     *         @OA\Schema(
     *             type="integer",
     *             format="int64"
     *         )
     *     ),
     *
     *     @OA\Parameter(
     *         name="date_from",
     *         in="query",
     *         description="Search By Site Name, Site Number, Device Serial Number",
     *         required=false,
     *
     *         @OA\Schema(
     *             type="string"
     *         )
     *     ),
     *
     *     @OA\Parameter(
     *         name="date_to",
     *         in="query",
     *         description="Search By Site Name, Site Number, Device Serial Number",
     *         required=false,
     *
     *         @OA\Schema(
     *             type="string"
     *         )
     *     ),
     *
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         description="Page Number",
     *         required=false,
     *
     *         @OA\Schema(
     *             type="integer",
     *             format="int32"
     *         )
     *     ),
     *
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Items per page",
     *         required=false,
     *
     *         @OA\Schema(
     *             type="integer",
     *             format="int32"
     *         )
     *     ),
     *
     *     @OA\Parameter(
     *         name="sort",
     *         in="query",
     *         description="Specify the sorting criteria in the format 'column#sort_order' or 'relation.column#sort_order'.",
     *         required=false,
     *
     *         @OA\Schema(
     *             type="string",
     *
     *          )
     *      ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successful",
     *
     *      @OA\JsonContent(ref="#/components/schemas/UDoseSiteListResource")
     *
     *    )
     * )
     */
    public function index(SiteSupplementListRequest $request): JsonResponse
    {
        $requestDto = (new SiteSupplementListRequestDTO(
            siteId: $request->route('id') ? (int) $request->route('id') : null,
            dateFrom: $request->route('date_from'),
            dateTo: $request->route('date_to'),
            pageSize: $request->input('page_size', Constants::DEFAULT_PAGE_SIZE),
            sortBy: $request->input('sort', 'id'),
        ));

        return $this->responsePaginate($this->siteSupplementRequestService->list($requestDto));
    }

    /**
     * @throws CustomException
     */
    #[
        OAA\Post(
            path: '/api/udose-sites/{id}/supplements',
            summary: 'Create Supplement on a site',
            security: [['bearer' => []]],
            tags: ['UDose Site'],
            parameters: [
                new OAA\Parameter(
                    name: 'id',
                    description: 'Identifier of the site where supplements can be assigned',
                    in: 'path',
                    required: true,
                    schema: new OAA\Schema(type: 'integer', format: 'int64'),
                    example: 1,
                ),
            ]
        ),
        OAA\RequestBody(
            required: true,
            content: new OAA\JsonContent(ref: '#/components/schemas/SiteSupplementRequest'),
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
                        ref: '#/components/schemas/SiteSupplementResource'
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
    public function store(SiteSupplementRequest $siteSupplementRequest): JsonResponse
    {
        return $this->responseCreated(
            data: $this->siteSupplementRequestService->create(
                siteSupplementRequestDTO: $siteSupplementRequest->toDto(),
                nutrients: $siteSupplementRequest->input('nutrients', [])
            )
        );
    }

    #[
        OAA\Get(
            path: '/api/site-supplements/{id}',
            summary: 'Gives details of site supplement',
            security: [['bearer' => []]],
            tags: ['UDose Site'],
            parameters: [
                new OAA\Parameter(
                    name: 'id',
                    description: 'Id of the site supplement',
                    in: 'path',
                    required: true,
                    schema: new OAA\Schema(type: 'integer', format: 'int64'),
                    example: 1,
                ),
            ]
        ),
        OAA\RequestBody(
            required: true,
            content: new OAA\JsonContent(ref: '#/components/schemas/SiteSupplementRequest'),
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
                        ref: '#/components/schemas/SiteSupplementResource'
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
    public function show(Request $request, $siteId): JsonResponse
    {
        return $this->responseOk($this->siteSupplementRequestService->getById((int) $siteId));
    }
}
