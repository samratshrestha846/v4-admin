<?php

namespace App\Http\Controllers\SiteActivity;

use App\Concerns\Response\ResponseHelper;
use App\Constants\Constants;
use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Modules\Site\Http\Responses\SiteActivity\SiteActivityResource;
use Modules\Site\Repositories\SiteActivity\SiteActivityInterface;
use OpenApi\Annotations as OA;

/**
 * @SiteActivityController
 */
class SiteActivityController extends Controller
{
    use ResponseHelper;

    public function __construct(protected SiteActivityInterface $siteActivity) {}

    /**
     * Get Site Activities
     *
     * @OA\Get (
     *     path="/api/site-activities",
     *     tags={"Site Activities"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *     name="site_id",
     *     in="query",
     *     description="Site Id",
     *
     *      @OA\Schema(
     *          type="numeric"
     *      ),
     *     ),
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
    public function index(Request $request)
    {
        $data = $this->siteActivity->getPaginated(
            $request->input('page_size', Constants::DEFAULT_PAGE_SIZE),
            function (Builder $builder) use ($request) {
                $builder->with('user');
                if ($request->input('site_id')) {
                    $builder->where('site_id', $request->input('site_id'));
                }
                $builder->orderByDesc('created_at');
            }
        );
        $items = collect();
        foreach ($data->items() as $item) {
            $items->push(SiteActivityResource::make($item));
        }
        $data->setCollection($items);

        return $this->responsePaginate($data);
    }
}
