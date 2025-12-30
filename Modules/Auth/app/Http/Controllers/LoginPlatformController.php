<?php

declare(strict_types=1);

namespace Modules\Auth\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Constants\Constants;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Auth\Models\Concerns\ColumnConstants\LoginPlatformColumnConstant;
use Modules\Auth\Repositories\LoginPlatform\LoginPlatformRepositoryInterface;

class LoginPlatformController extends Controller
{
    use ResponseHelper;

    public function __construct(protected readonly LoginPlatformRepositoryInterface $repository) {}

    /**
     * Show Login Platform List
     *
     * @OA\Get (
     *     path="/api/login-platform",
     *     tags={"Login Platform"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *      name="user_id",
     *      description="User Id",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="integer"
     *          ),
     *      ),
     *
     *      @OA\Parameter (
     *      name="date_from",
     *      description="Date From",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="date"
     *          ),
     *      ),
     *
     *     @OA\Parameter (
     *      name="date_to",
     *      description="Date To",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="date"
     *          ),
     *      ),
     *
     *     @OA\Parameter (
     *      name="page",
     *      description="Page Number",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="integer",
     *          minimum=1
     *          ),
     *      ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successful"
     *    ),
     *    @OA\Response(
     *      response=500,
     *      description="Server Error"
     *    ),
     * )
     */
    public function index(Request $request): JsonResponse
    {
        [$dateTo, $dateFrom] = get_date_from_request($request);
        /** @var int|null $userId */
        $userId = $request->input('user_id');

        return $this->responsePaginate($this->repository->getPaginated(
            pageSize: Constants::DEFAULT_PAGE_SIZE,
            closure: function ($builder) use ($dateFrom, $dateTo, $userId) {
                $builder->with(['user'])
                    ->whereBetween('created_at', [$dateFrom, $dateTo])
                    ->orderByDesc(LoginPlatformColumnConstant::ID)
                    ->forUserId($userId);
            }
        ));
    }
}
