<?php

declare(strict_types=1);

namespace Modules\Device\Repositories\StockType;

use App\Repositories\BaseDBRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Modules\Device\Models\Concerns\ColumnConstants\StockTypeColumnConstant;
use Modules\Device\Models\StockType;

class StockTypeRepository extends BaseDBRepository implements StockTypeInterface
{
    public function getByName(string $stockTypeName): Model|Builder|null
    {
        return $this->model()->newQuery()
            ->where(StockTypeColumnConstant::NAME, $stockTypeName)
            ->first();
    }

    protected function model(): Model
    {
        return new StockType;
    }
}
