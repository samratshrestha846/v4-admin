<?php

namespace App\Repositories\Customer;

use App\Repositories\BaseRepository;
use App\Repositories\CriteriaInterface;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Modules\Customer\Http\Requests\Customer\CustomerListRequestDTO;
use Modules\Customer\Models\Customer;

/**
 * @CustomerRepository
 */
class CustomerRepository extends BaseRepository implements CustomerInterface
{
    public function __construct(Customer $customer)
    {
        parent::__construct($customer);
    }

    public function getAllCustomers(
        CustomerListRequestDTO $requestDTO,
        ?Closure $closure = null,
        CriteriaInterface ...$criteria
    ): LengthAwarePaginator {
        $model = $this->model->query();
        foreach ($criteria as $criteria) {
            $model = $criteria->apply($model);
        }

        if ((bool) $closure) {
            $closure($model);
        }

        return $model->paginate($requestDTO->pageSize);
    }

    public function getCustomerDetail(Request $request, int $id): Model
    {
        return $this->model->with(
            'customerProperties.region',
            'user',
            'customerProperties.customerSubscription',
            'creditAccount'
        )->findOrFail($id);
    }

    public function store(array $data): Customer
    {
        return $this->model->create($data);
    }

    public function update(array $data, int $id): Customer
    {
        $model = $this->model->findOrFail($id);
        $model->update($data);

        return $model;
    }

    public function getCustomerListForDropdown(Request $request): Collection
    {
        return $this->model->select(['id', 'business_name', 'referrer_id'])->orderBy('business_name')->get();
    }

    public function getCountByReferrerId($referrerId, ?bool $status = null): int
    {
        $query = $this->model->newQuery()->where(Customer::REFERRER_ID, $referrerId);
        if (! is_null($status)) {
            $query->where(Customer::IS_ACTIVE, $status);
        }

        return $query->count();
    }
}
