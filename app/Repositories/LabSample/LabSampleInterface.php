<?php

namespace App\Repositories\LabSample;

use App\Http\Requests\LabTest\LabSampleListRequestDTO;
use App\Repositories\BaseDBRepositoryInterface;
use Closure;
use Illuminate\Database\Eloquent\Collection;

/**
 * @LabSampleInterface
 */
interface LabSampleInterface extends BaseDBRepositoryInterface
{
    public function index(LabSampleListRequestDTO $requestDTO, ?Closure $closure = null);

    public function findById(array $ids, ?Closure $closure = null): array|Collection;

    public function updatePatch(array $data, array $ids, ?Closure $closure = null);

    public function getCustomerPropertyIds(array $labSampleIds): array;
}
