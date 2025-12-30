<?php

namespace Modules\Site\Repositories\UdoseMini;

use App\Constants\Constants;
use App\Events\SiteCreated;
use App\Events\SiteUpdated;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Site\Models\Site;

class UdoseMiniRepository extends BaseRepository implements UdoseMiniInterface
{
    public function __construct(protected Site $site)
    {
        parent::__construct($site);
    }

    public function getList(Request $request): Collection
    {
        $model = $this->site
            ->where('installation_type', Constants::CONFIGURATION_UDOSE_MINI)
            ->filter($request)
            ->with(['device', 'customerProperty.customer', 'customerProperty.region'])
            ->forRole(Auth::user())
            ->filter($request);

        return $model->orderByDesc('id')->get();
    }

    public function create(array $data): Site
    {
        $udoseMiniSite = $this->site->create($data);

        event(new SiteCreated($udoseMiniSite, Auth::user()));

        return $udoseMiniSite;
    }

    public function update(array $data, $id): Site
    {
        /** @var Site $site */
        $site = $this->site->find($id);
        $oldSite = clone $site;
        $site->fill($data);
        $site->save();

        event(new SiteUpdated($site, $oldSite, Auth::user()));

        return $site;
    }

    public function getDetail(Request $request, $id): Site
    {
        return $this->site
            ->where('installation_type', Constants::CONFIGURATION_UDOSE_MINI)
            ->with(['device', 'customerProperty.managers.roles', 'customerProperty.customer', 'customerProperty.region'])
            ->forRole(Auth::user())
            ->findOrFail($id);
    }
}
