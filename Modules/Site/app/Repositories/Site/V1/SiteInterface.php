<?php

namespace Modules\Site\Repositories\Site\V1;

use App\Repositories\BaseRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

/**
 * @SiteInterface
 */
interface SiteInterface extends BaseRepositoryInterface
{
    public function create(array $data): mixed;

    public function update(array $data, $id): mixed;

    public function getLastSiteNumber(): int;

    public function getDropdown(): Collection;

    public function getUdoseRecordTwentyFourRecords(string $key = 'water_flow'): float;

    public function getList(Request $request): Collection|array;
}
