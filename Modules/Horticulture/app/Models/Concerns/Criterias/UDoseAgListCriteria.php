<?php

namespace Modules\Horticulture\Models\Concerns\Criterias;

use App\Repositories\CriteriaInterface;
use Illuminate\Database\Eloquent\Builder;
use Modules\Horticulture\Http\Requests\UdoseAg\UDoseAgListRequestDTO;
use Modules\Horticulture\Models\Concerns\ColumnConstants\UDoseAgColumnConstant;

class UDoseAgListCriteria implements CriteriaInterface
{
    public function __construct(private UDoseAgListRequestDTO $agListRequestDTO) {}

    public function apply(Builder $builder): Builder
    {
        if ($this->agListRequestDTO->customerId) {
            $builder->where(UDoseAgColumnConstant::CUSTOMER_ID, $this->agListRequestDTO->customerId);
        }

        if (! is_null($this->agListRequestDTO->status)) {
            $builder->where(UDoseAgColumnConstant::STATUS, $this->agListRequestDTO->status);
        }
        if (! is_null($this->agListRequestDTO->isRunning)) {
            $builder->where(UDoseAgColumnConstant::IS_RUNNING, $this->agListRequestDTO->isRunning);
        }
        if (! is_null($this->agListRequestDTO->isAlarmed)) {
            $builder->where(UDoseAgColumnConstant::IS_ALARMED, $this->agListRequestDTO->isAlarmed);
        }

        if ($this->agListRequestDTO->search) {
            $builder->where(function (Builder $query) {
                $query->where(UDoseAgColumnConstant::NAME, 'like', sprintf('%%%s%%', $this->agListRequestDTO->search))
                    ->orWhere(UDoseAgColumnConstant::SERIAL_NUMBER, 'like', sprintf('%%%s%%', $this->agListRequestDTO->search))
                    ->orWhere(UDoseAgColumnConstant::TRAILER_NO, 'like', sprintf('%%%s%%', $this->agListRequestDTO->search));
            });
        }

        return $builder;
    }
}
