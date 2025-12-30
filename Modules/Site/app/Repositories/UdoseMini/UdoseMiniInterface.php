<?php

namespace Modules\Site\Repositories\UdoseMini;

use App\Repositories\BaseRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Modules\Site\Models\Site;

interface UdoseMiniInterface extends BaseRepositoryInterface
{
    public function getList(Request $request): Collection;

    public function create(array $data): Site;

    public function update(array $data, $id): Site;

    public function getDetail(Request $request, $id): Site;
}
