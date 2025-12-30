<?php

declare(strict_types=1);

namespace Modules\Device\Repositories\StockType;

use App\Repositories\BaseDBRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

interface StockTypeInterface extends BaseDBRepositoryInterface
{
    public function getByName(string $stockTypeName): Model|Builder|null;
}
