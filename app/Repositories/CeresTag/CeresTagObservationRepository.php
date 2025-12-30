<?php

namespace App\Repositories\CeresTag;

use App\Models\CeresTag\CeresTagObservation;
use App\Repositories\BaseDBRepository;

/**
 * @CeresTagObservationRepository
 */
class CeresTagObservationRepository extends BaseDBRepository implements CeresTagObservationRepositoryInterface
{
    protected function model(): CeresTagObservation
    {
        return new CeresTagObservation;
    }
}
