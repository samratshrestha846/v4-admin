<?php

namespace Modules\Site\Repositories\SiteActivity;

use App\Constants\SiteActivityConstant;
use App\Repositories\BaseDBRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Modules\Site\Models\SiteActivity;

/**
 * @SiteActivityRepository
 */
class SiteActivityRepository extends BaseDBRepository implements SiteActivityInterface
{
    public function list(Request $request): Collection
    {
        $this->checkAndMarkIncomplete();

        $model = $this->model()->with('user');

        if ($request->has('site_id')) {
            $model->where('site_id', $request->get('site_id'));
        }

        return $model->latest()->take(20)->get();
    }

    public function checkAndMarkIncomplete()
    {
        $this->model()->where('status', SiteActivityConstant::SITE_ACTIVITY_STATUS_WAITING)
            ->where('created_at', '<', now()->subHours(2))
            ->update(['status' => SiteActivityConstant::SITE_ACTIVITY_STATUS_LOST_COMMUNICATION]);
    }

    protected function model(): SiteActivity
    {
        return new SiteActivity;
    }
}
