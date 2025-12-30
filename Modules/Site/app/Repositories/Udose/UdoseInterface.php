<?php

namespace Modules\Site\Repositories\Udose;

use App\Repositories\BaseRepositoryInterface;
use Illuminate\Http\Request;

/**
 * @UdoseInterface
 */
interface UdoseInterface extends BaseRepositoryInterface
{
    /**
     * @return mixed
     */
    public function getList(Request $request);

    /**
     * @return mixed
     */
    public function getDetail(Request $request, $id);

    /**
     * @param  Request  $request
     * @return mixed
     */
    public function create(array $data);

    /**
     * @param  Request  $request
     * @return mixed
     */
    public function update(array $data, $id);

    /**
     * @return mixed
     */
    public function updateSetting(Request $request, int $siteId);
}
