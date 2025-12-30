<?php

namespace App\Repositories\Customer;

use App\Repositories\BaseRepositoryInterface;
use App\Repositories\CriteriaInterface;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Modules\Customer\Http\Requests\Customer\CustomerListRequestDTO;
use Modules\Customer\Models\Customer;

/**
 * @CustomerInterface
 */
interface CustomerInterface extends BaseRepositoryInterface
{
    public function getAllCustomers(CustomerListRequestDTO $requestDTO, ?Closure $closure = null, CriteriaInterface ...$criteria): LengthAwarePaginator;

    /**
     * @return Customer
     */
    public function getCustomerDetail(Request $request, int $id): Model;

    public function store(array $data): Customer;

    public function update(array $data, int $id): Customer;

    public function getCustomerListForDropdown(Request $request): Collection;
}
