<?php

namespace App\Criterias;

use App\Http\Requests\Referrer\ReferrerContractListRequestDTO;
use App\Models\Concerns\ColumnConstants\ReferrerContractColumnConstants;
use App\Repositories\CriteriaInterface;
use Illuminate\Database\Eloquent\Builder;

class ReferrerContractListCriteria implements CriteriaInterface
{
    public function __construct(private ReferrerContractListRequestDTO $referrerContractListRequestDTO) {}

    public function apply(Builder $builder): Builder
    {
        if ($this->referrerContractListRequestDTO->referrerId) {
            $builder->where(ReferrerContractColumnConstants::REFERRER_ID,
                $this->referrerContractListRequestDTO->referrerId);
        }

        if ($this->referrerContractListRequestDTO->effectiveDateFrom) {
            $builder->where(ReferrerContractColumnConstants::CONTRACT_EFFECTIVE_DATE, '>=',
                $this->referrerContractListRequestDTO->effectiveDateFrom);
        }
        if ($this->referrerContractListRequestDTO->effectiveDateTo) {
            $builder->where(ReferrerContractColumnConstants::CONTRACT_EFFECTIVE_DATE, '<=',
                $this->referrerContractListRequestDTO->effectiveDateTo);
        }

        if ($this->referrerContractListRequestDTO->expiryDateFrom) {
            $builder->where(ReferrerContractColumnConstants::CONTRACT_EXPIRY_DATE, '>=',
                $this->referrerContractListRequestDTO->expiryDateFrom);
        }
        if ($this->referrerContractListRequestDTO->expiryDateTo) {
            $builder->where(ReferrerContractColumnConstants::CONTRACT_EXPIRY_DATE, '<=',
                $this->referrerContractListRequestDTO->expiryDateTo);
        }

        return $builder;
    }
}
