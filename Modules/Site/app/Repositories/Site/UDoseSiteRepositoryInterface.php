<?php

namespace Modules\Site\Repositories\Site;

use App\Repositories\BaseDBRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Modules\Site\Models\Site;

interface UDoseSiteRepositoryInterface extends BaseDBRepositoryInterface
{
    public function getDataForUdoseSummary($id, $dateFrom, $dateTo): mixed;

    public function suppUsageForecast($id): array;

    public function updateWithOutFetching(array $data, Site $model);

    public function getAllQueryByDates(string $asOfDateFrom, string $asOfDateTo): Builder;
}
