<?php

namespace App\Repositories\Supplement;

use App\Models\Concerns\ColumnConstants\Supplement\SupplementColumnConstant;
use App\Models\Supplement;
use App\Repositories\BaseDBRepository;

class SupplementRepository extends BaseDBRepository implements SupplementRepositoryInterface
{
    public function getLatestByExternalDeviceId(int $externalId): Supplement
    {
        /** @var Supplement $supplement */
        $supplement =
            $this->model()->newQuery()->where(SupplementColumnConstant::EXTERNAL_DEVICE_ID, $externalId)->latest(
                'id'
            )->first();

        return $supplement;
    }

    protected function model(): Supplement
    {
        return new Supplement;
    }
}
